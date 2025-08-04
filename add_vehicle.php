<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plate = trim($_POST['plate_number']);
    $owner = trim($_POST['owner_name']);

    if ($plate && $owner) {
        $stmt = $conn->prepare("INSERT INTO vehicles (plate_number, owner_name) VALUES (?, ?)");
        $stmt->bind_param("ss", $plate, $owner);
        $stmt->execute();
        header("Location: add_vehicle.php?success=1");
        exit;
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #dbe9ff);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 80px;
        }
        .form-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: auto;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
        }
        .btn-primary {
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-card">
            <h2 class="text-center mb-4">➕ Register a New Vehicle</h2>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success text-center">✅ Vehicle added successfully!</div>
            <?php elseif (isset($error)): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Plate Number</label>
                    <input type="text" name="plate_number" class="form-control" placeholder="e.g., MH12AB1234" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Owner Name</label>
                    <input type="text" name="owner_name" class="form-control" placeholder="e.g., John Doe" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">🚘 Add Vehicle</button>
                    <a href="index.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
                </div>
            </form>
        </div>

        <div class="footer">
            &copy; <?= date("Y") ?> Smart Parking System — Made with ❤️
        </div>
    </div>

</body>
</html>
