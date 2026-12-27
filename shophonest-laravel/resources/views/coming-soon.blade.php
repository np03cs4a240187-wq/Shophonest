@extends('layouts.app')

@section('title', 'Coming soon')

@section('content')
    <div class="page-width page">
        <h1>Coming soon</h1>
        <p class="large">This page is built in a later step.</p>
        <a class="button" href="{{ route('home') }}">Back to home</a>
    </div>
@endsection
