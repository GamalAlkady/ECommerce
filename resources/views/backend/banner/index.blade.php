@extends('backend.layouts.master')
@section('title','E-SHOP || Banner Page')
@section('main-content')
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
            @include('backend.layouts.notification')
         </div>
     </div>
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">{{__('Banners List')}}</h6>
      <a href="{{route('banner.create')}}" class="btn btn-primary btn-sm float-right" data-toggle="tooltip" data-placement="bottom" title="Add User"><i class="fas fa-plus mr-2"></i>{{__('Add Banner')}}</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($banners)>0)
        <table class="table table-bordered" id="banner-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th width="5">{{__('S.N')}}</th>
              <th>{{__('Title')}}</th>
              <th>{{__('Slug')}}</th>
              <th width="10">{{__('Photo')}}</th>
              <th width="10">{{__('Status')}}</th>
              <th width="15">{{__('Action')}}</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
                <th>{{__('S.N')}}</th>
                <th>{{__('Title')}}</th>
                <th>{{__('Slug')}}</th>
                <th>{{__('Photo')}}</th>
                <th>{{__('Status')}}</th>
                <th>{{__('Action')}}</th>
              </tr>
          </tfoot>
          <tbody>
            @foreach($banners as $banner)
                <tr>
                    <td>{{$banner->id}}</td>
                    <td>{{$banner->title}}</td>
                    <td>{{$banner->slug}}</td>
                    <td>
                        @if($banner->photo)
                            <img src="{{$banner->photo}}" class="img-fluid zoom" style="max-width:80px" alt="{{$banner->photo}}">
                        @else
                            <img src="{{asset('backend/img/thumbnail-default.jpg')}}" class="img-fluid zoom" style="max-width:100%" alt="avatar.png">
                        @endif
                    </td>
                    <td>
                        @if($banner->status=='active')
                            <span class="badge badge-success">{{$banner->status}}</span>
                        @else
                            <span class="badge badge-warning">{{$banner->status}}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-between">
                        <a href="{{route('banner.edit',$banner->id)}}" class="btn btn-primary btn-sm float-left mr-1" data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{route('banner.destroy',[$banner->id])}}">
                          @csrf
                          @method('delete')
                              <button class="btn btn-danger btn-sm dltBtn" data-id={{$banner->id}} data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
          </tbody>
        </table>
        <span style="">{{$banners->links()}}</span>
        @else
          <h6 class="text-center">{{__('No banners found!!! Please create banner')}}</h6>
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
          /*display: none;*/
      }
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(3.2);
      }

      html[dir=rtl] div.dataTables_wrapper div.dataTables_filter {
          text-align: left;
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
  <script src="{{asset('js/lang.js')}}"></script>

  <script>
      // console.log(location.href)

      var table  = $('#banner-dataTable').DataTable( {
          serverSide: false,
          'order':[],
          pagingType: 'full',
          paging:false,
          info: false,
          pageLength:10,
          language: {url:'https://cdn.datatables.net/plug-ins/1.13.1/i18n/{!!app()->getLocale()!!}.json',},
          "columnDefs":[
              {
                  "orderable":false,
                  "targets":[3,4,5]
              }
          ],
          // ajax: {
          //     url:"/api/banner",
          //     dataFilter: function(data){
          //         var json = jQuery.parseJSON( data );
          //         console.log(json)
          //         json.recordsTotal = json.total;
          //         json.recordsFiltered = json.total;
          //         // json.data = json.list;
          //         return JSON.stringify( json ); // return JSON string
          //     }
          // },
          // "columns":[
          //     {data:'id'},
          //     {data:'title'},
          //     {data:'slug'},
          //     {
          //         data:'photo',
          //         render:function (data,type){
          //             return `<img src="${data}" class="img-fluid zoom" style="max-width:80px" alt="${data}">`;
          //         }
          //     },
          //     {
          //         data:'status',
          //         render:function (data,type){
          //             let span=`<span class="badge badge-success">${data}</span>`;
          //             if(data!='active')
          //                 span= `<span class="badge badge-warning">${data}</span>`;
          //             return span;
          //         }
          //     },
          //     {
          //         data:'id',
          //         render:function (data){
          //             let actions = `<div class="d-flex justify-content-around">`;
          //              actions += `<a href="${location.href +'/'+data+'/edit'}" class="btn btn-primary btn-sm float-left mr-1"  data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-edit"></i></a>`;
          //             actions+=`<form method="POST" action="http://127.0.0.1:8000/admin/banner/9">`;
          //             actions+='<input type="hidden" name="_token" value="88wydinvPpdndk5GOLZWPAodQi0pQjbBXLF4Qpg6"><input type="hidden" name="_method" value="delete">';
          //             actions+=`<button class="btn btn-danger btn-sm dltBtn" data-id="9"  data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>`;
          //             actions+='</form></div>';
          //             return actions;
          //         }
          //     },
          // ],
          //
          // processing: false,
        } );

      // table.page('next').draw(false);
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
