<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\BusinessProfile;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    // --- BAGIAN HALAMAN PUBLIK (TETAP DIPERTAHANKAN) ---
    public function index()
    {
        $profile = BusinessProfile::first();
        $menus = Menu::where('status_tersedia', true)->take(4)->get();

        return view('welcome', compact('profile', 'menus'));
    }

    public function menu()
    {
        $menus = Menu::all();
        return view('menu', compact('menus'));
    }

    public function sponsorship()
    {
        $profile = BusinessProfile::first();
        return view('sponsorship', compact('profile'));
    }

    // --- BAGIAN CRUD KELOLA MENU & STOK (OWNER) ---
    public function manage(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->latest()->get();

        return view('owner.menus.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori'  => 'required|in:manis,asin',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->uploadKeImagesMenu($request->file('gambar'));
        }

        $validated['status_tersedia'] = $validated['stok'] > 0;

        Menu::create($validated);

        return redirect()->route('owner.menus.index')
            ->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori'  => 'required|in:manis,asin',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusFileGambar($menu->gambar);
            $validated['gambar'] = $this->uploadKeImagesMenu($request->file('gambar'));
        }

        $validated['status_tersedia'] = $validated['stok'] > 0;

        $menu->update($validated);

        return redirect()->route('owner.menus.index')
            ->with('success', 'Data menu dan stok berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        try {
            $gambarPath = $menu->gambar;

            $menu->delete();
            $this->hapusFileGambar($gambarPath);

            return redirect()->route('owner.menus.index')
                ->with('success', 'Menu berhasil dihapus.');
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return redirect()->route('owner.menus.index')
                    ->with('error', 'Menu tidak dapat dihapus karena masih tercatat pada data pesanan.');
            }

            throw $e;
        }
    }

    private function uploadKeImagesMenu($file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $namaFile = time() . '_' . uniqid() . '.' . $ext;
        $targetDir = public_path('images/menu');

        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0775, true);
        }

        $file->move($targetDir, $namaFile);

        return 'images/menu/' . $namaFile;
    }

    private function hapusFileGambar(?string $path): void
    {
        if (!$path) {
            return;
        }

        $clean = ltrim($path, '/');
        $candidates = [
            public_path($clean),
            public_path('images/menu/' . basename($clean)),
            public_path('images/menus/' . basename($clean)),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $clean)),
        ];

        foreach (array_unique($candidates) as $filePath) {
            if (File::exists($filePath) && File::isFile($filePath)) {
                @File::delete($filePath);
            }
        }
    }
}