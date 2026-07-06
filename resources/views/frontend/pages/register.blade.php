@extends('frontend.layouts.master')

@section('title','Register Page')

@section('main-content')
	<!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bread-inner">
                        <ul class="bread-list">
                            <li><a href="{{route('home')}}">{{__('Home')}}<i class="ti-arrow-right"></i></a></li>
                            <li class="active"><a href="javascript:void(0);">{{__('Register')}}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Shop Login -->
    <section class="shop login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-12">
                    <div class="login-form">
                        <h2>{{__('Register')}}</h2>
                        <!-- Form -->
                        <x-form class="form" method="post" route="{{route('register.submit')}}">
                            <x-form.input name="name" label="Name" req/>
                            <x-form.input name="email" label="Email" req/>
                            <x-form.input name="password" type="password" req/>
                            <x-form.input name="password_confirmation" type="password" label="Password Confirmation" req/>

                            <x-slot:actions>
                                <div class="form-group login-btn d-flex justify-content-between">
                                    <button class="btn" type="submit">{{__('Register')}}</button>
                                    <a href="{{route('login.form')}}" class="btn-link">{{__('Sign In')}}</a>
                                </div>
                            </x-slot:actions>

                        </x-form>
                        <!--/ End Form -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ End Login -->
@endsection

@push('styles')
<style>
    .shop.login .form .btn{
        margin-right:0;
    }
    .btn-facebook{
        background:#39579A;
    }
    .btn-facebook:hover{
        background:#073088 !important;
    }
    .btn-github{
        background:#444444;
        color:white;
    }
    .btn-github:hover{
        background:black !important;
    }
    .btn-google{
        background:#ea4335;
        color:white;
    }
    .btn-google:hover{
        background:rgb(243, 26, 26) !important;
    }
</style>
@endpush
