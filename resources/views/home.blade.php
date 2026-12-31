@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset('img/game.png') }}" class="card-img-top img-fluid p-3" alt="Game Controller">
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset('img/safe.png') }}" class="card-img-top img-fluid p-3" alt="Safe Box">
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset('img/submarine.png') }}" class="card-img-top img-fluid p-3" alt="Submarine">
            </div>
        </div>
    </div>
</div>
@endsection