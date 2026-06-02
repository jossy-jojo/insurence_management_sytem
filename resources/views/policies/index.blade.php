@extends('layouts.app')
@section('content')
<div class="container"><h3>Policies</h3><a href="{{ route('policies.create') }}" class="btn btn-primary mb-3">Add Policy</a>
<table class="table table-bordered"><thead><tr><th>ID</th><th>Client</th><th>Type</th><th>Premium</th><th>Actions</th></tr></thead><tbody>
@foreach($policies as $policy)<tr><td>{{ $policy->policy_id }}</td><td>{{ optional($policy->client)->name }}</td><td>{{ $policy->type }}</td><td>{{ $policy->premium }}</td><td><a class="btn btn-sm btn-warning" href="{{ route('policies.edit',$policy) }}">Edit</a><form method="POST" action="{{ route('policies.destroy',$policy) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@endforeach
</tbody></table>{{ $policies->links() }}</div>
@endsection
