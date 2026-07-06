@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">{{__((isset($currency)?'Edit':'Add').' Currency')}}</h5>
    <div class="card-body">

        <x-form :route="isset($currency)?route('currencies.update',$currency):route('currencies.store')" :method="isset($currency)?'PATCH':null">
            <x-form.input name="code" label="Code"  value="{{$currency->code??null}}" req/>
            <x-form.input name="name" label="Name"  value="{{$currency->name??null}}" req/>
{{--            <x-form.input name="exchange_rate" label="Exchange Rate"  value="{{$currency->exchange_rate}}" disabled="{{$currency->base}}" req/>--}}
            <x-form.checkbox name="active" label="Active" checked="{{$currency->active??1}}"/>
            <x-form.checkbox name="base" label="Base" checked="{{$currency->base??null}}"/>
        </x-form>
    </div>
</div>

@endsection
