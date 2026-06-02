@extends('layouts.app')
@section('content')
<div class="container"><h3>Add Policy</h3><form method="POST" action="{{ route('policies.store') }}">@csrf
<div class="mb-3"><label>Client</label><select name="client_id" class="form-control" required>@foreach($clients as $client)<option value="{{ $client->client_id }}">{{ $client->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Type</label><input name="type" class="form-control" required></div>
<div class="mb-3"><label>Premium</label><input type="number" step="0.01" name="premium" class="form-control" required></div>
<div class="mb-3"><label>Start Date</label><input type="date" name="start_date" class="form-control" required></div>
<div class="mb-3"><label>End Date</label><input type="date" name="end_date" class="form-control"></div>
<div class="mb-3"><label>Status</label><input name="status" class="form-control" value="active" required></div>
<button class="btn btn-primary">Save</button></form></div>
@endsection
