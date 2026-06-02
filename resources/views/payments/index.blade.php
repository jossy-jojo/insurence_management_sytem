@extends('layouts.app')
@section('content')
<div class="container"><h3>Payments</h3><a href="{{ route('payments.create') }}" class="btn btn-primary mb-3">Add Payment</a>
<table class="table table-bordered"><thead><tr><th>ID</th><th>Policy</th><th>Amount</th><th>Date</th><th>Actions</th></tr></thead><tbody>
@foreach($payments as $payment)<tr><td>{{ $payment->payment_id }}</td><td>{{ $payment->policy_id }}</td><td>{{ $payment->amount }}</td><td>{{ $payment->payment_date }}</td><td><a class="btn btn-sm btn-warning" href="{{ route('payments.edit',$payment) }}">Edit</a><form method="POST" action="{{ route('payments.destroy',$payment) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach
</tbody></table>{{ $payments->links() }}</div>
@endsection
