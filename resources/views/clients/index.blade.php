@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Clients</h3>
    <a href="{{ route('clients.create') }}" class="btn btn-primary mb-3">Add Client</a>
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($clients as $client)
            <tr>
                <td>{{ $client->client_id }}</td><td>{{ $client->name }}</td><td>{{ $client->phone }}</td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('clients.edit', $client) }}">Edit</a>
                    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $clients->links() }}
</div>
@endsection
