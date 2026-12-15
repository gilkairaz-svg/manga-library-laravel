<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Manga;
use Illuminate\Support\Facades\DB;

/**
 * Padanan dashboard.php.
 */
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahManga' => Manga::count(),
            'jumlahAdmin' => Admin::count(),
            'genreList' => Manga::select('genre', DB::raw('COUNT(*) AS total'))
                ->groupBy('genre')
                ->orderByDesc('total')
                ->get(),
        ]);
    }
}
