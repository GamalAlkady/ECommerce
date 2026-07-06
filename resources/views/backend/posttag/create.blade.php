@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($postTag)?'Edit':'Add').' Post Tag')}}</h5>
    <div class="card-body">
        <x-form :route="isset($postTag)?route('post-tag.update',$postTag):route('post-tag.store')" :method="isset($postTag)?'PATCH':null">
            <x-form.input name="title" label="Title"  value="{{$postTag->title??null}}" req/>
            <x-form.select name="status" :options="['active','inactive']" selected="{{$postTag->status??0}}" trans />
        </x-form>
    </div>
</div>

@endsection
