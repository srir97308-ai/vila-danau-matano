
@extends('layout')

@section('title', 'Beranda | Vila Danau Matano')

@section('content')

{{-- HERO / BERANDA --}}
<section
    class="min-h-[570px] flex items-center bg-cover bg-center relative"
    style="background-image: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.45)), url('{{ asset('storage/vilas/beranda-baru.jpg') }}')"
>
    <div class="max-w-7xl mx-auto px-5 w-full text-white">

        <span class="uppercase tracking-[.25em] text-amber-300 text-xs font-bold">
            Sorowako · Luwu Timur
        </span>

        <h1 class="text-4xl md:text-6xl font-black max-w-3xl leading-tight mt-4">
            Temukan Penginapan Terbaik di Sekitar Danau Matano
        </h1>

        <p class="mt-5 max-w-xl text-slate-100">
            Bandingkan vila, temukan rekomendasi yang sesuai,
            dan lakukan reservasi dengan mudah.
        </p>

        <form action="/vila"
            class="glass rounded-2xl p-3 mt-9 max-w-3xl grid md:grid-cols-[1fr_160px_auto] gap-3">

            <input name="q" placeholder="Cari nama vila..."
                class="p-3 rounded-xl text-slate-800 outline-none">

            <input name="tamu" type="number" min="1"
                placeholder="Jumlah tamu"
                class="p-3 rounded-xl text-slate-800 outline-none">

            <button class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-6 rounded-xl">
                Cari Vila
            </button>
        </form>

        <a href="/rekomendasi"
            class="inline-block mt-5 underline decoration-amber-400 underline-offset-4">
            Butuh rekomendasi? Temukan vila yang cocok →
        </a>
    </div>
</section>


{{-- VILA PILIHAN --}}
<section class="max-w-7xl mx-auto px-5 py-16">

    <div class="flex justify-between items-end mb-7">
        <div>
            <p class="text-teal-700 font-bold text-sm">
                PILIHAN PENGINAPAN
            </p>

            <h2 class="text-3xl font-extrabold mt-1">
                Vila pilihan
            </h2>
        </div>

        <a href="/vila" class="text-teal-800 font-bold">
            Lihat semua →
        </a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        @forelse($vilas as $v)

        <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">

            <img
                class="h-56 w-full object-cover"
                src="{{ $v->gambar_sampul ? asset('storage/'.$v->gambar_sampul) : asset('storage/vilas/vila-arasarie.jpg') }}"
                alt="{{ $v->nama_vila }}"
            >

            <div class="p-5">

                <p class="text-xs text-teal-700 font-bold">
                    {{ number_format($v->jarak_danau_m) }} m dari danau
                </p>

                <h3 class="text-xl font-bold mt-2">
                    {{ $v->nama_vila }}
                </h3>

                <p class="text-slate-500 text-sm mt-2">
                    {{ Str::limit($v->deskripsi, 95) }}
                </p>

                <div class="flex justify-between items-center mt-5">

                    <b class="text-teal-800">
                        Rp {{ number_format($v->units->min('harga_per_malam') ?? 0, 0, ',', '.') }}

                        <small class="font-normal text-slate-500">
                            / malam
                        </small>
                    </b>

                    <a class="font-bold text-sm" href="/vila/{{ $v->slug }}">
                        Lihat detail →
                    </a>

                </div>
            </div>
        </article>

        @empty

        <p>Belum ada vila yang diterbitkan.</p>

        @endforelse

    </div>
</section>


{{-- GALERI FOTO VILA --}}
<section class="max-w-7xl mx-auto px-5 py-12">

    <div class="mb-7">
        <p class="text-teal-700 font-bold text-sm">
            GALERI PENGINAPAN
        </p>

        <h2 class="text-3xl font-extrabold mt-1">
            Nikmati suasana Vila Arasarie
        </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-5">

        <img
            src="{{ asset('storage/vilas/vila-arasarie.jpg') }}"
            alt="Vila Arasarie"
            class="w-full h-72 object-cover rounded-2xl"
        >

        <img
            src="{{ asset('storage/vilas/ruang-tamu.jpg') }}"
            alt="Ruang tamu Vila Arasarie"
            class="w-full h-72 object-cover rounded-2xl"
        >

        <img
            src="{{ asset('storage/vilas/pemandangan.jpg') }}"
            alt="Pemandangan sekitar vila"
            class="w-full h-72 object-cover rounded-2xl"
        >

    </div>
</section>


{{-- REKOMENDASI --}}
<section class="max-w-7xl mx-auto px-5 pb-12">

    <div class="rounded-3xl bg-teal-900 text-white p-9 md:p-14 flex flex-col md:flex-row justify-between gap-6">

        <div>
            <p class="text-amber-300 font-bold text-sm">
                REKOMENDASI CERDAS
            </p>

            <h2 class="text-3xl font-extrabold mt-2">
                Vila yang sesuai kebutuhanmu.
            </h2>

            <p class="mt-3 text-teal-100">
                Sesuaikan anggaran, jumlah tamu, dan fasilitas pilihan.
            </p>
        </div>

        <a href="/rekomendasi"
            class="self-center bg-amber-400 text-slate-950 font-bold rounded-xl px-7 py-4">
            Cari Rekomendasi
        </a>

    </div>
</section>

@endsection
