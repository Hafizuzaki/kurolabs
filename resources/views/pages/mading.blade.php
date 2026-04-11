<!DOCTYPE html>
<html lang="id"  class="scroll-smooth">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Mading</title>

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
        <div class="ambient-orb bg-indigo-600/40 w-[520px] h-[520px] top-[-120px] left-[-120px]"></div>
        <div class="ambient-orb bg-purple-600/40 w-[640px] h-[640px] top-[35%] right-[-220px]"></div>
        <div class="ambient-orb bg-pink-600/30 w-[420px] h-[420px] bottom-[-80px] left-[22%]"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik01OS41IDAgdjYwaDFWMHoiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz4KPHBhdGggZD0iTTAgNTkuNWg2MHYxaC02MHoiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wMykiLz4KPC9zdmc+')] opacity-50"></div>
    </div>

    <header class="fixed top-0 w-full z-50 acrylic-nav">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 group">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-10 w-auto hover:scale-105 transition-transform" />
                <span class="text-2xl font-bold tracking-wide">Kuro<span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-500 font-normal">labs</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-6 lg:gap-8 bg-black/5 px-5 lg:px-6 py-2 rounded-full border border-black/10 backdrop-blur-md flex-wrap justify-center">
                <a href="/mading" class="text-sm font-medium text-black">Mading</a>
                <a href="/galeri" class="text-sm font-medium text-gray-600 hover:text-black transition-all">Galeri</a>
                <a href="/jasa-website" class="text-sm font-medium text-gray-600 hover:text-black transition-all">Jasa Website</a>
                <a href="/about" class="text-sm font-medium text-gray-600 hover:text-black transition-all">About</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="/mading-viewer" class="text-sm text-gray-600 hover:text-black transition-colors hidden sm:block">Open Viewer</a>
                <a id="nav-dashboard" href="/dashboard" class="hidden px-5 py-2 rounded-full bg-white text-black text-sm font-bold hover:bg-gray-200 transition-colors shadow-sm">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="relative z-10 pt-32 pb-16 lg:pt-44">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider">
                        Infinite Canvas
                    </div>
                    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-[1.1]">
                        Interactive <span class="text-indigo-400">Mading</span> <span class="text-kurogreen">Viewer</span>
                    </h1>
                    <p class="text-gray-500 text-lg leading-relaxed">
                        Jelajahi papan mading publik: sticky notes, teks, dan gambar yang dipublikasikan oleh user. Mode ini read-only, fokus untuk menikmati isi dan inspirasi.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/mading-viewer" class="px-6 py-3 rounded-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-black font-semibold hover:opacity-90 transition-opacity shadow-sm">
                            Buka Mading Viewer
                        </a>
                        <a href="/galeri" class="px-6 py-3 rounded-full bg-black/10 border border-black/10 text-black font-semibold hover:bg-white/15 transition">
                            Lanjut ke Galeri
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                        <div class="acrylic-panel rounded-2xl p-5">
                            <div class="text-sm font-semibold text-black">Read-only</div>
                            <div class="text-xs text-gray-500 mt-1">Aman untuk viewer</div>
                        </div>
                        <div class="acrylic-panel rounded-2xl p-5">
                            <div class="text-sm font-semibold text-black">Posisi Presisi</div>
                            <div class="text-xs text-gray-500 mt-1">Render sesuai canvas</div>
                        </div>
                        <div class="acrylic-panel rounded-2xl p-5">
                            <div class="text-sm font-semibold text-black">Konten Publik</div>
                            <div class="text-xs text-gray-500 mt-1">Hanya status published</div>
                        </div>
                    </div>
                </div>

                <div class="acrylic-panel rounded-2xl border border-black/10 overflow-hidden shadow-md shadow-indigo-500/10">
                    <div class="p-6 border-b border-black/10 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold">Preview</div>
                            <div class="text-xs text-gray-500">Klik untuk masuk viewer</div>
                        </div>
                        <a href="/mading-viewer" class="text-xs px-4 py-2 rounded-full bg-black/10 hover:bg-white/15 transition border border-black/10">
                            Open
                        </a>
                    </div>
                    <a href="/mading-viewer" class="block group">
                        <div class="relative aspect-[4/3] sm:aspect-video bg-[#FDFDFD] overflow-hidden">
                            <!-- Background Grid -->
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik0zOS41IDAgdjQwaDFWMHoiIGZpbGw9InJnYmEoMCwwLDAsMC4wNCkiLz4KPHBhdGggZD0iTTAgMzkuNWg0MHYxaC00MHoiIGZpbGw9InJnYmEoMCwwLDAsMC4wNCkiLz4KPC9zdmc+')] transition-transform duration-[15s] group-hover:scale-125 ease-out origin-center"></div>
                            
                            <!-- Fake Mading Elements Simulation -->
                            <div class="absolute top-[10%] left-[5%] w-32 h-32 md:w-40 md:h-40 bg-yellow-50/95 backdrop-blur-sm rounded-xl md:rounded-2xl shadow-sm border border-yellow-200 p-4 rotate-[-4deg] group-hover:rotate-0 group-hover:scale-105 group-hover:shadow-md transition-all duration-300 z-10">
                                <div class="w-10 h-1.5 md:h-2 bg-yellow-300 rounded-full mb-3"></div>
                                <p class="text-[10px] md:text-xs text-yellow-900 font-extrabold uppercase tracking-wide">Project Ideation</p>
                                <p class="text-[8px] md:text-[10px] text-yellow-800/80 mt-1.5 leading-relaxed font-semibold">Integrasikan komponen premium <br/> glassmorphism UI.</p>
                            </div>

                            <div class="absolute bottom-[-10%] right-[15%] w-36 h-28 md:w-48 md:h-32 bg-emerald-50/95 backdrop-blur-sm rounded-xl md:rounded-2xl shadow-sm border border-emerald-200 p-4 rotate-[6deg] group-hover:rotate-2 group-hover:-translate-y-2 group-hover:shadow-md transition-all duration-300 delay-75 z-20">
                                <div class="w-12 h-1.5 md:h-2 bg-emerald-300 rounded-full mb-3"></div>
                                <p class="text-[10px] md:text-xs text-emerald-900 font-extrabold uppercase tracking-wide">Weekly Sync</p>
                                <p class="text-[8px] md:text-[10px] text-emerald-800/80 mt-1.5 leading-relaxed font-semibold">Review feedback untuk modul Mading interaktif hari ini.</p>
                            </div>

                            <!-- Fake Image Card -->
                            <div class="absolute top-[20%] right-[5%] w-24 h-28 md:w-32 md:h-36 bg-white/95 backdrop-blur-sm rounded-xl md:rounded-2xl shadow-sm border border-gray-200 p-2 md:p-2.5 rotate-[12deg] group-hover:rotate-[8deg] group-hover:scale-105 group-hover:shadow-md transition-all duration-300 delay-150 z-10">
                                <div class="w-full h-14 md:h-20 bg-gradient-to-tr from-indigo-200 to-pink-200 rounded-lg md:rounded-xl mb-2 overflow-hidden relative">
                                    <div class="absolute inset-0 bg-white/20"></div>
                                </div>
                                <p class="text-[8px] md:text-[10px] text-gray-700 font-extrabold text-center uppercase tracking-wider">UI Ref</p>
                            </div>

                            <!-- CTA Overlay -->
                            <div class="absolute inset-0 bg-white/20 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-30 flex flex-col items-center justify-center">
                                <div class="px-6 py-3 rounded-full bg-black text-white font-bold text-xs shadow-xl flex items-center gap-2 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 shadow-black/20">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Jelajahi Mading Publik
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-black/5 py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-gray-500">
            <p>&copy; 2026 Kurolabs.</p>
            <div class="flex flex-wrap gap-6 justify-center">
                <a href="/galeri" class="hover:text-gray-600 transition-colors">Galeri</a>
                <a href="/jasa-website" class="hover:text-gray-600 transition-colors">Jasa Website</a>
                <a href="/about" class="hover:text-gray-600 transition-colors">About</a>
            </div>
        </div>
    </footer>
    <script>
        (async function setupDashboardNav() {
            const el = document.getElementById('nav-dashboard');
            if (!el) return;

            const token = localStorage.getItem('kurolabs_token');
            if (!token) return;

            try {
                const res = await fetch('/api/auth/me', {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || json?.success === false) return;

                const slug = json?.data?.role?.slug;
                if (slug === 'admin') {
                    el.href = '/admin';
                    el.textContent = 'Admin Dashboard';
                } else {
                    el.href = '/dashboard';
                    el.textContent = 'Dashboard';
                }
                el.classList.remove('hidden');
            } catch (e) {}
        })();
    </script>
</body>
</html>

