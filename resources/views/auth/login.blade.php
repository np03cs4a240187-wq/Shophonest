@extends('layouts.app')
@section('title','Log in')
@section('content')
<section class="page-width"><h1>Log in</h1><form method="POST" action="{{ route('login.submit') }}">@csrf<label>Email<input type="email" name="email" value="{{ old('email') }}" required></label><label>Password<input type="password" name="password" required></label><button class="button">Log in</button></form><p><a href="{{ route('register') }}">Create an account</a></p></section>
@endsection
