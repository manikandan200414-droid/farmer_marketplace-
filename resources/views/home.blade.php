@extends('layouts.frontend')

@section('content')
<!-- Inner App Header -->
<header class="border-b border-slate-100 px-8 py-5 flex items-center justify-between bg-white sticky top-0 z-20">
    <div class="flex items-center gap-10">
        <a href="/" class="flex items-center gap-3 no-underline">
            <div class="w-10 h-10 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-startup shadow-sm">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold leading-tight text-slate-800">FarmerDirect</h2>
                <p class="text-[0.7rem] text-slate-400 font-bold uppercase tracking-tighter">Marketplace</p>
            </div>
        </a>
        
        <nav class="hidden md:flex items-center gap-8">
            <a href="#" class="text-sm font-bold text-emerald-dark border-b-2 border-emerald-startup pb-1">Shop</a>
            <a href="#" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Pricing</a>
            <a href="#" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Food Safety</a>
        </nav>
    </div>

    <div class="flex items-center gap-4">
        @guest
            <a href="{{ route('login') }}" class="px-5 py-2 border border-slate-200 rounded-lg text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all shadow-sm">Login</a>
        @else
            <div class="flex items-center gap-3">
                <span class="text-sm font-bold text-slate-500 mr-2">Hi, {{ Auth::user()->name }}</span>
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2 bg-emerald-startup text-white rounded-lg text-sm font-bold shadow-lg shadow-emerald-500/20 hover:-translate-y-0.5 transition-all">Dashboard</a>
            </div>
        @endguest
    </div>
</header>

