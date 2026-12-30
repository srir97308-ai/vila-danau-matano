
@extends('layout')

@section('title', $vila->nama_vila)

@section('content')

<section class="max-w-7xl mx-auto px-5 py-10">

    {{-- TOMBOL KEMBALI --}}
    <a href="/vila"
       class="inline-flex items-center gap-2 text-teal-800 font-bold hover:text-teal-600 transition">
        ← Kembali ke daftar vila
    </a>

    <div class="grid lg:grid-cols-5 gap-8 mt-5">

        {{-- INFORMASI VILA --}}
        <div class="lg:col-span-3">

            {{-- FOTO SAMPUL --}}
            <img
                class="w-full h-[390px] object-cover rounded-3xl"
                src="{{ $vila->gambar_sampul
                    ? asset('storage/'.$vila->gambar_sampul)
                    : 'https://images.unsplash.com/photo-1449158743715-0a90ebb6d2d8?auto=format&fit=crop&w=1200&q=80' }}"
                alt="{{ $vila->nama_vila }}"
            >

            <h1 class="text-4xl font-black mt-7">
                {{ $vila->nama_vila }}
            </h1>

            <p class="text-slate-500 mt-2">
                {{ $vila->alamat }} · {{ $vila->jarak_danau_m }} meter dari Danau Matano
            </p>

            <p class="mt-5 leading-7">
                {{ $vila->deskripsi }}
            </p>

            {{-- GALERI FOTO VILA --}}
            <h3 class="font-bold text-2xl mt-10 mb-4">
                Galeri Foto Vila
            </h3>

            @if($vila->galeri->isNotEmpty())

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

                    @foreach($vila->galeri as $foto)

                        <div class="bg-white rounded-xl shadow overflow-hidden">

                            <button
                                type="button"
                                onclick="bukaGaleri({{ $loop->index }})"
                                class="block w-full text-left"
                            >

                                <img
                                    src="{{ asset('storage/'.$foto->berkas) }}"
                                    alt="{{ $foto->judul }}"
                                    class="w-full h-44 object-cover hover:scale-105 transition duration-300 cursor-pointer"
                                >

                            </button>

                            <div class="p-3">

                                <h4 class="font-bold text-sm">
                                    {{ $foto->judul }}
                                </h4>

                                @if($foto->keterangan)
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $foto->keterangan }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="bg-slate-50 rounded-xl p-6 text-center">
                    <p class="text-slate-500">
                        Belum ada foto galeri untuk vila ini.
                    </p>
                </div>

            @endif

            {{-- FASILITAS --}}
            <h3 class="font-bold text-xl mt-8">
                Fasilitas
            </h3>

            <div class="flex flex-wrap gap-2 mt-3">

                @foreach($vila->fasilitas as $f)

                    <span class="bg-teal-50 text-teal-800 px-4 py-2 rounded-full text-sm">
                        {{ $f->nama_fasilitas }}
                    </span>

                @endforeach

            </div>

            {{-- PILIHAN UNIT --}}
            <h3 class="font-bold text-xl mt-8">
                Pilihan Unit
            </h3>

            <div class="space-y-3 mt-3">

                @forelse($vila->units as $u)

                    <div class="border bg-white rounded-xl p-4 flex justify-between gap-4">

                        <div>
                            <b>{{ $u->nama_unit }}</b>

                            <p class="text-sm text-slate-500">
                                Kapasitas {{ $u->kapasitas }} orang
                            </p>
                        </div>

                        <b class="text-teal-800 whitespace-nowrap">
                            Rp {{ number_format($u->harga_per_malam,0,',','.') }}/malam
                        </b>

                    </div>

                @empty

                    <p class="text-slate-500">
                        Belum ada unit vila yang tersedia.
                    </p>

                @endforelse

            </div>

        </div>

        {{-- FORM RESERVASI --}}
        <div class="lg:col-span-2">

            <div class="bg-white rounded-3xl shadow-lg p-6 sticky top-24">

                <p class="text-teal-700 font-bold">
                    RESERVASI VILA
                </p>

                <h2 class="text-2xl font-extrabold mt-2">
                    Pesan penginapan
                </h2>

                <form method="POST" action="/reservasi" class="space-y-3 mt-5">

                    @csrf

                    <label class="block text-sm font-semibold">
                        Pilih unit

                        <select
                            name="unit_vila_id"
                            required
                            class="w-full border rounded-xl p-3 mt-1"
                        >

                            @foreach($vila->units as $u)

                                <option value="{{ $u->id }}">
                                    {{ $u->nama_unit }} ·
                                    {{ $u->kapasitas }} orang ·
                                    Rp {{ number_format($u->harga_per_malam,0,',','.') }}
                                </option>

                            @endforeach

                        </select>

                    </label>

                    @foreach(['tanggal_masuk'=>'Tanggal masuk','tanggal_keluar'=>'Tanggal keluar'] as $name=>$label)

                        <label class="block text-sm font-semibold">

                            {{ $label }}

                            <input
                                type="date"
                                name="{{ $name }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="w-full border rounded-xl p-3 mt-1"
                            >

                        </label>

                    @endforeach

                    <label class="block text-sm font-semibold">

                        Jumlah tamu

                        <input
                            type="number"
                            name="jumlah_tamu"
                            min="1"
                            required
                            class="w-full border rounded-xl p-3 mt-1"
                        >

                    </label>

                    @foreach(['nama_tamu'=>'Nama lengkap','email'=>'Email','no_telepon'=>'Nomor telepon'] as $name=>$label)

                        <label class="block text-sm font-semibold">

                            {{ $label }}

                            <input
                                name="{{ $name }}"
                                type="{{ $name==='email'?'email':'text' }}"
                                required
                                class="w-full border rounded-xl p-3 mt-1"
                            >

                        </label>

                    @endforeach

                    <label class="block text-sm font-semibold">

                        Catatan (opsional)

                        <textarea
                            name="catatan"
                            class="w-full border rounded-xl p-3 mt-1"
                        ></textarea>

                    </label>

                    <button
                        class="w-full bg-amber-500 hover:bg-amber-600 rounded-xl p-4 font-extrabold transition"
                    >
                        Kirim Reservasi
                    </button>

                    <p class="text-xs text-slate-500">
                        Reservasi menunggu konfirmasi pengelola.
                        Pembayaran dilakukan langsung kepada pengelola.
                    </p>

                </form>

            </div>

        </div>

    </div>

