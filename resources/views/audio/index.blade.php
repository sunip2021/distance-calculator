@extends('layouts.app')
@section('title', 'Upload Audio File')
@section('content')
<div class="container mt-5">
   

    <div class="card">
        <div class="card-header bg-primary text-white">
           Upload Audio File
        </div>

        <div class="card-body">

            {{-- Success Message --}}
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            {{-- Validation Error --}}
            @error('audio')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
            @enderror

            <form action="{{ route('audio.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Select Audio File</label>
                    <input type="file" name="audio" class="form-control">
                   
                </div>

                <button class="btn btn-success">Upload</button>
            </form>

            {{-- Show Result --}}
            @if(session('file'))
            <hr>

            <h5>Uploaded Audio:</h5>

            <audio controls class="mt-2">
                <source src="{{ asset('storage/audio/' . session('file')) }}" type="audio/mpeg">
            </audio>

            <p class="mt-2">
                <strong>Duration:</strong> {{ session('duration') }}
            </p>
            @endif

        </div>
      
    </div>

</div>