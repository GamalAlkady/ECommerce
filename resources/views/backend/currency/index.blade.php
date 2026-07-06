@extends('backend.layouts.master')

@section('main-content')
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
            @include('backend.layouts.notification')
         </div>
     </div>
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">{{__('Currency')}}</h6>
      <a href="{{route('currencies.create')}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="bottom" title="Add User"><i class="fas fa-plus"></i> {{__('Add Currency')}}</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($currencies)>0)
        <table class="table table-bordered" id="currency-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th width="5%">{{__('Code')}}</th>
              <th>{{__('Name')}}</th>
              <th width="5%">{{__('Status')}}</th>
              <th width="10%">{{__('Base')}}</th>
              <th width="20%">{{__('Action')}}</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>{{__('Code')}}</th>
              <th>{{__('Name')}}</th>
              <th>{{__('Status')}}</th>
              <th>{{__('Base')}}</th>
              <th>{{__('Action')}}</th>
              </tr>
          </tfoot>
          <tbody>
            @foreach($currencies as $data)
                <tr>
                    <td>{{$data->code}}</td>
                    <td>{{$data->name}}</td>
                    <td>
                        @if($data->active==1)
                            <span class="badge badge-success">{{__('active')}}</span>
                        @else
                            <span class="badge badge-warning">{{__('inactive')}}</span>
                        @endif
                    </td>
                    <td align="center">{{($data->base==1?'yes':'no')}}</td>
                    <td class="d-flex justify-content-center">
                        <a href="{{route('currencies.edit',$data->id)}}" class="btn btn-primary btn-sm float-left mr-1 w-100" data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{route('currencies.destroy',[$data->id])}}" class="w-100">
                      @csrf
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn w-100" data-id="{{$data->id}}" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
          </tbody>
        </table>
        <span style="float:right">{{$currencies->links()}}</span>
        @else
          <h6 class="text-center">No Post Tag found!!! Please create post tag</h6>
        @endif
      </div>
    </div>
</div>
@endsection

@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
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

      Utils.dataTable('currency-dataTable',[2,4])

      // $('#post-category-dataTable').DataTable( {
      //     "order": [],
      //       "columnDefs":[
      //           {
      //               "orderable":false,
      //               "targets":[2,4]
      //           }
      //       ]
      //   } );

        // Sweet alert

        function deleteData(id){

        }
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
