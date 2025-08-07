@extends('master')
@section('content')

<div class="container cursor-product">
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            @foreach ($products as $index => $item)
                <li data-target="#carouselExampleIndicators" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>
            @endforeach
        </ol>

        <div class="carousel-inner">
            @foreach ($products as $index => $item)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <a href="detail/{{$item['id']}}">
                        <img class="d-block w-100 slider-img" src="{{ $item['gallery'] }}" alt="Slide {{ $index + 1 }}">
                    <div class="carousel-caption d-none d-md-block slider-text">
                        <h3>{{ $item['name'] ?? 'chandan' }}</h3>
                        <p>{{$item['description']}}</p>
                    </div>
                    </a>
                </div>
            @endforeach
        </div>

        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
<div class="trending-wrapper">
    <h1>Trending Products</h1>
    <div class="row">
        @foreach ($products as $index => $item)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="trending-item text-center">
                    <a href="detail/{{ $item['id'] }}">
                        <img class="trending-img mb-2" src="{{ $item['gallery'] }}" alt="Slide {{ $index + 1 }}">
                        <h5>{{ $item['name'] ?? 'chandan' }}</h5>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

</div>

@endsection
