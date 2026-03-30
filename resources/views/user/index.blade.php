@extends('layouts.app')
@section('title', 'Users List')
@section('content')
<div class="container">
    @session('success')
    <div class="alert alert-success" role="alert">
        {{ $value }}
    </div>
    @endsession

    <div class="card mt-5">
        <div class="card-header">Users
            <a href="{{route('user.create')}}" class="btn btn-success float-right">Add New</a>
        </div>

        <div class="card-body">
            @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Profile Picture</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->mobile_no }}</td>
                        <td><img src="{{ asset('storage/profile_pictures/' . $user->profile_pic) }}" class="rounded-circle" style="width: 50px; height: 50px;"></td>

                        <td>
                            <form action="{{route('user.destroy',$user->id)}}" method="post">
                                @csrf
                                <a href="{{route('user.edit',$user->id)}}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{route('user.show',$user->id)}}" class="btn btn-sm btn-info">Show</a>
                                @method('delete')
                                <button class="btn btn-sm btn-danger" onclick="confirm('are you want to sure to delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
           
        </div>
         <div class="d-flex justify-content-center">
                {{ $users->links('pagination::bootstrap-4') }}
            </div>
    </div>

</div>