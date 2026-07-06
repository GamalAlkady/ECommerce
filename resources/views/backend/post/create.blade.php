@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($post)?'Edit':'Add').' Post')}}</h5>
    <div class="card-body">
        <x-form :route="isset($post)?route('post.update',$post):route('post.store')" :method="isset($post)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$post->title??null}}" req/>
            <x-form.textarea name="quote" lable="Quote" value="{{$post->quote??null}}"/>
            <x-form.textarea name="summary" lable="Summary" value="{{$post->summary??null}}" req/>
            <x-form.textarea name="description" lable="Description" value="{{$post->description??null}}"/>

            <x-form.select name="post_cat_id" label="Categories" :options="$categories"
                           nullOption="--Select any category--" selected="{{$post->post_cat_id??null}}" />

            <x-form.select name="tags" multiple class="selectpicker" :options="$tags" valueOption="title" :selected="$post->tags??[]"
                           firstOption="--Select any tag--"
            />

{{--        <div class="form-group">--}}
{{--          <label for="tags">Tag</label>--}}
{{--          <select name="tags[]" multiple  data-live-search="true" class="form-control selectpicker">--}}
{{--              <option value="">--Select any tag--</option>--}}
{{--              @foreach($tags as $key=>$data)--}}
{{--                  <option value='{{$data->title}}' @selected(in_array($data->title,old('tags',$post->tags??[])) )>{{$data->title}}</option>--}}
{{--              @endforeach--}}
{{--          </select>--}}
{{--        </div>--}}

            <x-form.select name="added_by" label="Author" :options="$users" labelOption="name"
                            selected="{{$post->added_by??null}}" />
            <x-form.image name="photo" value="{{$post->photo??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$post->status??0}}" trans />

            @isset($post)
                <x-slot:actions>
                     <button class="btn btn-success" type="submit">{{__('Update')}}</button>
                </x-slot:actions>
            @endisset

        </x-form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    $('#photo').filemanager('image');

    $(document).ready(function() {
      $('#summary').summernote({
        placeholder: "Write short description.....",
          tabsize: 2,
          height: 100
      });
    });

    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail description.....",
          tabsize: 2,
          height: 150
      });
    });

    $(document).ready(function() {
      $('#quote').summernote({
        placeholder: "Write detail Quote.....",
          tabsize: 2,
          height: 100
      });
    });
    // $('select').selectpicker();

</script>
@endpush
