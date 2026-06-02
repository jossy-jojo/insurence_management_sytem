<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Client;
use App\Models\Payment;
use App\Models\Policy;
use Illuminate\Http\Request;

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
        $stats = [
            'clients' => Client::count(),
            'policies' => Policy::count(),
            'claims' => Claim::count(),
            'payments' => Payment::count(),
        ];

        return view('home', compact('stats'));
    }
}
