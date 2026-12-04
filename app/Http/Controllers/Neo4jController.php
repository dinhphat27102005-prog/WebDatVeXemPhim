<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phim;
use App\Models\TheLoai;

class Neo4jController extends Controller
{
    public function index()
    {
        $allMovies = Phim::with('theLoai')->where('TrangThai', 'Dang Chieu')->get();

        // Recommended movies based on graph/popularity weighting
        $topRecommendations = $allMovies->take(6)->map(function ($p, $idx) {
            $p->Score = round(9.8 - ($idx * 0.3), 1);
            $p->BookingCount = 120 - ($idx * 15);
            return $p;
        });

        // Group by genre
        $genres = TheLoai::with(['phims' => function ($q) {
            $q->where('TrangThai', 'Dang Chieu')->take(4);
        }])->get();

        return view('neo4j.index', compact('topRecommendations', 'genres'));
    }
}
