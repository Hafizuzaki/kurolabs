<!DOCTYPE html>
<html lang="id" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Notes</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { kuro: '#000000', kurogreen: '#7ED956' }, fontFamily: { sans: ['Outfit', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { 
            background-color: #F6F8FA; 
            color: #111827; 
            font-family: 'Outfit', sans-serif; 
            -webkit-font-smoothing: antialiased;
            position: relative;
        }
        
        /* Ambient Light Orbs to make Acrylic pop */
        body::before {
            content: '';
            position: fixed;
            top: -10%; left: -10%; width: 50vw; height: 50vw;
            background: radial-gradient(circle, rgba(126,217,86,0.15) 0%, transparent 60%);
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -20%; right: -10%; width: 60vw; height: 60vw;
            background: radial-gradient(circle, rgba(16,185,129,0.08) 0%, transparent 60%);
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }
        
        /* Premium Acrylic Glass */
        .acrylic, .glass-table-container, .acrylic-panel, .acrylic-card {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(32px) saturate(180%);
            -webkit-backdrop-filter: blur(32px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.04), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 1.5rem; /* Perfect rounded corners for glass */
        }
        .acrylic:hover, .acrylic-card:hover {
            border-color: rgba(126, 217, 86, 0.5);
            box-shadow: 0 12px 40px rgba(126, 217, 86, 0.1), inset 0 1px 0 rgba(255, 255, 255, 1);
            transform: translateY(-2px);
        }
        
        .nav-acrylic {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(40px) saturate(200%);
            -webkit-backdrop-filter: blur(40px) saturate(200%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            border-radius: 999px; /* macOS style floating nav bar if constrained */
        }
        
        .grid-bg {
            position: relative;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 1.5rem;
            backdrop-filter: blur(20px);
        }
        .grid-bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(#D1D5DB 1px, transparent 1px);
            background-size: 24px 24px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.5;
        }
        .grid-bg > * { position: relative; z-index: 1; }
        
        /* Glassy Inputs & Elements */
        .btn {
            padding: 0.6rem 1.25rem;
            border-radius: 999px; /* Pill buttons */
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid rgba(255, 255, 255, 0.9);
            background: rgba(255,255,255,0.7);
            color: #111827;
            backdrop-filter: blur(12px);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn:hover { 
            background: #ffffff; 
            border-color: #7ED956; 
            box-shadow: 0 4px 15px rgba(126,217,86,0.15);
        }
        .btn:active { transform: translateY(1px); }
        
        .btn-primary {
            border: none;
            background: #000000;
            color: #7ED956;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            backdrop-filter: none;
        }
        .btn-primary:hover { 
            background: #7ED956; 
            color: #000000;
            box-shadow: 0 6px 20px rgba(126,217,86,0.3); 
            transform: translateY(-2px);
        }
        
        .chip { 
            font-size: 10px; 
            font-weight: 800;
            padding: 4px 12px; 
            border-radius: 999px; 
            border: 1px solid rgba(255, 255, 255, 0.8); 
            background: rgba(255,255,255,0.6); 
            backdrop-filter: blur(8px);
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .input {
            width: 100%;
            border-radius: 0.75rem;
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.9);
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            outline: none;
            color: #111827;
            transition: all 0.2s ease;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }
        .input:hover {
            border-color: #D1D5DB;
        }
        .input:focus { 
            border-color: #7ED956; 
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(126,217,86,0.15), inset 0 2px 4px rgba(0,0,0,0.01); 
        }
        
        select.input {
            background-color: rgba(255,255,255,0.9);
        }
        
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table th { 
            text-align: left; 
            font-size: 11px; 
            font-weight: 700;
            letter-spacing: 0.05em; 
            text-transform: uppercase; 
            color: #6B7280; 
            padding: 14px 16px; 
            background: rgba(0,0,0,0.02);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .table td { 
            padding: 14px 16px; 
            border-bottom: 1px solid rgba(0,0,0,0.03); 
            vertical-align: middle; 
            color: #111827;
        }
        .table tr:last-child td { border-bottom: none; }
        .table tr:hover td { background: rgba(255,255,255,0.5); }
        
        .modal-backdrop { 
            background: rgba(255, 255, 255, 0.3); 
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.2); }
        
        /* Keep ambient orbs if they exist but make them softer */
        .ambient-orb { display: block !important; filter: blur(80px); mix-blend-mode: multiply; opacity: 0.5; }
        .glow { display: block !important; }
    </style>
</head>
<body class="bg-[#FAFAFA] text-kuro selection:bg-kurogreen selection:text-black min-h-screen">
    <header class="fixed top-0 w-full z-50 nav-acrylic">
        <div class="max-w-[1200px] mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/dashboard" class="flex items-center gap-2">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-9 w-auto" />
                <div class="leading-tight">
                    <div class="font-extrabold tracking-wide">Kurolabs</div>
                    <div class="text-[11px] text-gray-500 -mt-1">Notes</div>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <span id="me-label" class="hidden sm:block text-xs text-gray-600"></span>
                <a href="/dashboard" class="btn">Dashboard</a>
                <a href="/planners" class="btn">Planners</a>
                <button class="btn" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <main class="pt-24 pb-10">
        <div class="max-w-[1200px] mx-auto px-6">
            <div class="acrylic rounded-2xl p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold">My Notes</h1>
                        <p class="text-sm text-gray-500 mt-1">Hanya note milik Anda yang tampil di halaman ini.</p>
                    </div>
                    <button class="btn btn-primary" onclick="openCreate()">Tambah Note</button>
                </div>
            </div>

            <div id="notes-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
        </div>
    </main>

    <div id="modal" class="hidden fixed inset-0 z-[100] bg-black/70">
        <div class="min-h-screen flex items-center justify-center px-6 py-10">
            <div class="acrylic rounded-2xl w-full max-w-xl border border-black/10 overflow-hidden">
                <div class="px-6 py-4 border-b border-black/10 flex items-center justify-between">
                    <div class="font-extrabold" id="modal-title">Modal</div>
                    <button class="btn" onclick="closeModal()">Close</button>
                </div>
                <div class="p-6" id="modal-body"></div>
            </div>
        </div>
    </div>

    <script>
        function token() { return localStorage.getItem('kurolabs_token'); }

        async function api(path, options = {}) {
            const t = token();
            const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
            if (t) headers['Authorization'] = `Bearer ${t}`;
            const res = await fetch(path, Object.assign({}, options, { headers }));
            const json = await res.json().catch(() => ({}));
            if (!res.ok || json?.success === false) {
                const err = new Error(json?.message || 'Request failed');
                err.status = res.status;
                throw err;
            }
            return json;
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function guard() {
            const t = token();
            if (!t) { window.location.href = '/login'; return; }
            try {
                const me = await api('/api/auth/me');
                const role = me?.data?.role?.slug;
                if (role !== 'user' && role !== 'admin') {
                    window.location.href = '/login';
                    return;
                }
                document.getElementById('me-label').textContent = `${me.data?.name || 'User'} • ${role}`;
            } catch (_) {
                localStorage.removeItem('kurolabs_token');
                window.location.href = '/login';
            }
        }

        function openModal(title, bodyHtml) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = bodyHtml;
            document.getElementById('modal').classList.remove('hidden');
        }
        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        async function logout() {
            try { await api('/api/auth/logout', { method: 'POST' }); } catch (_) {}
            localStorage.removeItem('kurolabs_token');
            window.location.href = '/login';
        }

        async function loadNotes() {
            const res = await api('/api/notes');
            const notes = Array.isArray(res?.data) ? res.data : [];
            const html = notes.map(n => `
                <div class="acrylic rounded-2xl p-4 border border-black/10">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="font-bold text-black">${escapeHtml(n.title)}</h3>
                        ${n.is_pinned ? '<span class="text-xs px-2 py-1 rounded-full bg-yellow-500/20 text-yellow-300">Pinned</span>' : ''}
                    </div>
                    <p class="text-sm text-gray-600 mt-3 whitespace-pre-wrap">${escapeHtml(n.content || '')}</p>
                    ${n.image_path ? `<a class="inline-block mt-3 text-xs text-indigo-300 underline" target="_blank" href="/storage/${escapeHtml(n.image_path)}">Lihat gambar</a>` : ''}
                    <div class="flex items-center gap-2 mt-4">
                        <button class="btn" onclick="openEdit(${n.id}, '${escapeHtml(n.title)}', '${escapeHtml(n.content || '')}', ${n.is_pinned ? 'true' : 'false'})">Edit</button>
                        <button class="btn" onclick="removeNote(${n.id})">Hapus</button>
                    </div>
                </div>
            `).join('');
            document.getElementById('notes-grid').innerHTML = html || `<div class="text-sm text-gray-500">Belum ada notes.</div>`;
        }

        function openCreate() {
            openModal('Tambah Note', `
                <div class="space-y-4">
                    <input class="input" id="create-title" placeholder="Judul note" />
                    <textarea class="input" id="create-content" rows="6" placeholder="Isi note"></textarea>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Image (opsional)</div>
                        <input class="input" id="create-image" type="file" accept="image/*" />
                    </div>
                    <label class="text-sm text-gray-600 flex items-center gap-2">
                        <input type="checkbox" id="create-pinned" /> Pin note
                    </label>
                    <div class="flex justify-end gap-2">
                        <button class="btn" onclick="closeModal()">Batal</button>
                        <button class="btn btn-primary" onclick="createNote()">Simpan</button>
                    </div>
                </div>
            `);
        }

        async function createNote() {
            const title = document.getElementById('create-title').value;
            const content = document.getElementById('create-content').value;
            const pinned = document.getElementById('create-pinned').checked;
            const file = document.getElementById('create-image')?.files?.[0];

            if (file) {
                const fd = new FormData();
                fd.append('title', title);
                fd.append('content', content);
                fd.append('is_pinned', pinned ? '1' : '0');
                fd.append('image', file);
                await api('/api/notes', { method: 'POST', body: fd, headers: {} });
            } else {
                await api('/api/notes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ title, content, is_pinned: pinned })
                });
            }

            closeModal();
            await loadNotes();
        }

        function openEdit(id, title, content, pinned) {
            openModal('Edit Note', `
                <div class="space-y-4">
                    <input class="input" id="edit-title" value="${escapeHtml(title)}" />
                    <textarea class="input" id="edit-content" rows="6">${escapeHtml(content)}</textarea>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Image baru (opsional)</div>
                        <input class="input" id="edit-image" type="file" accept="image/*" />
                    </div>
                    <label class="text-sm text-gray-600 flex items-center gap-2">
                        <input type="checkbox" id="edit-remove-image" /> Hapus image lama
                    </label>
                    <label class="text-sm text-gray-600 flex items-center gap-2">
                        <input type="checkbox" id="edit-pinned" ${pinned ? 'checked' : ''} /> Pin note
                    </label>
                    <div class="flex justify-end gap-2">
                        <button class="btn" onclick="closeModal()">Batal</button>
                        <button class="btn btn-primary" onclick="saveNote(${id})">Update</button>
                    </div>
                </div>
            `);
        }

        async function saveNote(id) {
            const title = document.getElementById('edit-title').value;
            const content = document.getElementById('edit-content').value;
            const pinned = document.getElementById('edit-pinned').checked;
            const removeImage = document.getElementById('edit-remove-image').checked;
            const file = document.getElementById('edit-image')?.files?.[0];

            if (file || removeImage) {
                const fd = new FormData();
                fd.append('title', title);
                fd.append('content', content);
                fd.append('is_pinned', pinned ? '1' : '0');
                if (removeImage) fd.append('remove_image', '1');
                if (file) fd.append('image', file);
                await api(`/api/notes/${id}`, { method: 'PUT', body: fd, headers: {} });
            } else {
                await api(`/api/notes/${id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ title, content, is_pinned: pinned })
                });
            }

            closeModal();
            await loadNotes();
        }

        async function removeNote(id) {
            if (!confirm(`Hapus note #${id}?`)) return;
            await api(`/api/notes/${id}`, { method: 'DELETE' });
            await loadNotes();
        }

        (async function init() {
            await guard();
            await loadNotes();
        })();
    </script>
</body>
</html>
