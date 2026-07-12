@extends('layouts.app')

@section('content')

<div class="container mt-5">

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success">
            Profile updated successfully.
        </div>
    @endif

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>My Profile</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('profile.update') }}" method="POST">

                @csrf
                @method('PATCH')

                <div class="mb-3">

                    <label class="form-label">Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}"
                        required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                        required>

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <button class="btn btn-success">
                    Update Profile
                </button>

            </form>

        </div>

    </div>

    <br>

    <div class="card shadow border-danger">

        <div class="card-header bg-danger text-white">
            <h5>Delete Account</h5>
        </div>

        <div class="card-body">

            <form
                action="{{ route('profile.destroy') }}"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete your account?')">

                @csrf
                @method('DELETE')

                <div class="mb-3">

                    <label class="form-label">Confirm Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <button class="btn btn-danger">

                    Delete My Account

                </button>

            </form>

        </div>

    </div>

</div>

@endsection