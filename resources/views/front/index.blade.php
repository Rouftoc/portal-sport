@extends('front.master')
@section('content')

    <body class="font-[Helvetica] pb-[72px] bg-[#0A0E27]">
        <nav class="bg-[#0A0E27] border-b border-gray-800 relative">
            <div class="max-w-[1130px] mx-auto flex items-center justify-between py-6 px-4 md:px-0">

                <div class="flex items-center gap-12">
                    <a href="{{ route('front.index') }}" class="text-white font-bold text-2xl shrink-0">
                        SPORT<span class="text-[#FF6B18]">NEWS</span>
                    </a>

                    <div class="hidden md:flex items-center gap-8">
                        @forelse ($categories as $category)
                            <a href="{{ route('front.category', $category->slug) }}"
                                class="text-gray-300 hover:text-[#FF6B18] transition-all duration-300 font-medium uppercase text-sm">
                                {{ $category->name }}
                            </a>
                        @empty
                            <span class="text-gray-500 text-sm">No categories</span>
                        @endforelse
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <form action="{{ route('front.search') }}" method="GET" class="relative group">
                        <label for="navbar-search" class="flex items-center">
                            <input type="text" id="navbar-search" name="keyword" placeholder="Search news..."
                                class="bg-[#1a1f3a] text-white text-sm rounded-full py-2 pl-4 pr-10 
                   border border-gray-700 
                   focus:outline-none focus:ring-2 focus:ring-[#FF6B18] focus:border-transparent 
                   transition-all duration-300 w-0 
                   group-hover:w-64 group-focus-within:w-64"
                                autocomplete="off" />
                            <button type="submit"
                                class="absolute right-0 top-0 mt-2 mr-3 text-gray-400 hover:text-[#FF6B18]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </label>
                    </form>

                    <a href="{{ route('front.search') }}" class="md:hidden text-gray-300 hover:text-[#FF6B18]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    <div class="md:hidden">
                        <button id="mobile-menu-button" type="button"
                            class="text-gray-300 hover:text-white focus:outline-none focus:text-white">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path id="burger-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                                <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div id="mobile-menu"
                class="md:hidden hidden absolute top-[89px] left-0 w-full bg-[#1a1f3a] border-b border-gray-700 z-50">
                <div class="px-4 pt-4 pb-6 space-y-4">

                    <p class="text-gray-500 text-sm uppercase font-semibold">Categories</p>
                    @forelse ($categories as $category)
                        <a href="{{ route('front.category', $category->slug) }}"
                            class="block text-gray-300 hover:text-[#FF6B18] transition-all duration-300 font-medium uppercase">
                            {{ $category->name }}
                        </a>
                    @empty
                        <span class="block text-gray-500">No categories</span>
                    @endforelse
                </div>
            </div>
        </nav>
        <section id="Hero" class="mt-0">
            <div class="w-full main-carousel">
                @forelse ($featured_articles as $article)
                    <div class="featured-news-card relative w-full h-[600px] flex shrink-0 overflow-hidden">
                        <img src="{{ Storage::url($article->thumbnail) }}"
                            class="absolute object-cover w-full h-full thumbnail" alt="{{ $article->name }}" />
                        <div
                            class="w-full h-full bg-gradient-to-b from-[rgba(10,14,39,0.3)] to-[rgba(10,14,39,0.95)] absolute z-10">
                        </div>
                        <div class="card-detail max-w-[1130px] w-full mx-auto flex items-end pb-20 relative z-20">
                            <div class="flex flex-col gap-4 max-w-[600px]">
                                <span
                                    class="bg-[#FF6B18] text-white px-4 py-2 rounded text-xs font-bold uppercase w-fit">Featured
                                    Story</span>
                                <a href="{{ route('front.details', $article->slug) }}"
                                    class="font-bold text-5xl leading-tight text-white hover:text-[#FF6B18] transition-all duration-300">
                                    {{ $article->name }}
                                </a>
                                <p class="text-gray-300 text-lg">
                                    Experience the most electrifying moments, groundbreaking stories, and exclusive insights
                                    from the world of sports.
                                </p>
                                <a href="{{ route('front.details', $article->slug) }}"
                                    class="mt-4 bg-[#FF6B18] hover:bg-[#ff5500] text-white px-6 py-3 rounded font-semibold w-fit flex items-center gap-2 transition-all duration-300">
                                    Read Full Story
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="w-full h-[600px] bg-gradient-to-b from-gray-800 to-[#0A0E27] flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-gray-400 text-xl mb-4">No featured stories available</p>
                            <p class="text-gray-500">Check back soon for exciting sports news!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Featured Stories Grid -->
        <section id="Featured-Stories" class="max-w-[1130px] mx-auto mt-16">
            <div class="flex flex-col gap-4 mb-10">
                <h2 class="font-bold text-4xl text-white">Featured Stories</h2>
                <p class="text-gray-400">The biggest moments and breaking news in sports</p>
            </div>

            <div class="grid grid-cols-2 gap-6">
                @forelse ($articles->take(3) as $index => $article)
                    @if ($index === 0)
                        <!-- Large Featured Card -->
                        <div class="col-span-2 md:col-span-1 row-span-2">
                            <a href="{{ route('front.details', $article->slug) }}"
                                class="group block relative h-[500px] rounded-2xl overflow-hidden">
                                <img src="{{ Storage::url($article->thumbnail) }}"
                                    class="absolute object-cover w-full h-full group-hover:scale-105 transition-transform duration-500"
                                    alt="{{ $article->name }}" />
                                <div class="absolute inset-0 bg-gradient-to-t from-[rgba(10,14,39,0.95)] to-transparent">
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-8 z-10">
                                    <span
                                        class="bg-[#FF6B18] text-white px-3 py-1 rounded text-xs font-bold uppercase mb-4 inline-block">
                                        {{ $article->category->name }}
                                    </span>
                                    <h3
                                        class="font-bold text-2xl text-white mb-3 group-hover:text-[#FF6B18] transition-colors">
                                        {{ $article->name }}
                                    </h3>
                                    <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                                        {{ strip_tags(substr($article->content, 0, 150)) }}...
                                    </p>
                                    <div class="flex items-center gap-4 text-gray-400 text-xs">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            {{ $article->author->name }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            {{ $article->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @else
                        <!-- Smaller Cards -->
                        <a href="{{ route('front.details', $article->slug) }}"
                            class="group block relative h-[240px] rounded-2xl overflow-hidden">
                            <img src="{{ Storage::url($article->thumbnail) }}"
                                class="absolute object-cover w-full h-full group-hover:scale-105 transition-transform duration-500"
                                alt="{{ $article->name }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-[rgba(10,14,39,0.95)] to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 z-10">
                                <span
                                    class="bg-[#FF6B18] text-white px-3 py-1 rounded text-xs font-bold uppercase mb-3 inline-block">
                                    {{ $article->category->name }}
                                </span>
                                <h3
                                    class="font-bold text-lg text-white group-hover:text-[#FF6B18] transition-colors line-clamp-2">
                                    {{ $article->name }}
                                </h3>
                                <div class="flex items-center gap-3 text-gray-400 text-xs mt-2">
                                    <span>{{ $article->author->name }}</span>
                                    <span>•</span>
                                    <span>{{ $article->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @endif
                @empty
                    <div class="col-span-2 bg-[#1a1f3a] rounded-2xl p-12 text-center">
                        <p class="text-gray-400 text-lg">No featured stories available</p>
                        <p class="text-gray-500 mt-2">Stay tuned for exciting sports content!</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Latest News Section -->
        <section id="Latest-News" class="max-w-[1130px] mx-auto mt-20">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="font-bold text-4xl text-white mb-2">Latest News</h2>
                    <p class="text-gray-400">Stay updated with the freshest sports news</p>
                </div>
                <a href="{{ route('front.all-news') }}"
                    class="bg-transparent border border-white text-white px-6 py-2 rounded-full hover:bg-white hover:text-[#0A0E27] transition-all duration-300 flex items-center gap-2">
                    View All
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-4 gap-6">
                @forelse ($articles->skip(3)->take(4) as $article)
                    <a href="{{ route('front.details', $article->slug) }}"
                        class="group block bg-[#1a1f3a] rounded-2xl overflow-hidden hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                        <div class="relative h-[180px] overflow-hidden">
                            <span
                                class="absolute top-4 left-4 bg-[#FF6B18] text-white px-3 py-1 rounded text-xs font-bold uppercase z-10">
                                {{ $article->category->name }}
                            </span>
                            <img src="{{ Storage::url($article->thumbnail) }}"
                                class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500"
                                alt="{{ $article->name }}" />
                        </div>
                        <div class="p-5">
                            <h3
                                class="font-bold text-white mb-2 line-clamp-2 group-hover:text-[#FF6B18] transition-colors">
                                {{ $article->name }}
                            </h3>
                            <p class="text-gray-400 text-sm">
                                {{ $article->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-4 bg-[#1a1f3a] rounded-2xl p-12 text-center">
                        <p class="text-gray-400 text-lg">No news available</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Banner Advertisement -->
        @if ($bannerads)
            <section id="Advertisement" class="max-w-[1130px] mx-auto flex justify-center mt-20">

                <div class="flex flex-col gap-3 shrink-0 w-fit relative">

                    <button id="hide-ad-button"
                        class="absolute -top-7 left-1/2 -translate-x-1/2 z-10 
                       bg-gray-700 text-gray-300 text-xs 
                       px-3 py-1 rounded-md hover:bg-gray-600 transition-all">
                        Hide Ads
                    </button>

                    <a href="{{ $bannerads->link }}" target="_blank" rel="noopener">
                        <div
                            class="w-[900px] h-[120px] flex shrink-0 border border-gray-700 rounded-2xl overflow-hidden hover:border-[#FF6B18] transition-all">
                            <img src="{{ Storage::url($bannerads->thumbnail) }}" class="object-cover w-full h-full"
                                alt="advertisement" />
                        </div>
                    </a>
                    <p class="font-medium text-sm leading-[21px] text-gray-500 flex gap-1">
                        Our Advertisement
                        <a href="#" class="w-[18px] h-[18px] text-gray-400 hover:text-[#FF6B18]">
                            <svg fill="currentColor" viewBox="0 0 20 20">

                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd" />

                            </svg>
                        </a>
                    </p>
                </div>
            </section>
        @endif

        <!-- Entertainment/Category Specific Section -->
        @if ($entertainment_featured_articles || $entertainment_articles->count() > 0)
            <section id="Latest-entertainment" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-[26px] leading-[39px] text-white">
                        Latest For You <br />
                        in Entertainment
                    </h2>
                    <a href="#"
                        class="rounded-full p-[12px_22px] flex gap-[10px] font-semibold transition-all duration-300 border border-gray-700 text-white hover:ring-2 hover:ring-[#FF6B18]">
                        Explore All
                    </a>
                </div>
                <div class="flex items-center justify-between h-fit gap-6">
                    @if ($entertainment_featured_articles)
                        <div
                            class="featured-news-card relative w-full h-[424px] flex flex-1 rounded-[20px] overflow-hidden">
                            <img src="{{ Storage::url($entertainment_featured_articles->thumbnail) }}"
                                class="absolute object-cover w-full h-full thumbnail"
                                alt="{{ $entertainment_featured_articles->name }}" />
                            <div
                                class="w-full h-full bg-gradient-to-b from-[rgba(10,14,39,0)] to-[rgba(10,14,39,0.9)] absolute z-10">
                            </div>
                            <div class="card-detail w-full flex items-end p-[30px] relative z-20">
                                <div class="flex flex-col gap-[10px]">
                                    <p class="text-white">Featured</p>
                                    <a href="{{ route('front.details', $entertainment_featured_articles->slug) }}"
                                        class="font-bold text-[30px] leading-[36px] text-white hover:underline transition-all duration-300">
                                        {{ $entertainment_featured_articles->name }}
                                    </a>
                                    <p class="text-white">
                                        {{ $entertainment_featured_articles->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="h-[424px] w-fit px-5 overflow-y-scroll overflow-x-hidden relative custom-scrollbar">
                        <div class="w-[455px] flex flex-col gap-5 shrink-0">
                            @forelse ($entertainment_articles as $article)
                                <a href="{{ route('front.details', $article->slug) }}" class="card py-[2px]">
                                    <div
                                        class="rounded-[20px] border border-gray-700 bg-[#1a1f3a] p-[14px] flex items-center gap-4 hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                                        <div class="w-[130px] h-[100px] flex shrink-0 rounded-[20px] overflow-hidden">
                                            <img src="{{ Storage::url($article->thumbnail) }}"
                                                class="object-cover w-full h-full" alt="{{ $article->name }}" />
                                        </div>
                                        <div class="flex flex-col justify-center gap-[6px]">
                                            <h3 class="font-bold text-lg leading-[27px] text-white">
                                                {{ substr($article->name, 0, 50) }}{{ strlen($article->name) > 50 ? '...' : '' }}
                                            </h3>
                                            <p class="text-sm leading-[21px] text-gray-400">
                                                {{ $article->created_at->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="text-gray-400 text-center py-8">No entertainment news available</p>
                            @endforelse
                        </div>
                        <div
                            class="sticky z-10 bottom-0 w-full h-[100px] bg-gradient-to-b from-[rgba(10,14,39,0.19)] to-[rgba(10,14,39,1)]">
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Best Authors Section -->
        @if ($authors && $authors->count() > 0)
            <section id="Best-authors" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
                <div class="flex flex-col text-center gap-[14px] items-center">
                    <p
                        class="badge-orange rounded-full p-[8px_18px] bg-[#FFECE1] font-bold text-sm leading-[21px] text-[#FF6B18] w-fit">
                        BEST AUTHORS</p>
                    <h2 class="font-bold text-[26px] leading-[39px] text-white">
                        Explore All Masterpieces <br />
                        Written by People
                    </h2>
                </div>
                <div class="grid grid-cols-6 gap-[30px]">
                    @forelse ($authors as $author)
                        <a href="{{ route('front.author', $author->slug) }}" class="card-authors">
                            <div
                                class="rounded-[20px] border border-gray-700 bg-[#1a1f3a] p-[26px_20px] flex flex-col items-center gap-4 hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                                <div class="w-[70px] h-[70px] flex shrink-0 rounded-full overflow-hidden">
                                    <img src="{{ Storage::url($author->avatar) }}" class="object-cover w-full h-full"
                                        alt="{{ $author->name }}" />
                                </div>
                                <div class="flex flex-col gap-1 text-center">
                                    <p class="font-semibold text-white">
                                        {{ $author->name }}
                                    </p>
                                    <p class="text-sm leading-[21px] text-gray-400">
                                        {{ $author->news->count() }} News
                                    </p>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-6 text-gray-400 text-center">No authors available</p>
                    @endforelse
                </div>
            </section>
        @endif

        <!-- Footer -->
        <footer class="bg-[#0A0E27] border-t border-gray-800 mt-20 py-12">
            <div class="max-w-[1130px] mx-auto">
                <div class="grid grid-cols-4 gap-8 mb-8">
                    <div>
                        <h3 class="text-white font-bold text-xl mb-4">SPORT<span class="text-[#FF6B18]">NEWS</span></h3>
                        <p class="text-gray-400 text-sm">Your premier destination for sports news, analysis, and exclusive
                            content.</p>
                        <div class="flex gap-4 mt-4">
                            <a href="#" class="text-gray-400 hover:text-[#FF6B18] transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-[#FF6B18] transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-[#FF6B18] transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-[#FF6B18] transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase text-sm">Sports</h4>
                        <ul class="space-y-2">
                            @foreach ($categories->take(4) as $category)
                                <li><a href="{{ route('front.category', $category->slug) }}"
                                        class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase text-sm">Company</h4>
                        <ul class="space-y-2">
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">About
                                    Us</a></li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Contact</a></li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Careers</a></li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Press</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white font-bold mb-4 uppercase text-sm">Legal</h4>
                        <ul class="space-y-2">
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Privacy
                                    Policy</a>
                            </li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Terms
                                    of
                                    Service</a></li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Cookie
                                    Policy</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                    © {{ date('Y') }} SportNews. All rights reserved.
                </div>
            </div>
        </footer>
    </body>
@endsection

@push('after-styles')
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css" />
@endpush

@push('after-scripts')
    <script src="{{ asset('customjs/two-lines-text.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <script src="{{ asset('customjs/carousel.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#mobile-menu-button').on('click', function() {
                $('#mobile-menu').toggleClass('hidden');
                $('#burger-icon').toggleClass('hidden');
                $('#close-icon').toggleClass('hidden');
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#hide-ad-button').on('click', function() {
                $(this).closest('section').slideUp('fast');
            });
        });
    </script>
@endpush
