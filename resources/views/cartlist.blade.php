@extends('master')
@section('content')

<div class="container custom-product">
    <div class="trending-wrapper text-center">
        <h2>Cart List</h2>
        <a class="btn btn-success" href="/ordernow">order now</a> <br><br>
        

        <div class="row justify-content-center">
            @foreach ($products as $index => $item)
                <div class="col-md-8 mb-4">
                    <div class="d-flex align-items-center justify-content-between p-3 border rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <a href="detail/{{ $item->id }}">
                                <img class="img-thumbnail me-3" src="{{ $item->gallery }}" alt="Product Image" style="width: 100px; height: 100px; object-fit: cover;">
                            </a>
                            <div class="text-start">
                                <h5 class="mb-1">{{ $item->name }}</h5>
                                <small class="text-muted">{{ $item->description }}</small>
                            </div>
                        </div>

                        <!-- Remove Button on Right -->
                        
                           
                            {{-- <input type="hidden" name="product_id" value="{{ $item->cart_id}}"> --}}
                            <a href="{{ url('removecart/'.$item->cart_id) }}" class="btn btn-danger">
                                <i class="bi bi-trash3-fill me-1"></i> Remove
                            </a>

                       
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>

@endsection

