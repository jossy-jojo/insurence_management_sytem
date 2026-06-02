@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Insurance Management Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-3"><div class="card p-3">Clients: <strong>{{ $stats['clients'] }}</strong></div></div>
        <div class="col-md-3"><div class="card p-3">Policies: <strong>{{ $stats['policies'] }}</strong></div></div>
        <div class="col-md-3"><div class="card p-3">Claims: <strong>{{ $stats['claims'] }}</strong></div></div>
        <div class="col-md-3"><div class="card p-3">Payments: <strong>{{ $stats['payments'] }}</strong></div></div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <a href="{{ route('clients.index') }}" class="btn btn-primary">Manage Clients</a>
        <a href="{{ route('policies.index') }}" class="btn btn-primary">Manage Policies</a>
        <a href="{{ route('claims.index') }}" class="btn btn-primary">Manage Claims</a>
        <a href="{{ route('payments.index') }}" class="btn btn-primary">Manage Payments</a>
        <a href="{{ route('reports.index') }}" class="btn btn-dark">View Reports</a>
    </div>
    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
