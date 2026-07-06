@extends('backend.layouts.master')

@section('main-content')

    <!-- Shop Single -->
    <section class="shop single section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <!-- Product Slider -->
                            <div class="product-gallery">
                                <!-- Images slider -->
                                <div class="flexslider-thumbnails" style="direction: ltr;">
                                    <ul class="slides">
                                        @php
                                            $photo=explode(',',$product_detail->photo);
                                        @endphp
                                        @foreach($photo as $data)
                                            <li data-thumb="{{$data}}" rel="adjustX:10, adjustY:">
                                                <img src="{{$data}}" alt="{{$data}}" width="100%">
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <!-- End Images slider -->
                            </div>
                            <!-- End Product slider -->
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="product-des">
                                <!-- Description -->
                                <div class="short">
                                    <h4>{{$product_detail->title}}</h4>
                                    <table class="table">
                                        <tr>
                                            <td>{{__('Is Featured')}}</td>
                                            <td>{{(($product_detail->is_featured==1)? 'Yes': 'No')}}</td>
                                        </tr>

                                        <tr>
                                            <td>{{__('Price')}}</td>
                                            <td>
                                                @php $after_discount=($product_detail->price-(($product_detail->price*$product_detail->discount)/100)); $currency=$product_detail->currency_id .' '; @endphp
                                                <p class="price"><span class="discount">{{$currency . number_format($after_discount,2)}}</span> &nbsp; <s>{{$currency . number_format($product_detail->price,2)}}</s> </p>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><h4>{{__('Size')}}</h4></td>
                                            <td>
                                                <!-- Size -->
                                                <div class="size">
                                                    @if($product_detail->size)
                                                        <ul class="list-unstyled d-flex">
                                                            @php
                                                                $sizes=explode(',',$product_detail->size);
                                                                // dd($sizes);
                                                            @endphp
                                                            @foreach($sizes as $size)
                                                                <li class=""><span class="one">{{$size}}</span></li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                                <!--/ End Size -->
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>{{__('Condition')}}</td>
                                            <td>{{$product_detail->condition}}</td>
                                        </tr>

                                        <tr>
                                            <td>{{__('Brand')}}</td>
                                            <td> {{ucfirst($product_detail->brand?->title)}}</td>
                                        </tr>

                                        <tr>
                                            <td>{{__('Status')}}</td>
                                            <td>
                                                @if($product_detail->status=='active')
                                                    <span class="badge badge-success">{{$product_detail->status}}</span>
                                                @else
                                                    <span class="badge badge-warning">{{$product_detail->status}}</span>
                                                @endif
                                            </td>
                                        </tr>


                                        <tr>
                                           <td><span class="total-review">{{__('Review')}}({{$product_detail['getReview']->count()}})</span></td>
                                           <td>
                                               <ul style="list-style:none" class="m-0 p-0 d-flex">
                                                   @php $rate=ceil($product_detail->getReview->avg('rate'))@endphp
                                                   @for($i=1; $i<=5; $i++)
                                                       @if($rate>=$i)
                                                           <li style="color:#F7941D;"><i class="fa fa-star"></i></li>
                                                       @else
                                                           <li style="color:#F7941D;"><i class="far fa-star"></i></li>
                                                       @endif
                                                   @endfor
                                               </ul>
                                           </td>
                                       </tr>

                                    </table>
                                </div>

                                <!-- Product Buy -->
                                <div class="product-buy">
                                    <p class="cat">{{__('Category')}} :<span>{{$product_detail->cat_info['title']}}</span></p>
                                    @if($product_detail->sub_cat_info)
                                        <p class="cat mt-1">{{__('Sub Category')}} :<span>{{$product_detail->sub_cat_info['title']}}</span></p>
                                    @endif
                                    <p class="cat mt-1">{{__('Brand')}} :<span>{{ucfirst($product_detail->brand?->title)}}</span></p>
                                    <p class="availability">{{__('Stock')}} : @if($product_detail->stock>0)<span class="badge badge-success">{{$product_detail->stock}}</span>@else <span class="badge badge-danger">{{$product_detail->stock}}</span>  @endif</p>
                                </div>

                                <div class="d-flex justify-content-around">
                                    <a href="{{route('product.edit',$product_detail->id)}}" class="btn btn-outline-primary btn-sm" data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-edit mx-1"></i> {{__('Edit')}}</a>
                                    <form method="POST" action="{{route('product.destroy',[$product_detail->id])}}">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-outline-danger btn-sm " data-id="{{$product_detail->id}}" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt mx-1"></i>{{__('Delete')}}</button>
                                    </form>
                                </div>
                                <!--/ End Product Buy -->
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="product-info">
                                <div class="nav-main">
                                    <!-- Tab Nav -->
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#description" role="tab">{{__('Description')}}</a></li>
                                    </ul>
                                    <!--/ End Tab Nav -->
                                </div>
                                <div class="tab-content" id="myTabContent">
                                    <!-- Description Tab -->
                                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                                        <div class="tab-single">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="single-des">
                                                        <p>{!! ($product_detail->description) !!}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ End Description Tab -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ End Shop Single -->
@endsection

@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
          display: none;
      }
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(5);
      }

      .size{
          display:inline-block;
      }

      .size ul{
          display:inline-block;
          /*margin-top: 10px;*/
      }
      .size ul li {
          display: inline-block;
          margin-right: 5px;
      }
      .size ul li:last-child{
          margin-right:0;
      }
      .size ul li span {
          display: block;
          height: 30px;
          width: 36px;
          border: 1px solid #eee;
          text-align: center;
          line-height: 30px;
          font-size: 14px;
      }
      .size ul li span:hover{
          color:#F7941D;
      }

  </style>
@endpush

@push('scripts')

  <!-- Page level plugins -->
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('backend/js/demo/datatables-demo.js')}}"></script>

  <!-- DataTable  -->
  <script>

      $('#product-dataTable').DataTable( {
        "scrollX": false,
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[10,11,12]
                }
            ]
        } );

        // Sweet alert

        function deleteData(id){

        }
  </script>


  <!-- Flex slider -->
  <script>
      (function($) {
          'use strict';
          $('.flexslider-thumbnails').flexslider({
              animation: "slide",
              controlNav: "thumbnails",
              directionNav: false,
          });
      })(jQuery);
  </script>
  <script>
      $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
          $('.dltBtn').click(function(e){
            var form=$(this).closest('form');
              var dataID=$(this).data('id');
              // alert(dataID);
              e.preventDefault();
              swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this data!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                       form.submit();
                    } else {
                        swal("Your data is safe!");
                    }
                });
          })
      })
  </script>
@endpush
