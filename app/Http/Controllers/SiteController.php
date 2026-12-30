<?php

namespace App\Http\Controllers;

use App\Models\{
    Vila,
    UnitVila,
    Fasilitas,
    Reservasi,
    User,
    GaleriVila
};

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{
    Auth,
    DB,
    Hash,
    Storage
};

use Illuminate\Support\Str;
use Carbon\Carbon;

class SiteController extends Controller
{
    public function home()
    {
        $vilas = Vila::with(['units', 'fasilitas'])
            ->where('status', 'terbit')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('vilas'));
    }

    public function villas(Request $r)
    {
        $q = Vila::with(['units', 'fasilitas'])
            ->where('status', 'terbit');

        if ($r->filled('q')) {
            $q->where('nama_vila', 'like', '%' . $r->q . '%');
        }

        if ($r->filled('max')) {
            $q->whereHas('units', fn($x) =>
                $x->where('harga_per_malam', '<=', $r->max)
            );
        }

        if ($r->filled('tamu')) {
            $q->whereHas('units', fn($x) =>
                $x->where('kapasitas', '>=', $r->tamu)
            );
        }

        $vilas = $q->paginate(9)->withQueryString();

        return view('villas', compact('vilas'));
    }

    public function detail(string $slug)
    {
        $vila = Vila::with([
            'units',
            'fasilitas',
            'galeri'
        ])
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->firstOrFail();

        return view('detail', compact('vila'));
    }

    public function recommend(Request $r)
    {
        $hasil = collect();
        $fasilitas = Fasilitas::all();

        if ($r->isMethod('post')) {
            $data = $r->validate([
                'tanggal_masuk' => 'required|date|after_or_equal:today',
                'tanggal_keluar' => 'required|date|after:tanggal_masuk',
                'jumlah_tamu' => 'required|integer|min:1',
                'anggaran' => 'required|numeric|min:1',
                'fasilitas' => 'nullable|array'
            ]);

            $wanted = $data['fasilitas'] ?? [];

            $vilas = Vila::with(['units', 'fasilitas'])
                ->where('status', 'terbit')
                ->get();

            foreach ($vilas as $v) {
                $available = $v->units->filter(function ($u) use ($data) {
                    if (
                        $u->kapasitas < $data['jumlah_tamu'] ||
                        $u->harga_per_malam > $data['anggaran']
                    ) {
                        return false;
                    }

                    return !Reservasi::where('unit_vila_id', $u->id)
                        ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                        ->where('tanggal_masuk', '<', $data['tanggal_keluar'])
                        ->where('tanggal_keluar', '>', $data['tanggal_masuk'])
                        ->exists();
                });

                if ($available->isEmpty()) {
                    continue;
                }

                $u = $available->sortBy('harga_per_malam')->first();

                $price = max(
                    0,
                    ($data['anggaran'] - $u->harga_per_malam) / $data['anggaran']
                );

                $names = $v->fasilitas->pluck('id')->all();

                $facility = count($wanted)
                    ? count(array_intersect($wanted, $names)) / count($wanted)
                    : 1;

                $near = max(0, 1 - ($v->jarak_danau_m / 2000));

                $score = (.35 * $price) + (.35 * $facility) + (.30 * $near);

                $hasil->push([
                    'vila' => $v,
                    'unit' => $u,
                    'score' => $score
                ]);
            }

            $hasil = $hasil->sortByDesc('score')->values();
        }

        return view('recommend', compact('hasil', 'fasilitas'));
    }

    public function reserve(Request $r)
    {
        $d = $r->validate([
            'unit_vila_id' => 'required|exists:unit_vila,id',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
            'tanggal_keluar' => 'required|date|after:tanggal_masuk',
            'jumlah_tamu' => 'required|integer|min:1',
            'nama_tamu' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_telepon' => 'required|string|max:20',
            'catatan' => 'nullable|string'
        ]);

        $res = DB::transaction(function () use ($d) {
            $u = UnitVila::whereKey($d['unit_vila_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $d['jumlah_tamu'] > $u->kapasitas ||
                Reservasi::where('unit_vila_id', $u->id)
                    ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                    ->where('tanggal_masuk', '<', $d['tanggal_keluar'])
                    ->where('tanggal_keluar', '>', $d['tanggal_masuk'])
                    ->exists()
            ) {
                return null;
            }

            $n = Carbon::parse($d['tanggal_masuk'])
                ->diffInDays(Carbon::parse($d['tanggal_keluar']));

            return Reservasi::create($d + [
                'kode_reservasi' => 'VLA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_harga' => $n * $u->harga_per_malam,
                'status' => 'menunggu'
            ]);
        });

        if (!$res) {
            return back()->withInput()->with(
                'error',
                'Unit tidak tersedia pada tanggal tersebut atau kapasitas tidak mencukupi.'
            );
        }

        return redirect()->route('status')
            ->with('kode_baru', $res->kode_reservasi);
    }

    public function status(Request $r)
    {
        $reservasi = null;

        if ($r->filled('kode')) {
            $reservasi = Reservasi::with('unit.vila')
                ->where('kode_reservasi', $r->kode)
                ->first();
        }

        return view('status', compact('reservasi'));
    }

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $r)
    {
        $d = $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($d)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $r->session()->regenerate();

        return redirect('/panel/dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/');
    }

    public function dashboard()
    {
        $total = Vila::count();
        $terbit = Vila::where('status', 'terbit')->count();
        $draft = Vila::where('status', 'draft')->count();

        $counts = Reservasi::selectRaw('status, count(*) jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $pending = Vila::where('status', 'draft')
            ->with('pengelola')
            ->latest()
            ->get();

        return view('panel.dashboard', compact(
            'total',
            'terbit',
            'draft',
            'counts',
            'pending'
        ));
    }

    public function panelVillas()
    {
        $q = Vila::with('pengelola')->latest();

        if (auth()->user()->role === 'pengelola') {
            $q->where('user_id', auth()->id());
        }

        $vilas = $q->paginate(12);

        return view('panel.villas', compact('vilas'));
    }

    // TAMBAH DAN EDIT VILA
    public function saveVila(Request $r, ?Vila $vila = null)
    {
        $d = $r->validate([
            'nama_vila' => 'required|max:150',
            'alamat' => 'required|max:200',
            'jarak_danau_m' => 'required|integer|min:0',
            'kontak' => 'required|max:30',
            'deskripsi' => 'required',
            'gambar_sampul' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'fasilitas' => 'nullable|array'
        ]);

        $user = auth()->user();

        if (
            $vila &&
            $user->role === 'pengelola' &&
            $vila->user_id != $user->id
        ) {
            abort(403);
        }

        // ADMIN DAPAT MEMILIH STATUS DRAFT ATAU TERBIT
        if ($user->role === 'admin') {
            $statusData = $r->validate([
                'status' => 'required|in:draft,terbit'
            ]);

            $d['status'] = $statusData['status'];
        } elseif (!$vila) {
            // VILA BARU DARI PENGELOLA OTOMATIS DRAFT
            $d['status'] = 'draft';
        }

        $d['user_id'] = $vila
            ? $vila->user_id
            : $user->id;

        $d['slug'] = $vila
            ? $vila->slug
            : Str::slug($d['nama_vila']) . '-' . Str::lower(Str::random(4));

        if ($r->hasFile('gambar_sampul')) {
            $d['gambar_sampul'] = $r->file('gambar_sampul')
                ->store('vila', 'public');
        }

        unset($d['fasilitas']);

        if ($vila) {
            $vila->update($d);
        } else {
            $vila = Vila::create($d);
        }

        if ($r->has('fasilitas')) {
            $vila->fasilitas()->sync($r->fasilitas);
        }

        return redirect('/panel/vila')
            ->with('success', 'Data vila berhasil disimpan.');
    }

    public function createVila()
    {
        return view('panel.vila-form', [
            'vila' => null,
            'fasilitas' => Fasilitas::all()
        ]);
    }

    public function editVila(Vila $vila)
    {
        if (
            auth()->user()->role === 'pengelola' &&
            $vila->user_id != auth()->id()
        ) {
            abort(403);
        }

        return view('panel.vila-form', [
            'vila' => $vila,
            'fasilitas' => Fasilitas::all()
        ]);
    }

    public function updateVila(Request $r, Vila $vila)
    {
        return $this->saveVila($r, $vila);
    }

    public function deleteVila(Vila $vila)
    {
        if (
            auth()->user()->role === 'pengelola' &&
            $vila->user_id != auth()->id()
        ) {
            abort(403);
        }

        $vila->delete();

        return redirect('/panel/vila')
            ->with('success', 'Vila berhasil dihapus.');
    }

    public function publish(Vila $vila)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $vila->update(['status' => 'terbit']);

        return back()->with('success', 'Vila berhasil diterbitkan.');
    }

    // UNIT VILA
    public function units()
    {
        $q = UnitVila::with('vila');

        if (auth()->user()->role === 'pengelola') {
            $q->whereHas('vila', fn($x) =>
                $x->where('user_id', auth()->id())
            );
        }

        $units = $q->latest()->get();

        $vilas = Vila::when(
            auth()->user()->role === 'pengelola',
            fn($x) => $x->where('user_id', auth()->id())
        )->get();

        return view('panel.units', compact('units', 'vilas'));
    }

    public function saveUnit(Request $r)
    {
        $d = $r->validate([
            'vila_id' => 'required|exists:vila,id',
            'nama_unit' => 'required|max:100',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_malam' => 'required|numeric|min:1',
            'keterangan' => 'nullable'
        ]);

        $v = Vila::findOrFail($d['vila_id']);

        if (
            auth()->user()->role === 'pengelola' &&
            $v->user_id != auth()->id()
        ) {
            abort(403);
        }

        UnitVila::create($d);

        return back()->with('success', 'Unit ditambahkan.');
    }

    public function deleteUnit(UnitVila $unit)
    {
        if (
            auth()->user()->role === 'pengelola' &&
            $unit->vila->user_id != auth()->id()
        ) {
            abort(403);
        }

        $unit->delete();

        return back()->with('success', 'Unit dihapus.');
    }

    // RESERVASI
    public function reservations()
    {
        $q = Reservasi::with('unit.vila')->latest();

        if (auth()->user()->role === 'pengelola') {
            $q->whereHas('unit.vila', fn($x) =>
                $x->where('user_id', auth()->id())
            );
        }

        $reservasis = $q->paginate(15);

        return view('panel.reservations', compact('reservasis'));
    }

    public function reservationStatus(Request $r, Reservasi $reservasi)
    {
        $r->validate([
            'status' => 'required|in:dikonfirmasi,ditolak,selesai'
        ]);

        if (
            auth()->user()->role === 'pengelola' &&
            $reservasi->unit->vila->user_id != auth()->id()
        ) {
            abort(403);
        }

        $reservasi->update(['status' => $r->status]);

        return back()->with('success', 'Status reservasi diperbarui.');
    }

    // GALERI VILA
    public function galleries()
    {
        $q = GaleriVila::with('vila')->latest();

        if (auth()->user()->role === 'pengelola') {
            $q->whereHas('vila', fn($x) =>
                $x->where('user_id', auth()->id())
            );
        }

        $galleries = $q->get();

        $vilas = Vila::when(
            auth()->user()->role === 'pengelola',
            fn($x) => $x->where('user_id', auth()->id())
        )->get();

        return view('panel.galleries', compact('galleries', 'vilas'));
    }

    public function saveGallery(Request $r)
    {
        $d = $r->validate([
            'vila_id' => 'required|exists:vila,id',
            'judul' => 'required|max:150',
            'berkas' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable'
        ]);

        $v = Vila::findOrFail($d['vila_id']);

        if (
            auth()->user()->role === 'pengelola' &&
            $v->user_id != auth()->id()
        ) {
            abort(403);
        }

        $d['user_id'] = auth()->id();
        $d['berkas'] = $r->file('berkas')->store('galeri', 'public');

        GaleriVila::create($d);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function deleteGallery(GaleriVila $gallery)
    {
        if (
            auth()->user()->role === 'pengelola' &&
            $gallery->vila->user_id != auth()->id()
        ) {
            abort(403);
        }

        Storage::disk('public')->delete($gallery->berkas);
        $gallery->delete();

        return back()->with('success', 'Foto galeri dihapus.');
    }

    // PENGGUNA
    public function users()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $users = User::latest()->get();

        return view('panel.users', compact('users'));
    }

    public function saveUser(Request $r)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,pengelola',
            'no_telepon' => 'nullable|max:20'
        ]);

        $d['password'] = Hash::make($d['password']);

        User::create($d);

        return back()->with('success', 'Pengguna ditambahkan.');
    }

    public function deleteUser(User $user)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun sendiri tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
