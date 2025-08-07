@extends('master')
@section('content')

<div class="container custom-product">
    <div class="trending-wrapper text-center">
       <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Price</th>
      <th scope="col">Tax</th>
      <th scope="col">Delivery</th>
      <th scope="col">Total Delivary</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>₹{{ $total }} Rupees</td>
      <td>0 Rupees</td>
     <td>100</td>
      <td>{{$total+100}}</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      
      
    </tr>
    <tr>
      <th scope="row">3</th>
      
     
    </tr>
    
  </tbody>
</table>
<form method="POST" action="orderplace">
    @csrf
  <div class="mb-3">
    <textarea placeholder="Enter your address" name="addrerss" class="from-control"></textarea>
  <div class="mb-3">
    <label for="">Payment Method</label>
   <p> <input type="radio" value="cash" name="payment"><span>Online Payment</span></p>
   <p> <input type="radio"  value="cash" name="payment"><span>Emi Payment</span></p>
   <p> <input type="radio"  value="cash" name="payment"><span>Cash on Delivery</span></p>
  </div>
  
  <button type="submit" class="btn btn-primary">Order Now</button>
</form>
    </div>
</div>

@endsection
