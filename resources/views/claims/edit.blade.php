@extends('layouts.app')
@section('content')
<div class="container"><h3>Edit Claim</h3><form method="POST" action="{{ route('claims.update',$claim) }}">@csrf @method('PUT')
<div class="mb-3"><label>Policy</label><select name="policy_id" class="form-control" required>@foreach($policies as $policy)<option value="{{ $policy->policy_id }}" {{ $claim->policy_id == $policy->policy_id ? 'selected' : '' }}>#{{ $policy->policy_id }} - {{ optional($policy->client)->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ $claim->amount }}" required></div>
<div class="mb-3"><label>Date</label><input type="date" name="date" class="form-control" value="{{ $claim->date }}" required></div>
<div class="mb-3"><label>Status</label><input name="status" class="form-control" value="{{ $claim->status }}" required></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $claim->description }}</textarea></div>
<button class="btn btn-primary">Update</button></form></div>
@endsection
