<!DOCTYPE html>
<html lang="id"  class="scroll-smooth">>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurolabs — Sign In</title>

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
        <div class="ambient-orb bg-indigo-600/35 w-[540px] h-[540px] top-[-160px] left-[-160px]"></div>
        <div class="ambient-orb bg-purple-600/35 w-[700px] h-[700px] top-[35%] right-[-280px]"></div>
        <div class="ambient-orb bg-pink-600/25 w-[450px] h-[450px] bottom-[-110px] left-[28%]"></div>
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
        <div class="max-w-xl mx-auto px-6">
            <div class="acrylic-panel rounded-2xl p-8 md:p-10 border border-black/10">
                <div class="mb-8 text-center">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold uppercase tracking-wider">
                        Sign In
                    </div>
                    <h1 class="text-3xl md:text-4xl font-extrabold mt-4">
                        Welcome back to <span class="text-kurogreen">Kurolabs</span>
                    </h1>
                    <p class="text-sm text-gray-500 mt-3">
                        Login menggunakan akun yang sudah terdaftar. (JWT akan disimpan di browser untuk kebutuhan API.)
                    </p>
                </div>

                <form id="login-form" class="space-y-4" autocomplete="on">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" for="email">Email</label>
                        <input id="email" name="email" type="email" required
                               class="w-full rounded-2xl bg-black/5 border border-black/10 px-4 py-3 text-black outline-none focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500/40"
                               placeholder="you@example.com" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2" for="password">Password</label>
                        <input id="password" name="password" type="password" required
                               class="w-full rounded-2xl bg-black/5 border border-black/10 px-4 py-3 text-black outline-none focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500/40"
                               placeholder="••••••••" />
                    </div>

                    <button id="btn-login" type="submit"
                            class="w-full px-6 py-3.5 rounded-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-black font-semibold hover:opacity-90 transition-opacity shadow-sm disabled:opacity-60 disabled:cursor-not-allowed">
                        Sign In
                    </button>

                    <div id="login-error" class="hidden mt-3 text-sm text-red-300 bg-red-500/10 border border-red-500/20 rounded-2xl p-4"></div>
                    <div id="login-ok" class="hidden mt-3 text-sm text-emerald-200 bg-kurogreen/20 border border-emerald-500/20 rounded-2xl p-4"></div>
                </form>

                <div class="mt-8 pt-6 border-t border-black/10 text-xs text-gray-500">
                    Tips: kalau mau pakai token ini untuk request manual, ambil dari <span class="text-gray-600">localStorage</span> key <span class="text-gray-600">kurolabs_token</span>.
                </div>
            </div>
        </div>
    </main>

    <script>
        const form = document.getElementById('login-form');
        const btn = document.getElementById('btn-login');
        const errBox = document.getElementById('login-error');
        const okBox = document.getElementById('login-ok');

        function showError(message) {
            okBox.classList.add('hidden');
            errBox.textContent = message;
            errBox.classList.remove('hidden');
        }

        function showOk(message) {
            errBox.classList.add('hidden');
            okBox.textContent = message;
            okBox.classList.remove('hidden');
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errBox.classList.add('hidden');
            okBox.classList.add('hidden');

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            if (!email || !password) return showError('Email dan password wajib diisi.');

            btn.disabled = true;
            btn.textContent = 'Signing in…';

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email, password }),
                });

                const json = await res.json().catch(() => ({}));
                if (!res.ok || json?.success === false) {
                    const msg = json?.message || (json?.errors ? Object.values(json.errors).flat().join(' ') : null) || 'Login gagal.';
                    return showError(msg);
                }

                const token = json?.data?.token || json?.token || json?.access_token || json?.data?.access_token;
                if (token) {
                    localStorage.setItem('kurolabs_token', token);
                }

                // Redirect by role (prefer login response, fallback to /auth/me)
                let target = '/register';
                const roleFromLogin = json?.data?.user?.role?.slug;
                if (roleFromLogin === 'admin') target = '/admin';
                if (roleFromLogin === 'user') target = '/dashboard';
                if (roleFromLogin === 'viewer') target = '/register';

                // Fallback if role not present in login response
                if (roleFromLogin !== 'admin' && roleFromLogin !== 'user' && roleFromLogin !== 'viewer') {
                    try {
                        const meRes = await fetch('/api/auth/me', {
                            headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
                        });
                        const meJson = await meRes.json().catch(() => ({}));
                        const meRole = meJson?.data?.role?.slug;
                        if (meRes.ok && meJson?.success !== false && meRole === 'admin') target = '/admin';
                        else if (meRes.ok && meJson?.success !== false && meRole === 'user') target = '/dashboard';
                        else if (meRes.ok && meJson?.success !== false && meRole === 'viewer') target = '/register';
                    } catch (e) {}
                }

                showOk(`Login berhasil. Mengarahkan ke ${target === '/admin' ? 'Admin' : 'Dashboard'}…`);
                setTimeout(() => { window.location.href = target; }, 700);
            } catch (err) {
                console.error(err);
                showError('Terjadi error saat login. Coba lagi.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Sign In';
            }
        });
    </script>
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
                } else if (slug === 'user') {
                    el.href = '/dashboard';
                    el.textContent = 'Dashboard';
                } else {
                    return;
                }
                el.classList.remove('hidden');
            } catch (e) {}
        })();
    </script>
</body>
</html>

