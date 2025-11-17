@extends('front.master')
@section('content')

    <body class="font-[Helvetica] pb-[72px] bg-[#0A0E27]">
        <!-- Navbar dengan background gelap -->
        <nav class="bg-[#0A0E27] border-b border-gray-800">
            <div class="max-w-[1130px] mx-auto flex items-center justify-between py-6">
                <div class="flex items-center gap-12">
                    <a href="{{ route('front.index') }}" class="text-white font-bold text-2xl">
                        SPORT<span class="text-[#FF6B18]">NEWS</span>
                    </a>
                    <div class="flex items-center gap-8">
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
                <form action="{{ route('front.search') }}" method="GET" class="relative group">
                    <label for="navbar-search" class="flex items-center">
                        <input type="text" id="navbar-search" name="keyword" placeholder="Search news..."
                            class="bg-[#1a1f3a] text-white text-sm rounded-full py-2 pl-4 pr-10 
                   border border-gray-700 
                   focus:outline-none focus:ring-2 focus:ring-[#FF6B18] focus:border-transparent 
                   transition-all duration-300 w-0 
                   group-hover:w-64 group-focus-within:w-64"
                            autocomplete="off" />
                        <button type="submit" class="absolute right-0 top-0 mt-2 mr-3 text-gray-400 hover:text-[#FF6B18]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </label>
                </form>
            </div>
        </nav>

        <!-- Author Header Section -->
        <section id="author-header" class="bg-gradient-to-b from-[#1a1f3a] to-[#0A0E27] py-16 mt-0">
            <div class="max-w-[1130px] mx-auto flex items-center justify-center flex-col gap-6">
                <!-- Author Avatar -->
                <div
                    class="w-[120px] h-[120px] flex shrink-0 rounded-full overflow-hidden ring-4 ring-[#FF6B18] ring-offset-4 ring-offset-[#0A0E27]">
                    <img src="{{ Storage::url($author->avatar) }}" alt="{{ $author->name }}"
                        class="object-cover w-full h-full" />
                </div>

                <!-- Author Info -->
                <div class="flex flex-col items-center text-center gap-3">
                    <h1 class="text-4xl leading-[45px] font-bold text-white">{{ $author->name }}</h1>
                    <p class="text-gray-400 text-lg">{{ $author->occupation }}</p>
                    <div class="flex items-center gap-6 mt-2">
                        <div class="flex items-center gap-2 text-gray-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm">{{ $author->news->count() }} Articles Published</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Articles Section -->
        <section id="author-articles" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[50px]">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl leading-[39px] font-bold text-white">Articles by {{ $author->name }}</h2>
                    <p class="text-gray-400 mt-2">Explore all stories and insights from this author</p>
                </div>
                <div class="flex items-center gap-2 bg-[#1a1f3a] px-4 py-2 rounded-full">
                    <svg class="w-5 h-5 text-[#FF6B18]" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                        <path fill-rule="evenodd"
                            d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-white font-semibold">{{ $author->news->count() }}</span>
                    <span class="text-gray-400 text-sm">Total</span>
                </div>
            </div>

            <div id="content-cards" class="grid grid-cols-3 gap-[30px]">
                @forelse ($author->news as $article)
                    <a href="{{ route('front.details', $article->slug) }}"
                        class="group block bg-[#1a1f3a] rounded-2xl overflow-hidden hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                        <div class="relative h-[200px] overflow-hidden">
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
                                class="font-bold text-white mb-2 line-clamp-2 group-hover:text-[#FF6B18] transition-colors text-lg leading-[27px]">
                                {{ $article->name }}
                            </h3>
                            <p class="text-gray-400 text-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $article->created_at->format('M d, Y') }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 bg-[#1a1f3a] rounded-2xl p-16 text-center">
                        <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-400 text-lg font-semibold mb-2">No Articles Yet</p>
                        <p class="text-gray-500">This author hasn't published any articles yet.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Banner Advertisement -->
        @if ($bannerads)
            <section id="Advertisement" class="max-w-[1130px] mx-auto flex justify-center mt-[70px]">
                <div class="flex flex-col gap-3 shrink-0 w-fit">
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

        <!-- Related Authors Section -->
        @if (isset($related_authors) && $related_authors->count() > 0)
            <section id="related-authors" class="max-w-[1130px] mx-auto flex flex-col gap-[30px] mt-[70px]">
                <div class="flex flex-col gap-3">
                    <h2 class="font-bold text-3xl text-white">Other Authors You May Like</h2>
                    <p class="text-gray-400">Discover more talented sports writers</p>
                </div>

                <div class="grid grid-cols-6 gap-[30px]">
                    @foreach ($related_authors as $related_author)
                        <a href="{{ route('front.author', $related_author->slug) }}" class="card-authors">
                            <div
                                class="rounded-[20px] border border-gray-700 bg-[#1a1f3a] p-[26px_20px] flex flex-col items-center gap-4 hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                                <div class="w-[70px] h-[70px] flex shrink-0 rounded-full overflow-hidden">
                                    <img src="{{ Storage::url($related_author->avatar) }}"
                                        class="object-cover w-full h-full" alt="{{ $related_author->name }}" />
                                </div>
                                <div class="flex flex-col gap-1 text-center">
                                    <p class="font-semibold text-white">
                                        {{ $related_author->name }}
                                    </p>
                                    <p class="text-sm leading-[21px] text-gray-400">
                                        {{ $related_author->news->count() }} News
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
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
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">About Us</a></li>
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
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Privacy Policy</a>
                            </li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Terms of
                                    Service</a></li>
                            <li><a href="#"
                                    class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Cookie Policy</a>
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
