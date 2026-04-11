<!DOCTYPE html>
<html lang="id" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Admin Dashboard</title>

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
        <div class="max-w-[1400px] mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-9 w-auto" />
                <div class="leading-tight">
                    <div class="font-extrabold tracking-wide">Kurolabs</div>
                    <div class="text-[11px] text-gray-500 -mt-1">Admin Dashboard</div>
                </div>
            </a>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full acrylic text-xs text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-sm"></span>
                    <span id="me-label">Checking session…</span>
                </div>
                <button class="btn" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <main class="pt-20 pb-10">
        <div class="max-w-[1400px] mx-auto px-6 grid grid-cols-12 gap-6">
            <!-- Sidebar -->
            <aside class="col-span-12 lg:col-span-3">
                <div class="acrylic rounded-2xl p-4">
                    <div class="text-xs text-gray-500 font-semibold mb-3">Modules</div>
                    <nav class="space-y-1">
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="overview" onclick="setView('overview')">Overview</button>
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="users" onclick="setView('users')">Users</button>
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="mading" onclick="setView('mading')">Mading</button>
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="galeri" onclick="setView('galeri')">Galeri</button>
                        <a href="/notes" class="block w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm">Notes</a>
                        <a href="/planners" class="block w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm">Planners</a>
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="logs" onclick="setView('logs')">Activity Logs</button>
                    </nav>
                </div>

                <div class="acrylic rounded-2xl p-4 mt-6 grid-bg">
                    <div class="text-xs text-gray-500 font-semibold mb-2">Quick tips</div>
                    <ul class="text-xs text-gray-600 space-y-2">
                        <li>- Semua action memakai JWT dari <span class="text-gray-700">localStorage</span> (`kurolabs_token`).</li>
                        <li>- Jika token kadaluarsa, login ulang di <a class="underline" href="/login">/login</a>.</li>
                        <li>- Moderasi status tersedia di modul Mading & Galeri.</li>
                    </ul>
                </div>
            </aside>

            <!-- Content -->
            <section class="col-span-12 lg:col-span-9">
                <div class="acrylic rounded-2xl p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Admin</div>
                            <h1 class="text-2xl md:text-3xl font-extrabold" id="view-title">Overview</h1>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="btn" onclick="refresh()">Refresh</button>
                            <button class="btn btn-primary hidden" id="btn-create" onclick="openCreate()">Create</button>
                        </div>
                    </div>

                    <div id="view-overview" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="acrylic rounded-2xl p-5 border border-black/10">
                                <div class="text-xs text-gray-500">Users</div>
                                <div class="text-3xl font-extrabold mt-2" id="kpi-users">—</div>
                            </div>
                            <div class="acrylic rounded-2xl p-5 border border-black/10">
                                <div class="text-xs text-gray-500">Mading items</div>
                                <div class="text-3xl font-extrabold mt-2" id="kpi-mading">—</div>
                            </div>
                            <div class="acrylic rounded-2xl p-5 border border-black/10">
                                <div class="text-xs text-gray-500">Galeri items</div>
                                <div class="text-3xl font-extrabold mt-2" id="kpi-galeri">—</div>
                            </div>
                            <div class="acrylic rounded-2xl p-5 border border-black/10">
                                <div class="text-xs text-gray-500">Flagged content</div>
                                <div class="text-3xl font-extrabold mt-2" id="kpi-flagged">—</div>
                            </div>
                        </div>

                        <div class="acrylic rounded-2xl p-6 border border-black/10">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <div class="font-bold">Admin actions</div>
                                    <div class="text-sm text-gray-500 mt-1">Kelola users, moderasi konten, dan CRUD data inti lewat modul di sidebar.</div>
                                </div>
                                <a href="/mading-viewer" class="btn">Open Mading Viewer</a>
                            </div>
                        </div>
                    </div>


                    <div id="view-users" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <input class="input md:max-w-sm" id="users-search" placeholder="Search name/email…" />
                            <select class="input md:max-w-[220px]" id="users-role">
                                <option value="">All roles</option>
                            </select>
                            <select class="input md:max-w-[220px]" id="users-status">
                                <option value="">All status</option>
                                <option value="active">active</option>
                                <option value="pending">pending</option>
                                <option value="suspended">suspended</option>
                            </select>
                            <button class="btn" onclick="loadUsers()">Apply</button>
                        </div>

                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="users-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="view-mading" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <select class="input md:max-w-[220px]" id="mading-status">
                                <option value="">All status</option>
                                <option value="published">published</option>
                                <option value="draft">draft</option>
                                <option value="flagged">flagged</option>
                                <option value="removed">removed</option>
                            </select>
                            <select class="input md:max-w-[220px]" id="mading-type">
                                <option value="">All type</option>
                                <option value="sticky_note">sticky_note</option>
                                <option value="story">story</option>
                                <option value="image">image</option>
                                <option value="text">text</option>
                                <option value="drawing">drawing</option>
                            </select>
                            <button class="btn" onclick="loadMading()">Apply</button>
                            <a class="btn inline-flex items-center justify-center" href="/admin/mading-canvas">Open Canvas Editor</a>
                        </div>

                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Owner</th>
                                        <th>Updated</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="mading-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="view-galeri" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <select class="input md:max-w-[220px]" id="galeri-status">
                                <option value="">All status</option>
                                <option value="published">published</option>
                                <option value="draft">draft</option>
                                <option value="flagged">flagged</option>
                                <option value="removed">removed</option>
                            </select>
                            <input class="input md:max-w-sm" id="galeri-type" placeholder="file_type prefix (image/video/…)" />
                            <button class="btn" onclick="loadGaleri()">Apply</button>
                        </div>

                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Owner</th>
                                        <th>Created</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="galeri-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="view-notes" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <input class="input md:max-w-sm" id="notes-search" placeholder="Search title…" />
                            <input class="input md:max-w-[220px]" id="notes-user" placeholder="Filter user_id (optional)" />
                            <button class="btn" onclick="loadNotes()">Apply</button>
                        </div>
                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>User</th>
                                        <th>Pinned</th>
                                        <th>Image</th>
                                        <th>Updated</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="notes-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="view-planners" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <select class="input md:max-w-[220px]" id="planners-status">
                                <option value="">All status</option>
                                <option value="pending">pending</option>
                                <option value="in_progress">in_progress</option>
                                <option value="completed">completed</option>
                                <option value="cancelled">cancelled</option>
                            </select>
                            <select class="input md:max-w-[220px]" id="planners-priority">
                                <option value="">All priority</option>
                                <option value="low">low</option>
                                <option value="medium">medium</option>
                                <option value="high">high</option>
                                <option value="urgent">urgent</option>
                            </select>
                            <input class="input md:max-w-[220px]" id="planners-user" placeholder="Filter user_id (optional)" />
                            <button class="btn" onclick="loadPlanners()">Apply</button>
                        </div>
                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>User</th>
                                        <th>Start</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="planners-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="view-logs" class="hidden">
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <input class="input md:max-w-[220px]" id="logs-action" placeholder="Filter action (optional)" />
                            <input class="input md:max-w-[220px]" id="logs-user" placeholder="Filter user_id (optional)" />
                            <input class="input md:max-w-[220px]" id="logs-model" placeholder="Filter model_type (optional)" />
                            <button class="btn" onclick="loadLogs()">Apply</button>
                        </div>
                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                    <tr>
                                        <th>When</th>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>Model</th>
                                    </tr>
                                </thead>
                                <tbody id="logs-tbody"></tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </section>
        </div>
    </main>

    <!-- Modal -->
    <div id="modal" class="hidden fixed inset-0 z-[100] modal-backdrop">
        <div class="min-h-screen flex items-center justify-center px-6 py-10">
            <div class="acrylic rounded-2xl w-full max-w-2xl border border-black/10 overflow-hidden">
                <div class="px-6 py-4 border-b border-black/10 flex items-center justify-between">
                    <div class="font-extrabold" id="modal-title">Modal</div>
                    <button class="btn" onclick="closeModal()">Close</button>
                </div>
                <div class="p-6" id="modal-body"></div>
            </div>
        </div>
    </div>

    <script>
        const state = {
            view: 'overview',
            me: null,
            roles: [],
        };

        function token() {
            return localStorage.getItem('kurolabs_token');
        }

        async function api(path, options = {}) {
            const t = token();
            const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
            if (t) headers['Authorization'] = `Bearer ${t}`;
            const res = await fetch(path, Object.assign({}, options, { headers }));
            const json = await res.json().catch(() => ({}));
            if (!res.ok || json?.success === false) {
                const msg = json?.message || 'Request failed';
                const err = new Error(msg);
                err.status = res.status;
                err.payload = json;
                throw err;
            }
            return json;
        }

        function setActiveNav() {
            document.querySelectorAll('[data-view]').forEach(btn => {
                btn.classList.toggle('bg-black/10', btn.getAttribute('data-view') === state.view);
            });
        }

        function setView(view) {
            state.view = view;
            document.getElementById('view-title').textContent = ({
                overview: 'Overview',
                users: 'Users',
                mading: 'Mading',
                galeri: 'Galeri',
                notes: 'Notes',
                planners: 'Planners',
                logs: 'Activity Logs',
            })[view] || view;

            const createBtn = document.getElementById('btn-create');
            createBtn.classList.add('hidden');
            if (['mading','galeri','notes','planners'].includes(view)) createBtn.classList.remove('hidden');

            ['overview','users','mading','galeri','notes','planners','logs'].forEach(v => {
                document.getElementById(`view-${v}`).classList.toggle('hidden', v !== view);
            });
            setActiveNav();
            refresh();
        }

        async function guardAdmin() {
            const t = token();
            if (!t) {
                window.location.href = '/login';
                return;
            }
            try {
                const me = await api('/api/auth/me');
                state.me = me.data;
                const role = me.data?.role?.slug;
                document.getElementById('me-label').textContent = `${me.data?.name || 'Admin'} • ${role || '—'}`;
                if (role !== 'admin') {
                    window.location.href = '/dashboard';
                }
            } catch (e) {
                localStorage.removeItem('kurolabs_token');
                window.location.href = '/login';
            }
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function fmtDate(s) {
            if (!s) return '—';
            return new Date(s.replace(' ', 'T')).toLocaleString();
        }

        function openModal(title, bodyHtml) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = bodyHtml;
            document.getElementById('modal').classList.remove('hidden');
        }
        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        async function logout() {
            try { await api('/api/auth/logout', { method: 'POST' }); } catch (e) {}
            localStorage.removeItem('kurolabs_token');
            window.location.href = '/login';
        }

        async function loadRoles() {
            const r = await api('/api/admin/roles');
            state.roles = Array.isArray(r.data) ? r.data : [];
            const select = document.getElementById('users-role');
            select.innerHTML = '<option value="">All roles</option>' + state.roles.map(x => `<option value="${escapeHtml(x.slug)}">${escapeHtml(x.slug)} (${x.users_count})</option>`).join('');
        }

        async function loadKpis() {
            const [users, mading, galeri] = await Promise.all([
                api('/api/admin/users?per_page=1'),
                api('/api/admin/mading?limit=1'),
                api('/api/admin/galeri?limit=1'),
            ]);
            document.getElementById('kpi-users').textContent = users?.data?.total ?? '—';
            document.getElementById('kpi-mading').textContent = Array.isArray(mading?.data) ? mading.data.length : '—';
            document.getElementById('kpi-galeri').textContent = Array.isArray(galeri?.data) ? galeri.data.length : '—';

            const flaggedM = api('/api/admin/mading?status=flagged&limit=200').catch(() => ({data:[]}));
            const flaggedG = api('/api/admin/galeri?status=flagged&limit=200').catch(() => ({data:[]}));
            const [fm, fg] = await Promise.all([flaggedM, flaggedG]);
            document.getElementById('kpi-flagged').textContent = (fm.data?.length || 0) + (fg.data?.length || 0);
        }

        async function loadUsers() {
            const search = document.getElementById('users-search').value.trim();
            const role = document.getElementById('users-role').value;
            const status = document.getElementById('users-status').value;
            const qs = new URLSearchParams({ per_page: '50' });
            if (search) qs.set('search', search);
            if (role) qs.set('role', role);
            if (status) qs.set('status', status);
            const res = await api(`/api/admin/users?${qs.toString()}`);
            const rows = (res?.data?.data || []).map(u => {
                const roleSlug = u.role?.slug || '—';
                return `
                <tr>
                    <td class="text-gray-600">${u.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(u.name)}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(u.email)}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(roleSlug)}</span></td>
                    <td><span class="chip">${escapeHtml(u.status)}</span></td>
                    <td class="text-gray-500 text-xs">${fmtDate(u.created_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openUserEdit(${u.id}, '${escapeHtml(roleSlug)}', '${escapeHtml(u.status)}')">Edit</button>
                        <button class="btn" onclick="deleteUser(${u.id})">Delete</button>
                    </td>
                </tr>`;
            }).join('');
            document.getElementById('users-tbody').innerHTML = rows || `<tr><td colspan="6" class="text-gray-500">No users.</td></tr>`;
        }

        function openUserEdit(id, currentRoleSlug, currentStatus) {
            const roleOptions = state.roles.map(r => `<option value="${r.id}" ${r.slug === currentRoleSlug ? 'selected' : ''}>${escapeHtml(r.slug)}</option>`).join('');
            openModal('Edit User', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">User ID: <span class="font-bold">${id}</span></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Role</div>
                        <select class="input" id="edit-user-role">${roleOptions}</select>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Status</div>
                        <select class="input" id="edit-user-status">
                            ${['active','pending','suspended'].map(s => `<option value="${s}" ${s === currentStatus ? 'selected' : ''}>${s}</option>`).join('')}
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveUser(${id})">Save</button>
                    </div>
                </div>
            `);
        }

        async function saveUser(id) {
            const roleId = document.getElementById('edit-user-role').value;
            const status = document.getElementById('edit-user-status').value;
            await api(`/api/admin/users/${id}/role`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ role_id: Number(roleId) }) });
            await api(`/api/admin/users/${id}/status`, { method: 'PATCH', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ status }) });
            closeModal();
            await loadUsers();
        }

        async function deleteUser(id) {
            openModal('Delete User', `
                <div class="text-sm text-gray-600">Hapus user ID <b>${id}</b>? (soft delete)</div>
                <div class="flex justify-end gap-2 pt-6">
                    <button class="btn" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDeleteUser(${id})">Delete</button>
                </div>
            `);
        }
        async function confirmDeleteUser(id) {
            await api(`/api/admin/users/${id}`, { method: 'DELETE' });
            closeModal();
            await loadUsers();
        }

        async function loadMading() {
            const status = document.getElementById('mading-status').value;
            const type = document.getElementById('mading-type').value;
            const qs = new URLSearchParams({ limit: '200' });
            if (status) qs.set('status', status);
            if (type) qs.set('type', type);
            const res = await api(`/api/admin/mading?${qs.toString()}`);
            const rows = (res.data || []).map(it => `
                <tr>
                    <td class="text-gray-600">${it.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(it.title || '(untitled)')}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(it.content || '')}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(it.type)}</span></td>
                    <td><span class="chip">${escapeHtml(it.status)}</span></td>
                    <td class="text-xs text-gray-500">${escapeHtml(it.user?.name || '—')}</td>
                    <td class="text-xs text-gray-500">${fmtDate(it.updated_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openModerateMading(${it.id}, '${escapeHtml(it.status)}')">Moderate</button>
                        <button class="btn" onclick="openEditMading(${it.id}, '${escapeHtml(it.title||'')}', '${escapeHtml(it.content||'')}')">Edit</button>
                        <button class="btn" onclick="deleteMading(${it.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
            document.getElementById('mading-tbody').innerHTML = rows || `<tr><td colspan="7" class="text-gray-500">No items.</td></tr>`;
        }

        function openModerateMading(id, currentStatus) {
            openModal('Moderate Mading', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Item ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Status</div>
                        <select class="input" id="moderate-mading-status">
                            ${['published','flagged','removed'].map(s => `<option value="${s}" ${s===currentStatus?'selected':''}>${s}</option>`).join('')}
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveModerateMading(${id})">Save</button>
                    </div>
                </div>
            `);
        }
        async function saveModerateMading(id) {
            const status = document.getElementById('moderate-mading-status').value;
            await api(`/api/admin/mading/${id}/status`, { method: 'PATCH', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ status }) });
            closeModal();
            await loadMading();
        }

        function openEditMading(id, title, content) {
            openModal('Edit Mading', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Item ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="edit-mading-title" value="${escapeHtml(title)}" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Content</div>
                        <textarea class="input" id="edit-mading-content" rows="6">${escapeHtml(content)}</textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveMading(${id})">Save</button>
                    </div>
                </div>
            `);
        }
        async function saveMading(id) {
            const title = document.getElementById('edit-mading-title').value;
            const content = document.getElementById('edit-mading-content').value;
            await api(`/api/mading/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title, content }) });
            closeModal();
            await loadMading();
        }
        function deleteMading(id) {
            openModal('Delete Mading', `
                <div class="text-sm text-gray-600">Hapus item mading ID <b>${id}</b>? (soft delete)</div>
                <div class="flex justify-end gap-2 pt-6">
                    <button class="btn" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDeleteMading(${id})">Delete</button>
                </div>
            `);
        }
        async function confirmDeleteMading(id) {
            await api(`/api/mading/${id}`, { method: 'DELETE' });
            closeModal();
            await loadMading();
        }

        async function loadGaleri() {
            const status = document.getElementById('galeri-status').value;
            const fileType = document.getElementById('galeri-type').value.trim();
            const qs = new URLSearchParams({ limit: '200' });
            if (status) qs.set('status', status);
            if (fileType) qs.set('file_type', fileType);
            const res = await api(`/api/admin/galeri?${qs.toString()}`);
            const rows = (res.data || []).map(it => `
                <tr>
                    <td class="text-gray-600">${it.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(it.title || '(untitled)')}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(it.description || '')}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(it.file_type || '—')}</span></td>
                    <td><span class="chip">${escapeHtml(it.status)}</span></td>
                    <td class="text-xs text-gray-500">${escapeHtml(it.user?.name || '—')}</td>
                    <td class="text-xs text-gray-500">${fmtDate(it.created_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openModerateGaleri(${it.id}, '${escapeHtml(it.status)}')">Moderate</button>
                        <button class="btn" onclick="openEditGaleri(${it.id}, '${escapeHtml(it.title||'')}', '${escapeHtml(it.description||'')}')">Edit</button>
                        <button class="btn" onclick="deleteGaleri(${it.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
            document.getElementById('galeri-tbody').innerHTML = rows || `<tr><td colspan="7" class="text-gray-500">No items.</td></tr>`;
        }

        function openModerateGaleri(id, currentStatus) {
            openModal('Moderate Galeri', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Item ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Status</div>
                        <select class="input" id="moderate-galeri-status">
                            ${['published','flagged','removed'].map(s => `<option value="${s}" ${s===currentStatus?'selected':''}>${s}</option>`).join('')}
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveModerateGaleri(${id})">Save</button>
                    </div>
                </div>
            `);
        }
        async function saveModerateGaleri(id) {
            const status = document.getElementById('moderate-galeri-status').value;
            await api(`/api/admin/galeri/${id}/status`, { method: 'PATCH', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ status }) });
            closeModal();
            await loadGaleri();
        }

        function openEditGaleri(id, title, description) {
            openModal('Edit Galeri', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Item ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="edit-galeri-title" value="${escapeHtml(title)}" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Description</div>
                        <textarea class="input" id="edit-galeri-description" rows="6">${escapeHtml(description)}</textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveGaleri(${id})">Save</button>
                    </div>
                </div>
            `);
        }
        async function saveGaleri(id) {
            const title = document.getElementById('edit-galeri-title').value;
            const description = document.getElementById('edit-galeri-description').value;
            await api(`/api/galeri/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title, description }) });
            closeModal();
            await loadGaleri();
        }
        function deleteGaleri(id) {
            openModal('Delete Galeri', `
                <div class="text-sm text-gray-600">Hapus item galeri ID <b>${id}</b>? (soft delete)</div>
                <div class="flex justify-end gap-2 pt-6">
                    <button class="btn" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDeleteGaleri(${id})">Delete</button>
                </div>
            `);
        }
        async function confirmDeleteGaleri(id) {
            await api(`/api/galeri/${id}`, { method: 'DELETE' });
            closeModal();
            await loadGaleri();
        }

        async function loadNotes() {
            const search = document.getElementById('notes-search').value.trim();
            const userId = document.getElementById('notes-user').value.trim();
            const qs = new URLSearchParams({ limit: '200' });
            if (search) qs.set('search', search);
            if (userId) qs.set('user_id', userId);
            const res = await api(`/api/admin/notes?${qs.toString()}`);
            const rows = (res.data || []).map(n => `
                <tr>
                    <td class="text-gray-600">${n.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(n.title)}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(n.content || '')}</div>
                    </td>
                    <td class="text-xs text-gray-500">${escapeHtml(n.user?.name || '—')}</td>
                    <td><span class="chip">${n.is_pinned ? 'yes' : 'no'}</span></td>
                    <td>
                        ${n.image_path ? `<a class="text-xs underline text-indigo-300 hover:text-indigo-200" target="_blank" href="/storage/${escapeHtml(n.image_path)}">image</a>` : `<span class="text-xs text-gray-500">—</span>`}
                    </td>
                    <td class="text-xs text-gray-500">${fmtDate(n.updated_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openEditNote(${n.id}, '${escapeHtml(n.title)}', '${escapeHtml(n.content||'')}', ${n.is_pinned ? 'true':'false'}, '${escapeHtml(n.image_path||'')}')">Edit</button>
                        <button class="btn" onclick="deleteNote(${n.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
            document.getElementById('notes-tbody').innerHTML = rows || `<tr><td colspan="6" class="text-gray-500">No notes.</td></tr>`;
        }

        function openEditNote(id, title, content, pinned, imagePath) {
            const existing = imagePath ? `/storage/${imagePath}` : '';
            openModal('Edit Note', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Note ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="edit-note-title" value="${escapeHtml(title)}" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Content</div>
                        <textarea class="input" id="edit-note-content" rows="6">${escapeHtml(content)}</textarea>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Image</div>
                        ${existing ? `<a class="text-xs underline text-indigo-300 hover:text-indigo-200" target="_blank" href="${existing}">View current image</a>` : `<div class="text-xs text-gray-500">No image</div>`}
                        <div class="mt-2">
                            <input class="input" id="edit-note-image" type="file" accept="image/*" />
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            <input type="checkbox" id="edit-note-remove-image" />
                            <label for="edit-note-remove-image" class="text-sm text-gray-600">Remove current image</label>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="edit-note-pinned" ${pinned ? 'checked' : ''} />
                        <label for="edit-note-pinned" class="text-sm text-gray-600">Pinned</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="saveNote(${id})">Save</button>
                    </div>
                </div>
            `);
        }
        async function saveNote(id) {
            const title = document.getElementById('edit-note-title').value;
            const content = document.getElementById('edit-note-content').value;
            const is_pinned = document.getElementById('edit-note-pinned').checked;
            const file = document.getElementById('edit-note-image')?.files?.[0];
            const remove_image = document.getElementById('edit-note-remove-image')?.checked;

            if (file || remove_image) {
                const fd = new FormData();
                fd.append('title', title);
                fd.append('content', content);
                fd.append('is_pinned', is_pinned ? '1' : '0');
                if (remove_image) fd.append('remove_image', '1');
                if (file) fd.append('image', file);
                await api(`/api/notes/${id}`, { method: 'PUT', body: fd, headers: {} });
            } else {
                await api(`/api/notes/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title, content, is_pinned }) });
            }
            closeModal();
            await loadNotes();
        }
        function deleteNote(id) {
            openModal('Delete Note', `
                <div class="text-sm text-gray-600">Hapus note ID <b>${id}</b>?</div>
                <div class="flex justify-end gap-2 pt-6">
                    <button class="btn" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDeleteNote(${id})">Delete</button>
                </div>
            `);
        }
        async function confirmDeleteNote(id) {
            await api(`/api/notes/${id}`, { method: 'DELETE' });
            closeModal();
            await loadNotes();
        }

        async function loadPlanners() {
            const status = document.getElementById('planners-status').value;
            const priority = document.getElementById('planners-priority').value;
            const userId = document.getElementById('planners-user').value.trim();
            const qs = new URLSearchParams({ limit: '200' });
            if (status) qs.set('status', status);
            if (priority) qs.set('priority', priority);
            if (userId) qs.set('user_id', userId);
            const res = await api(`/api/admin/planners?${qs.toString()}`);
            const rows = (res.data || []).map(p => `
                <tr>
                    <td class="text-gray-600">${p.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(p.title)}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(p.description || '')}</div>
                    </td>
                    <td class="text-xs text-gray-500">${escapeHtml(p.user?.name || '—')}</td>
                    <td class="text-xs text-gray-500">${escapeHtml(p.start_date || '—')} ${escapeHtml(p.start_time || '')}</td>
                    <td><span class="chip">${escapeHtml(p.status || '—')}</span></td>
                    <td><span class="chip">${escapeHtml(p.priority || '—')}</span></td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openEditPlanner(${p.id}, '${escapeHtml(p.title)}', '${escapeHtml(p.description||'')}', '${escapeHtml(p.start_date||'')}', '${escapeHtml(p.end_date||'')}', '${escapeHtml(p.start_time||'')}', '${escapeHtml(p.end_time||'')}', '${escapeHtml(p.status||'')}', '${escapeHtml(p.priority||'')}')">Edit</button>
                        <button class="btn" onclick="deletePlanner(${p.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
            document.getElementById('planners-tbody').innerHTML = rows || `<tr><td colspan="7" class="text-gray-500">No planners.</td></tr>`;
        }

        function openEditPlanner(id, title, description, start_date, end_date, start_time, end_time, status, priority) {
            const statuses = ['pending','in_progress','completed','cancelled'];
            const priorities = ['low','medium','high','urgent'];
            openModal('Edit Planner', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Planner ID: <b>${id}</b></div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Title</div>
                            <input class="input" id="edit-planner-title" value="${escapeHtml(title)}" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Status</div>
                            <select class="input" id="edit-planner-status">
                                ${statuses.map(s => `<option value="${s}" ${s===status?'selected':''}>${s}</option>`).join('')}
                            </select>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Start date</div>
                            <input class="input" id="edit-planner-start-date" value="${escapeHtml(start_date)}" placeholder="YYYY-MM-DD" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Start time</div>
                            <input class="input" id="edit-planner-start-time" value="${escapeHtml(start_time)}" placeholder="HH:mm" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">End date</div>
                            <input class="input" id="edit-planner-end-date" value="${escapeHtml(end_date)}" placeholder="YYYY-MM-DD" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">End time</div>
                            <input class="input" id="edit-planner-end-time" value="${escapeHtml(end_time)}" placeholder="HH:mm" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Priority</div>
                            <select class="input" id="edit-planner-priority">
                                <option value="">(none)</option>
                                ${priorities.map(s => `<option value="${s}" ${s===priority?'selected':''}>${s}</option>`).join('')}
                            </select>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Description</div>
                            <textarea class="input" id="edit-planner-description" rows="3">${escapeHtml(description)}</textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="savePlanner(${id})">Save</button>
                    </div>
                </div>
            `);
        }

        async function savePlanner(id) {
            const payload = {
                title: document.getElementById('edit-planner-title').value,
                description: document.getElementById('edit-planner-description').value,
                start_date: document.getElementById('edit-planner-start-date').value,
                end_date: document.getElementById('edit-planner-end-date').value || null,
                start_time: document.getElementById('edit-planner-start-time').value || null,
                end_time: document.getElementById('edit-planner-end-time').value || null,
                status: document.getElementById('edit-planner-status').value || null,
                priority: document.getElementById('edit-planner-priority').value || null,
            };
            await api(`/api/planners/${id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
            closeModal();
            await loadPlanners();
        }
        function deletePlanner(id) {
            openModal('Delete Planner', `
                <div class="text-sm text-gray-600">Hapus planner ID <b>${id}</b>?</div>
                <div class="flex justify-end gap-2 pt-6">
                    <button class="btn" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="confirmDeletePlanner(${id})">Delete</button>
                </div>
            `);
        }
        async function confirmDeletePlanner(id) {
            await api(`/api/planners/${id}`, { method: 'DELETE' });
            closeModal();
            await loadPlanners();
        }

        async function loadLogs() {
            const action = document.getElementById('logs-action').value.trim();
            const userId = document.getElementById('logs-user').value.trim();
            const model = document.getElementById('logs-model').value.trim();
            const qs = new URLSearchParams({ per_page: '100' });
            if (action) qs.set('action', action);
            if (userId) qs.set('user_id', userId);
            if (model) qs.set('model_type', model);
            const res = await api(`/api/admin/activity-logs?${qs.toString()}`);
            const rows = (res?.data?.data || []).map(l => `
                <tr>
                    <td class="text-xs text-gray-500">${fmtDate(l.created_at)}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(l.user?.name || '—')}</div>
                        <div class="text-xs text-gray-500">${escapeHtml(l.user?.email || '')}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(l.action)}</span></td>
                    <td class="text-xs text-gray-600">${escapeHtml(l.model_type || '—')}</td>
                </tr>
            `).join('');
            document.getElementById('logs-tbody').innerHTML = rows || `<tr><td colspan="4" class="text-gray-500">No logs.</td></tr>`;
        }

        function openCreate() {
            if (state.view === 'mading') return openCreateMading();
            if (state.view === 'galeri') return openCreateGaleri();
            if (state.view === 'notes') return openCreateNote();
            if (state.view === 'planners') return openCreatePlanner();
        }

        function openCreateMading() {
            openModal('Create Mading', `
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Type</div>
                            <select class="input" id="create-mading-type">
                                ${['sticky_note','story','text','image'].map(t => `<option value="${t}">${t}</option>`).join('')}
                            </select>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Status (default published)</div>
                            <div class="text-sm text-gray-600">Status bisa diubah via Moderate setelah dibuat.</div>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="create-mading-title" placeholder="Judul…" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Content</div>
                        <textarea class="input" id="create-mading-content" rows="6" placeholder="Isi…"></textarea>
                    </div>
                    <div id="create-mading-image-wrap" class="hidden">
                        <div class="text-xs text-gray-500 mb-2">Image</div>
                        <input class="input" id="create-mading-image" type="file" accept="image/*" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="createMading()">Create</button>
                    </div>
                </div>
            `);
            const typeEl = document.getElementById('create-mading-type');
            const imgWrap = document.getElementById('create-mading-image-wrap');
            const sync = () => imgWrap.classList.toggle('hidden', typeEl.value !== 'image');
            typeEl.addEventListener('change', sync);
            sync();
        }

        async function createMading() {
            const type = document.getElementById('create-mading-type').value;
            const title = document.getElementById('create-mading-title').value;
            const content = document.getElementById('create-mading-content').value;

            if (type === 'image') {
                const file = document.getElementById('create-mading-image').files[0];
                const fd = new FormData();
                fd.append('type', type);
                if (title) fd.append('title', title);
                if (content) fd.append('content', content);
                if (file) fd.append('image', file);
                await api('/api/mading', { method: 'POST', body: fd, headers: {} });
            } else {
                await api('/api/mading', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ type, title, content }) });
            }

            closeModal();
            await loadMading();
        }

        function openCreateGaleri() {
            openModal('Create Galeri', `
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="create-galeri-title" placeholder="Judul…" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Description</div>
                        <textarea class="input" id="create-galeri-description" rows="4" placeholder="Deskripsi…"></textarea>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">File</div>
                        <input class="input" id="create-galeri-file" type="file" />
                        <div class="text-xs text-gray-500 mt-2">Mimes: jpg/jpeg/png/gif/webp/mp4/mov/pdf (max 20MB)</div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="createGaleri()">Create</button>
                    </div>
                </div>
            `);
        }

        async function createGaleri() {
            const title = document.getElementById('create-galeri-title').value;
            const description = document.getElementById('create-galeri-description').value;
            const file = document.getElementById('create-galeri-file').files[0];
            if (!title) throw new Error('Title required');
            if (!file) throw new Error('File required');

            const fd = new FormData();
            fd.append('title', title);
            if (description) fd.append('description', description);
            fd.append('file', file);
            await api('/api/galeri', { method: 'POST', body: fd, headers: {} });
            closeModal();
            await loadGaleri();
        }

        function openCreateNote() {
            openModal('Create Note', `
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="create-note-title" placeholder="Judul…" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Content</div>
                        <textarea class="input" id="create-note-content" rows="6" placeholder="Isi…"></textarea>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Image (optional)</div>
                        <input class="input" id="create-note-image" type="file" accept="image/*" />
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="create-note-pinned" />
                        <label for="create-note-pinned" class="text-sm text-gray-600">Pinned</label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="createNote()">Create</button>
                    </div>
                </div>
            `);
        }
        async function createNote() {
            const title = document.getElementById('create-note-title').value;
            const content = document.getElementById('create-note-content').value;
            const is_pinned = document.getElementById('create-note-pinned').checked;
            const file = document.getElementById('create-note-image')?.files?.[0];
            if (file) {
                const fd = new FormData();
                fd.append('title', title);
                fd.append('content', content);
                fd.append('is_pinned', is_pinned ? '1' : '0');
                fd.append('image', file);
                await api('/api/notes', { method: 'POST', body: fd, headers: {} });
            } else {
                await api('/api/notes', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title, content, is_pinned }) });
            }
            closeModal();
            await loadNotes();
        }

        function openCreatePlanner() {
            openModal('Create Planner', `
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Title</div>
                            <input class="input" id="create-planner-title" placeholder="Judul…" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Start date</div>
                            <input class="input" id="create-planner-start-date" placeholder="YYYY-MM-DD" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Start time</div>
                            <input class="input" id="create-planner-start-time" placeholder="HH:mm (optional)" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Priority</div>
                            <select class="input" id="create-planner-priority">
                                <option value="">(none)</option>
                                ${['low','medium','high','urgent'].map(p => `<option value="${p}">${p}</option>`).join('')}
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Description</div>
                        <textarea class="input" id="create-planner-description" rows="4" placeholder="Deskripsi…"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" onclick="createPlanner()">Create</button>
                    </div>
                </div>
            `);
        }
        async function createPlanner() {
            const title = document.getElementById('create-planner-title').value;
            const start_date = document.getElementById('create-planner-start-date').value;
            const start_time = document.getElementById('create-planner-start-time').value || null;
            const priority = document.getElementById('create-planner-priority').value || null;
            const description = document.getElementById('create-planner-description').value || null;
            await api('/api/planners', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ title, start_date, start_time, priority, description }) });
            closeModal();
            await loadPlanners();
        }

        async function refresh() {
            try {
                if (state.view === 'overview') return loadKpis();
                if (state.view === 'users') return loadUsers();
                if (state.view === 'mading') return loadMading();
                if (state.view === 'galeri') return loadGaleri();
                if (state.view === 'notes') return loadNotes();
                if (state.view === 'planners') return loadPlanners();
                if (state.view === 'logs') return loadLogs();
            } catch (e) {
                console.error(e);
                openModal('Error', `<div class="text-sm text-red-200">${escapeHtml(e.message || 'Error')}</div>`);
            }
        }



        (async function init() {
            await guardAdmin();
            await loadRoles();
            setView('overview');
        })();
    </script>
</body>
</html>

