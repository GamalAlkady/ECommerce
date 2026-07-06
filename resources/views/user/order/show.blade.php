@extends('user.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
<h5 class="card-header">{{__('Order')}}
    <a href="{{route('order.pdf',$order->id)}}" class=" btn btn-sm btn-primary shadow-sm float-right"><i class="fas fa-download fa-sm text-white-50"></i> {{__('Generate PDF')}}</a>
  </h5>
  <div class="card-body">
    @if($order)
        @php $currency = baseCurrency('code');@endphp
    <section class="confirmation_part section_padding">
      <div class="order_boxes">
        <div class="row">
          <div class="col-lg-12 col-lx-12">
            <div class="order-info">
              <h4 class="text-center pb-4">{{__('ORDER INFORMATION')}}</h4>
              <table class="table">
                    <tr class="">
                        <td>{{__('Order No')}} : {{$order->order_number}}</td>
                        <td>{{__('Quantity')}} : {{$order->quantity}}</td>
                        <td>{{__('Shipping Charge')}} :{{$order->shipping->price}} {{$currency}}</td>
                        <td>{{__('Total Amount')}} :  {{number_format($order->total_amount,2)}} {{$currency}}</td>
                    </tr>
                    <tr>
                        <td>{{__('Order Date')}} : {{$order->created_at->format('D d M, Y')}} at {{$order->created_at->format('g : i a')}} </td>
                        <td>{{__('Order Status')}} :
                            @if($order->status=='new')
                                <span class="badge badge-primary pt-0">{{__($order->status)}}</span>
                            @elseif($order->status=='process')
                                <span class="badge badge-warning pt-0">{{__($order->status)}}</span>
                            @elseif($order->status=='delivered')
                                <span class="badge badge-success pt-0">{{__($order->status)}}</span>
                            @else
                                <span class="badge badge-danger pt-0">{{__($order->status)}}</span>
                            @endif
                        </td>

                    </tr>
                    <tr>
                      <td>{{__('Payment Method')}} : {{($order->payment_method=='cod')? __('Cash On Delivery') :__('PayPal')}}</td>
                        <td>{{__('Payment Status')}} : {{__($order->payment_status)}}</td>
                    </tr>
                  <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td>
                          <form method="POST" action="{{route('order.destroy',[$order->id])}}" class="w-100">
                              @csrf
                              @method('delete')
                              <button class="btn btn-danger btn-sm dltBtn w-100" data-id="{{$order->id}}"  data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                          </form>
                      </td>
                  </tr>
              </table>
            </div>
          </div>

          <div class="col-lg-6 col-lx-4 d-none">
            <div class="shipping-info">
              <h4 class="text-center pb-4">SHIPPING INFORMATION</h4>
              <table class="table">
                    <tr class="">
                        <td>Full Name</td>
                        <td> : {{$order->first_name}} {{$order->last_name}}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td> : {{$order->email}}</td>
                    </tr>
                    <tr>
                        <td>Phone No.</td>
                        <td> : {{$order->phone}}</td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td> : {{$order->address1}}, {{$order->address2}}</td>
                    </tr>
                    <tr>
                        <td>Country</td>
                        <td> : {{$order->country}}</td>
                    </tr>
                    <tr>
                        <td>Post Code</td>
                        <td> : {{$order->post_code}}</td>
                    </tr>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

         <div class="mt-4">
             <div class="bg-light p-2">
                 <h4 class="text-center ">{{__('Products')}}</h4>
             </div>
             <?php if (isset($order)) {
                 $allowCanceled= in_array($order->status,['new','process']);
                 } ?>
             <x-form  route="" method="PUT">

                 <table class="table table-striped table-hover">
                     <thead>
                     <tr>
                         <th width="5%">{{__('S.N')}}</th>
                         <th width="15%">{{__('Product Title')}}</th>
                         <th width="5%">{{__('Price')}}</th>
                         <th width="10%">{{__('Total Amount')}}</th>
                         @if($allowCanceled) <th width="5%">{{__('Cancel Product')}}</th> @endif
                     </tr>
                     </thead>
                     <tbody>

                     @foreach($order->carts as $cart)
                         <tr>
                             <td>{{$cart->id}}</td>
                             <td>{{$cart->product->title}}</td>
                             <td>{{$cart->price}} {{baseCurrency('code')}}</td>
                             <td>{{number_format($cart->amount,2)}} {{baseCurrency('code')}}</td>

                             @if($allowCanceled)<td><x-form.checkbox name="canceld[]" label="" value="{{$cart->id}}"/></td>@endif

                         </tr>
                     @endforeach
                     </tbody>
                 </table>
             </x-form>
         </div>

      @endif

  </div>
</div>
@endsection

@push('styles')
<style>
    .order-info,.shipping-info{
        background:#ECECEC;
        padding:20px;
    }
    .order-info h4,.shipping-info h4{
        text-decoration: underline;
    }

</style>
@endpush
