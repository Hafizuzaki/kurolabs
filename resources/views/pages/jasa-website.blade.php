<!DOCTYPE html>
<html lang="id"  class="scroll-smooth">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Jasa Pembuatan Website</title>
    <meta name="description" content="Jasa pembuatan website profesional: company profile, landing page, dan aplikasi web modern. Tim Kurolabs siap membantu dari konsep hingga deployment.">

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
        <div class="ambient-orb bg-emerald-600/30 w-[560px] h-[560px] top-[-160px] right-[-120px]"></div>
        <div class="ambient-orb bg-blue-600/25 w-[520px] h-[520px] top-[38%] left-[-200px]"></div>
        <div class="ambient-orb bg-violet-600/25 w-[440px] h-[440px] bottom-[-100px] right-[20%]"></div>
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
                <a href="/galeri" class="text-sm font-medium text-gray-600 hover:text-black transition-all">Galeri</a>
                <a href="/jasa-website" class="text-sm font-medium text-black">Jasa Website</a>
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
        <div class="max-w-5xl mx-auto px-6">
            <div class="acrylic-panel rounded-2xl p-8 md:p-12 relative overflow-hidden border border-black/10 mb-10">
                <div class="absolute top-[-50%] left-[-10%] w-[150%] h-[200%] bg-gradient-to-b from-white/5 to-transparent rotate-12 pointer-events-none"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/15 rounded-full blur-[80px]"></div>

                <div class="relative z-10 text-center">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-kurogreen/20 border border-emerald-500/25 text-emerald-400 text-xs font-semibold uppercase tracking-wider mb-6">
                        Web Development
                    </div>
                    <div class="w-24 h-24 mx-auto bg-white/50 rounded-full flex items-center justify-center mb-8 border border-white shadow-xl shadow-black/5 hover:scale-110 hover:-translate-y-1 transition-all duration-300 backdrop-blur-sm group">
                        <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-14 w-auto drop-shadow-sm group-hover:drop-shadow-lg transition-all" />
                    </div>

                    <h1 class="text-3xl md:text-5xl font-bold mb-5 tracking-tight">
                        Jasa <span class="text-kurogreen">Pembuatan Website</span>
                    </h1>
                    <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto mb-8 font-light">
                        Kami membantu brand, UMKM, dan tim internal membangun situs yang cepat, aman, dan enak dipakai — dari halaman promosi sederhana hingga panel admin dan integrasi API.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="https://wa.me/6282288146827" target="_blank" rel="noopener noreferrer" class="px-6 py-3 rounded-full bg-gradient-to-r from-emerald-500 to-cyan-600 text-black font-semibold hover:opacity-90 transition-opacity shadow-sm">
                            Konsultasi proyek
                        </a>
                        <a href="/about" class="px-6 py-3 rounded-full bg-black/10 border border-black/10 text-black font-semibold hover:bg-white/15 transition">
                            Kenali Kurolabs
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
                <div class="acrylic-panel rounded-2xl p-6 border border-black/10">
                    <div class="text-sm font-semibold text-black mb-2">Company profile &amp; portofolio</div>
                    <p class="text-sm text-gray-500 leading-relaxed">Situs perusahaan dengan struktur jelas, SEO dasar, dan tampilan yang selaras dengan identitas visual Anda.</p>
                </div>
                <div class="acrylic-panel rounded-2xl p-6 border border-black/10">
                    <div class="text-sm font-semibold text-black mb-2">Landing page &amp; kampanye</div>
                    <p class="text-sm text-gray-500 leading-relaxed">Halaman fokus konversi untuk produk, event, atau lead generation dengan performa ringan di mobile.</p>
                </div>
                <div class="acrylic-panel rounded-2xl p-6 border border-black/10">
                    <div class="text-sm font-semibold text-black mb-2">Web app &amp; dashboard</div>
                    <p class="text-sm text-gray-500 leading-relaxed">Aplikasi berbasis browser: autentikasi, CRUD, laporan, dan integrasi layanan pihak ketiga sesuai kebutuhan.</p>
                </div>
                <div class="acrylic-panel rounded-2xl p-6 border border-black/10">
                    <div class="text-sm font-semibold text-black mb-2">Maintenance &amp; iterasi</div>
                    <p class="text-sm text-gray-500 leading-relaxed">Pembaruan konten, patch keamanan, penyesuaian fitur, dan dukungan setelah go-live.</p>
                </div>
            </div>

            <div class="acrylic-panel rounded-2xl p-8 border border-black/10 mb-10">
                <h2 class="text-xl font-bold mb-6 text-center">Alur kerja singkat</h2>
                <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-left text-sm">
                    <li class="rounded-2xl bg-black/5 border border-black/10 p-4">
                        <span class="text-emerald-400 font-bold">1.</span>
                        <span class="text-gray-700 font-medium"> Discovery</span>
                        <p class="text-gray-500 mt-1 text-xs">Kebutuhan, audiens, dan referensi visual.</p>
                    </li>
                    <li class="rounded-2xl bg-black/5 border border-black/10 p-4">
                        <span class="text-emerald-400 font-bold">2.</span>
                        <span class="text-gray-700 font-medium"> Desain &amp; arsitektur</span>
                        <p class="text-gray-500 mt-1 text-xs">Wireframe, UI, dan struktur data.</p>
                    </li>
                    <li class="rounded-2xl bg-black/5 border border-black/10 p-4">
                        <span class="text-emerald-400 font-bold">3.</span>
                        <span class="text-gray-700 font-medium"> Development</span>
                        <p class="text-gray-500 mt-1 text-xs">Implementasi, review, dan perbaikan.</p>
                    </li>
                    <li class="rounded-2xl bg-black/5 border border-black/10 p-4">
                        <span class="text-emerald-400 font-bold">4.</span>
                        <span class="text-gray-700 font-medium"> Launch</span>
                        <p class="text-gray-500 mt-1 text-xs">Deploy, monitoring, dan dokumentasi.</p>
                    </li>
                </ol>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/" class="px-6 py-3 rounded-full bg-white text-black font-semibold hover:bg-gray-200 transition text-center">
                    Kembali ke Home
                </a>
                <a href="/mading" class="px-6 py-3 rounded-full bg-black/10 border border-black/10 text-black font-semibold hover:bg-white/15 transition text-center">
                    Lihat Mading
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-black/5 py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-gray-500">
            <p>&copy; 2026 Kurolabs.</p>
            <div class="flex flex-wrap gap-6 justify-center">
                <a href="/mading" class="hover:text-gray-600 transition-colors">Mading</a>
                <a href="/galeri" class="hover:text-gray-600 transition-colors">Galeri</a>
                <a href="/jasa-website" class="hover:text-gray-600 transition-colors">Jasa Website</a>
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
