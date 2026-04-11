<!DOCTYPE html>
<html lang="id" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — User Mading Canvas</title>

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

        /* Canvas Interactive Elements */
        #viewport {
            position: fixed;
            top: 64px; /* below nav */
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            background: radial-gradient(circle at center, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-size: 24px 24px;
            cursor: grab;
            z-index: 10;
        }
        #viewport:active { cursor: grabbing; }
        
        #canvas {
            position: absolute;
            width: 4000px;
            height: 4000px;
            transform-origin: 0 0;
            will-change: transform;
        }
        
        .item {
            position: absolute;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,1);
            border-radius: 1.25rem;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08), inset 0 1px 0 rgba(255,255,255,0.8);
            user-select: none;
            touch-action: none;
            transition: box-shadow 0.2s, border-color 0.2s;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .item:hover {
            box-shadow: 0 15px 50px -10px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,0.8);
        }
        .item.selected {
            border-color: #7ED956;
            box-shadow: 0 0 0 3px rgba(126,217,86,0.2), 0 20px 60px -10px rgba(0,0,0,0.15);
        }
        
        .item .bar {
            padding: 10px 14px;
            background: rgba(255,255,255,0.95);
            border-bottom: 1px solid rgba(0,0,0,0.04);
            cursor: move;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .item .bar .meta {
            overflow: hidden;
            flex-grow: 1;
        }
        .item .bar .t { font-weight: 800; font-size: 14px; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.2; }
        .item .bar .s { font-size: 9px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; margin-top: 4px; letter-spacing: 0.05em; }
        
        .item .body {
            padding: 14px;
            flex-grow: 1;
            background: rgba(249,250,251,0.5);
            position: relative;
        }
        
        .resize {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 30px;
            height: 30px;
            cursor: nwse-resize;
            z-index: 10;
        }
        .resize::after {
            content: '';
            position: absolute;
            right: 10px; bottom: 10px;
            width: 10px; height: 10px;
            border-right: 2px solid rgba(0,0,0,0.25);
            border-bottom: 2px solid rgba(0,0,0,0.25);
            border-radius: 2px;
        }
        
        .rotate {
            position: absolute;
            left: 10px;
            bottom: 10px;
            width: 32px;
            height: 32px;
            background: rgba(255,255,255,0.95);
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 50%;
            cursor: grab;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 10;
            opacity: 0;
            transition: opacity 0.2s, transform 0.1s;
        }
        .item:hover .rotate, .item.selected .rotate { opacity: 1; }
        .rotate:active { cursor: grabbing; background: #f3f4f6; transform: scale(1.05); }
        
        .rotate-badge {
            position: absolute;
            left: 48px;
            bottom: 15px;
            background: #111827;
            color: white;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.1s;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .rotate-badge.show { opacity: 1; }
        
        .tool {
            position: fixed;
            top: 88px;
            left: 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 100;
        }
        .tool .btn {
            width: 44px;
            height: 44px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,1);
            color: #111827;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .tool .btn:hover { background: #ffffff; color: #7ED956; border-color: #7ED956; }
        
        .status {
            position: fixed;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            color: #111827;
            z-index: 100;
            background: rgba(255,255,255,0.85);
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,1);
        }
        .pulse {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #7ED956;
            box-shadow: 0 0 0 0 rgba(126,217,86, 0.7);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(126,217,86, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(126,217,86, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(126,217,86, 0); }
        }
    </style>
</head>
<body>
    <header class="fixed top-0 w-full z-50 nav-acrylic">
        <div class="max-w-[1400px] mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="/dashboard" class="acrylic rounded-2xl w-9 h-9 grid place-items-center hover:bg-black/10 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
                </a>
                <div class="leading-tight">
                    <div class="font-extrabold tracking-wide">Mading Canvas (Collaborative)</div>
                    <div class="text-[11px] text-gray-500 -mt-1">View & arrange all published mading. Edit only yours.</div>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div id="presence-avatars" class="flex items-center -space-x-2" title="Active editors"></div>
                <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full acrylic text-xs text-gray-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-sm"></span>
                    <span id="me-label">Checking…</span>
                </div>
                <button class="acrylic px-4 py-2 rounded-full text-xs font-bold hover:bg-black/10 transition" onclick="logout()">Logout</button>
            </div>
        </div>
    </header>

    <div id="viewport">
        <div id="canvas">
            <div class="absolute rounded-full blur-[120px] opacity-50 pointer-events-none bg-indigo-600 w-[800px] h-[800px] top-[1400px] left-[1600px]"></div>
            <div class="absolute rounded-full blur-[120px] opacity-45 pointer-events-none bg-pink-600 w-[620px] h-[620px] top-[2100px] left-[2300px]"></div>
            <div class="absolute rounded-full blur-[120px] opacity-45 pointer-events-none bg-emerald-600 w-[720px] h-[720px] top-[1750px] left-[900px]"></div>
            <div id="items"></div>
        </div>
    </div>

    <div class="tool">
        <button class="btn acrylic" title="Zoom In" onclick="zoomBy(0.12)">
            <svg class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
        </button>
        <button class="btn acrylic" title="Zoom Out" onclick="zoomBy(-0.12)">
            <svg class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7" /></svg>
        </button>
        <button class="btn acrylic" title="Center to content" onclick="centerToContent()">
            <svg class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>
        </button>
    </div>

    <div class="status acrylic">
        <span class="pulse"></span>
        <span id="status-text">Loading…</span>
    </div>

    <script>
        const CANVAS_W = 4000;
        const CANVAS_H = 4000;
        const canvas = document.getElementById('canvas');
        const itemsRoot = document.getElementById('items');
        const statusText = document.getElementById('status-text');

        const state = {
            translateX: -1500,
            translateY: -1500,
            scale: 1,
            isPanning: false,
            panStart: { x: 0, y: 0, tx: 0, ty: 0 },
            selectedId: null,
            items: [],
            bounds: null,
            zTop: 10,
            saveTimers: new Map(),
        };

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

        function updateTransform() {
            canvas.style.transform = `translate(${state.translateX}px, ${state.translateY}px) scale(${state.scale})`;
        }

        function zoomBy(delta) {
            const next = Math.max(0.35, Math.min(2.2, state.scale + delta));
            if (next === state.scale) return;
            const cx = window.innerWidth / 2;
            const cy = window.innerHeight / 2;
            state.translateX = cx - (cx - state.translateX) * (next / state.scale);
            state.translateY = cy - (cy - state.translateY) * (next / state.scale);
            state.scale = next;
            updateTransform();
        }

        function computeBounds(items) {
            if (!items.length) return null;
            let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
            for (const it of items) {
                const x = Number(it.position_x) || 0;
                const y = Number(it.position_y) || 0;
                const w = Number(it.width) || 250;
                const h = Number(it.height) || 250;
                minX = Math.min(minX, x);
                minY = Math.min(minY, y);
                maxX = Math.max(maxX, x + w);
                maxY = Math.max(maxY, y + h);
            }
            return { minX, minY, maxX, maxY };
        }

        function centerToContent() {
            const b = state.bounds;
            if (!b) return;
            const pad = 160;
            const minX = Math.max(0, b.minX - pad);
            const minY = Math.max(0, b.minY - pad);
            const maxX = Math.min(CANVAS_W, b.maxX + pad);
            const maxY = Math.min(CANVAS_H, b.maxY + pad);
            const w = Math.max(1, maxX - minX);
            const h = Math.max(1, maxY - minY);
            const targetScale = Math.min(1.4, Math.max(0.55, Math.min(window.innerWidth / w, window.innerHeight / h)));
            state.scale = targetScale;
            const cx = (minX + maxX) / 2;
            const cy = (minY + maxY) / 2;
            state.translateX = (window.innerWidth / 2) - (cx * state.scale);
            state.translateY = (window.innerHeight / 2) - (cy * state.scale);
            updateTransform();
        }

        function clamp(v, min, max) { return Math.max(min, Math.min(max, v)); }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function itemClass(type) {
            if (type === 'sticky_note') return 'note';
            if (type === 'text') return 'text';
            if (type === 'story') return 'story';
            if (type === 'image') return 'image';
            return 'text';
        }

        function clientToCanvas(clientX, clientY) {
            return {
                x: (clientX - state.translateX) / state.scale,
                y: (clientY - state.translateY) / state.scale,
            };
        }

        function getRotationDeg(it) {
            const cd = it?.canvas_data || {};
            const v = cd.rotationDeg ?? cd.rotateDeg ?? cd.rotation ?? cd.rotate ?? 0;
            const n = Number(v);
            return Number.isFinite(n) ? n : 0;
        }

        function setRotationDeg(el, it, deg) {
            const v = Number(deg);
            const d = Number.isFinite(v) ? v : 0;
            it.canvas_data = Object.assign({}, it.canvas_data || {}, { rotationDeg: d });
            el.style.transform = `rotate(${d}deg)`;
        }

        function normalizeDeg(deg) {
            let d = Number(deg) || 0;
            d = ((d % 360) + 360) % 360;
            if (d > 180) d -= 360;
            return d;
        }

        function bumpZ(el, item) {
            state.zTop = Math.max(state.zTop, Number(item.z_index) || 0) + 1;
            item.z_index = state.zTop;
            el.style.zIndex = String(item.z_index);
            scheduleSave(item.id, { z_index: item.z_index });
        }

        function scheduleSave(id, patch) {
            const key = String(id);
            const prev = state.saveTimers.get(key);
            if (prev) clearTimeout(prev);
            state.statusText = `Saving…`;
            const t = setTimeout(async () => {
                try {
                    await api(`/api/mading/${id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(patch),
                    });
                    statusText.textContent = `Saved #${id}`;
                } catch (e) {
                    console.error(e);
                    statusText.textContent = `Save failed (#${id})`;
                }
            }, 350);
            state.saveTimers.set(key, t);
            statusText.textContent = 'Saving…';
        }

        function select(id) {
            state.selectedId = id;
            document.querySelectorAll('.item').forEach(el => {
                el.classList.toggle('selected', Number(el.dataset.id) === id);
            });
        }

        function render(items) {
            itemsRoot.innerHTML = '';
            const frag = document.createDocumentFragment();

            for (const it of items) {
                if (it.status === 'removed') continue;
                const x = clamp(Number(it.position_x) || 0, 0, CANVAS_W - 50);
                const y = clamp(Number(it.position_y) || 0, 0, CANVAS_H - 50);
                const w = clamp(Number(it.width) || 260, 120, 900);
                const h = clamp(Number(it.height) || 260, 120, 900);
                const z = Number(it.z_index) || 10;

                state.zTop = Math.max(state.zTop, z);
                it.position_x = x; it.position_y = y; it.width = w; it.height = h; it.z_index = z;

                const el = document.createElement('div');
                const isOwner = myUserId && it.user?.id === myUserId;
                el.className = `item ${itemClass(it.type)} acrylic ${isOwner ? 'border-emerald-500' : 'border-gray-300'}`;
                el.dataset.id = String(it.id);
                el.dataset.owner_id = it.user?.id;
                el.style.left = `${x}px`;
                el.style.top = `${y}px`;
                el.style.width = `${w}px`;
                el.style.height = `${h}px`;
                el.style.zIndex = String(z);
                el.style.opacity = isOwner ? '1' : '0.75';
                el.style.borderWidth = isOwner ? '2px' : '1px';
                setRotationDeg(el, it, getRotationDeg(it));

                const title = escapeHtml(it.title || '(untitled)');
                const owner = escapeHtml(it.user?.name || '—');
                const ownerIndicator = isOwner ? '👤 Yours' : `By ${owner}`;
                const meta = `#${it.id} • ${escapeHtml(it.type)} • ${escapeHtml(it.status)} • ${ownerIndicator}`;

                const bar = document.createElement('div');
                bar.className = 'bar';
                bar.innerHTML = `
                    <div class="meta">
                        <div class="t">${title}</div>
                        <div class="s">${meta}</div>
                    </div>
                    ${isOwner ? '<button class="px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px]" title="Bring front" type="button">Front</button>' : '<button class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 text-[11px]" disabled title="View only - not owner" type="button">Front</button>'}
                `;
                const body = document.createElement('div');
                body.className = 'body';

                if (it.type === 'image') {
                    const src = it.image_path ? `/storage/${it.image_path}` : '';
                    body.innerHTML = src
                        ? `<img src="${escapeHtml(src)}" class="w-full h-full object-cover rounded-2xl border border-black/10 opacity-95" alt="${title}" />`
                        : `<div class="text-xs text-gray-600">No image</div>`;
                } else {
                    body.innerHTML = `<div class="text-sm text-black/85 leading-relaxed whitespace-pre-wrap">${escapeHtml(it.content || '')}</div>`;
                    body.style.overflow = 'auto';
                }

                const resize = document.createElement('div');
                resize.className = 'resize';

                const rotate = document.createElement('div');
                rotate.className = 'rotate';
                rotate.title = 'Rotate (Shift untuk snap 15°)';
                rotate.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-black/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 2v6h-6"></path>
                        <path d="M21 12a9 9 0 1 1-3-6.7L21 8"></path>
                    </svg>
                `;

                const rotateBadge = document.createElement('div');
                rotateBadge.className = 'rotate-badge';
                rotateBadge.textContent = `${Math.round(getRotationDeg(it))}°`;

                const frontBtn = bar.querySelector('button');
                frontBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (isOwner) bumpZ(el, it);
                    else statusText.textContent = '⚠️ Only creator can modify layout';
                });

                el.appendChild(bar);
                el.appendChild(body);
                el.appendChild(resize);
                el.appendChild(rotate);
                el.appendChild(rotateBadge);

                // selection
                el.addEventListener('pointerdown', (e) => {
                    e.stopPropagation();
                    select(it.id);
                });

                // drag item - only if owner
                bar.addEventListener('pointerdown', (e) => {
                    e.stopPropagation();
                    select(it.id);
                    bumpZ(el, it);

                    if (!isOwner) {
                        statusText.textContent = '⚠️ Only creator can modify layout';
                        return;
                    }
                    select(it.id);
                    bumpZ(el, it);

                    bar.setPointerCapture(e.pointerId);
                    const start = { x: e.clientX, y: e.clientY, left: it.position_x, top: it.position_y };

                    const onMove = (ev) => {
                        const dx = (ev.clientX - start.x) / state.scale;
                        const dy = (ev.clientY - start.y) / state.scale;
                        const nextLeft = clamp(Math.round(start.left + dx), 0, CANVAS_W - it.width);
                        const nextTop = clamp(Math.round(start.top + dy), 0, CANVAS_H - it.height);
                        it.position_x = nextLeft;
                        it.position_y = nextTop;
                        el.style.left = `${nextLeft}px`;
                        el.style.top = `${nextTop}px`;
                    };
                    const onUp = () => {
                        bar.removeEventListener('pointermove', onMove);
                        bar.removeEventListener('pointerup', onUp);
                        scheduleSave(it.id, { position_x: it.position_x, position_y: it.position_y, z_index: it.z_index });
                    };
                    bar.addEventListener('pointermove', onMove);
                    bar.addEventListener('pointerup', onUp, { once: true });
                });

                // resize item - only if owner
                resize.addEventListener('pointerdown', (e) => {
                    if (!isOwner) {
                        e.preventDefault();
                        statusText.textContent = '⚠️ Only creator can modify layout';
                        return;
                    }
                    e.stopPropagation();
                    select(it.id);
                    bumpZ(el, it);

                    resize.setPointerCapture(e.pointerId);
                    const start = { x: e.clientX, y: e.clientY, w: it.width, h: it.height };
                    const onMove = (ev) => {
                        const dx = (ev.clientX - start.x) / state.scale;
                        const dy = (ev.clientY - start.y) / state.scale;
                        const nextW = clamp(Math.round(start.w + dx), 120, Math.min(900, CANVAS_W - it.position_x));
                        const nextH = clamp(Math.round(start.h + dy), 120, Math.min(900, CANVAS_H - it.position_y));
                        it.width = nextW;
                        it.height = nextH;
                        el.style.width = `${nextW}px`;
                        el.style.height = `${nextH}px`;
                    };
                    const onUp = () => {
                        resize.removeEventListener('pointermove', onMove);
                        resize.removeEventListener('pointerup', onUp);
                        scheduleSave(it.id, { width: it.width, height: it.height, z_index: it.z_index });
                    };
                    resize.addEventListener('pointermove', onMove);
                    resize.addEventListener('pointerup', onUp, { once: true });
                });

                // rotate item - only if owner
                rotate.addEventListener('pointerdown', (e) => {
                    if (!isOwner) {
                        e.preventDefault();
                        statusText.textContent = '⚠️ Only creator can modify layout';
                        return;
                    }
                    e.stopPropagation();
                    select(it.id);
                    bumpZ(el, it);

                    rotate.setPointerCapture(e.pointerId);
                    const center = { x: it.position_x + (it.width / 2), y: it.position_y + (it.height / 2) };
                    const startPointer = clientToCanvas(e.clientX, e.clientY);
                    const startPointerAngle = Math.atan2(startPointer.y - center.y, startPointer.x - center.x) * (180 / Math.PI);
                    const startRotation = getRotationDeg(it);

                    const onMove = (ev) => {
                        const p = clientToCanvas(ev.clientX, ev.clientY);
                        const a = Math.atan2(p.y - center.y, p.x - center.x) * (180 / Math.PI);
                        let next = normalizeDeg(startRotation + (a - startPointerAngle));
                        if (ev.shiftKey) next = Math.round(next / 15) * 15;
                        setRotationDeg(el, it, next);
                        rotateBadge.textContent = `${Math.round(next)}°`;
                        rotateBadge.classList.add('show');
                    };
                    const onUp = () => {
                        rotate.removeEventListener('pointermove', onMove);
                        rotate.removeEventListener('pointerup', onUp);
                        rotateBadge.classList.remove('show');
                        scheduleSave(it.id, { canvas_data: JSON.stringify(it.canvas_data || {}), z_index: it.z_index });
                    };
                    rotate.addEventListener('pointermove', onMove);
                    rotate.addEventListener('pointerup', onUp, { once: true });
                });

                el.addEventListener('pointerdown', (e) => {
                    e.stopPropagation();
                    select(it.id);
                });

                el.appendChild(bar);
                el.appendChild(body);
                el.appendChild(resize);
                el.appendChild(rotate);
                el.appendChild(rotateBadge);
                frag.appendChild(el);
            }

            itemsRoot.appendChild(frag);
        }

        window.addEventListener('pointerdown', (e) => {
            if (e.target.closest('.item')) return;
            state.isPanning = true;
            canvas.classList.add('dragging');
            state.panStart = { x: e.clientX, y: e.clientY, tx: state.translateX, ty: state.translateY };
        });
        window.addEventListener('pointermove', (e) => {
            if (!state.isPanning) return;
            state.translateX = state.panStart.tx + (e.clientX - state.panStart.x);
            state.translateY = state.panStart.ty + (e.clientY - state.panStart.y);
            updateTransform();
        });
        window.addEventListener('pointerup', () => {
            state.isPanning = false;
            canvas.classList.remove('dragging');
        });

        // ============ Presence Tracking ============
        const presenceEl = document.getElementById('presence-avatars');
        let myUserId = null;

        async function pingCanvasPresence() {
            try {
                await api('/api/mading/canvas-presence/ping', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                });
            } catch (e) {
                console.error('Presence ping failed:', e);
            }
        }

        async function refreshCanvasPresence() {
            try {
                presenceEl.innerHTML = '<span class="text-[10px] text-gray-500 px-1 whitespace-nowrap">Real-time collaboration enabled</span>';
            } catch (e) {
                console.error('Presence refresh failed:', e);
            }
        }

        async function guard() {
            const t = token();
            if (!t) { window.location.href = '/login'; return; }
            try {
                const meRes = await api('/api/auth/me');
                const me = meRes.data;
                const slug = me?.role?.slug;
                document.getElementById('me-label').textContent = `${me?.name || 'User'} • ${slug || '—'}`;
                if (slug !== 'user' && slug !== 'admin') window.location.href = '/dashboard';
                if (slug === 'admin') window.location.href = '/admin';
            } catch (e) {
                localStorage.removeItem('kurolabs_token');
                window.location.href = '/login';
            }
        }

        async function logout() {
            try { await api('/api/auth/logout', { method: 'POST' }); } catch (e) {}
            localStorage.removeItem('kurolabs_token');
            window.location.href = '/login';
        }

        async function load() {
            statusText.textContent = 'Loading items…';
            const res = await api('/api/mading?limit=250');
            state.items = Array.isArray(res.data) ? res.data : [];
            state.bounds = computeBounds(state.items.filter(x => x.status !== 'removed'));
            render(state.items);
            statusText.textContent = `Loaded • ${state.items.filter(x => x.status !== 'removed').length} items`;
            centerToContent();
        }

        (async function init() {
            updateTransform();
            await guard();
            
            // Get current user ID
            try {
                const meRes = await api('/api/auth/me');
                myUserId = meRes.data?.id;
            } catch (e) {}
            
            await load();
            
            // Setup presence tracking
            await pingCanvasPresence();
            await refreshCanvasPresence();
            
            // Periodically ping presence and update item display
            setInterval(pingCanvasPresence, 30000); // Every 30 seconds
            setInterval(refreshCanvasPresence, 15000); // Every 15 seconds
        })();
    </script>
</body>
</html>

