<!DOCTYPE html>
<html lang="id" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Planners</title>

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
                    <div class="text-[11px] text-gray-500 -mt-1">Planners</div>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <span id="me-label" class="hidden sm:block text-xs text-gray-600"></span>
                <a href="/dashboard" class="btn">Dashboard</a>
                <a href="/notes" class="btn">Notes</a>
                <button class="btn" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <main class="pt-24 pb-10">
        <div class="max-w-[1200px] mx-auto px-6 space-y-6">
            <div class="acrylic rounded-2xl p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold">Planner Kalender</h1>
                        <p id="role-note" class="text-sm text-gray-500 mt-1">Anda dapat membuat plan dan melihat plan sesuai hak akses.</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="btn" onclick="prevMonth()">Prev</button>
                        <button class="btn" onclick="nextMonth()">Next</button>
                        <button class="btn btn-primary" onclick="openCreate()">Tambah Plan</button>
                    </div>
                </div>
                <div class="text-sm text-gray-600 mt-4" id="month-label"></div>
            </div>

            <div class="acrylic rounded-2xl p-4">
                <div class="grid grid-cols-7 gap-2 text-xs text-gray-500 mb-2">
                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                </div>
                <div id="calendar-grid" class="grid grid-cols-7 gap-2"></div>
            </div>

            <div class="acrylic rounded-2xl p-6">
                <div class="font-bold mb-4">Daftar Plan Bulan Ini</div>
                <div id="plans-list" class="space-y-3"></div>
            </div>
        </div>
    </main>

    <div id="modal" class="hidden fixed inset-0 z-[100] bg-black/70">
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
            me: null,
            role: null,
            current: new Date(),
            plans: [],
        };

        function token() { return localStorage.getItem('kurolabs_token'); }
        function pad(n) { return String(n).padStart(2, '0'); }
        function ymd(d) { return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`; }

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
                state.me = me.data;
                state.role = role;
                document.getElementById('me-label').textContent = `${me.data?.name || 'User'} • ${role}`;
                document.getElementById('role-note').textContent =
                    role === 'admin'
                        ? 'Mode admin: Anda bisa melihat semua plan, dan tetap bisa input plan sendiri.'
                        : 'Mode user: Anda hanya bisa melihat plan milik Anda sendiri.';
            } catch (_) {
                localStorage.removeItem('kurolabs_token');
                window.location.href = '/login';
            }
        }

        async function logout() {
            try { await api('/api/auth/logout', { method: 'POST' }); } catch (_) {}
            localStorage.removeItem('kurolabs_token');
            window.location.href = '/login';
        }

        function monthRange() {
            const year = state.current.getFullYear();
            const month = state.current.getMonth();
            const start = new Date(year, month, 1);
            const end = new Date(year, month + 1, 0);
            return { start, end };
        }

        async function loadPlans() {
            const { start, end } = monthRange();
            if (state.role === 'admin') {
                const res = await api('/api/admin/planners?limit=500');
                const all = Array.isArray(res?.data) ? res.data : [];
                const from = ymd(start);
                const to = ymd(end);
                state.plans = all.filter(p => p.start_date >= from && p.start_date <= to);
            } else {
                const qs = new URLSearchParams({ from: ymd(start), to: ymd(end) });
                const res = await api(`/api/planners?${qs.toString()}`);
                state.plans = Array.isArray(res?.data) ? res.data : [];
            }
            render();
        }

        function render() {
            const monthLabel = state.current.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            document.getElementById('month-label').textContent = monthLabel;
            renderCalendar();
            renderList();
        }

        function renderCalendar() {
            const { start, end } = monthRange();
            const firstDay = start.getDay();
            const totalDays = end.getDate();
            const grid = [];

            for (let i = 0; i < firstDay; i += 1) grid.push(null);
            for (let d = 1; d <= totalDays; d += 1) grid.push(new Date(start.getFullYear(), start.getMonth(), d));
            while (grid.length % 7 !== 0) grid.push(null);

            const dayMap = {};
            state.plans.forEach(p => {
                if (!dayMap[p.start_date]) dayMap[p.start_date] = [];
                dayMap[p.start_date].push(p);
            });

            document.getElementById('calendar-grid').innerHTML = grid.map(day => {
                if (!day) return `<div class="day-cell opacity-30"></div>`;
                const key = ymd(day);
                const events = dayMap[key] || [];
                return `
                    <div class="day-cell">
                        <div class="text-xs text-gray-600 mb-2">${day.getDate()}</div>
                        <div class="space-y-1">
                            ${events.slice(0, 3).map(e => `
                                <div class="text-[11px] text-gray-700 truncate">
                                    <span class="dot mr-1" style="background:${escapeHtml(e.color || '#6366F1')}"></span>
                                    ${escapeHtml(e.title)}
                                </div>
                            `).join('')}
                            ${events.length > 3 ? `<div class="text-[10px] text-gray-500">+${events.length - 3} lainnya</div>` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderList() {
            const sorted = [...state.plans].sort((a, b) => {
                const left = `${a.start_date || ''} ${a.start_time || ''}`;
                const right = `${b.start_date || ''} ${b.start_time || ''}`;
                return left.localeCompare(right);
            });

            document.getElementById('plans-list').innerHTML = sorted.map(p => `
                <div class="rounded-2xl border border-black/10 bg-black/5 p-4">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div>
                            <div class="font-semibold">${escapeHtml(p.title)}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                ${escapeHtml(p.start_date || '')} ${escapeHtml(p.start_time || '')}
                                ${p.end_date ? ` - ${escapeHtml(p.end_date)} ${escapeHtml(p.end_time || '')}` : ''}
                            </div>
                            ${state.role === 'admin' ? `<div class="text-xs text-green-700 mt-1">Owner: ${escapeHtml(p.user?.name || 'Unknown')}</div>` : ''}
                            <div class="text-sm text-gray-600 mt-2">${escapeHtml(p.description || '')}</div>
                        </div>
                        <div class="flex gap-2">
                            <button class="btn" onclick="openEdit(${p.id}, '${escapeHtml(p.title)}', '${escapeHtml(p.description || '')}', '${escapeHtml(p.start_date || '')}', '${escapeHtml(p.end_date || '')}', '${escapeHtml(p.start_time || '')}', '${escapeHtml(p.end_time || '')}', '${escapeHtml(p.priority || '')}', '${escapeHtml(p.status || '')}', '${escapeHtml(p.color || '#6366F1')}')">Edit</button>
                            <button class="btn" onclick="removePlan(${p.id})">Hapus</button>
                        </div>
                    </div>
                </div>
            `).join('') || `<div class="text-sm text-gray-500">Belum ada plan di bulan ini.</div>`;
        }

        function openModal(title, bodyHtml) {
            document.getElementById('modal-title').textContent = title;
            document.getElementById('modal-body').innerHTML = bodyHtml;
            document.getElementById('modal').classList.remove('hidden');
        }
        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        function formHtml(prefix, data = {}) {
            return `
                <div class="space-y-4">
                    <input class="input" id="${prefix}-title" placeholder="Judul plan" value="${escapeHtml(data.title || '')}" />
                    <textarea class="input" id="${prefix}-description" rows="3" placeholder="Deskripsi">${escapeHtml(data.description || '')}</textarea>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div><div class="text-xs text-gray-500 mb-1">Start date</div><input class="input" id="${prefix}-start-date" type="date" value="${escapeHtml(data.start_date || '')}" /></div>
                        <div><div class="text-xs text-gray-500 mb-1">Start time</div><input class="input" id="${prefix}-start-time" type="time" value="${escapeHtml(data.start_time || '')}" /></div>
                        <div><div class="text-xs text-gray-500 mb-1">End date</div><input class="input" id="${prefix}-end-date" type="date" value="${escapeHtml(data.end_date || '')}" /></div>
                        <div><div class="text-xs text-gray-500 mb-1">End time</div><input class="input" id="${prefix}-end-time" type="time" value="${escapeHtml(data.end_time || '')}" /></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <select class="input" id="${prefix}-priority">
                            <option value="">Priority</option>
                            <option value="low" ${data.priority === 'low' ? 'selected' : ''}>low</option>
                            <option value="medium" ${data.priority === 'medium' ? 'selected' : ''}>medium</option>
                            <option value="high" ${data.priority === 'high' ? 'selected' : ''}>high</option>
                            <option value="urgent" ${data.priority === 'urgent' ? 'selected' : ''}>urgent</option>
                        </select>
                        <select class="input" id="${prefix}-status">
                            <option value="pending" ${!data.status || data.status === 'pending' ? 'selected' : ''}>pending</option>
                            <option value="in_progress" ${data.status === 'in_progress' ? 'selected' : ''}>in_progress</option>
                            <option value="completed" ${data.status === 'completed' ? 'selected' : ''}>completed</option>
                            <option value="cancelled" ${data.status === 'cancelled' ? 'selected' : ''}>cancelled</option>
                        </select>
                        <input class="input" id="${prefix}-color" type="color" value="${escapeHtml(data.color || '#6366F1')}" />
                    </div>
                </div>
            `;
        }

        function buildPayload(prefix) {
            return {
                title: document.getElementById(`${prefix}-title`).value,
                description: document.getElementById(`${prefix}-description`).value || null,
                start_date: document.getElementById(`${prefix}-start-date`).value,
                end_date: document.getElementById(`${prefix}-end-date`).value || null,
                start_time: document.getElementById(`${prefix}-start-time`).value || null,
                end_time: document.getElementById(`${prefix}-end-time`).value || null,
                priority: document.getElementById(`${prefix}-priority`).value || null,
                status: document.getElementById(`${prefix}-status`).value || null,
                color: document.getElementById(`${prefix}-color`).value || '#6366F1',
            };
        }

        function openCreate() {
            openModal('Tambah Plan', `
                ${formHtml('create', { start_date: ymd(new Date()) })}
                <div class="flex justify-end gap-2 mt-4">
                    <button class="btn" onclick="closeModal()">Batal</button>
                    <button class="btn btn-primary" onclick="createPlan()">Simpan</button>
                </div>
            `);
        }

        async function createPlan() {
            await api('/api/planners', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(buildPayload('create'))
            });
            closeModal();
            await loadPlans();
        }

        function openEdit(id, title, description, startDate, endDate, startTime, endTime, priority, status, color) {
            openModal('Edit Plan', `
                ${formHtml('edit', {
                    title,
                    description,
                    start_date: startDate,
                    end_date: endDate,
                    start_time: startTime,
                    end_time: endTime,
                    priority,
                    status,
                    color
                })}
                <div class="flex justify-end gap-2 mt-4">
                    <button class="btn" onclick="closeModal()">Batal</button>
                    <button class="btn btn-primary" onclick="savePlan(${id})">Update</button>
                </div>
            `);
        }

        async function savePlan(id) {
            await api(`/api/planners/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(buildPayload('edit'))
            });
            closeModal();
            await loadPlans();
        }

        async function removePlan(id) {
            if (!confirm(`Hapus plan #${id}?`)) return;
            await api(`/api/planners/${id}`, { method: 'DELETE' });
            await loadPlans();
        }

        function prevMonth() {
            state.current = new Date(state.current.getFullYear(), state.current.getMonth() - 1, 1);
            loadPlans();
        }
        function nextMonth() {
            state.current = new Date(state.current.getFullYear(), state.current.getMonth() + 1, 1);
            loadPlans();
        }

        (async function init() {
            await guard();
            await loadPlans();
        })();
    </script>
</body>
</html>
