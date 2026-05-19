<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Pensil;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        $totalBuku    = Buku::count();
        $totalPensil  = Pensil::count();
        $totalUser    = User::count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totaladmin   = User::where('role', 'admin')->count();

        return view('home', compact(
            'totalBuku',
            'totalPensil',
            'totalUser',
            'totalPetugas',
            'totaladmin'
        ));
    }
}
