<!DOCTYPE html>
<html>
<head>
    <title>Smart Parking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e0eafc);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 80px;
            padding: 40px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-weight: 700;
            color: #343a40;
        }
        .btn-lg {
            padding: 14px 20px;
            font-size: 18px;
            transition: all 0.3s ease;
        }
        .btn-lg:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container text-center">
        <h1 class="mb-4">🚗 Smart Parking System</h1>

        <div class="d-grid gap-3 col-6 mx-auto">
            <a href="add_vehicle.php" class="btn btn-primary btn-lg">➕ Add New Vehicle</a>
            <a href="park_vehicle.php" class="btn btn-success btn-lg">🅿️ Park a Vehicle</a>
            <a href="exit_vehicle.php" class="btn btn-warning btn-lg">🚪 Exit a Vehicle</a>
            <a href="view_parked.php" class="btn btn-info btn-lg">👀 View Currently Parked Vehicles</a>
        </div>

        <div class="footer mt-5">
            &copy; <?= date("Y") ?> Smart Parking System — Built with ❤️
        </div>
    </div>
</body>
</html>
