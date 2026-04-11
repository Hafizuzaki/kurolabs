<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Interactive Mading Viewer</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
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

        /* Viewer Specific Styles */
        .sticky-note {
            position: absolute;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08), inset 0 1px 0 rgba(255,255,255,1);
            color: #111827;
            overflow: hidden;
            border-radius: 1.25rem;
            border: 1px solid rgba(255,255,255,0.7);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .sticky-note:hover {
            box-shadow: 0 15px 40px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,1);
        }
        .note-yellow { background: rgba(254, 252, 232, 0.85); border-color: rgba(253, 224, 71, 0.5); }
        .note-pink { background: rgba(253, 242, 248, 0.85); border-color: rgba(244, 114, 182, 0.5); }
        .note-blue { background: rgba(239, 246, 255, 0.85); border-color: rgba(96, 165, 250, 0.5); }
        .note-emerald { background: rgba(236, 253, 245, 0.85); border-color: rgba(52, 211, 153, 0.5); }

        .viewer-status {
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
            backdrop-filter: blur(20px);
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

        .creator-tag {
            position: absolute;
            bottom: 12px;
            right: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(255,255,255,0.7);
            border: 1px solid rgba(255,255,255,0.5);
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #374151;
            backdrop-filter: blur(8px);
        }
        .creator-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
        }

        #share-toast {
            position: fixed;
            bottom: -50px;
            left: 50%;
            transform: translateX(-50%);
            background: #111827;
            color: white;
            padding: 10px 24px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 200;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        #share-toast.show {
            bottom: 80px;
            opacity: 1;
        }
    </style>
