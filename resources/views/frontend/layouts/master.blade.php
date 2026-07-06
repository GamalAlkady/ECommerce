<!DOCTYPE html>
@php
    $locale =app()->getLocale();
    $dir = $locale=='ar'?"rtl":'ltr'
 @endphp
<html lang="{{$locale}}" dir="{{$dir}}">
<head>
	@include('frontend.layouts.head')
</head>
<body class="js" dir="{{$dir}}">

	<!-- Preloader -->
	<div class="preloader">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<!-- End Preloader -->

    <x-notification/>
{{--	@include('frontend.layouts.notification')--}}
	<!-- Header -->
	@include('frontend.layouts.header')
	<!--/ End Header -->
	@yield('main-content')

	@include('frontend.layouts.footer')

</body>
</html>
