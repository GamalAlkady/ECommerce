@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($category)?'Edit':'Add').' Category')}}</h5>
    <div class="card-body">
        <x-form :route="isset($category)?route('category.update',$category):route('category.store')" :method="isset($category)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$category->title??null}}" req/>
            <x-form.textarea name="summary" lable="Summary" value="{{$category->summary??null}}" req/>
            <x-form.checkbox name="is_parent" label="Is Parent" checked="{{(isset($category) and !$category->isParent())?0:1}}"/>

            <x-form.select groupId="parent_cat_div" name="parent_id" label="Parent Category" :options="$parent_cats" selected="{{$category->parent_id??null}}"
                           firstOption="--Select any category--" groupClass="{{($errors->has('parent_id') or !empty(old('parent_id',$category->parent_id??'')) )?'':'d-none'}}"/>

            <x-form.image name="photo" value="{{$category->photo??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$category->status??0}}" trans />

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
      $('#summary').summernote({
        placeholder: {{\Illuminate\Support\Js::from(__("Write short description....."))}},
          tabsize: 2,
          height: 120
      });
    });
</script>

<script>
  $('#is_parent').change(function(){
    var is_checked=$('#is_parent').prop('checked');
    // alert(is_checked);
    if(is_checked){
      $('#parent_cat_div').addClass('d-none');
      $('#parent_cat_div').val('');
    }
    else{
      $('#parent_cat_div').removeClass('d-none');
    }
  })
</script>
@endpush
