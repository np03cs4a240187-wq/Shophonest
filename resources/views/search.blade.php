@extends('layouts.app')
@section('title','Search')
@section('content')
<section class="page-width">
    <h1>Search products</h1>
    <form class="search-box" action="{{ route('search') }}"><input type="search" name="q" value="{{ $query }}" placeholder="Product or model number"><button class="button">Search</button></form>
    @foreach($products as $product)
        <article class="search-result"><a href="{{ route('product', $product->id) }}"><img src="{{ asset('assets/img/'.$product->image) }}" alt="{{ $product->name }}" width="160"><h2>{{ $product->name }}</h2></a><p>{{ $product->variant }} · {{ $product->brand }}</p><p>From NPR {{ number_format($product->offers[0]->price ?? 0) }}</p></article>
    @endforeach
    @if($products->isEmpty())<p>No products found.</p>@endif
</section>
@endsection
