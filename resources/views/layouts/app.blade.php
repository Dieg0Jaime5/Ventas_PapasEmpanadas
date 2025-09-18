<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9; /* Fondo gris claro elegante */
            color: #333;
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            color: #0d6efd;
            font-weight: bold;
            margin-bottom: 30px;
        }

        h4 {
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .card {
            border-radius: 12px;
            border: 1px solid #dee2e6;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .btn-success {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
            font-weight: 500;
            width: 100%;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
