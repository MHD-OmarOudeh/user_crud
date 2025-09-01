@extends('layouts.app')

@section('title', $user->name . ' - Laravel CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">{{ $user->name }}</h2>
                    <div class="btn-group" role="group">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">


                <div class="mb-4">
                    <h5>Created:</h5>
                    <p class="lead">{{ $user->created_at ? $user->created_at->format('F d, Y \a\t g:i A') : 'Unknown' }}</p>
                </div>
                <div class="mb-4">
                    <h5>Email:</h5>
                    <p class="lead">{{ $user->email}}</p>
                </div>

                <div class="mb-4">
                    <h5>Birth Day:</h5>
                    <p class="lead">{{ $user->birthday ?? 'Unknown' }}</p>
                </div>

                <div class="mb-4">
                    <h5>Avater Path:</h5>
                    <p class="lead">{{ $user->avater_path ?? 'Unknown' }}</p>
                </div>



                <div class="text-center">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to Users</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
