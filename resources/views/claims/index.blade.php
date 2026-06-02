@extends('layouts.app')
@section('content')
<div class="container"><h3>Claims</h3><a href="{{ route('claims.create') }}" class="btn btn-primary mb-3">Add Claim</a>
<table class="table table-bordered"><thead><tr><th>ID</th><th>Policy</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@foreach($claims as $claim)<tr><td>{{ $claim->claim_id }}</td><td>{{ $claim->policy_id }}</td><td>{{ $claim->amount }}</td><td>{{ $claim->status }}</td><td><a class="btn btn-sm btn-warning" href="{{ route('claims.edit',$claim) }}">Edit</a><form method="POST" action="{{ route('claims.destroy',$claim) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach
</tbody></table>{{ $claims->links() }}</div>
@endsection
