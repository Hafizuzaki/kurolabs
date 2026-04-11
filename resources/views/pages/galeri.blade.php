<!DOCTYPE html>
<html lang="id"  class="scroll-smooth">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Galeri</title>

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
<body class="bg-[#FAFAFA] text-kuro selection:bg-kurogreen selection:text-black min-h-screen overflow-x-hidden antialiased">
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="ambient-orb bg-pink-600/35 w-[520px] h-[520px] top-[-140px] right-[-120px]"></div>
        <div class="ambient-orb bg-purple-600/35 w-[660px] h-[660px] top-[30%] left-[-220px]"></div>
        <div class="ambient-orb bg-indigo-600/25 w-[420px] h-[420px] bottom-[-80px] left-[35%]"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik01OS41IDAgdjYwaDFWMHoiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz4KPHBhdGggZD0iTTAgNTkuNWg2MHYxaC02MHoiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz4KPC9zdmc+')] opacity-50"></div>
    </div>

    <header class="fixed top-0 w-full z-50 acrylic-nav">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 group">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-10 w-auto hover:scale-105 transition-transform" />
                <span class="text-2xl font-bold tracking-wide">Kuro<span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-500 font-normal">labs</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-6 lg:gap-8 bg-black/5 px-5 lg:px-6 py-2 rounded-full border border-black/10 backdrop-blur-md flex-wrap justify-center">
                <a href="/mading" class="text-sm font-medium text-gray-600 hover:text-black transition-all">Mading</a>
                <a href="/galeri" class="text-sm font-medium text-black">Galeri</a>
                <a href="/jasa-website" class="text-sm font-medium text-gray-600 hover:text-black transition-all">Jasa Website</a>
                <a href="/about" class="text-sm font-medium text-gray-600 hover:text-black transition-all">About</a>
            </nav>

            <div class="flex items-center gap-4">
                <a id="nav-dashboard" href="/dashboard" class="hidden px-5 py-2 rounded-full bg-white text-black text-sm font-bold hover:bg-gray-200 transition-colors shadow-sm">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 pt-32 pb-16 lg:pt-44">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-8 mb-10">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-pink-500/10 border border-pink-500/20 text-pink-400 text-xs font-semibold uppercase tracking-wider">
                        Visual Showcase
                    </div>
                    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-[1.1]">
                        Art <span class="text-kurogreen">Galeri</span>
                    </h1>
                    <p class="text-gray-500 text-lg leading-relaxed max-w-2xl">
                        Kumpulan foto yang diunggah oleh admin dan user. Admin memiliki akses CRUD penuh untuk mengoperasikan galeri.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <div id="admin-toolbar" class="hidden flex flex-col sm:flex-row items-end gap-3">
                        <select id="admin-galeri-status" class="input md:max-w-[220px]">
                            <option value="">All status</option>
                            <option value="published">published</option>
                            <option value="draft">draft</option>
                            <option value="flagged">flagged</option>
                            <option value="removed">removed</option>
                        </select>
                        <input id="admin-galeri-filetype" class="input md:max-w-[260px]" placeholder="file_type prefix (image/...)" />
                        <button class="btn btn-primary" type="button" onclick="loadAdminGaleri()">Apply</button>
                        <button class="btn btn-primary" type="button" onclick="openCreateGaleri()">Upload</button>
                    </div>
                </div>
            </div>

            <!-- Flex/Grid Layout for Uniform Heights -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" id="gallery-grid"></div>

            <div id="gallery-empty" class="hidden mt-10 text-center text-gray-500">
                Tidak ada item galeri.
            </div>
        </div>
    </main>

    <!-- Modal -->
    <div id="modal" class="hidden fixed inset-0 z-[120] modal-backdrop">
        <div class="min-h-screen flex items-center justify-center px-6 py-10">
            <div class="acrylic-panel rounded-2xl w-full max-w-2xl border border-black/10 overflow-hidden">
                <div class="px-6 py-4 border-b border-black/10 flex items-center justify-between">
                    <div class="font-extrabold" id="modal-title">Modal</div>
                    <button class="btn" type="button" onclick="closeModal()">Close</button>
                </div>
                <div class="p-6" id="modal-body"></div>
            </div>
        </div>
    </div>

    <footer class="border-t border-black/5 py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-gray-500">
            <p>&copy; 2026 Kurolabs.</p>
            <div class="flex flex-wrap gap-6 justify-center">
                <a href="/mading" class="hover:text-gray-600 transition-colors">Mading</a>
                <a href="/jasa-website" class="hover:text-gray-600 transition-colors">Jasa Website</a>
                <a href="/about" class="hover:text-gray-600 transition-colors">About</a>
            </div>
        </div>
    </footer>
    <style>
        .card-wrap { break-inside: avoid; margin-bottom: 24px; }
        .status-pill {
            font-size: 10px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>

    <script>
        const state = { isAdmin: false };

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function mimeToImage(mime) {
            if (!mime) return false;
            return /^image\//i.test(mime);
        }

        function statusBadge(status) {
            const s = escapeHtml(status || '—');
            const color =
                status === 'published' ? 'rgba(16,185,129,0.18)' :
                status === 'draft' ? 'rgba(148,163,184,0.16)' :
                status === 'flagged' ? 'rgba(244,63,94,0.18)' :
                status === 'removed' ? 'rgba(244,63,94,0.12)' :
                'rgba(255,255,255,0.06)';
            const border =
                status === 'published' ? 'rgba(16,185,129,0.35)' :
                status === 'draft' ? 'rgba(148,163,184,0.30)' :
                status === 'flagged' ? 'rgba(244,63,94,0.35)' :
                status === 'removed' ? 'rgba(244,63,94,0.25)' :
                'rgba(255,255,255,0.12)';
            return `<span class="status-pill" style="background:${color}; border-color:${border};">${s}</span>`;
        }

        function token() { return localStorage.getItem('kurolabs_token'); }

        async function api(path, options = {}) {
            const t = token();
            const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
            if (t) headers['Authorization'] = `Bearer ${t}`;

            const res = await fetch(path, Object.assign({}, options, { headers }));
            const json = await res.json().catch(() => ({}));
            if (!res.ok || json?.success === false) {
                throw new Error(json?.message || 'Request failed');
            }
            return json;
        }

        function openModal(title, bodyHtml) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = bodyHtml;
            document.getElementById('modal').classList.remove('hidden');
        }
        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        function cardTemplate(item, admin) {
            const src = item.file_path ? `/storage/${item.file_path}` : '';
            const isImg = mimeToImage(item.file_type);
            const title = escapeHtml(item.title || '(untitled)');
            const desc = escapeHtml(item.description || '');
            const uploader = escapeHtml(item.user?.name || '—');
            const status = statusBadge(item.status);
            const type = escapeHtml(item.file_type || '');

            const mediaHtml = isImg
                ? `<div class="aspect-[4/3] w-full overflow-hidden relative"><img src="${escapeHtml(src)}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" alt="${title}" loading="lazy" /></div>`
                : `<div class="aspect-[4/3] w-full flex items-center justify-center bg-gray-100 text-sm text-gray-500 font-medium tracking-wide">FILE: ${type || 'UKNOWN'}</div>`;

            const adminActions = admin
                ? `
                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-2">
                    <button class="px-3 py-1.5 rounded-full bg-kuro text-white text-[10px] font-extrabold hover:bg-gray-800 transition shadow-sm tracking-wider uppercase" type="button" onclick="openModerateGaleri(${item.id}, '${escapeHtml(item.status)}')">Moderate</button>
                    <button class="px-3 py-1.5 rounded-full bg-white border border-gray-200 text-kuro text-[10px] font-extrabold hover:bg-gray-50 transition shadow-sm tracking-wider uppercase" type="button" onclick="openEditGaleri(${item.id}, '${escapeHtml(item.title||'')}', '${escapeHtml(item.description||'')}', '${escapeHtml(item.file_path||'')}', '${escapeHtml(item.file_type||'')}')">Edit</button>
                    <button class="px-3 py-1.5 rounded-full bg-white border border-red-200 text-red-600 text-[10px] font-extrabold hover:bg-red-50 transition shadow-sm tracking-wider uppercase" type="button" onclick="deleteGaleri(${item.id})">Delete</button>
                </div>`
                : ``;

            return `
            <div class="acrylic-card rounded-2xl overflow-hidden group flex flex-col h-full border border-white shadow-sm w-full">
                <div class="bg-gray-100 relative w-full">
                    <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors z-10 pointer-events-none"></div>
                    ${mediaHtml}
                </div>
                <div class="p-5 relative z-20 bg-white/90 backdrop-blur-xl border-t border-gray-100 mt-auto flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-extrabold text-lg text-kuro leading-tight mb-1">${title}</h3>
                        ${desc ? `<div class="text-xs text-gray-500 mt-1 line-clamp-2">${desc}</div>` : ''}
                        <div class="flex items-center justify-between mt-3">
                            <span class="text-xs font-medium text-gray-500 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-kurogreen shadow-sm"></span> ${uploader}
                            </span>
                            ${admin ? status : `<a href="${escapeHtml(src)}" target="_blank" class="text-[10px] font-extrabold px-3 py-1.5 rounded-full bg-kuro text-white hover:bg-gray-800 transition shadow-sm uppercase tracking-wider">Lihat</a>`}
                        </div>
                    </div>
                    ${adminActions}
                </div>
            </div>`;
        }

        async function loadPublicGaleri() {
            document.getElementById('gallery-grid').innerHTML = '';
            document.getElementById('gallery-empty').classList.add('hidden');

            const res = await fetch('/api/public/galeri', { headers: { 'Accept': 'application/json' } });
            const json = await res.json().catch(() => ({}));
            const items = Array.isArray(json?.data) ? json.data : [];

            if (!items.length) {
                document.getElementById('gallery-empty').classList.remove('hidden');
                return;
            }

            document.getElementById('gallery-grid').innerHTML = items.map(it => cardTemplate(it, false)).join('');
        }

        async function loadAdminGaleri() {
            const status = document.getElementById('admin-galeri-status').value;
            const filetype = document.getElementById('admin-galeri-filetype').value.trim();

            const qs = new URLSearchParams({ limit: '200' });
            if (status) qs.set('status', status);
            if (filetype) qs.set('file_type', filetype);

            document.getElementById('gallery-grid').innerHTML = '';
            document.getElementById('gallery-empty').classList.add('hidden');

            const json = await api(`/api/admin/galeri?${qs.toString()}`);
            const items = Array.isArray(json?.data) ? json.data : [];

            if (!items.length) {
                document.getElementById('gallery-empty').classList.remove('hidden');
                return;
            }

            document.getElementById('gallery-grid').innerHTML = items.map(it => cardTemplate(it, true)).join('');
        }

        async function setupAdmin() {
            const tok = token();
            if (!tok) {
                await loadPublicGaleri();
                return;
            }

            try {
                const me = await api('/api/auth/me', { method: 'GET' });
                const slug = me?.data?.role?.slug;
                if (slug === 'admin') {
                    state.isAdmin = true;
                    document.getElementById('admin-toolbar').classList.remove('hidden');
                    // Show header dashboard menu for admin
                    const navDash = document.getElementById('nav-dashboard');
                    if (navDash) {
                        navDash.classList.remove('hidden');
                        navDash.href = '/admin';
                        navDash.textContent = 'Admin Dashboard';
                    }
                    await loadAdminGaleri();
                } else {
                    // Hide dashboard menu for non-admin on this page (public view)
                    const navDash = document.getElementById('nav-dashboard');
                    if (navDash) navDash.classList.add('hidden');
                    await loadPublicGaleri();
                }
            } catch (e) {
                await loadPublicGaleri();
            }
        }

        function openCreateGaleri() {
            openModal('Upload Galeri', `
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
                        <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" type="button" onclick="createGaleri()">Create</button>
                    </div>
                </div>
            `);
        }

        async function createGaleri() {
            const title = document.getElementById('create-galeri-title').value.trim();
            const description = document.getElementById('create-galeri-description').value;
            const file = document.getElementById('create-galeri-file').files[0];
            if (!title) throw new Error('Title wajib diisi');
            if (!file) throw new Error('File wajib dipilih');

            const fd = new FormData();
            fd.append('title', title);
            if (description) fd.append('description', description);
            fd.append('file', file);

            await fetch('/api/galeri', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token()}` },
                body: fd
            }).then(r => r.json());

            closeModal();
            await loadAdminGaleri();
        }

        function openEditGaleri(id, title, description, file_path, file_type) {
            const currentSrc = file_path ? `/storage/${file_path}` : '';
            const isImg = /^image\\//i.test(file_type || '');
            openModal('Edit Galeri', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Title</div>
                        <input class="input" id="edit-galeri-title" value="${escapeHtml(title)}" />
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Description</div>
                        <textarea class="input" id="edit-galeri-description" rows="4">${escapeHtml(description || '')}</textarea>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Current file</div>
                        ${isImg && currentSrc ? `<img src="${escapeHtml(currentSrc)}" class="w-full max-h-64 object-cover rounded-2xl border border-black/10" />` : `<div class="text-xs text-gray-500">—</div>`}
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Replace file (optional)</div>
                        <input class="input" id="edit-galeri-file" type="file" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" type="button" onclick="saveGaleri(${id})">Save</button>
                    </div>
                </div>
            `);
        }

        async function saveGaleri(id) {
            const title = document.getElementById('edit-galeri-title').value.trim();
            const description = document.getElementById('edit-galeri-description').value;
            const fileInput = document.getElementById('edit-galeri-file');
            const file = fileInput.files[0];

            const fd = new FormData();
            fd.append('title', title);
            if (description) fd.append('description', description);
            if (file) fd.append('file', file);

            await fetch(`/api/galeri/${id}`, {
                method: 'PUT',
                headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token()}` },
                body: fd
            }).then(r => r.json());

            closeModal();
            await loadAdminGaleri();
        }

        function deleteGaleri(id) {
            openModal('Delete Galeri', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">Hapus galeri ID <b>${id}</b>? (soft delete)</div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" type="button" onclick="confirmDeleteGaleri(${id})">Delete</button>
                    </div>
                </div>
            `);
        }

        async function confirmDeleteGaleri(id) {
            await fetch(`/api/galeri/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token()}` }
            }).then(r => r.json());

            closeModal();
            await loadAdminGaleri();
        }

        function openModerateGaleri(id, currentStatus) {
            openModal('Moderate Galeri', `
                <div class="space-y-4">
                    <div class="text-sm text-gray-600">ID: <b>${id}</b></div>
                    <div>
                        <div class="text-xs text-gray-500 mb-2">Status</div>
                        <select class="input" id="moderate-galeri-status">
                            ${['published','flagged','removed'].map(s => `<option value="${s}" ${s===currentStatus?'selected':''}>${s}</option>`).join('')}
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button class="btn" type="button" onclick="closeModal()">Cancel</button>
                        <button class="btn btn-primary" type="button" onclick="saveModerateGaleri(${id})">Save</button>
                    </div>
                </div>
            `);
        }

        async function saveModerateGaleri(id) {
            const status = document.getElementById('moderate-galeri-status').value;
            await fetch(`/api/admin/galeri/${id}/status`, {
                method: 'PATCH',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': `Bearer ${token()}` },
                body: JSON.stringify({ status })
            }).then(r => r.json());

            closeModal();
            await loadAdminGaleri();
        }

        // Kick off
        (async function init() {
            await setupAdmin();
        })();
    </script>
</body>
</html>

