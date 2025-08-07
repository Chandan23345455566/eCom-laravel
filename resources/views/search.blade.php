@extends('master')
@section('content')

<div class="container custom-product">
   <div class="trending-wrapper  text-center">
    <h2>Result for Product</h2>
    <div class="row justify-content-center mb-3">
            <div class="col-sm-4">
                <a href="#" class="btn btn-secondary">Filter</a>
            </div>
        </div>
           <div class="row justify-content-center">
            @foreach ($products as $index => $item)
            <div class="col-md-4 mb-4">
                <div class="searched-item text-center">
                    <a href="detail/{{$item['id']}}">
                    <img class="trending-img" src="{{ $item['gallery'] }}" alt="Slide {{ $index + 1 }}">
                    <div>
                        <h2>{{ $item['name']}}</h2>
                          <h5>{{ $item['description']}}</h5>
                     
                    </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
     </div>
</div>
</div>

@endsection
