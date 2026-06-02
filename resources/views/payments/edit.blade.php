@extends('layouts.app')
@section('content')
<div class="container"><h3>Edit Payment</h3><form method="POST" action="{{ route('payments.update',$payment) }}">@csrf @method('PUT')
<div class="mb-3"><label>Policy</label><select name="policy_id" class="form-control" required>@foreach($policies as $policy)<option value="{{ $policy->policy_id }}" {{ $payment->policy_id == $policy->policy_id ? 'selected' : '' }}>#{{ $policy->policy_id }} - {{ optional($policy->client)->name }}</option>@endforeach</select></div>
<div class="mb-3"><label>Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ $payment->amount }}" required></div>
<div class="mb-3"><label>Payment Date</label><input type="date" name="payment_date" class="form-control" value="{{ $payment->payment_date }}" required></div>
<div class="mb-3"><label>Method</label><input name="method" class="form-control" value="{{ $payment->method }}" required></div>
<div class="mb-3"><label>Reference</label><input name="reference" class="form-control" value="{{ $payment->reference }}"></div>
<button class="btn btn-primary">Update</button></form></div>
@endsection
