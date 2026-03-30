@extends('layouts.app')
@section('title', 'Distance Calculator')
@section('content')
<div class="container mt-5">


    <div class="card">
        <div class="card-header bg-primary text-white">
           Calculate Distance Between Two Points
        </div>

        <div class="card-body">

            <form action="{{ route('distance.calculate') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="">Latitude 1</label>
                    <input type="text" name="lat1" placeholder="Latitude 1" value="{{old('lat1')}}">
                    @error('lat1')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="">Longitude 1</label>
                    <input type="text" name="lon1" placeholder="Longitude 1" value="{{old('lon1')}}">
                    @error('lon1')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="">Latitude 2</label>
                    <input type="text" name="lat2" placeholder="Latitude 2" value="{{old('lat2')}}">
                    @error('lat2')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="">Longitude 2</label>
                    <input type="text" name="lon2" placeholder="Longitude 2" value="{{old('lon2')}}">
                    @error('lon2')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <button type="submit">Calculate</button>
            </form>

            @if(session('distance'))
            <h4>Distance: {{ session('distance') }} KM</h4>
            @endif

        </div>

    </div>

</div>