<div class="flex flex-grow overflow-hidden">
    <!-- Sidebar Filters -->
    <aside class="w-72 border-r border-slate-100 overflow-y-auto p-8 hidden lg:block bg-white">
        <div class="mb-10">
            <h4 class="text-sm font-black text-slate-800 uppercase tracking-wider mb-6">Marketplace</h4>
            <nav class="space-y-1">
                <a href="#" class="sidebar-link !bg-emerald-50 !text-emerald-startup">
                    <i class="fa-solid fa-house"></i> Home
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fa-solid fa-fire"></i> Trending
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fa-solid fa-clock-rotate-left"></i> Recent
                </a>
            </nav>
        </div>

    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow p-8 bg-white overflow-y-auto">
        
        <!-- Welcome Section -->
        <section class="mb-12 bg-gradient-to-br from-emerald-startup/10 to-transparent rounded-[32px] p-10 relative overflow-hidden" data-aos="fade-down">
            <div class="relative z-10 max-w-xl">
                <h1 class="text-4xl text-slate-800 mb-4 font-serif">
                    Welcome back, {{ Auth::check() ? explode(' ', Auth::user()->name)[0] : 'Harvester' }}!
                </h1>
                <p class="text-slate-500 text-lg font-light leading-relaxed">
                    Fresh harvests from over <span class="text-emerald-startup font-bold">50+ local farms</span> are waiting for you today.
                </p>
                <div class="mt-8 flex gap-4">
                    <button class="bg-emerald-startup text-white px-8 py-3 rounded-xl text-sm font-bold shadow-lg shadow-emerald-500/20 hover:bg-emerald-dark transition-all">Start Shopping</button>
                    <button class="bg-white text-slate-600 px-8 py-3 rounded-xl text-sm font-bold border border-slate-100 hover:bg-slate-50 transition-all">See New Arrivals</button>
                </div>
            </div>
            <!-- Abstract background shape -->
            <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-emerald-startup/5 rounded-full blur-3xl"></div>
            <i class="fa-solid fa-basket-shopping absolute right-16 top-1/2 -translate-y-1/2 text-[10rem] text-emerald-startup/5 rotate-12"></i>
        </section>

        <!-- Product Categories (Horizontal) -->
        <section class="mb-16" data-aos="fade-up">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl text-slate-800">Shop by Category</h2>
                <a href="#" class="text-xs font-bold text-emerald-startup tracking-widest uppercase hover:underline">View All</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                @php
                    $cats = [
                        ['name' => 'Vegetables', 'img' => 'https://images.unsplash.com/photo-1518843875459-f738682238a6?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-orange-50'],
                        ['name' => 'Fruits', 'img' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-red-50'],
                        ['name' => 'Poultry', 'img' => 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-yellow-50'],
                        ['name' => 'Dairy', 'img' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-blue-50'],
                        ['name' => 'Grains', 'img' => 'https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-amber-50'],
                        ['name' => 'Honey', 'img' => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?auto=format&fit=crop&q=80&w=400', 'color' => 'bg-yellow-50'],
                    ];
                @endphp
                @foreach($cats as $cat)
                <div class="group cursor-pointer text-center">
                    <div class="relative w-full aspect-square rounded-[40px] overflow-hidden mb-4 transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-xl border-4 border-transparent group-hover:border-white shadow-sm">
                        <img src="{{ $cat['img'] }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
                    </div>
                    <span class="text-sm font-bold text-slate-600 group-hover:text-emerald-startup transition-colors">{{ $cat['name'] }}</span>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Featured Products -->
        <section class="mb-16" data-aos="fade-up">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl text-slate-800">Featured This Week</h2>
                    <p class="text-slate-400 text-sm mt-1">Hand-picked selections from our elite partner farms.</p>
                </div>
                <div class="flex gap-2">
                    <button class="w-10 h-10 border border-slate-100 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-50 transition-all"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                    <button class="w-10 h-10 border border-slate-100 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-50 transition-all"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                    $featured = [
                        ['name' => 'Heirloom Tomatoes', 'farm' => 'Valley Heights', 'price' => '6.40', 'img' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Organic Honey', 'farm' => 'Golden Bloom', 'price' => '12.00', 'img' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Artisan Sourdough', 'farm' => 'Wild Yeast Co.', 'price' => '8.50', 'img' => 'https://images.unsplash.com/photo-1585478259715-876acc5be8ec?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Farm Fresh Eggs', 'farm' => 'Sunshine Pastures', 'price' => '7.20', 'img' => 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?auto=format&fit=crop&q=80&w=400'],
                    ];
                @endphp
                @foreach($featured as $item)
                <div class="group h-full flex flex-col bg-slate-50 border border-slate-100 p-5 rounded-[40px] transition-all duration-500 hover:bg-white hover:shadow-2xl hover:-translate-y-1">
                    <!-- Image -->
                    <div class="relative aspect-square rounded-[32px] overflow-hidden mb-5 shadow-sm group-hover:shadow-md transition-all duration-500">
                        <img src="{{ $item['img'] }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        <div class="absolute top-4 left-4 bg-emerald-startup text-white px-3 py-1 rounded-lg text-[0.6rem] font-black uppercase tracking-widest shadow-sm">
                            Featured
                        </div>
                    </div>
                    <!-- Info -->
                    <div class="flex-grow flex flex-col items-center text-center">
                        <p class="text-[0.6rem] font-bold uppercase tracking-widest text-slate-400 mb-1">{{ $item['farm'] }}</p>
                        <h3 class="font-serif text-lg leading-tight text-slate-800 mb-3 group-hover:text-emerald-startup transition-colors line-clamp-1 italic">{{ $item['name'] }}</h3>
                        <div class="flex items-baseline gap-1 mb-5">
                            <span class="text-xs font-bold text-slate-400">CA$</span>
                            <span class="text-2xl font-black text-slate-800 tracking-tight">{{ $item['price'] }}</span>
                        </div>
                        <button class="w-full bg-emerald-startup text-white py-3.5 rounded-2xl text-xs font-black shadow-lg shadow-emerald-500/20 hover:bg-emerald-dark hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-shopping"></i> Add to Cart
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Fresh Arrivals (Existing Grid Style) -->
        <section data-aos="fade-up">
            <h2 class="text-2xl text-slate-800 mb-8">Fresh Arrivals</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">
                @php
                    $arrivals = [
                        ['name' => 'Basil', 'price' => '4.99', 'unit' => 'lb', 'img' => 'https://images.unsplash.com/photo-1618375531912-97cc5804f5a8?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Cabbage', 'price' => '2.49', 'unit' => 'ea', 'img' => 'https://images.unsplash.com/photo-1591196724208-9e44f2d6088a?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Cauliflower', 'price' => '5.00', 'unit' => 'ea', 'img' => 'https://images.unsplash.com/photo-1568584711075-3d021a7c3ec3?auto=format&fit=crop&q=80&w=400'],
                        ['name' => 'Spinach', 'price' => '3.50', 'unit' => 'bag', 'img' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&q=80&w=400'],
                    ];
                @endphp
                @foreach($arrivals as $arr)
                <div class="group h-full flex flex-col bg-slate-50 border border-slate-100 p-5 rounded-[40px] transition-all duration-500 hover:bg-white hover:shadow-2xl hover:-translate-y-1">
                    <!-- Image -->
                    <div class="relative aspect-square rounded-[32px] overflow-hidden mb-5 shadow-sm group-hover:shadow-md transition-all duration-500">
                        <img src="{{ $arr['img'] }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                    </div>
                    <!-- Info -->
                    <div class="flex-grow flex flex-col items-center text-center">
                        <h4 class="font-serif text-lg leading-tight text-slate-800 mb-3 group-hover:text-emerald-startup transition-colors line-clamp-1 italic">{{ $arr['name'] }}</h4>
                        <div class="flex items-baseline gap-1 mb-5">
                            <span class="text-xs font-bold text-slate-400">CA$</span>
                            <span class="text-xl font-black text-slate-800 tracking-tight">{{ $arr['price'] }}</span>
                            @if($arr['unit'])
                                <span class="text-[0.6rem] font-bold text-slate-300 tracking-widest uppercase ml-1">/{{ $arr['unit'] }}</span>
                            @endif
                        </div>
                        <button class="w-full bg-slate-800 text-white py-3.5 rounded-2xl text-xs font-black shadow-lg shadow-slate-500/10 hover:bg-slate-900 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </main>
</div>

<style>
    /* Custom scrollbar for inner panes */
    ::-webkit-scrollbar {
        width: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection
