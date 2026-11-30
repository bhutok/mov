@extends('layouts.app')
@section('title', 'Semua Film')
@section('content')
<section class="mx-auto max-w-[1500px] px-5 py-10 lg:px-10">
    <div class="mb-7 flex items-center justify-between"><div><p class="text-xs font-bold uppercase tracking-widest text-[#1ABC9C]">Katalog</p><h1 class="mt-2 text-3xl font-black">Semua Film</h1></div><span class="text-sm text-zinc-500">{{ $movies->total() }} film</span></div>
    <div id="movie-list" class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8">
        <x-movie-card-list :movies="$movies" />
    </div>
    @if($movies->hasMorePages())
    <div class="mt-10 text-center"><button id="load-more" data-next="{{ $movies->nextPageUrl() }}" class="rounded-full border border-white/20 px-7 py-3 text-sm font-semibold hover:border-white hover:bg-white/10">Muat lebih banyak</button></div>
    @endif
</section>
@endsection
@push('scripts')
<script>
(() => {
 const button = document.getElementById('load-more');
 if (!button) return;
 button.addEventListener('click', async () => {
   const url = button.dataset.next;
   if (!url) return;
   button.disabled = true; button.textContent = 'Memuat...';
   try {
     const response = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
     const data = await response.json();
     document.getElementById('movie-list').insertAdjacentHTML('beforeend', data.html);
     button.dataset.next = data.next_page || '';
     if (!data.next_page) button.remove(); else {button.disabled=false;button.textContent='Muat lebih banyak';}
   } catch(e) {button.disabled=false;button.textContent='Coba lagi';}
 });
})();
</script>
@endpush
