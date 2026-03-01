<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Farmer Marketplace') }} - Farm Fresh to Your Door</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            startup: '#10b981',
                            dark: '#059669',
                        },
                        obsidian: {
                            startup: '#0f172a',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Fraunces', 'serif'],
                    },
                    borderRadius: {
                        'startup': '16px',
                    },
                    boxShadow: {
                        'premium': '0 20px 40px -15px rgba(0,0,0,0.1)',
                    }
                }
            }
        }
    </script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- CSS -->
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-[#064e3b] min-h-screen antialiased overflow-x-hidden p-4 md:p-8;
                background: radial-gradient(circle at top right, #065f46, #064e3b);
            }
            h1, h2, h3, .serif {
                @apply font-serif font-bold text-slate-800;
            }
        }
        @layer components {
            .app-container {
                @apply bg-white rounded-[40px] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.3)] min-h-[90vh] flex flex-col overflow-hidden mx-auto max-w-[1440px];
            }
            .sidebar-link {
                @apply flex items-center gap-3 px-4 py-3 text-slate-600 font-medium rounded-xl transition-all hover:bg-slate-50 hover:text-emerald-startup;
            }
            .filter-checkbox {
                @apply w-5 h-5 rounded border-slate-300 text-emerald-startup focus:ring-emerald-startup transition-all cursor-pointer;
            }
        }
    </style>
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Main Content Area -->
        <main class="flex-grow">
            @yield('content')
        </main>
    </div>

    <!-- Small footer outside container for legal/etc -->
    <div class="mt-8 text-center text-emerald-100/40 text-xs font-semibold tracking-widest uppercase">
        &copy; 2024 FARMERDIRECT. CONNECTING SOOTS TO TABLES.
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            once: true
        });

        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 80) {
                navbar.classList.add('navbar-scrolled', 'h-[70px]');
                navbar.classList.remove('h-20');
            } else {
                navbar.classList.remove('navbar-scrolled', 'h-[70px]');
                navbar.classList.add('h-20');
            }
        });
    </script>
</body>
</html>
