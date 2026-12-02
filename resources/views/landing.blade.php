<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>xplore.in - Explore the World's Largest Nature Reserve</title>
    <!-- Plus Jakarta Sans Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #121312;
            color: #FFFFFF;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
    </style>
</head>
<body class="antialiased min-h-screen bg-[#121312] text-white flex flex-col justify-between">

    <!-- TOP NAVIGATION PERSIS GAMBAR (xplore.in Logo, Menus, Login, Register) -->
    <header class="w-full px-8 py-5 flex items-center justify-between z-30 relative bg-[#121312]">
        <!-- Brand Logo -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white border border-white/20">
                <i class="ti ti-search text-lg"></i>
            </div>
            <a href="/" class="text-xl font-bold tracking-tight text-white hover:opacity-90">
                xplore.in
            </a>
        </div>

        <!-- Center Nav Items -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-300">
            <a href="/" class="text-white hover:text-white transition">Home</a>
            <a href="{{ route('pelanggan.tickets') }}" class="hover:text-white transition">Destinations</a>
            <a href="{{ route('pelanggan.school') }}" class="hover:text-white transition">Tour</a>
            <a href="#about" class="hover:text-white transition">About</a>
            <a href="#contact" class="hover:text-white transition">Contact</a>
        </nav>

        <!-- Right Auth Buttons -->
        <div class="flex items-center gap-3">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-5 py-2 rounded-full text-xs font-semibold text-white bg-white/10 border border-white/20 hover:bg-white/20 transition">
                        Admin Panel
                    </a>
                @else
                    <a href="{{ route('pelanggan.dashboard') }}"
                       class="px-5 py-2 rounded-full text-xs font-semibold text-white bg-white/10 border border-white/20 hover:bg-white/20 transition">
                        Dashboard ({{ Auth::user()->name }})
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full text-xs font-semibold text-gray-400 hover:text-white transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="px-6 py-2 rounded-full text-xs font-semibold text-white border border-white/30 hover:border-white transition">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-6 py-2 rounded-full text-xs font-semibold text-[#121312] bg-[#A3D139] hover:bg-[#b2e442] transition font-bold">
                    Register
                </a>
            @endauth
        </div>
    </header>

    <!-- HERO SECTION PERSIS GAMBAR DENGAN BULATAN HIJAU OLIVE & TEXT -->
    <main class="relative w-full flex-1 flex flex-col justify-center px-8 lg:px-24 pt-6 pb-12 overflow-hidden">
        
        <!-- Large Dark Green/Olive Circles as seen in the exact screenshot -->
        <!-- Left Big Circle behind text -->
        <div class="absolute -left-12 top-2 w-[480px] h-[480px] rounded-full bg-[#465427] opacity-80 pointer-events-none -z-0"></div>
        <!-- Right Circle -->
        <div class="absolute right-12 top-4 w-[340px] h-[340px] rounded-full bg-[#35411d] opacity-60 pointer-events-none -z-0"></div>

        <div class="relative z-10 max-w-4xl mt-4">
            <!-- Small Header with Airplane Icon -->
            <div class="flex items-center gap-2 mb-2">
                <span class="text-2xl lg:text-3xl font-light text-white tracking-wide">Adventure Awaits</span>
                <i class="ti ti-plane text-white text-xl transform rotate-45"></i>
            </div>

            <!-- Main Heading: Explore the World's Largest Nature Reserve -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.15]">
                Explore the <span class="text-[#8FB339]">World's Largest</span><br>
                <span class="text-white">Nature Reserve</span>
            </h1>

            <!-- Subtitle -->
            <p class="mt-4 text-xs sm:text-sm text-gray-300 max-w-lg leading-relaxed font-normal">
                Discover Hidden Gems, Thrilling Escapes, And Unforgettable Journeys Tailored Just For You
            </p>
        </div>

        <!-- SEARCH / BOOKING FILTER BAR PERSIS GAMBAR BAWAH TEKS -->
        <div class="relative z-10 mt-10 max-w-4xl bg-black/40 backdrop-blur-md border border-white/10 rounded-xl p-3 flex flex-col md:flex-row items-center justify-between gap-4">
            
            <!-- Item 1: Where you want to go? -->
            <div class="flex-1 px-4 py-1.5 w-full md:border-r border-white/10">
                <p class="text-[10px] text-gray-400 font-medium">Where you want to go?</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <i class="ti ti-map-pin text-[#A3D139] text-sm"></i>
                    <input type="text" value="Arunachal Pradesh" class="bg-transparent text-xs font-semibold text-white focus:outline-none w-full" readonly>
                </div>
            </div>

            <!-- Item 2: When you want to go? -->
            <div class="flex-1 px-4 py-1.5 w-full md:border-r border-white/10">
                <p class="text-[10px] text-gray-400 font-medium">When you want to go?</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <i class="ti ti-calendar text-[#A3D139] text-sm"></i>
                    <input type="text" value="March 15 - March 28" class="bg-transparent text-xs font-semibold text-white focus:outline-none w-full" readonly>
                </div>
            </div>

            <!-- Item 3: Tour Type -->
            <div class="flex-1 px-4 py-1.5 w-full">
                <p class="text-[10px] text-gray-400 font-medium">Tour Type</p>
                <div class="flex items-center gap-2 mt-0.5">
                    <i class="ti ti-activity text-[#A3D139] text-sm"></i>
                    <span class="text-xs font-semibold text-white">Solo Tour</span>
                </div>
            </div>

            <!-- Button: Explore Now -> -->
            <a href="{{ route('pelanggan.tickets') }}"
               class="w-full md:w-auto px-6 py-3 rounded-lg bg-[#A3D139] hover:bg-[#b2e442] text-[#121312] font-bold text-xs flex items-center justify-center gap-2 transition shrink-0">
                <span>Explore Now</span>
                <i class="ti ti-arrow-right"></i>
            </a>
        </div>
    </main>

    <!-- PHOTO GALLERY GRID PERSIS GAMBAR BAWAH (5 Images Grid: Large Left, 4 Grids Right) -->
    <section class="w-full grid grid-cols-1 md:grid-cols-12 gap-1.5 p-1.5 bg-[#121312]">
        
        <!-- Left Big Photo: Green Mountain Valley -->
        <div class="md:col-span-6 h-64 md:h-80 overflow-hidden relative group">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80"
                 alt="Green Nature Reserve Valley" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        </div>

        <!-- Right 4 Photos (2x2 Grid) -->
        <div class="md:col-span-6 grid grid-cols-2 gap-1.5 h-64 md:h-80">
            <!-- 1. Kayak in Fjord / Lake -->
            <div class="overflow-hidden relative group">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80"
                     alt="Kayaking in Lake" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            <!-- 2. Sunset Misty Hills -->
            <div class="overflow-hidden relative group">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80"
                     alt="Sunset Misty Mountains" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            <!-- 3. Paragliding / Adventure -->
            <div class="overflow-hidden relative group">
                <img src="https://images.unsplash.com/photo-1519904981063-b0cf448d479e?auto=format&fit=crop&w=600&q=80"
                     alt="Paragliding Sky Adventure" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>

            <!-- 4. Hiker on Mountain Rock -->
            <div class="overflow-hidden relative group">
                <img src="https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?auto=format&fit=crop&w=600&q=80"
                     alt="Hiker on Mountain Peak" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
        </div>
    </section>

</body>
</html>
