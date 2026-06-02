@extends('layouts.app')
@section('content')
<div class="container"><h3>Edit Policy</h3><form method="POST" action="{{ route('policies.update',$policy) }}">@csrf @method('PUT')
<div class="mb-3"><label>Client</label><select name="client_id" class="form-control" required>@foreach($clients as $client)<option value="{{ $client->client_id }}" {{ $policy->client_id == $client->client_id ? 'selected' : '' }}>{{ $client->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Type</label><input name="type" class="form-control" value="{{ $policy->type }}" required></div>
<div class="mb-3"><label>Premium</label><input type="number" step="0.01" name="premium" class="form-control" value="{{ $policy->premium }}" required></div>
<div class="mb-3"><label>Start Date</label><input type="date" name="start_date" class="form-control" value="{{ $policy->start_date }}" required></div>
<div class="mb-3"><label>End Date</label><input type="date" name="end_date" class="form-control" value="{{ $policy->end_date }}"></div>
<div class="mb-3"><label>Status</label><input name="status" class="form-control" value="{{ $policy->status }}" required></div>
<button class="btn btn-primary">Update</button></form></div>
@endsection
