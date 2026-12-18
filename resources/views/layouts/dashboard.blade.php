@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex">
        @include('partials.sidebar')
        <div class="flex-grow-1 p-4">
            @yield('dashboard-content')
        </div>
    </div>
</div>
@endsection