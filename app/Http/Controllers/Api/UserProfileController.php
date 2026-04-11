<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserProfileController extends Controller
{
    /**
     * GET /api/profile
     * Get current user's profile
     */
    public function showOwnProfile(): JsonResponse
    {
        $user = auth('api')->user()->load('role');

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * PUT /api/profile
     * Update current user's profile (name, email, avatar)
     */
    public function updateOwnProfile(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        
        // Log incoming request
        \Log::info('Profile update request received', [
            'user_id' => $user->id,
            'has_file' => $request->hasFile('avatar'),
            'files' => array_keys($request->allFiles()),
            'all_input_keys' => array_keys($request->all()),
        ]);

        $validated = $request->validate([
            'name'   => 'sometimes|string|max:100',
            'email'  => 'sometimes|email|unique:users,email,' . $user->id,
            'avatar' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        \Log::info('Validation passed', ['validated_keys' => array_keys($validated)]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            try {
                $avatarFile = $request->file('avatar');
                
                \Log::info('🎯 Avatar file detected', [
                    'original_name' => $avatarFile->getClientOriginalName(),
                    'mime_type' => $avatarFile->getClientMimeType(),
                    'size' => $avatarFile->getSize(),
                    'is_valid' => $avatarFile->isValid(),
                ]);
                
                // Ensure avatars directory exists
                $avatarsDir = 'avatars';
                if (!\Storage::disk('public')->exists($avatarsDir)) {
                    \Storage::disk('public')->makeDirectory($avatarsDir);
                    \Log::info('📁 Created avatars directory');
                }
                
                // Delete old avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                    \Log::info('🗑️ Deleted old avatar', ['path' => $user->avatar]);
                }

                // Store the avatar
                $path = $request->file('avatar')->store('avatars', 'public');
                
                \Log::info('✅ Avatar stored successfully', ['path' => $path]);
                
                $validated['avatar'] = $path;
            } catch (\Exception $e) {
                \Log::error('❌ Avatar upload error', [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Error uploading avatar: ' . $e->getMessage(),
                    'errors' => ['avatar' => [$e->getMessage()]],
                ], 422);
            }
        } else {
            \Log::info('ℹ️ No avatar file in request');
        }

        $oldData = $user->only('name', 'email', 'avatar');
        $user->update($validated);

        ActivityLog::log('profile_updated', 'User', $user->id, $oldData, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => $user->fresh()->load('role'),
        ]);
    }

    /**
     * PUT /api/profile/password
     * Update current user's password
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $user = auth('api')->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        // Verify current password
        if (!\Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.',
            ], 422);
        }

        $user->update(['password' => $validated['password']]);

        ActivityLog::log('password_changed', 'User', $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.',
        ]);
    }

    /**
     * GET /api/users/{id}/profile
     * Admin: Get any user's profile
     */
    public function showUserProfile(int $id): JsonResponse
    {
        // Authorization check
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $user = User::with('role')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * PUT /api/users/{id}/profile
     * Admin: Update any user's profile (including password)
     */
    public function updateUserProfile(Request $request, int $id): JsonResponse
    {
        // Authorization check
        if (!$this->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $user = User::findOrFail($id);

        // Prevent admins from editing their own profile via this endpoint
        // (they should use /api/profile)
        if ($user->id === auth('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Use /api/profile to edit your own profile.',
            ], 422);
        }

        $validated = $request->validate([
            'name'   => 'sometimes|string|max:100',
            'email'  => 'sometimes|email|unique:users,email,' . $user->id,
            'avatar' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => ['sometimes', 'confirmed', Password::min(8)],
            'status' => 'sometimes|in:active,suspended,pending',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        // Don't hash password if not provided
        if (!isset($validated['password'])) {
            unset($validated['password']);
        }

        $oldData = $user->only(array_keys($validated));
        $user->update($validated);

        ActivityLog::log('profile_updated_by_admin', 'User', $user->id,
            ['updated_by' => auth('api')->id()],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'User profile updated successfully.',
            'data' => $user->fresh()->load('role'),
        ]);
    }

    /**
     * Helper method to check if user is admin
     */
    private function isAdmin(): bool
    {
        $user = auth('api')->user();
        return $user && $user->role && $user->role->slug === 'admin';
    }
}
