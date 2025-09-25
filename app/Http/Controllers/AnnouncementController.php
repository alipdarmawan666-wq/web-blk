<?php

namespace App\Http\Controllers;

use App\Models\Announcement; // Pastikan model ini ada di app/Models/Announcement.php
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    /**
     * Menampilkan halaman utama dengan pengumuman yang dikelompokkan per kategori.
     */
    public function index(Request $request)
    {
        // Tentukan urutan kategori yang diinginkan untuk ditampilkan
        $categoryOrder = [
            'Pelatihan Baru',
            'Pengumuman Uji Kompetensi',
            'Hasil Uji Kompetensi',
            'Open Recruitment',
        ];

        $search = $request->input('search');
        $query = Announcement::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'ILIKE', '%' . $search . '%')
                  ->orWhere('isi', 'ILIKE', '%' . $search . '%');
            });
        }
    
        // Ambil semua pengumuman dari database, diurutkan dari yang paling baru
        $announcements = $query->orderBy('created_at', 'desc')
                               ->get()
                               ->groupBy('kategori');
    
        // Urutkan kategori sesuai dengan $categoryOrder
        $orderedAnnouncements = collect($categoryOrder)->mapWithKeys(function ($kategori) use ($announcements) {
            return [$kategori => $announcements->get($kategori, collect())];
        });
    
        // Kirim data ke view
        return view('announcement.index', compact('orderedAnnouncements', 'search'));
    }

    /**
     * Menampilkan halaman kategori dengan semua pengumuman dari kategori tersebut.
     */
    public function category($category)
    {
        // Ambil semua pengumuman dari kategori yang diberikan, urutkan dari yang terbaru
        $announcements = Announcement::where('kategori', $category)
            ->latest()
            ->paginate(10); // Gunakan paginasi jika daftar bisa sangat panjang

        // Kirim data ke view
        return view('announcement.category', compact('announcements', 'category'));
    }
    
    /**
     * Menampilkan detail dari satu pengumuman.
     */
    public function show(Announcement $announcement)
    {
        // Tampilkan view detail pengumuman dengan data yang diberikan
        return view('announcement.show', compact('announcement'));
    }

    // Admin panel methods

    /**
     * Menampilkan daftar semua pengumuman di panel admin.
     */
    public function adminIndex()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->get();
        return view('admin.announcement.index', compact('announcements'));
    }
    
    /**
     * Menampilkan form untuk membuat pengumuman baru.
     */
    public function create()
    {
        $categories = [
            'Pelatihan Baru',
            'Pengumuman Uji Kompetensi',
            'Hasil Uji Kompetensi',
            'Open Recruitment',
        ];
        return view('admin.announcement.create', compact('categories'));
    }

    /**
     * Menyimpan pengumuman baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('announcements', 'public');
        }

        Announcement::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'gambar' => $imagePath,
            'slug' => Str::slug($request->judul, '-'), 
        ]);

        return redirect()->route('admin.announcement.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    /**
     * Menampilkan form untuk mengedit pengumuman.
     */
    public function edit(Announcement $announcement)
    {
        $categories = [
            'Pelatihan Baru',
            'Pengumuman Uji Kompetensi',
            'Hasil Uji Kompetensi',
            'Open Recruitment',
        ];
        return view('admin.announcement.edit', compact('announcement', 'categories'));
    }
    
    /**
     * Memperbarui pengumuman di database.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $announcement->gambar;
        if ($request->hasFile('gambar')) {
            $imagePath = $request->file('gambar')->store('announcements', 'public');
        }

        $announcement->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'gambar' => $imagePath,
            'slug' => Str::slug($request->judul, '-'),
        ]);

        return redirect()->route('admin.announcement.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Menghapus pengumuman dari database.
     */
    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('admin.announcement.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
