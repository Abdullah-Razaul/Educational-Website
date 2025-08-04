<?php
include 'db.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vehicle_id = $_POST['vehicle_id'];
    $slot_id = $_POST['slot_id'];

    $check = $conn->query("SELECT * FROM parking_records WHERE vehicle_id = $vehicle_id AND exit_time IS NULL");
    if ($check->num_rows > 0) {
        header("Location: park_vehicle.php?error=vehicle_already_parked");
        exit;
    }

   
    $conn->query("UPDATE parking_slots SET is_occupied = 1 WHERE slot_id = $slot_id");

    
    $conn->query("
        INSERT INTO parking_records (vehicle_id, slot_id, entry_time)
        VALUES ($vehicle_id, $slot_id, NOW())
    ");

    header("Location: park_vehicle.php?success=1");
    exit;
}

$vehicles = $conn->query("
    SELECT vehicle_id, plate_number, owner_name 
    FROM vehicles 
    WHERE vehicle_id NOT IN (
        SELECT vehicle_id FROM parking_records WHERE exit_time IS NULL
    )
    ORDER BY plate_number
");

$slots = $conn->query("SELECT slot_id, location FROM parking_slots WHERE is_occupied = 0 ORDER BY location");

if (!$slots) {
    die("Error fetching available slots: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Park Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f1f4f9, #dff3ff);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 80px;
        }
        .form-card {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
            color: #333;
        }
        .btn-success {
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3);
        }
        .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.15rem rgba(25, 135, 84, 0.25);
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
        <h2>🅿️ Park a Vehicle</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success text-center">✅ Vehicle parked successfully!</div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'vehicle_already_parked'): ?>
            <div class="alert alert-danger text-center">❌ This vehicle is already parked in a slot!</div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Select Vehicle</label>
                <?php if ($vehicles->num_rows > 0): ?>
                    <select name="vehicle_id" class="form-select" required>
                        <option value="">-- Choose Vehicle --</option>
                        <?php while($v = $vehicles->fetch_assoc()): ?>
                            <option value="<?= $v['vehicle_id'] ?>">
                                <?= htmlspecialchars($v['plate_number'] . " — " . $v['owner_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                <?php else: ?>
                    <div class="alert alert-warning">🚫 No vehicles available for parking.</div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Available Slot</label>
                <?php if ($slots->num_rows > 0): ?>
                    <select name="slot_id" class="form-select" required>
                        <option value="">-- Choose Slot --</option>
                        <?php while($s = $slots->fetch_assoc()): ?>
                            <option value="<?= $s['slot_id'] ?>">
                                <?= htmlspecialchars("🟢 Slot #{$s['slot_id']} — {$s['location']} (Available)") ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        🚫 No available parking slots at the moment.
                    </div>
                <?php endif; ?>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success"
                    <?= ($vehicles->num_rows == 0 || $slots->num_rows == 0) ? 'disabled' : '' ?>>
                    🚗 Park Vehicle
                </button>
                <a href="index.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
            </div>
        </form>
    </div>

    <div class="footer">
        &copy; <?= date("Y") ?> Smart Parking System — Designed with ❤️
    </div>
</div>

</body>
</html>
