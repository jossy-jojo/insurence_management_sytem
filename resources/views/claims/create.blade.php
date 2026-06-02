@extends('layouts.app')
@section('content')
<div class="container"><h3>Add Claim</h3><form method="POST" action="{{ route('claims.store') }}">@csrf
<div class="mb-3"><label>Policy</label><select name="policy_id" class="form-control" required>@foreach($policies as $policy)<option value="{{ $policy->policy_id }}">#{{ $policy->policy_id }} - {{ optional($policy->client)->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
<div class="mb-3"><label>Date</label><input type="date" name="date" class="form-control" required></div>
<div class="mb-3"><label>Status</label><input name="status" class="form-control" value="pending" required></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
<button class="btn btn-primary">Save</button></form></div>
@endsection
