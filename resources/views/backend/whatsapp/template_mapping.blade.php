@extends('backend.layouts.master')

@section('main-content')
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
{{--            @include('backend.layouts.notification')--}}
         </div>
     </div>
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">{{__('WhatsApp Templates Mapping')}}</h6>
      <a href="{{route('whatsapp.create',$templates_mapping)}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="bottom" title="Add User"><i class="fas fa-plus mr-1"></i> {{__('Add Mapping Template')}}</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($templates_mapping)>0)
        <table class="table table-bordered" id="banner-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
                <th width="10%">{{__('Id')}}</th>
                <th>{{__('Name')}}</th>
                <th width="10%">{{__('Send To')}}</th>
                <th width="15%">{{__('Category')}}</th>
                <th width="5%">{{__('Status')}}</th>
                <th width="20%">{{__('Action')}}</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
                <th>{{__('Id')}}</th>
                <th>{{__('Name')}}</th>
                <th>{{__('Send To')}}</th>
                <th>{{__('Category')}}</th>
                <th>{{__('Status')}}</th>
                <th>{{__('Action')}}</th>
            </tr>
          </tfoot>
          <tbody>
            @foreach($templates_mapping as $template)
                <tr>
                    <td>{{$template->template_id}}</td>
                    <td>{{$template->template->template_name}}</td>
                    <td>{{$template->send_to}}</td>
                    <td>{{$template->category}}</td>
                    <td>
                        @if($template->active==1)
                            <span class="badge badge-success">{{__('active')}}</span>
                        @else
                            <span class="badge badge-warning">{{__('inactive')}}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{route('whatsapp.edit',$template->id)}}" class="btn btn-primary btn-sm float-left mr-1 w-100" data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{route('whatsapp.destroy',$template)}}" class="w-100">
                            @csrf
                            @method('delete')
                            <button class="btn btn-danger btn-sm dltBtn w-100" data-id="{{$template->id}}" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
          </tbody>
        </table>
        <span style="float:right">{{$templates_mapping->links()}}</span>
        @else
          <h6 class="text-center">{{__('No templates found')}}</h6>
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
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(3.2);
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

      $('#banner-dataTable').DataTable( {
          order:[],
          paging: false,
          info:false,
          language: {url:'https://cdn.datatables.net/plug-ins/1.13.1/i18n/{!!app()->getLocale()!!}.json'},
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[3,4]
                }
            ]
        } );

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
