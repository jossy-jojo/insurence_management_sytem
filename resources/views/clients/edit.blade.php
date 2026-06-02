@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Client</h3>
    <form method="POST" action="{{ route('clients.update', $client) }}">@csrf @method('PUT')
        <div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ old('name', $client->name) }}" required></div>
        <div class="mb-3"><label>Phone</label><input name="phone" class="form-control" value="{{ old('phone', $client->phone) }}" required></div>
        <div class="mb-3"><label>Email</label><input name="email" class="form-control" value="{{ old('email', $client->email) }}"></div>
        <div class="mb-3"><label>Address</label><input name="address" class="form-control" value="{{ old('address', $client->address) }}"></div>
        <button class="btn btn-primary">Update</button> <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
