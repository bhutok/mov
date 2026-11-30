@extends('layouts.app')
@section('title', 'Pencarian')
@section('content')
<section class="mx-auto max-w-[1500px] px-5 py-10 lg:px-10">
    <p class="text-xs font-bold uppercase tracking-widest text-[#1ABC9C]">Pencarian</p>
    <h1 class="mb-7 mt-2 text-3xl font-black">Hasil untuk “{{ $keyword }}”</h1>
    @if($movies->count())
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8"><x-movie-card-list :movies="$movies" /></div>
    <div class="mt-8">{{ $movies->links() }}</div>
    @else
    <p class="rounded-xl border border-white/10 bg-[#142A36] p-8 text-zinc-400">Film tidak ditemukan. Coba kata kunci lain.</p>
    @endif
</section>
@endsection
