@extends('layouts.app')
@section('content')
<div class="container">
    <h3>System Reports</h3>
    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card p-3">Total Clients: <strong>{{ $summary['clients'] }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3">Total Policies: <strong>{{ $summary['policies'] }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3">Total Claims: <strong>{{ $summary['claims'] }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3">Total Payments: <strong>{{ $summary['payments'] }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3">Premium Sum: <strong>{{ number_format($summary['total_premium'], 2) }}</strong></div></div>
        <div class="col-md-4"><div class="card p-3">Claim Sum: <strong>{{ number_format($summary['total_claims'], 2) }}</strong></div></div>
    </div>
    <h5>Claims by Status</h5>
    <ul>
        @foreach($claimsByStatus as $status => $count)
            <li>{{ $status }}: {{ $count }}</li>
        @endforeach
    </ul>
</div>
@endsection
