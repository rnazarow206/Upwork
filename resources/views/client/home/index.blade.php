@extends('client.layouts.app')
@section('title')
    Client
@endsection
@section('content')
    <div class="row p-4">
        <div class="col text-end">
            <a class="btn btn-primary" href="#" onclick="event.preventDefault(); document.getElementById('logout').submit();"><i class="bi-box-arrow-in-left"> </i>Log Out</a>
            <form method="POST" action="{{ route('client.logout') }}" id="logout">
                @csrf
            </form>
        </div>
    </div>
    <div class="fs-3 fw-semibold text-center">Welcome Client Page</div>
@endsection
