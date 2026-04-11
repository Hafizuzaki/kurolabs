<!DOCTYPE html>
<html lang="id" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — User Dashboard</title>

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
            <div class="flex items-center gap-2">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-9 w-auto" />
                <div class="leading-tight">
                    <div class="font-extrabold tracking-wide">Kurolabs</div>
                    <div class="text-[11px] text-gray-500 -mt-1">User CRUD</div>
                </div>
            </div>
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
            <aside class="col-span-12 lg:col-span-3">
                <div class="acrylic rounded-2xl p-4">
                    <div class="text-xs text-gray-500 font-semibold mb-3">Modules</div>
                    <nav class="space-y-1">
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="mading" onclick="setView('mading')">Mading</button>
                        <button class="w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm" data-view="galeri" onclick="setView('galeri')">Galeri</button>
                        <a href="/notes" class="block w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm">Notes</a>
                        <a href="/planners" class="block w-full text-left px-3 py-2 rounded-2xl hover:bg-black/5 transition text-sm">Planners</a>
                    </nav>
                </div>
                <div class="acrylic rounded-2xl p-4 mt-6 grid-bg">
                    <div class="text-xs text-gray-500 font-semibold mb-2">Catatan</div>
                    <div class="text-xs text-gray-600 space-y-2">
                        <div>- Layout mading bisa diatur bebas di Canvas.</div>
                        <div>- Gunakan tombol “Edit Layout Mading”.</div>
                    </div>
                </div>
            </aside>

            <section class="col-span-12 lg:col-span-9">
                <div class="acrylic rounded-2xl p-6">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div>
                            <div class="text-xs text-gray-500 font-semibold uppercase tracking-wider" id="view-title">Mading</div>
                            <div class="text-sm text-gray-600 mt-1">CRUD untuk konten milik kamu</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button class="btn" onclick="refresh()">Refresh</button>
                            <button class="btn btn-primary" id="btn-create" onclick="openCreate()">Create</button>
                        </div>
                    </div>


                    <div id="view-mading">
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
                            <a class="btn inline-flex items-center justify-center" href="/user/mading-canvas">Edit Layout Mading</a>
                        </div>

                        <div class="overflow-auto glass-table-container">
                            <table class="w-full table text-sm">
                                <thead class="bg-black/5">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Status</th>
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
                                    <th>File Type</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="galeri-tbody"></tbody>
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
        const state = { view: 'mading' };

        function token() { return localStorage.getItem('kurolabs_token'); }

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

        function setView(v) {
            state.view = v;
            document.getElementById('view-mading').classList.toggle('hidden', v !== 'mading');
            document.getElementById('view-galeri').classList.toggle('hidden', v !== 'galeri');
            document.getElementById('view-title').textContent = {mading: 'Mading', galeri: 'Galeri'}[v] || v;
            
            refresh();
        }

        function openModal(title, bodyHtml) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = bodyHtml;
            document.getElementById('modal').classList.remove('hidden');
        }
        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        async function guardUser() {
            const t = token();
            if (!t) { window.location.href = '/login'; return; }

            const me = await api('/api/auth/me');
            const role = me?.data?.role?.slug;
            document.getElementById('me-label').textContent = `${me?.data?.name || 'User'} • ${role || '—'}`;

            if (role !== 'user' && role !== 'admin') {
                window.location.href = '/login';
                return;
            }
            if (role === 'admin') window.location.href = '/admin';
        }

        async function logout() {
            try { await api('/api/auth/logout', { method: 'POST' }); } catch (e) {}
            localStorage.removeItem('kurolabs_token');
            window.location.href = '/login';
        }

        function openCreate() {
            if (state.view === 'mading') {
                openModal('Create Mading', `
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-gray-500 mb-2">Type</div>
                                <select class="input" id="create-mading-type">
                                    ${['sticky_note','story','text','image','drawing'].map(t => `<option value="${t}">${t}</option>`).join('')}
                                </select>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 mb-2">Title</div>
                                <input class="input" id="create-mading-title" placeholder="Judul…" />
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Content</div>
                            <textarea class="input" id="create-mading-content" rows="6" placeholder="Isi…"></textarea>
                        </div>
                        <div id="mading-image-wrap" class="hidden">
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
                const imgWrap = document.getElementById('mading-image-wrap');
                typeEl.addEventListener('change', () => imgWrap.classList.toggle('hidden', typeEl.value !== 'image'));
                imgWrap.classList.toggle('hidden', typeEl.value !== 'image');
                return;
            }

            if (state.view === 'galeri') {
                openModal('Create Galeri', `
                    <div class="space-y-4">
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Title</div>
                            <input class="input" id="create-galeri-title" placeholder="Judul…" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">Description</div>
                            <textarea class="input" id="create-galeri-description" rows="3" placeholder="Deskripsi…"></textarea>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 mb-2">File</div>
                            <input class="input" id="create-galeri-file" type="file" />
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button class="btn" onclick="closeModal()">Cancel</button>
                            <button class="btn btn-primary" onclick="createGaleri()">Create</button>
                        </div>
                    </div>
                `);
            }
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

        async function createGaleri() {
            const title = document.getElementById('create-galeri-title').value;
            const description = document.getElementById('create-galeri-description').value;
            const file = document.getElementById('create-galeri-file').files[0];
            const fd = new FormData();
            fd.append('title', title);
            if (description) fd.append('description', description);
            fd.append('file', file);
            await api('/api/galeri', { method: 'POST', body: fd, headers: {} });
            closeModal();
            await loadGaleri();
        }

        async function loadMading() {
            const status = document.getElementById('mading-status').value;
            const type = document.getElementById('mading-type').value;
            const qs = new URLSearchParams({ limit: '200' });
            if (status) qs.set('status', status);
            if (type) qs.set('type', type);

            const res = await api(`/api/user/mading?${qs.toString()}`);
            const rows = (res.data || []).map(it => `
                <tr>
                    <td class="text-gray-600">${it.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(it.title || '(untitled)')}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(it.content || '')}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(it.type)}</span></td>
                    <td><span class="chip">${escapeHtml(it.status)}</span></td>
                    <td class="text-xs text-gray-500">${fmtDate(it.updated_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openEditMading(${it.id}, '${escapeHtml(it.title||'')}','${escapeHtml(it.content||'')}')">Edit</button>
                        <button class="btn" onclick="deleteMading(${it.id})">Delete</button>
                    </td>
                </tr>
            `).join('');

            document.getElementById('mading-tbody').innerHTML = rows || `<tr><td colspan="6" class="text-gray-500">No items.</td></tr>`;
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
                <div class="text-sm text-gray-600">Hapus mading ID <b>${id}</b>? (soft delete)</div>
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

            const res = await api(`/api/user/galeri?${qs.toString()}`);
            const rows = (res.data || []).map(it => `
                <tr>
                    <td class="text-gray-600">${it.id}</td>
                    <td>
                        <div class="font-semibold">${escapeHtml(it.title || '(untitled)')}</div>
                        <div class="text-xs text-gray-500 line-clamp-1">${escapeHtml(it.description || '')}</div>
                    </td>
                    <td><span class="chip">${escapeHtml(it.file_type || '—')}</span></td>
                    <td><span class="chip">${escapeHtml(it.status)}</span></td>
                    <td class="text-xs text-gray-500">${fmtDate(it.created_at)}</td>
                    <td class="text-right whitespace-nowrap">
                        <button class="btn" onclick="openEditGaleri(${it.id}, '${escapeHtml(it.title||'')}', '${escapeHtml(it.description||'')}')">Edit</button>
                        <button class="btn" onclick="deleteGaleri(${it.id})">Delete</button>
                    </td>
                </tr>
            `).join('');

            document.getElementById('galeri-tbody').innerHTML = rows || `<tr><td colspan="6" class="text-gray-500">No items.</td></tr>`;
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
                <div class="text-sm text-gray-600">Hapus galeri ID <b>${id}</b>? (soft delete)</div>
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

        async function refresh() {
            if (state.view === 'mading') return loadMading();
            if (state.view === 'galeri') return loadGaleri();
        }




        (async function init() {
            await guardUser();
            setView('mading');
            await loadMading();
        })();
    </script>
</body>
</html>

