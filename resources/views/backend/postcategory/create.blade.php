@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($postCategory)?'Edit':'Add').' Posts Category')}}</h5>
    <div class="card-body">
        <x-form :route="isset($postCategory)?route('post-category.update',$postCategory):route('post-category.store')" :method="isset($postCategory)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$postCategory->title??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$postCategory->status??0}}" trans />

            @isset($postCategory)
                <x-slot:actions>
                    <button class="btn btn-success" type="submit">{{__('Update')}}</button>
                </x-slot:actions>
            @endisset
        </x-form>
    </div>
</div>

@endsection
