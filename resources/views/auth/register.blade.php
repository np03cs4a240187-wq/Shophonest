@extends('layouts.app')
@section('title','Register')
@section('content')
<section class="page-width"><h1>Register</h1><form method="POST" action="{{ route('register.submit') }}">@csrf<label>Name<input type="text" name="name" value="{{ old('name') }}" required></label><label>Email<input type="email" name="email" value="{{ old('email') }}" required></label><label>Password<input type="password" name="password" required></label><label>Confirm password<input type="password" name="password_confirmation" required></label><button class="button">Create account</button></form></section>
@endsection
