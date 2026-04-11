<!DOCTYPE html>
<html lang="en"  class="scroll-smooth">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Collaborative Workspace</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kuro: '#000000',
                        kurogreen: '#7ED956'
                    },
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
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
<body class="bg-[#FAFAFA] text-kuro selection:bg-kurogreen selection:text-black text-gray-900 min-h-screen overflow-x-hidden antialiased selection:bg-kurogreen/30 selection:">

    <!-- Ambient Effects Removed for Clean Aesthetic -->

    <!-- Nav -->
    <header class="fixed top-0 w-full z-50 acrylic-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2 cursor-pointer group" onclick="window.scrollTo(0,0)">
                <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-10 w-auto hover:scale-105 transition-transform drop-shadow-sm" />
                <span class="text-2xl font-bold tracking-wide text-kuro">Kuro<span class="text-kurogreen font-normal">labs</span></span>
            </div>
            
            <nav class="hidden md:flex items-center gap-6 lg:gap-8 bg-transparent px-5 lg:px-6 py-2 rounded-full border border-gray-200 backdrop-blur-md flex-wrap justify-center">
                <a href="/mading" class="text-sm font-semibold text-gray-600 hover:text-kurogreen transition-colors">Mading</a>
                <a href="/galeri" class="text-sm font-semibold text-gray-600 hover:text-kurogreen transition-colors">Galeri</a>
                <a href="/jasa-website" class="text-sm font-semibold text-gray-600 hover:text-kurogreen transition-colors">Jasa Website</a>
                <a href="/about" class="text-sm font-semibold text-gray-600 hover:text-kurogreen transition-colors">About</a>
            </nav>

            <div class="flex items-center gap-4">
                <span id="admin-badge" class="hidden text-xs px-3 py-1 rounded-full bg-kurogreen/10 border border-kurogreen/30 text-green-700 font-bold">Admin Mode</span>
                <a id="nav-signin" href="/login" class="text-sm font-medium text-gray-600 hover:text-black transition-colors hidden sm:block">Sign In</a>
                <a id="nav-dashboard" href="/dashboard" class="hidden px-5 py-2 rounded-full bg-kuro text-white text-sm font-bold hover:bg-gray-800 transition-colors shadow-sm hover:shadow-sm shadow-black/10">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="relative z-10 pt-32 pb-20 lg:pt-48 border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-extrabold tracking-tight mb-6 leading-[1.1] text-kuro">
            Craft your workspace. <br/>
                <span class="text-kurogreen">Beautifully.</span>
            </h1>
            <p class="max-w-2xl mx-auto text-lg md:text-xl text-gray-500 mb-10 font-medium leading-relaxed">
            Lebih dari sekadar workspace. Kelola manajemen proyek, bagikan inspirasi, dan bangun ekosistem kolaboratifmu dalam satu platform yang elegan dan fungsional.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <button id="btn-collab"
                        onclick="handleCollaboration()"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-full border border-kuro bg-kuro text-kurogreen font-bold hover:bg-kurogreen hover:text-kuro flex items-center justify-center gap-2 hover:bg-[#6ec24a] transition-colors shadow-sm hover:shadow-sm hover:-translate-y-1 transform duration-200">
                    Mulai Kolaborasi
                </button>
            </div>
            <div id="admin-home-tools" class="hidden mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/admin" class="px-6 py-3 rounded-full bg-kuro/5 border border-kuro/10 text-gray-700 text-sm font-bold hover:bg-kuro/10 transition">
                    Buka Admin Dashboard
                </a>
                <a href="/admin/mading-canvas" class="px-6 py-3 rounded-full bg-white border border-gray-200 text-kuro text-sm font-bold hover:bg-gray-50 hover:border-kurogreen/30 transition shadow-sm">
                    Edit Layout Mading
                </a>
            </div>
        </div>
    </main>

    <!-- WEB SERVICE PROMO SECTION -->
    <section id="web-service" class="py-20 relative z-10 border-b border-gray-200/50 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="acrylic-panel rounded-2xl p-8 md:p-10 border border-white/50 overflow-hidden relative">
                <div class="absolute top-[-40%] right-[-10%] w-[420px] h-[420px] bg-kurogreen/20 rounded-full blur-[90px] pointer-events-none"></div>
                <div class="absolute bottom-[-45%] left-[-5%] w-[380px] h-[380px] bg-gray-400/10 rounded-full blur-[90px] pointer-events-none"></div>

                <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-kurogreen/10 border border-kurogreen/30 text-green-700 text-xs font-bold uppercase tracking-wider mb-4">
                            Promo Layanan
                        </div>
                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-4 text-kuro">
                            Butuh Website Profesional untuk Bisnis Anda?
                        </h2>
                        <p class="text-gray-600 text-base md:text-lg leading-relaxed font-medium">
                            Kurolabs siap bantu dari perencanaan, desain, development, hingga launching.
                            Cocok untuk company profile, landing page, hingga web app custom.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3 w-full lg:w-auto">
                        <a href="/jasa-website" class="px-6 py-3 rounded-full bg-white border border-gray-200 text-kuro font-bold hover:border-kurogreen/50 transition duration-300 text-center whitespace-nowrap shadow-sm">
                            Lihat Detail Jasa
                        </a>
                        <a href="https://wa.me/6282288146827" target="_blank" rel="noopener noreferrer" class="px-6 py-3 rounded-full bg-kuro text-white font-bold hover:bg-gray-800 transition-colors shadow-sm text-center whitespace-nowrap">
                            Konsultasi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MADING SECTION -->
    <section id="mading" class="py-24 relative z-10 border-b border-gray-200/50 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                <!-- Text Content -->
                <div class="lg:w-1/2 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-kurogreen/10 border border-kurogreen/20 text-green-700 text-xs font-bold uppercase tracking-wider">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        Infinite Canvas
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight text-kuro">Interactive <span class="text-kurogreen">Mading</span></h2>
                    <p class="text-gray-500 text-lg leading-relaxed font-medium">
                        Kanvas tanpa batas tempat Anda dapat meletakkan sticky notes, menggambar ide, dan menempelkan cerita inspiratif secara *real-time*. Layaknya papan mading di dunia nyata, dengan sentuhan magis glassmorphism yang clean.
                    </p>
                    <ul class="space-y-4 pt-4">
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <div class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-kurogreen shadow-sm">✓</div>
                            Real-time Sync dengan WebSocket
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <div class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-kuro shadow-sm">✓</div>
                            Drag & Drop Sticky Notes, Gambar, Teks
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <div class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-400 shadow-sm">✓</div>
                            Multi-user Collaboration
                        </li>
                    </ul>
                </div>

                <!-- Simulation Board -->
                <div class="lg:w-1/2 relative w-full aspect-square md:aspect-video lg:aspect-square acrylic-panel rounded-2xl overflow-hidden shadow-sm group">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik0zOS41IDAgdjQwaDFWMHoiIGZpbGw9InJnYmEoMCwwLDAsMC4wNCkiLz4KPHBhdGggZD0iTTAgMzkuNWg0MHYxaC00MHoiIGZpbGw9InJnYmEoMCwwLDAsMC4wNCkiLz4KPC9zdmc+')]"></div>
                    
                    <!-- Mouse Cursor Simulation -->
                    <div class="absolute top-[30%] left-[40%] text-kuro animate-float z-50 pointer-events-none drop-shadow-sm" style="animation-duration: 4s;">
                        <svg class="w-6 h-6 rotate-[-15deg] fill-kurogreen" viewBox="0 0 24 24"><path d="M4 2.69127L20.8996 11.1411L13.1654 12.8227L10.3734 21.0537L4 2.69127Z" stroke="#111" stroke-width="2" stroke-linejoin="round"/></svg>
                        <div class="ml-4 mt-1 bg-kuro border border-white text-white px-2 py-0.5 rounded text-[10px] font-bold shadow-md">Admin</div>
                    </div>

                    <!-- Note 1 -->
                    <div class="absolute top-12 left-12 w-40 h-40 bg-kurogreen/10 backdrop-blur-md rounded-2xl shadow-sm border border-kurogreen/30 p-4 rotate-[-4deg] group-hover:rotate-0 transition-all duration-500 ease-out cursor-pointer hover:scale-105 hover:z-20">
                        <div class="h-2 w-12 bg-kurogreen/80 rounded-full mb-3"></div>
                        <div class="text-green-900 text-sm font-bold">Idea for new dashboard UI! ✨</div>
                    </div>

                    <!-- Note 2 -->
                    <div class="absolute bottom-16 left-20 w-48 h-36 bg-gray-100/80 backdrop-blur-md rounded-2xl shadow-sm border border-gray-300 p-4 rotate-[6deg] group-hover:rotate-0 transition-all duration-500 ease-out cursor-pointer hover:scale-105 hover:z-20">
                        <p class="text-kuro text-xs leading-relaxed font-bold">Meeting jam 3 sore untuk bahas Next.js migration ya.</p>
                        <div class="absolute bottom-3 right-3 w-6 h-6 rounded-full bg-kuro flex justify-center items-center text-white font-bold text-[10px]">A</div>
                    </div>

                    <!-- Image / Story item -->
                    <div class="absolute top-20 right-10 w-48 h-56 acrylic-card rounded-2xl p-2 rotate-2 group-hover:-rotate-2 transition-all duration-500 ease-out cursor-pointer hover:scale-105 hover:z-20 shadow-md">
                        <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=400&auto=format&fit=crop" class="w-full h-32 object-cover rounded-full mb-2" alt="Design inspo">
                        <p class="text-kuro text-xs font-extrabold px-2 mt-1">Design Inspiration</p>
                        <p class="text-gray-500 text-[10px] px-2 font-medium mt-0.5">Uploaded by user_01</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI SECTION -->
    <section id="gallery" class="py-24 relative z-10 border-b border-gray-200/50 scroll-mt-20 bg-gradient-to-b from-transparent to-gray-100/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/5 border border-black/10 text-kuro text-xs font-bold uppercase tracking-wider mb-4">
                    Visual Showcase
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4 text-kuro">Art <span class="text-gray-400">Gallery</span></h2>
                <p class="max-w-xl mx-auto text-gray-500 font-medium text-lg">
                    Ruang pamer karya dan aset digital. Upload, kurasi, dan dapatkan inspirasi dari member Kurolabs lainnya.
                </p>
            </div>

            <!-- Dynamic Gallery Grid — filled by JS from API -->
            <div id="galeri-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Skeleton loaders while fetching -->
                <div class="acrylic-card rounded-2xl overflow-hidden flex flex-col h-full animate-pulse">
                    <div class="aspect-[4/3] w-full bg-gray-200"></div>
                    <div class="p-5 space-y-3"><div class="h-4 bg-gray-200 rounded w-2/3"></div><div class="h-3 bg-gray-100 rounded w-1/3"></div></div>
                </div>
                <div class="acrylic-card rounded-2xl overflow-hidden flex flex-col h-full animate-pulse">
                    <div class="aspect-[4/3] w-full bg-gray-200"></div>
                    <div class="p-5 space-y-3"><div class="h-4 bg-gray-200 rounded w-2/3"></div><div class="h-3 bg-gray-100 rounded w-1/3"></div></div>
                </div>
                <div class="acrylic-card rounded-2xl overflow-hidden flex flex-col h-full animate-pulse">
                    <div class="aspect-[4/3] w-full bg-gray-200"></div>
                    <div class="p-5 space-y-3"><div class="h-4 bg-gray-200 rounded w-2/3"></div><div class="h-3 bg-gray-100 rounded w-1/3"></div></div>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                <a href="/galeri" class="inline-flex items-center gap-2 text-kuro font-bold hover:text-kurogreen transition-colors group">
                    Eksplor Galeri Lainnya
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-32 relative z-10 scroll-mt-10">
        <div class="max-w-5xl mx-auto px-6">
            <div class="acrylic-panel rounded-2xl p-10 md:p-16 text-center relative overflow-hidden bg-white/80 shadow-sm border-white">
                <!-- Inner Glow for About Card -->
                <div class="absolute top-[-50%] left-[-10%] w-[150%] h-[200%] bg-gradient-to-b from-gray-100/50 to-transparent rotate-12 pointer-events-none"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-kurogreen/10 rounded-full blur-[80px]"></div>

                <div class="relative z-10">
                    <div class="w-24 h-24 mx-auto bg-white/50 rounded-full flex items-center justify-center mb-8 border border-white shadow-xl shadow-black/5 hover:scale-110 hover:-translate-y-1 transition-all duration-300 backdrop-blur-sm group">
                        <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-14 w-auto drop-shadow-sm group-hover:drop-shadow-lg transition-all" />
                    </div>
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-6 tracking-tight text-kuro">Supported by <span class="text-kurogreen">Kurolabs</span></h2>
                    
                    <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto mb-12 font-medium">
                    Kurolabs hadir sebagai infrastruktur digital di balik berbagai inisiatif kreatif. Melalui sentuhan desain yang <span class="font-bold text-kuro">clean</span> dan minimalis, kami memastikan setiap gagasan dan karya dapat dibagikan secara optimal dalam ekosistem yang fungsional dan memukau.
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-12 border-t border-gray-200 pt-12 text-left">
                        <div>
                            <div class="text-4xl font-black text-kuro mb-1">3</div>
                            <div class="text-sm text-gray-500 font-bold uppercase tracking-wider">Distinct Roles</div>
                        </div>
                        <div class="w-px h-12 bg-gray-200 hidden sm:block"></div>
                        <div>
                            <div class="text-4xl font-black text-kuro mb-1">100%</div>
                            <div class="text-sm text-gray-500 font-bold uppercase tracking-wider">Real-time Sync</div>
                        </div>
                        <div class="w-px h-12 bg-gray-200 hidden sm:block"></div>
                        <div>
                            <div class="text-4xl font-black text-kurogreen mb-1">0</div>
                            <div class="text-sm text-gray-500 font-bold uppercase tracking-wider">Boring UIs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-200 pt-16 pb-8 relative z-10 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
                <div class="flex items-center gap-2">
                    <img src="/images/kurolabs_logo.png" alt="Kurolabs Logo" class="h-6 w-auto" />
                    <span class="text-xl font-bold tracking-wide text-kuro">Kuro<span class="text-gray-400 font-normal">labs</span></span>
                </div>
                <div class="flex gap-6">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-kuro hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:text-kuro hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs font-bold text-gray-400">
                <p>&copy; 2026 Kurolabs. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-kuro transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-kuro transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 md:p-8" style="background: rgba(0,0,0,0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);">
        <!-- Close button -->
        <button onclick="closeLightbox()" class="absolute top-6 right-6 w-10 h-10 rounded-full bg-white/80 backdrop-blur-md border border-white flex items-center justify-center text-kuro hover:bg-white transition-all z-50 shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>

        <!-- Content Card -->
        <div id="lightbox-card" class="relative w-full max-w-3xl max-h-[90vh] rounded-3xl overflow-hidden bg-white/70 backdrop-blur-2xl border border-white shadow-2xl flex flex-col" style="transform: scale(0.9); opacity: 0; transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);">
            <!-- Image -->
            <div class="relative w-full flex-shrink-0 bg-gray-100">
                <img id="lightbox-img" src="" alt="" class="w-full max-h-[70vh] object-contain" />
            </div>
            <!-- Info Bar -->
            <div class="p-5 bg-white/90 backdrop-blur-xl border-t border-gray-100 flex items-center justify-between gap-4">
                <div>
                    <h3 id="lightbox-title" class="font-extrabold text-lg text-kuro"></h3>
                    <span id="lightbox-author" class="text-xs font-medium text-gray-500 flex items-center gap-1.5 mt-1">
                        <span class="w-2 h-2 rounded-full bg-kurogreen"></span>
                        <span id="lightbox-author-name"></span>
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="/galeri" class="text-xs font-bold px-5 py-2 rounded-full bg-kurogreen text-kuro hover:bg-kurogreen/80 transition shadow-sm">Buka Galeri</a>
                    <button onclick="closeLightbox()" class="text-xs font-bold px-5 py-2 rounded-full bg-kuro text-white hover:bg-gray-800 transition shadow-sm">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        /* ===== Lightbox ===== */
        function openLightbox(src, title, author) {
            const box = document.getElementById('lightbox');
            const card = document.getElementById('lightbox-card');
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-img').alt = title;
            document.getElementById('lightbox-title').textContent = title;
            document.getElementById('lightbox-author-name').textContent = author;

            box.classList.remove('hidden');
            box.classList.add('flex');
            document.body.style.overflow = 'hidden';

            // Trigger enter animation
            requestAnimationFrame(() => {
                card.style.transform = 'scale(1)';
                card.style.opacity = '1';
            });
        }

        function closeLightbox() {
            const box = document.getElementById('lightbox');
            const card = document.getElementById('lightbox-card');
            card.style.transform = 'scale(0.9)';
            card.style.opacity = '0';
            setTimeout(() => {
                box.classList.add('hidden');
                box.classList.remove('flex');
                document.body.style.overflow = '';
            }, 300);
        }

        // Close on backdrop click
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) closeLightbox();
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>

    <script>
        /* ===== Dynamic Gallery Loader ===== */
        (async function loadWelcomeGaleri() {
            const grid = document.getElementById('galeri-grid');
            if (!grid) return;

            try {
                const res = await fetch('/api/public/galeri');
                const json = await res.json();

                if (!json.success || !Array.isArray(json.data) || json.data.length === 0) {
                    grid.innerHTML = `
                        <div class="col-span-full text-center py-16">
                            <div class="text-gray-400 text-lg font-semibold mb-2">Belum ada karya di galeri</div>
                            <p class="text-gray-400 text-sm">Upload karya pertamamu lewat Dashboard!</p>
                        </div>
                    `;
                    return;
                }

                // Sort by created_at ascending (oldest first) and take only first 3
                const items = json.data
                    .sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
                    .slice(0, 3);

                function escHtml(str) {
                    const d = document.createElement('div');
                    d.textContent = str || '';
                    return d.innerHTML;
                }

                // file_path from storage
                function imgSrc(item) {
                    if (!item.file_path) return '';
                    // If already absolute URL
                    if (item.file_path.startsWith('http')) return item.file_path;
                    // Else assume it's stored in /storage/
                    return '/storage/' + item.file_path;
                }

                grid.innerHTML = items.map(item => {
                    const src = imgSrc(item);
                    const title = escHtml(item.title || '(Tanpa Judul)');
                    const author = escHtml(item.user?.name || 'Anonim');
                    const isImage = (item.file_type || '').startsWith('image');

                    return `
                        <div class="acrylic-card rounded-2xl overflow-hidden group flex flex-col h-full">
                            <div class="aspect-[4/3] w-full overflow-hidden relative bg-gray-100">
                                <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors z-10"></div>
                                ${isImage
                                    ? `<img src="${src}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" alt="${title}" loading="lazy">`
                                    : `<div class="w-full h-full flex items-center justify-center text-gray-400">
                                         <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                       </div>`
                                }
                            </div>
                            <div class="p-5 relative z-20 bg-white/80 backdrop-blur-xl border-t border-gray-100 mt-auto flex-grow">
                                <h3 class="font-extrabold text-lg mb-1 text-kuro">${title}</h3>
                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-xs font-medium text-gray-500 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-kurogreen shadow-sm"></span> ${author}
                                    </span>
                                    <button onclick="openLightbox('${src}', '${title}', '${author}')" class="text-xs font-bold px-4 py-1.5 rounded-full bg-kuro text-white hover:bg-gray-800 transition shadow-sm">Lihat</button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

            } catch (e) {
                console.error('Failed to load gallery:', e);
                grid.innerHTML = `
                    <div class="col-span-full text-center py-16">
                        <div class="text-gray-400 text-lg font-semibold mb-2">Gagal memuat galeri</div>
                        <p class="text-gray-400 text-sm">Coba muat ulang halaman.</p>
                    </div>
                `;
            }
        })();
    </script>

    <script>
        async function handleCollaboration() {
            const token = localStorage.getItem('kurolabs_token');
            // Default: viewer/guest should go to registration
            let target = '/register';

            if (!token) {
                window.location.href = target;
                return;
            }

            try {
                const res = await fetch('/api/auth/me', {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || json?.success === false) {
                    window.location.href = target;
                    return;
                }

                const role = json?.data?.role?.slug;
                if (role === 'admin') target = '/admin';
                if (role === 'user') target = '/dashboard';
                // role viewer => keep /register
            } catch (e) {
                // keep /register
            }

            window.location.href = target;
        }

        async function setupNavForSession() {
            const dashboard = document.getElementById('nav-dashboard');
            const signin = document.getElementById('nav-signin');
            const badge = document.getElementById('admin-badge');
            const tools = document.getElementById('admin-home-tools');

            const token = localStorage.getItem('kurolabs_token');
            if (!token) {
                dashboard.classList.add('hidden');
                signin.classList.remove('hidden');
                return;
            }

            try {
                const res = await fetch('/api/auth/me', {
                    headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || json?.success === false) {
                    dashboard.classList.add('hidden');
                    signin.classList.remove('hidden');
                    return;
                }

                const role = json?.data?.role?.slug;
                // Viewer & guest: no Dashboard in nav (only user + admin)
                if (role === 'viewer' || !role) {
                    dashboard.classList.add('hidden');
                    signin.classList.add('hidden');
                    return;
                }

                if (role === 'admin') {
                    badge.classList.remove('hidden');
                    tools.classList.remove('hidden');
                    signin.classList.add('hidden');
                    dashboard.classList.remove('hidden');
                    dashboard.textContent = 'Admin Dashboard';
                    dashboard.href = '/admin';
                    return;
                }

                if (role === 'user') {
                    signin.classList.add('hidden');
                    dashboard.classList.remove('hidden');
                    dashboard.textContent = 'Dashboard';
                    dashboard.href = '/dashboard';
                }
            } catch (e) {
                dashboard.classList.add('hidden');
                signin.classList.remove('hidden');
            }
        }

        setupNavForSession();
    </script>
</body>
</html>
