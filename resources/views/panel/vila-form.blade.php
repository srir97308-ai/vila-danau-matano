
@extends('panel.layout')

@section('panel')

<h1 class="text-3xl font-black">
    {{ $vila ? 'Ubah' : 'Tambah' }} Vila
</h1>

<form
    method="POST"
    enctype="multipart/form-data"
    action="{{ $vila ? '/panel/vila/'.$vila->id : '/panel/vila' }}"
    class="bg-white rounded-2xl p-6 mt-5 space-y-4"
>
    @csrf

    @if($vila)
        @method('PUT')
    @endif

    {{-- NAMA, ALAMAT, JARAK, DAN KONTAK --}}
    @foreach([
        'nama_vila' => 'Nama Vila',
        'alamat' => 'Alamat',
        'jarak_danau_m' => 'Jarak ke Danau (meter)',
        'kontak' => 'Kontak'
    ] as $n => $l)

        <label class="block text-sm font-bold">
            {{ $l }}

            <input
                name="{{ $n }}"
                value="{{ old($n, $vila->$n ?? '') }}"
                required
                class="w-full border rounded-xl p-3 mt-1"
            >
        </label>

    @endforeach

    {{-- DESKRIPSI --}}
    <label class="block text-sm font-bold">
        Deskripsi

        <textarea
            name="deskripsi"
            required
            class="w-full border rounded-xl p-3 mt-1"
        >{{ old('deskripsi', $vila->deskripsi ?? '') }}</textarea>
    </label>

    {{-- GAMBAR SAMPUL --}}
    <label class="block text-sm font-bold">
        Gambar Sampul (JPG/PNG maks. 2 MB)

        <input
            type="file"
            name="gambar_sampul"
            accept=".jpg,.jpeg,.png"
            class="block mt-2"
        >
    </label>

    @if($vila && $vila->gambar_sampul)
        <div>
            <p class="text-sm text-gray-500 mb-2">
                Gambar saat ini:
            </p>

            <img
                src="{{ asset('storage/'.$vila->gambar_sampul) }}"
                class="w-48 h-32 object-cover rounded-xl"
                alt="Gambar Vila"
            >
        </div>
    @endif

    {{-- FASILITAS --}}
    <div class="font-bold">
        Fasilitas

        @foreach($fasilitas as $f)

            <label class="font-normal flex gap-2 mt-2">
                <input
                    type="checkbox"
                    name="fasilitas[]"
                    value="{{ $f->id }}"
                    @checked(
                        in_array(
                            $f->id,
                            old(
                                'fasilitas',
                                $vila
                                    ? $vila->fasilitas->pluck('id')->all()
                                    : []
                            )
                        )
                    )
                >

                {{ $f->nama_fasilitas }}
            </label>

        @endforeach
    </div>

    {{-- STATUS PUBLIKASI KHUSUS ADMIN --}}
    @if(auth()->user()->role === 'admin')

        <div class="border-t pt-5 mt-5">

            <label class="block text-sm font-bold mb-2">
                Status Publikasi Vila
            </label>

            <select
                name="status"
                required
                class="w-full border rounded-xl p-3"
            >

                <option
                    value="draft"
                    {{ old('status', $vila->status ?? 'draft') == 'draft' ? 'selected' : '' }}
                >
                    Draft (Belum Ditampilkan)
                </option>

                <option
                    value="terbit"
                    {{ old('status', $vila->status ?? 'draft') == 'terbit' ? 'selected' : '' }}
                >
                    Terbitkan (Tampilkan di Website)
                </option>

            </select>

            <p class="text-sm text-gray-500 mt-2">
                Pilih Draft untuk menyimpan vila sementara.
                Pilih Terbitkan agar vila dapat dilihat pengunjung.
            </p>

        </div>

    @else

        <p class="text-sm text-blue-600">
            Vila baru akan disimpan sebagai Draft dan menunggu pemeriksaan Admin.
        </p>

    @endif

    {{-- TOMBOL SIMPAN DAN BATAL --}}
    <div class="pt-3">

        <button
            type="submit"
            class="bg-teal-800 hover:bg-teal-900 text-white px-6 py-3 rounded-xl font-bold"
        >
            Simpan Vila
        </button>

        <a
            href="/panel/vila"
            class="ml-3 text-gray-600 hover:text-teal-800"
        >
            Batal
        </a>

    </div>

</form>

{{-- PESAN ERROR VALIDASI --}}
@if($errors->any())

    <div class="bg-red-100 text-red-700 p-4 rounded-xl mt-4">
        {{ $errors->first() }}
    </div>

@endif

@endsection
