<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use App\Models\CultureEntry;

/** Menyiapkan budaya terbit dan ringkasan angka untuk beranda. */
class HomeController extends Controller
{
    /** Mengambil budaya terbit sesuai urutan tampil di beranda. */
    public function index()
    {
        $cultures = Culture::published()
            ->whereNull('parent_slug')
            ->orderBy('sort_order')->orderBy('name')
            ->get();

        return view('home', [
            'cultures'      => $cultures,
            'entryCount'    => CultureEntry::whereIn(
                'culture_id',
                Culture::published()->select('id')
            )->count(),
            'provinceCount' => $cultures->pluck('province')->unique()->count(),
        ]);
    }
}
