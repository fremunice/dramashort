<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="/favicon.png">
    <title>@yield('title', 'DramaShort - Nonton Drama Pendek Gratis')</title>
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(var(--background))',
                        foreground: 'hsl(var(--foreground))',
                        primary: {
                            DEFAULT: 'hsl(var(--primary))',
                            foreground: 'hsl(var(--primary-foreground))',
                        },
                        secondary: {
                            DEFAULT: 'hsl(var(--secondary))',
                            foreground: 'hsl(var(--secondary-foreground))',
                        },
                        muted: {
                            DEFAULT: 'hsl(var(--muted))',
                            foreground: 'hsl(var(--muted-foreground))',
                        },
                        accent: {
                            DEFAULT: 'hsl(var(--accent))',
                            foreground: 'hsl(var(--accent-foreground))',
                        },
                        card: {
                            DEFAULT: 'hsl(var(--card))',
                            foreground: 'hsl(var(--card-foreground))',
                        },
                        border: 'hsl(var(--border))',
                        ring: 'hsl(var(--ring))',
                    },
                    fontFamily: {
                        display: ['Outfit', 'system-ui', 'sans-serif'],
                        sans: ['Outfit', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- HLS.js for video -->
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
    @viteReactRefresh
    @vite(['resources/js/react.tsx', 'resources/js/detail.tsx', 'resources/js/watch.tsx'])
    <style>
        :root {
            --background: 40 15% 5%;
            --foreground: 0 0% 96%;
            --card: 40 15% 9%;
            --card-foreground: 0 0% 96%;
            --popover: 40 15% 7%;
            --popover-foreground: 0 0% 96%;
            --primary: 45 100% 50%;
            --primary-foreground: 0 0% 100%;
            --secondary: 40 100% 40%;
            --secondary-foreground: 0 0% 100%;
            --muted: 40 15% 15%;
            --muted-foreground: 40 10% 55%;
            --accent: 200 100% 55%;
            --accent-foreground: 0 0% 100%;
            --destructive: 0 84% 60%;
            --destructive-foreground: 0 0% 100%;
            --border: 40 15% 18%;
            --input: 40 15% 18%;
            --ring: 45 100% 50%;
            --radius: 1rem;
            --gradient-primary: linear-gradient(135deg, hsl(45, 100%, 55%) 0%, hsl(40, 100%, 45%) 50%, hsl(35, 100%, 40%) 100%);
            --gradient-card: linear-gradient(145deg, hsl(40, 15%, 11%) 0%, hsl(40, 15%, 7%) 100%);
            --gradient-glow: radial-gradient(ellipse at center, hsl(45, 100%, 50%, 0.12) 0%, transparent 70%);
            --gradient-hero: linear-gradient(180deg, hsl(40, 15%, 5%) 0%, hsl(45, 30%, 9%) 50%, hsl(40, 15%, 5%) 100%);
            --shadow-card: 0 8px 32px -8px hsl(45, 100%, 40%, 0.25);
            --shadow-glow: 0 0 40px hsl(45, 100%, 50%, 0.3);
        }

        [x-cloak] { display: none !important; }

        * { border-color: hsl(var(--border)); }

        body {
            background-color: hsl(var(--background));
            color: hsl(var(--foreground));
            font-family: 'Outfit', system-ui, sans-serif;
            background-image: var(--gradient-hero);
            background-attachment: fixed;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', system-ui, sans-serif;
        }

        .glass {
            background: hsl(var(--card) / 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid hsl(var(--border) / 0.5);
        }

        .glass-strong {
            background: hsl(var(--card) / 0.8);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid hsl(var(--border) / 0.6);
        }

        .gradient-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-hover {
            transition: all 0.3s ease-out;
        }

        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-card);
        }

        .tag-pill {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            background: hsl(var(--muted) / 0.8);
            color: hsl(var(--muted-foreground));
            transition: all 0.2s;
        }

        .tag-pill:hover {
            background: hsl(var(--primary) / 0.2);
            color: hsl(var(--primary));
        }

        .search-input {
            width: 100%;
            background: hsl(var(--muted) / 0.5);
            border: 1px solid hsl(var(--border) / 0.5);
            border-radius: 1rem;
            padding: 0.75rem 1.25rem;
            color: hsl(var(--foreground));
            outline: none;
            transition: all 0.3s;
        }

        .search-input:focus {
            border-color: hsl(var(--primary) / 0.5);
            box-shadow: 0 0 0 2px hsl(var(--primary) / 0.2);
        }

        .search-input::placeholder {
            color: hsl(var(--muted-foreground));
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .animate-fade-up {
            animation: fadeUp 0.5s ease-out forwards;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animation-delay-100 { animation-delay: 100ms; }
        .animation-delay-200 { animation-delay: 200ms; }
        .animation-delay-300 { animation-delay: 300ms; }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen">

    <!-- Header -->
    <header x-data="{ hide: false }" x-init="hide = window.location.pathname.startsWith('/watch') || window.location.pathname.startsWith('/detail')" x-show="!hide" class="glass sticky top-0 z-50 border-b border-border/50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-2xl font-bold gradient-text font-display">
                    DramaShort
                </a>

                <!-- Right side: Search + Navigation -->
                <div class="flex items-center gap-3">
                    <!-- Desktop Search -->
                    <a href="{{ route('search') }}" class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-muted/50 hover:bg-muted/80 text-muted-foreground hover:text-foreground transition-all duration-200 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <span>Cari drama...</span>
                    </a>

                    <!-- Mobile Search Icon -->
                    <a href="{{ route('search') }}" class="md:hidden p-2 rounded-xl hover:bg-muted/80 text-muted-foreground transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer x-data="{ hide: false }" x-init="hide = window.location.pathname.startsWith('/watch')" x-show="!hide" class="border-t border-border/50 bg-background/80 backdrop-blur-sm">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col items-center justify-center gap-3">
                <p class="text-xs text-muted-foreground/80 text-center font-medium">
                    &copy; {{ date('Y') }} Made by Walaoe
                </p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
