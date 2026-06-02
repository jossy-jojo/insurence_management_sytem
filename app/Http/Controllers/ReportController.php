<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Client;
use App\Models\Payment;
use App\Models\Policy;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $summary = [
            'clients' => Client::count(),
            'policies' => Policy::count(),
            'claims' => Claim::count(),
            'payments' => Payment::count(),
            'total_premium' => Policy::sum('premium'),
            'total_claims' => Claim::sum('amount'),
            'total_payments' => Payment::sum('amount'),
        ];

        $claimsByStatus = Claim::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('reports.index', compact('summary', 'claimsByStatus'));
    }
}
