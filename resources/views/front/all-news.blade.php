@extends('front.master')
@section('content')

<body class="font-[Helvetica] pb-[72px] bg-[#0A0E27]">
    
    {{-- 1. Navbar (Sama seperti halaman lain) --}}
    <nav class="bg-[#0A0E27] border-b border-gray-800">
        <div class="max-w-[1130px] mx-auto flex items-center justify-between py-6">
            <div class="flex items-center gap-12">
                <a href="{{ route('front.index') }}" class="text-white font-bold text-2xl">
                    SPORT<span class="text-[#FF6B18]">NEWS</span>
                </a>
                <div class="flex items-center gap-8">
                    @forelse ($categories as $category_item)
                        <a href="{{ route('front.category', $category_item->slug) }}"
                            class="text-gray-300 hover:text-[#FF6B18] transition-all duration-300 font-medium uppercase text-sm">
                            {{ $category_item->name }}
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

    {{-- 2. Konten Utama --}}
    <section id="all-news" class="max-w-[1130px] mx-auto mt-16 mb-20">
        
        {{-- Judul Halaman --}}
        <div class="flex flex-col gap-2 mb-10">
            <h2 class="text-4xl leading-[45px] font-bold text-white">
                Semua Berita
            </h2>
            <p class="text-gray-400">Arsip lengkap berita terbaru dari SPORTNEWS.</p>
        </div>

        {{-- Grid Artikel --}}
        <div id="news-cards" class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
            @forelse ($articles as $article)
                <a href="{{ route('front.details', $article->slug) }}" class="group block bg-[#1a1f3a] rounded-2xl overflow-hidden border border-gray-700 hover:ring-2 hover:ring-[#FF6B18] transition-all duration-300">
                    <div class="relative h-[200px] overflow-hidden">
                        <span class="absolute top-4 left-4 bg-[#FF6B18] text-white px-3 py-1 rounded text-xs font-bold uppercase z-10">
                            {{ $article->category->name }}
                        </span>
                        <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->name }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500" />
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-[#FF6B18] transition-colors line-clamp-2">
                            {{ $article->name }}
                        </h3>
                        <p class="text-sm text-gray-400">
                            {{ $article->created_at->format('M d, Y') }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="col-span-3 bg-[#1a1f3a] rounded-2xl p-16 text-center border border-gray-700">
                    <p class="text-gray-400 text-lg font-semibold mb-2">Belum Ada Berita</p>
                    <p class="text-gray-500">Silakan kembali lagi nanti.</p>
                </div>
            @endforelse
        </div>

        {{-- 3. Link Pagination --}}
        <div class="mt-16">
            {{ $articles->links() }}
        </div>
    </section>

    {{-- 4. Footer --}}
    <footer class="bg-[#0A0E27] border-t border-gray-800 mt-20 py-12">
        {{-- ... Salin kode footer Anda dari file lain ke sini ... --}}
        <div class="max-w-[1130px] mx-auto">
            <div class="grid grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-white font-bold text-xl mb-4">SPORT<span class="text-[#FF6B18]">NEWS</span></h3>
                    <p class="text-gray-400 text-sm">Your premier destination for sports news, analysis, and exclusive content.</p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-sm">Sports</h4>
                    <ul class="space-y-2">
                        @foreach ($categories->take(4) as $cat)
                            <li><a href="{{ route('front.category', $cat->slug) }}" class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-sm">Company</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-4 uppercase text-sm">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-[#FF6B18] text-sm transition-colors">Terms of Service</a></li>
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

@push('after-scripts')
    {{-- Anda mungkin perlu styling untuk pagination --}}
    <style>
        /* Styling Sederhana untuk Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
        }
        .pagination li a,
        .pagination li span {
            padding: 8px 16px;
            margin: 0 4px;
            display: block;
            background-color: #1a1f3a;
            color: #9ca3af;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .pagination li.active span {
            background-color: #FF6B18;
            color: white;
            font-weight: bold;
        }
        .pagination li a:hover {
            background-color: #252a47;
            color: white;
        }
        .pagination li.disabled span {
            background-color: #1a1f3a;
            color: #4b5563;
            cursor: not-allowed;
        }
    </style>
@endpush