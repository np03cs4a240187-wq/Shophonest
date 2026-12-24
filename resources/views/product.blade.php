@extends('layouts.app')
@section('title',$product->name)
@section('content')
<section class="page-width">
    <h1>{{ $product->brand }} {{ $product->name }}</h1><p>{{ $product->variant }}</p>
    <img src="{{ asset('assets/img/'.$product->image) }}" alt="{{ $product->name }}" width="320">
    <form method="POST" action="{{ route('saved.toggle', $product->id) }}">@csrf<button class="button">Save product</button></form>
    <h2>Sellers</h2>
    @foreach($offers as $offer)<article><strong>{{ $offer->seller }}</strong> — NPR {{ number_format($offer->price) }} · {{ $offer->credibility['label'] ?? 'Review estimate unavailable' }}</article>@endforeach
    <h2>Specifications</h2>@foreach($specs as $spec)<p><strong>{{ $spec->label }}:</strong> {{ $spec->value }}</p>@endforeach
    <h2>Reviews</h2>@foreach($reviews as $review)<article><strong>{{ $review->reviewer_name }}</strong> · {{ $review->rating }}/5<p>{{ $review->review_text }}</p></article>@endforeach
</section>
@endsection
