@extends('layouts.app')
@section('title','Saved products')
@section('content')
<section class="page-width"><h1>Saved products</h1>
@foreach($products as $product)<article><a href="{{ route('product', $product->id) }}">{{ $product->name }} — {{ $product->variant }}</a></article>@endforeach
@if($products->isEmpty())<p>No saved products yet.</p>@endif
</section>
@endsection