</section>

{{-- POPUP GALERI FOTO --}}
@if($vila->galeri->isNotEmpty())

<div
    id="popupGaleri"
    class="fixed inset-0 bg-black/90 z-[9999] hidden items-center justify-center p-4"
    onclick="tutupGaleri()"
>

    {{-- TOMBOL TUTUP --}}
    <button
        type="button"
        onclick="tutupGaleri()"
        class="absolute top-5 right-6 text-white text-4xl font-bold hover:text-amber-400"
        aria-label="Tutup galeri"
    >
        &times;
    </button>

    {{-- TOMBOL SEBELUMNYA --}}
    <button
        type="button"
        onclick="event.stopPropagation(); fotoSebelumnya()"
        class="absolute left-3 md:left-8 text-white text-4xl font-bold hover:text-amber-400"
        aria-label="Foto sebelumnya"
    >
        &#10094;
    </button>

    {{-- FOTO UTAMA --}}
    <div
        class="max-w-5xl w-full text-center"
        onclick="event.stopPropagation()"
    >

        <img
            id="gambarPopup"
            src=""
            alt=""
            class="max-h-[75vh] max-w-full mx-auto object-contain rounded-xl"
        >

        <h3
            id="judulPopup"
            class="text-white font-bold text-xl mt-4"
        ></h3>

        <p
            id="keteranganPopup"
            class="text-slate-300 text-sm mt-2"
        ></p>

        <p
            id="nomorPopup"
            class="text-slate-400 text-xs mt-3"
        ></p>

    </div>

    {{-- TOMBOL BERIKUTNYA --}}
    <button
        type="button"
        onclick="event.stopPropagation(); fotoBerikutnya()"
        class="absolute right-3 md:right-8 text-white text-4xl font-bold hover:text-amber-400"
        aria-label="Foto berikutnya"
    >
        &#10095;
    </button>

    {{-- TOMBOL KEMBALI --}}
    <button
        type="button"
        onclick="tutupGaleri()"
        class="absolute bottom-5 left-1/2 -translate-x-1/2 bg-white text-slate-900 px-6 py-3 rounded-full font-bold hover:bg-amber-400 transition"
    >
        ← Kembali ke Profil Vila
    </button>

</div>

<script>

    const daftarFoto = @json(
        $vila->galeri->map(function($foto) {
            return [
                'url' => asset('storage/'.$foto->berkas),
                'judul' => $foto->judul,
                'keterangan' => $foto->keterangan ?? ''
            ];
        })->values()
    );

    let indexFoto = 0;

    function bukaGaleri(index) {

        indexFoto = index;

        tampilkanFoto();

        const popup = document.getElementById('popupGaleri');

        popup.classList.remove('hidden');
        popup.classList.add('flex');

        document.body.style.overflow = 'hidden';

    }

    function tampilkanFoto() {

        const foto = daftarFoto[indexFoto];

        document.getElementById('gambarPopup').src = foto.url;
        document.getElementById('gambarPopup').alt = foto.judul;

        document.getElementById('judulPopup').textContent = foto.judul;

        document.getElementById('keteranganPopup').textContent =
            foto.keterangan;

        document.getElementById('nomorPopup').textContent =
            (indexFoto + 1) + ' dari ' + daftarFoto.length + ' foto';

    }

    function tutupGaleri() {

        const popup = document.getElementById('popupGaleri');

        popup.classList.add('hidden');
        popup.classList.remove('flex');

        document.body.style.overflow = '';

    }

    function fotoSebelumnya() {

        indexFoto--;

        if (indexFoto < 0) {
            indexFoto = daftarFoto.length - 1;
        }

        tampilkanFoto();

    }

    function fotoBerikutnya() {

        indexFoto++;

        if (indexFoto >= daftarFoto.length) {
            indexFoto = 0;
        }

        tampilkanFoto();

    }

    document.addEventListener('keydown', function(event) {

        const popup = document.getElementById('popupGaleri');

        if (!popup || popup.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            tutupGaleri();
        }

        if (event.key === 'ArrowLeft') {
            fotoSebelumnya();
        }

        if (event.key === 'ArrowRight') {
            fotoBerikutnya();
        }

    });

</script>

@endif

@endsection