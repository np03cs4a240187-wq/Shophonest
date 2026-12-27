@extends('layouts.app')

@section('bodyClass', 'home')

@section('content')
    <section class="hero">
        <div class="stage">
            <div class="hero-text">
                <h1>Same<br> headphones.<br> Four sellers.<br> Four prices.</h1>
                <form class="search-box" action="{{ route('search') }}">
                    <input type="search" name="q" placeholder="Product or model number" aria-label="Product or model number" required>
                    <button class="button">Compare prices</button>
                </form>
                <p class="try">Try
                    <a href="{{ route('search', ['q' => 'Sangeet H20']) }}">Sangeet H20</a>
                    <a href="{{ route('search', ['q' => 'kettle']) }}">a steel kettle</a>
                    <a href="{{ route('search', ['q' => 'running shoes']) }}">running shoes</a>
                </p>
            </div>
            <div class="hero-art">
                <img class="photo hero-photo" src="{{ asset('images/headphones.jpg') }}" alt="Sangeet H20 headphones, black">
            </div>
        </div>
    </section>
@endsection
