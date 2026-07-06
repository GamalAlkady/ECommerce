@extends('user.layouts.master')

@section('main-content')
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="row">
            <div class="col-md-12">
                @include('user.layouts.notification')
            </div>
        </div>
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary float-left">{{__('Orders List')}}</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="order-dataTable" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th width="5%">{{__('S.N')}}</th>
                        <th width="15%">{{__('Order No')}}</th>
                        <th width="5%">{{__('Quantity')}}</th>
                        <th width="10%">{{__('Total Amount')}}</th>
                        <th width="5%">{{__('Status')}}</th>
                        <th width="10%">{{__('Action')}}</th>
                    </tr>
                    </thead>
                    <tfoot>
                    <tr>
                        <th>{{__('S.N')}}.</th>
                        <th>{{__('Order No')}}</th>
                        <th>{{__('Quantity')}}</th>
                        <th>{{__('Total Amount')}}</th>
                        <th>{{__('Status')}}</th>
                        <th>{{__('Action')}}</th>
                    </tr>
                    </tfoot>
                    <tbody>
                    @if(count($orders)>0)
                        @foreach($orders as $order)
                            <tr>
                                <td>{{$order->id}}</td>
                                <td>{{$order->order_number}}</td>
                                <td>{{$order->quantity}}</td>
                                <td>{{number_format($order->total_amount,2)}} {{$order->shipping->currency?->code}}</td>
                                <td>
                                    @if($order->status=='new')
                                        <span class="badge badge-primary">{{$order->status}}</span>
                                    @elseif($order->status=='process')
                                        <span class="badge badge-warning">{{$order->status}}</span>
                                    @elseif($order->status=='delivered')
                                        <span class="badge badge-success">{{$order->status}}</span>
                                    @else
                                        <span class="badge badge-danger">{{$order->status}}</span>
                                    @endif
                                </td>
                                <td class="d-flex">
                                    <a href="{{route('user.order.show',$order->id)}}"
                                       class="btn btn-warning btn-sm w-50 mr-1" data-toggle="tooltip" title="view"
                                       data-placement="bottom"><i class="fas fa-eye"></i></a>
                                    <form method="POST" action="{{route('user.order.delete',[$order->id])}}"
                                          class="w-50">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger btn-sm dltBtn w-100" data-id="{{$order->id}}"
                                                data-toggle="tooltip" data-placement="bottom" title="Delete"><i
                                                class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <td colspan="8" class="text-center"><h4 class="my-4">{{__('No orders found!!!')}}</h4></td>
                    @endif
                    </tbody>
                </table>
                <span style="float:right">{{$orders->links()}}</span>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css"/>
    <style>
        div.dataTables_wrapper div.dataTables_paginate {
            display: none;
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
    <script>

        Utils.dataTable('order-dataTable',[1])


        // Sweet alert
        function deleteData(id) {

        }
    </script>
    <script>
        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('.dltBtn').click(function (e) {
                var form = $(this).closest('form');
                var dataID = $(this).data('id');
                e.preventDefault();
                swal({
                    title: "{!! __("Are you sure?") !!}",
                    text: "{!! __("Once deleted, you will not be able to recover this data!") !!}",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                    .then((willDelete) => {
                        if (willDelete) {
                            form.submit();
                        } else {
                            swal("{!! __("Your data is safe!") !!}");
                        }
                    });
            })
        })
    </script>
@endpush
