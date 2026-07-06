@extends('frontend.layouts.master')

@section('title','About Us')

@section('main-content')

	<!-- Breadcrumbs -->
    <x-breadcrumbs title="About Us"/>

	<!-- End Breadcrumbs -->

	<!-- About Us -->
	<section class="about-us section">
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-12">
						<div class="about-content">
							<h3>Welcome To <span>{{__(settings('app_name'))}}</span></h3>
							<p>{!! html_entity_decode(settings('description')) !!}</p>
							<div class="button">
								<a href="{{route('blog')}}" class="btn">{{__('Our Blog')}}</a>
								<a href="{{route('contact')}}" class="btn primary">{{__('Contact Us')}}</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6 col-12">
						<div class="about-img overlay">
							{{-- <div class="button">
								<a href="https://www.youtube.com/watch?v=nh2aYrGMrIE" class="video video-popup mfp-iframe"><i class="fa fa-play"></i></a>
							</div> --}}
							<img src="{{settings('photo')}}" alt="about us">
						</div>
					</div>
				</div>
			</div>
	</section>
	<!-- End About Us -->


	<!-- Start Shop Services Area -->
    @include('frontend.includes.shop-services')
	<!-- End Shop Services Area -->

	@include('frontend.includes.newsletter')
@endsection
