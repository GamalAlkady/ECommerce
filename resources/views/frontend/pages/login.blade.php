@extends('frontend.layouts.master')

@section('title','Login')

@section('main-content')
    <!-- Breadcrumbs -->
    <x-breadcrumbs title="Login"/>
    <!-- End Breadcrumbs -->

    <!-- Shop Login -->
    <section class="shop login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-12">
                    <div class="login-form">
                        <h2>{{__('Login')}}</h2>
                        <!-- Form -->
                        <x-form class="form" route="{{route('login.submit')}}">
                            <x-form.input name="email" label="Email" req/>
                            <x-form.input name="password" type="password" label="Password" req/>

                            <x-slot name="actions">
                                <div class="form-group login-btn d-flex justify-content-between">
                                    <button class="btn" type="submit">{{__('Login')}}</button>
                                    <a href="{{route('register.form')}}" class="btn-link">{{__('Register')}}</a>
                                </div>
                                <div class="form-group login-btn d-none">
                                    <a href="{{route('login.redirect','google')}}" class="btn btn-google p-1 px-5"><i class="ti-google"></i></a>
                                    <a href="{{route('login.redirect','facebook')}}" class="btn btn-facebook p-1 px-5"><i class="ti-facebook"></i></a>
                                    <a href="{{route('login.redirect','github')}}" class="btn btn-github p-1 px-5"><i class="ti-github"></i></a>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div class="checkbox">
                                        <label class="checkbox-inline" for="2">{{__('Remember me')}}<input name="news" id="2" type="checkbox"></label>
                                    </div>

                                    @if (Route::has('password.request'))
                                        <a class="lost-pas btn-link" href="{{ route('password.reset') }}">
                                            {{__('Did you forget password?')}}
                                        </a>
                                    @endif
                                </div>
                            </x-slot>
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
