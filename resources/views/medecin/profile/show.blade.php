@extends('Mlayout')

@section('title', 'Profile')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 rounded prof">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="mb-0">Your Profile</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img src="{{$medecin->user->image ? asset('storage/' . $medecin->user->image) : asset('profile1.jpg')}}" alt="Current Image" class="img-fluid rounded-circle img-thumbnail" style="max-width: 140px;">
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3 ">
                            <strong>Name:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $medecin->user->name }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $medecin->user->email }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col text-center">
                            <a href="{{ route('medecin.profile.edit') }}" class="btn btn-primary btn-sm">Edit Profile</a>
                            <a href="{{ route('medecin.profile.password') }}" class="btn btn-info btn-sm">Change Password</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
