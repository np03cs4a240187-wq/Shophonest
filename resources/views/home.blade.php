@extends('layouts.app')
@section('bodyClass','home')
@section('content')
<section class="hero"><div class="stage">
    <div class="hero-text">
        <h1>Same<br> headphones.<br> Four sellers.<br> Four prices.</h1>
        <form class="search-box" action="{{ route('search') }}"><input type="search" name="q" placeholder="Product or model number"><button class="button">Compare prices</button></form>
        <p class="try">Try <a href="{{ route('search', ['q'=>'Sangeet H20']) }}">Sangeet H20</a> <a href="{{ route('search', ['q'=>'kettle']) }}">a steel kettle</a> <a href="{{ route('search', ['q'=>'running shoes']) }}">running shoes</a></p>
    </div>
    <div class="hero-art"><a href="{{ route('product', $product->id) }}"><img class="photo hero-photo" src="{{ asset('assets/img/'.$product->image) }}" alt="{{ $product->name }}"></a>
        @foreach($offers as $offer)<a class="tag hero-tag" href="{{ route('product', $product->id) }}"><span class="tag-body"><strong>{{ $offer->seller }}</strong><small>NPR</small><span class="tag-price">{{ number_format($offer->price) }}</span><small>{{ $offer->credibility ? $offer->credibility['label'].' in reviews' : 'Review estimate unavailable' }}</small></span></a>@endforeach
    </div>
</div></section>
<section class="categories"><div class="stage"><h2>What are you comparing today?</h2>
    @foreach(['Bags'=>'bag.jpg','Shoes'=>'shoes.jpg','Kitchen'=>'kettle.jpg','Phones'=>'phone.jpg'] as $name=>$image)
        <a class="category" href="{{ route('search', ['category'=>$name]) }}"><img class="photo" src="{{ asset('assets/img/'.$image) }}" alt=""> {{ $name }}</a>
    @endforeach
</div></section>
@endsection
