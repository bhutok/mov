<header class="fixed inset-x-0 top-0 z-50 border-b border-white/5 bg-black/90 backdrop-blur-xl">
    <nav class="mx-auto flex max-w-[1500px] items-center gap-5 px-5 py-4 lg:px-10">
        <a href="{{ route('home') }}" class="shrink-0 text-2xl font-black tracking-tight text-[#1ABC9C]">CODEFLIX</a>
        <div class="hidden items-center gap-5 text-sm font-medium text-zinc-300 md:flex">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <a href="{{ route('movies.index') }}" class="hover:text-white">Film</a>
            <div class="group relative">
                <button class="py-2 hover:text-white">Kategori⌄</button>
                <div class="invisible absolute left-0 top-full grid w-64 grid-cols-2 gap-1 rounded-xl border border-white/10 bg-zinc-950 p-3 opacity-0 shadow-2xl transition group-hover:visible group-hover:opacity-100">
                    @foreach(\App\Models\Category::orderBy('name')->get() as $category)
                        <a class="rounded px-2 py-2 hover:bg-white/10" href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <form class="ml-auto flex w-full max-w-sm items-center rounded-full border border-white/15 bg-white/5 px-4 py-2 focus-within:border-white/40" method="GET" action="{{ route('movies.search') }}">
            <input name="q" value="{{ request('q') }}" placeholder="Cari film..." class="min-w-0 flex-1 bg-transparent text-sm text-white outline-none placeholder:text-zinc-500">
            <button aria-label="Cari" class="text-zinc-300 hover:text-white">⌕</button>
        </form>
        <a href="{{ route('movies.index') }}" class="hidden rounded-full bg-[#1ABC9C] px-4 py-2 text-sm font-semibold hover:bg-[#159f85] sm:block">Jelajahi</a>
    </nav>
</header>
