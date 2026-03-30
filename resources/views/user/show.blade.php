@extends('layouts.app')
@section('content')
@section('title', 'User Details')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">



            <div class="card mt-5">
                <div class="card-header">User Details</div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{$user->name}}</p>
                    <p><strong>Email:</strong> {{$user->email}}</p>
                    <p><strong>Mobile No:</strong> {{$user->mobile_no}}</p>
                    @if($user->profile_pic)
                        <p><strong>Profile Picture:</strong></p>
                        <img src="{{asset('storage/profile_pictures/'.$user->profile_pic)}}" alt="Profile Picture" class="img-thumbnail" style="width: 150px; height: 150px;">
                    @endif
                </div>
            </div>
        </div>
    </div>

    @endsection