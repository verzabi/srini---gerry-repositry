<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> --}}
<!-- Font Awesome & Optional Google Font -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%);
            color: #5c5c5c;
            font-family: 'Arial', sans-serif;
        }

        .card {
            background-color: #fff;
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .card-header {
            background-color: #f06292;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }

        .btn-primary { background-color: #f06292; border: none; }
        .btn-success { background-color: #f48fb1; border: none; }
        .btn-warning { background-color: #f48fb1; border: none; color: #fff; }
        .btn-danger { background-color: #f06292; border: none; color: #fff; }

        .table {
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-dark {
            background-color: #f06292;
            color: #fff;
        }

        .form-label {
            color: #5c5c5c;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #f06292; display: flex; justify-content: center;">
        <div class="container">
            <a class="navbar-brand" href="{{ route('expenses.index') }}" style="text-align: center; width: 100%;">Expense Tracker</a>
        </div>
    </nav>
    
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
