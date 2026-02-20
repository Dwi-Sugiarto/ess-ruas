<!DOCTYPE html>
<html lang="en">
<head>
	<title>ESS | Rezeki Utami Sejahtera</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Security-Policy" content="
    default-src 'self';
    script-src 'self';
    style-src 'self' 'unsafe-inline';
    object-src 'none';
    ">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="{{ asset('img/rusera-logo-main-half.png') }}"/>
	<!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
	<!-- Font Awesome -->
	<link rel="stylesheet" type="text/css" href="{{ asset('fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
	<!-- Animate CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('vendor/animate/animate.css') }}">
	<!-- Hamburgers CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('vendor/css-hamburgers/hamburgers.min.css') }}">
	<!-- Select2 CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('vendor/select2/select2.min.css') }}">
	<!-- Custom Util and Main CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('css/util.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('css/main.css') }}">
</head>
<body>

	<div class="limiter">
		<div class="container-login100">
            @yield('content')
		</div>
	</div>

	<!-- jQuery -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <!-- Popper.js -->
    <script src="{{ asset('assets/js/popper1.14.4.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
	<!-- Custom JS -->
	<script src="{{ asset('js/main.js') }}"></script>

</body>
</html>
