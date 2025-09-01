@extends('layouts.app')

@section('title', 'Create User - Laravel CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h2 class="mb-0">Create New User</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control"
                               id="name" name="name" value="{{ old('name') }}"
                               placeholder="Enter user name" required>
                        @error('name')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control"
                               id="email" name="email" value="{{ old('email') }}"
                               placeholder="Enter user email" required>
                        @error('email')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control"
                               id="password" name="password" value="{{ old('password') }}"
                               placeholder="Enter user password" required>
                        @error('password')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="birthday" class="form-label">Birth Day</label>
                        <input type="text" class="form-control"
                               id="birthday" name="birthday" value="{{ old('birthday') }}"
                               placeholder="Enter user birthday" required>
                        @error('birthday')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="avater_path" class="form-label">Avater Path</label>
                        <input type="text" class="form-control"
                               id="avater_path" name="avater_path" value="{{ old('avater_path') }}"
                               placeholder="Enter user avater_path">
                        @error('avater_path')
                            <div>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