</head>
<body>

    <!-- Nav -->
    <header class="fixed top-0 w-full z-50 acrylic-nav transition-all duration-300">
        <div class="max-w-screen-3xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="/" class="flex items-center justify-center w-8 h-8 rounded-full bg-black/5 hover:bg-black/10 transition border border-black/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                </a>
                <div class="flex items-center gap-2 cursor-pointer group">
                    <span class="text-xl font-bold tracking-wide">Kuro<span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-500 font-normal">mading</span></span>
                </div>
                <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-2xl bg-black/5 border border-black/5 text-xs text-gray-500">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    Read Only (Viewer Mode)
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div id="presence-avatars" class="flex items-center -space-x-2" title="Sedang melihat board"></div>
                <button type="button" id="btn-share-board" class="px-5 py-2 rounded-full bg-white text-black text-xs font-bold hover:bg-gray-200 transition-colors shadow-sm">
                    Share Board
                </button>
            </div>
        </div>
    </header>

    <!-- Interactive Canvas Area -->
    <main id="viewport" class="relative w-screen h-screen">
        
        <div id="canvas-mading">
            
            <!-- Ambient Lighting mapped to canvas -->
            <div class="ambient-orb bg-indigo-600 w-[800px] h-[800px] top-[1500px] left-[1500px]"></div>
            <div class="ambient-orb bg-pink-600 w-[600px] h-[600px] top-[2000px] left-[2200px]"></div>
            <div class="ambient-orb bg-emerald-600 w-[700px] h-[700px] top-[1700px] left-[1000px]"></div>

            <!-- Mading Content Elements (rendered from DB) -->
            <div id="mading-items" class="absolute inset-0"></div>

        </div>
    </main>

    <!-- Viewer Tools / Interaction Overlay -->
    <div class="fixed right-6 top-1/2 transform -translate-y-1/2 flex flex-col gap-3 z-50">
        <button class="w-12 h-12 rounded-full acrylic-panel flex items-center justify-center text-gray-600 hover:text-black group" title="Zoom In" onclick="zoomBy(0.12)">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
        </button>
        <button class="w-12 h-12 rounded-full acrylic-panel flex items-center justify-center text-gray-600 hover:text-black group" title="Zoom Out" onclick="zoomBy(-0.12)">
            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7" /></svg>
        </button>
        <button class="w-12 h-12 rounded-full acrylic-panel flex items-center justify-center text-gray-600 hover:text-black group mt-4" title="Reset View" onclick="centerCanvasToContent()">
            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>
        </button>
    </div>

    <!-- Status Bar -->
    <div class="viewer-status">
        <div class="pulse"></div>
        <span id="viewer-status-text">Loading board…</span>
    </div>

    <div id="share-toast" role="status" aria-live="polite"></div>

    <!-- JavaScript for Panning the Canvas -->
    <script>
        const canvas = document.getElementById('canvas-mading');
        const itemsRoot = document.getElementById('mading-items');
        const statusText = document.getElementById('viewer-status-text');
        let isDragging = false;
        let startX, startY, initialX, initialY;
        
        // Target transform variables
        let translateX = -1500; // will be centered after data load
        let translateY = -1500;
        let scale = 1;
        let lastContentBounds = null; // {minX,minY,maxX,maxY}

        // Apply initial position
        function updateTransform() {
            canvas.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
        }
        
        function centerCanvasToContent() {
            if (!lastContentBounds) {
                // fallback: center around legacy 2000x2000
                translateX = -(2000 - window.innerWidth / 2) + 200;
                translateY = -(2000 - window.innerHeight / 2) + 150;
                scale = 1;
                canvas.style.transition = 'transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1)';
                updateTransform();
                setTimeout(() => { canvas.style.transition = 'none'; }, 500);
                return;
            }

            const pad = 120;
            const minX = lastContentBounds.minX - pad;
            const minY = lastContentBounds.minY - pad;
            const maxX = lastContentBounds.maxX + pad;
            const maxY = lastContentBounds.maxY + pad;
            const contentW = Math.max(1, (maxX - minX));
            const contentH = Math.max(1, (maxY - minY));

            const targetScale = Math.min(
                1.4,
                Math.max(0.55, Math.min(window.innerWidth / contentW, window.innerHeight / contentH))
            );
            scale = targetScale;

            // content center -> viewport center
            const contentCenterX = (minX + maxX) / 2;
            const contentCenterY = (minY + maxY) / 2;
            translateX = (window.innerWidth / 2) - (contentCenterX * scale);
            translateY = (window.innerHeight / 2) - (contentCenterY * scale);

            canvas.style.transition = 'transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1)';
            updateTransform();
            
            // Remove transition so dragging feels instant again
            setTimeout(() => {
                canvas.style.transition = 'none';
            }, 500);
        }

        function zoomBy(delta) {
            const next = Math.max(0.35, Math.min(2.2, scale + delta));
            if (next === scale) return;

            // Zoom around screen center
            const cx = window.innerWidth / 2;
            const cy = window.innerHeight / 2;
            translateX = cx - (cx - translateX) * (next / scale);
            translateY = cy - (cy - translateY) * (next / scale);
            scale = next;
            updateTransform();
        }

        // Mouse Drag Logic
        window.addEventListener('mousedown', (e) => {
            // Avoid dragging when clicking on a specific note (we want them to hover nicely)
            if(e.target.closest('.acrylic-panel')) return;

            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            initialX = translateX;
            initialY = translateY;
            canvas.style.transition = 'none'; // Instant follow
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            
            translateX = initialX + dx;
            translateY = initialY + dy;
            
            updateTransform();
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        window.addEventListener('mouseleave', () => {
            isDragging = false;
        });

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function pickNoteClass(item) {
            const color = item?.canvas_data?.color || item?.canvas_data?.theme;
            const map = {
                yellow: 'note-yellow',
                pink: 'note-pink',
                blue: 'note-blue',
                emerald: 'note-emerald',
                green: 'note-emerald',
            };

            if (typeof color === 'string' && map[color.toLowerCase()]) return map[color.toLowerCase()];
            const palette = ['note-yellow', 'note-pink', 'note-blue', 'note-emerald'];
            return palette[(Number(item?.id) || 0) % palette.length];
        }

        function getRotationDeg(item) {
            const cd = item?.canvas_data || {};
            const v = cd.rotation ?? cd.rotate ?? cd.rotateDeg ?? cd.rotationDeg;
            const parsed = Number(v);
            if (Number.isFinite(parsed)) return parsed;

            const t = cd.transform;
            if (typeof t === 'string') {
                const m = t.match(/rotate\(([-\d.]+)deg\)/i);
                if (m) return Number(m[1]) || 0;
            }
            return 0;
        }

        function imageUrlFromPath(path) {
            if (!path) return null;
            if (/^https?:\/\//i.test(path)) return path;
            return `/storage/${path}`.replace(/\/{2,}/g, '/');
        }

        function renderItem(item) {
            const type = item.type;
            const left = Number(item.position_x) || 0;
            const top = Number(item.position_y) || 0;
            const w = Number(item.width) || 250;
            const h = Number(item.height) || 250;
            const z = Number(item.z_index) || 10;
            const rot = getRotationDeg(item);

            const bounds = lastContentBounds || { minX: left, minY: top, maxX: left + w, maxY: top + h };
            bounds.minX = Math.min(bounds.minX, left);
            bounds.minY = Math.min(bounds.minY, top);
            bounds.maxX = Math.max(bounds.maxX, left + w);
            bounds.maxY = Math.max(bounds.maxY, top + h);
            lastContentBounds = bounds;

            const creator = item.user?.name || 'Anonymous';
            const noteClass = pickNoteClass(item);

            if (type === 'image') {
                const src = imageUrlFromPath(item.image_path) || '';
                const title = escapeHtml(item.title || 'Image');
                const content = escapeHtml(item.content || '');

                const wrapper = document.createElement('div');
                wrapper.className = 'acrylic-panel absolute p-2 rounded-2xl object-cover shadow-md z-10';
                wrapper.style.top = `${top}px`;
                wrapper.style.left = `${left}px`;
                wrapper.style.width = `${w}px`;
                wrapper.style.height = `${h}px`;
                wrapper.style.zIndex = String(z);
                wrapper.style.transform = `rotate(${rot}deg)`;

                wrapper.innerHTML = `
                    <div class="w-full h-full flex flex-col">
                        <div class="relative flex-1 rounded-[14px] overflow-hidden border border-black/10 bg-black/5">
                            <div class="absolute inset-0 bg-black/5 opacity-0 hover:opacity-100 transition-opacity z-10 pointer-events-none"></div>
                            ${src ? `<img src="${escapeHtml(src)}" class="w-full h-full object-cover" alt="${title}">`
                                : `<div class="w-full h-full flex items-center justify-center text-xs text-gray-500 font-semibold uppercase tracking-wider">No Image</div>`}
                        </div>
                        <div class="p-3 pt-4">
                            <p class="text-sm font-extrabold text-[#111827] uppercase tracking-wide truncate">${title}</p>
                            ${content ? `<p class="text-xs font-semibold text-gray-500 mt-0.5 truncate">${content}</p>` : ``}
                        </div>
                        <div class="creator-tag"><div class="creator-dot bg-kurogreen"></div> ${escapeHtml(creator)}</div>
                    </div>
                `;
                return wrapper;
            }

            const el = document.createElement('div');
            el.className = `acrylic-panel sticky-note ${noteClass}`;
            el.style.top = `${top}px`;
            el.style.left = `${left}px`;
            el.style.width = `${w}px`;
            el.style.minHeight = `${Math.max(120, h)}px`;
            el.style.height = `${h}px`;
            el.style.zIndex = String(z);
            el.style.transform = `rotate(${rot}deg)`;

            const title = escapeHtml(item.title || (type === 'story' ? 'Story' : type === 'text' ? 'Text' : 'Note'));
            const body = escapeHtml(item.content || '');
            const drawingHint = type === 'drawing' ? `<div class="text-xs text-black/60 italic">Drawing preview belum didukung di viewer.</div>` : '';

            el.innerHTML = `
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-lg">${title}</h3>
                    <svg class="w-5 h-5 text-black/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
                ${body ? `<p class="text-sm text-black/80 leading-relaxed whitespace-pre-wrap">${body}</p>` : drawingHint}
                <div class="creator-tag"><div class="creator-dot bg-black/50"></div> ${escapeHtml(creator)}</div>
            `;
            return el;
        }

        const presenceEl = document.getElementById('presence-avatars');
        let presenceDisplayName = null;
        let presenceVisitorId = null;

        function getOrCreateVisitorId() {
            const key = 'kuromading_visitor_id';
            let id = localStorage.getItem(key);
            if (!id || id.length < 8) {
                id = (crypto.randomUUID && crypto.randomUUID()) || ('v-' + Date.now() + '-' + Math.random().toString(16).slice(2));
                localStorage.setItem(key, id);
            }
            return id;
        }

        async function resolvePresenceDisplayName() {
            const token = localStorage.getItem('kurolabs_token');
            if (!token) return null;
            try {
                const res = await fetch('/api/auth/me', {
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || json?.success === false) return null;
                return json?.data?.name || null;
            } catch (e) {
                return null;
            }
        }

        async function pingPresence() {
            if (!presenceVisitorId) presenceVisitorId = getOrCreateVisitorId();
            const body = {
                visitor_id: presenceVisitorId,
                display_name: presenceDisplayName || null,
            };
            try {
                await fetch('/api/public/mading/presence', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify(body),
                });
            } catch (e) {}
            await refreshPresenceList();
        }

        async function refreshPresenceList() {
            try {
                const res = await fetch('/api/public/mading/presence', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('presence');
                const json = await res.json();
                const list = Array.isArray(json?.data) ? json.data : [];
                renderPresenceAvatars(list);
            } catch (e) {
                presenceEl.innerHTML = '<span class="text-[10px] text-gray-500 px-1">—</span>';
            }
        }

        function renderPresenceAvatars(list) {
            if (!list.length) {
                presenceEl.innerHTML = '<span class="text-[10px] text-gray-500 px-1 whitespace-nowrap">Belum ada pengunjung aktif</span>';
                return;
            }
            const maxShown = 4;
            const shown = list.slice(0, maxShown);
            const extra = list.length - shown.length;
            const zBase = 30;
            const circles = shown.map((p, i) => {
                const hue = Number(p.hue) || 0;
                const bg = `hsl(${hue} 72% 42%)`;
                const label = escapeHtml(p.name || '');
                const initial = escapeHtml(p.initial || '?');
                const z = zBase - i * 10;
                return `<div class="w-8 h-8 rounded-full border-2 border-[#0A0A0F] flex items-center justify-center text-xs font-bold text-black shadow-sm" style="background:${bg};z-index:${z}" title="${label}">${initial}</div>`;
            }).join('');
            const overflow = extra > 0
                ? `<div class="w-8 h-8 rounded-full border-2 border-[#0A0A0F] bg-black/10 flex items-center justify-center text-[10px] font-bold z-10 text-gray-600" title="${extra} lainnya">+${extra}</div>`
                : '';
            presenceEl.innerHTML = circles + overflow;
        }

        function showShareToast(message) {
            const t = document.getElementById('share-toast');
            t.textContent = message;
            t.classList.add('show');
            clearTimeout(window.__shareToastTimer);
            window.__shareToastTimer = setTimeout(() => t.classList.remove('show'), 2200);
        }

        async function shareBoard() {
            const url = window.location.href;
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(url);
                    showShareToast('Link board disalin ke clipboard');
                    return;
                }
            } catch (e) {}
            try {
                const ta = document.createElement('textarea');
                ta.value = url;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showShareToast('Link board disalin');
            } catch (e2) {
                window.prompt('Salin link board:', url);
            }
        }

        document.getElementById('btn-share-board').addEventListener('click', shareBoard);

        (async function setupPresence() {
            presenceVisitorId = getOrCreateVisitorId();
            presenceDisplayName = await resolvePresenceDisplayName();
            await pingPresence();
            setInterval(pingPresence, 25000);
            setInterval(refreshPresenceList, 12000);
        })();

        async function loadBoard() {
            statusText.textContent = 'Loading board…';
            itemsRoot.innerHTML = '';
            lastContentBounds = null;

            try {
                const res = await fetch('/api/public/mading', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const json = await res.json();
                const items = Array.isArray(json?.data) ? json.data : [];

                if (!items.length) {
                    statusText.textContent = 'Board kosong (belum ada konten).';
                    centerCanvasToContent();
                    return;
                }

                const frag = document.createDocumentFragment();
                for (const item of items) frag.appendChild(renderItem(item));
                itemsRoot.appendChild(frag);

                statusText.textContent = `Viewer Mode • ${items.length} item`;
                centerCanvasToContent();
            } catch (err) {
                console.error(err);
                statusText.textContent = 'Gagal memuat board.';
            }
        }

        // Initialize display
        updateTransform();
        loadBoard();
    </script>
</body>
</html>
