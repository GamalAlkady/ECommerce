@extends('backend.layouts.master')

@section('title','E-SHOP || Banner Create')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($banner)?'Edit':'Add').' Banner')}}</h5>
    <div class="card-body">
        <x-form :route="isset($banner)?route('banner.update',$banner):route('banner.store')" :method="isset($banner)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$banner->title??null}}" req/>
            <x-form.textarea name="description" type="textarea" value="{{$banner->description??null}}" req/>
            <x-form.image name="photo" value="{{$banner->photo??null}}" req/>

            <x-form.select name="status" :options="['active','inactive']" selected="{{$banner->status??0}}" trans />
        </x-form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
    $('#photo').filemanager('image');

    $(document).ready(function() {
    $('#description').summernote({
      placeholder: {{\Illuminate\Support\Js::from(__("Write short description....."))}},
        tabsize: 2,
        height: 150
    });
    });
</script>
@endpush
