@extends('layouts.app')
@section('content')
@section('title', 'Edit User')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">



            <div class="card mt-5">
                <div class="card-header">Edit User</div>
                <div class="card-body">
                    <form method="post" action="{{route('user.update', $user->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" name="name" id="" class="form-control" placeholder="Enter Name" value="{{$user->name}}" require>
                            @error('name')
                            <small class="text-danger">{{$message}}</small>
                            @enderror

                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Email address</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email" value="{{$user->email}}" required>
                            @error('email')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="">Mobile No</label>
                            <input type="text" name="mobile_no" id="" class="form-control" placeholder="Mobile Number" value="{{$user->mobile_no}}" required>
                            @error('mobile_no')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlFile1">Profile Picture</label>
                            <input type="file" class="form-control-file" id="imageInput" name="profile_pic">
                            @error('profile_pic')
                            <small class="text-danger">{{$message}}</small>
                            @enderror

                            <img
                                id="previewImage"
                                src="{{ asset('storage/profile_pictures/' . $user->profile_pic) }}"
                                alt="Profile Picture"
                                width="120"
                                height="120"
                                style="border-radius: 10px; object-fit: cover;">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {
            let file = event.target.files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                }

                reader.readAsDataURL(file);
            }
        });
    </script>
    @endsection