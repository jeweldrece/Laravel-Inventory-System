<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inventory Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        body{
            background:#eef3f9;
            font-family:'Poppins',sans-serif;
        }

        .navbar{
            background:linear-gradient(90deg,#0d6efd,#4f46e5);
            box-shadow:0 4px 15px rgba(0,0,0,.15);
        }

        .navbar-brand{
            color:white !important;
            font-weight:700;
            font-size:24px;
        }

        .nav-link{
            color:white !important;
            font-weight:500;
        }

        .nav-link:hover{
            color:#ffd43b !important;
        }

        .page-title{

            background:white;
            padding:20px;
            border-radius:15px;
            margin-top:25px;
            margin-bottom:25px;

            box-shadow:0 8px 25px rgba(0,0,0,.08);

        }

        .card{

            border:none;
            border-radius:18px;

            box-shadow:0 10px 25px rgba(0,0,0,.08);

        }

        .table{

            background:white;

        }

        .btn{

            border-radius:10px;

        }

        footer{

            text-align:center;
            color:#888;
            padding:20px;

        }

    </style>

</head>

<body>

@include('layouts.navigation')

<div class="container py-4">

    @yield('content')

</div>

<footer>

    Inventory Management System © {{ date('Y') }}

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>