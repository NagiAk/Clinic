@extends('dashboard')

@section('title', 'Profile')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-header text-center">
                    <h4 class="mb-0">Your Profile</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('profile1.jpg') }}" alt="Photo de profil" class="img-fluid rounded-circle img-thumbnail">
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-right">
                            <strong>Name:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $user->name }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 text-right">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $user->email }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col text-center">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Edit Profile</a>
                            <a href="{{ route('profile.password') }}" class="btn btn-info btn-sm">Change Password</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
