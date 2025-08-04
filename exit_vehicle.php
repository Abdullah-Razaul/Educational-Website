<?php
include 'db.php';


if (isset($_GET['record_id'])) {
    $rid = intval($_GET['record_id']);
   
    $res = $conn->query("SELECT slot_id FROM parking_records WHERE record_id = $rid AND exit_time IS NULL");
    if ($r = $res->fetch_assoc()) {
        $conn->query("UPDATE parking_slots SET is_occupied = 0 WHERE slot_id = {$r['slot_id']}");
    }
    $conn->query("UPDATE parking_records SET exit_time = NOW() WHERE record_id = $rid");
    header("Location: exit_vehicle.php?exited=1");
    exit;
}


$records = $conn->query("
    SELECT r.record_id, v.plate_number, v.owner_name, p.location, r.entry_time 
    FROM parking_records r
    JOIN vehicles v ON r.vehicle_id = v.vehicle_id
    JOIN parking_slots p ON r.slot_id = p.slot_id
    WHERE r.exit_time IS NULL
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Exit Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 0;
        }
        .container {
            max-width: 900px;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        h2 {
            font-weight: 700;
            color: #00796b;
            text-align: center;
            margin-bottom: 30px;
        }
        .alert-info {
            max-width: 400px;
            margin: 0 auto 25px auto;
            border-left: 5px solid #00796b;
            font-weight: 600;
        }
        table {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        thead tr th {
            border-bottom: 2px solid #00796b;
            color: #004d40;
            font-weight: 600;
        }
        tbody tr {
            background: #e0f2f1;
            border-radius: 10px;
            transition: background 0.3s ease;
        }
        tbody tr:hover {
            background: #b2dfdb;
        }
        tbody tr td {
            vertical-align: middle;
            padding: 15px 12px;
        }
        .btn-warning {
            background-color: #ffa726;
            border: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn-warning:hover {
            background-color: #fb8c00;
            color: #fff;
            text-decoration: none;
        }
        .btn-secondary {
            display: block;
            margin: 30px auto 0 auto;
            background-color: #6c757d;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 50px;
            transition: background-color 0.3s ease;
            text-align: center;
            text-decoration: none;
            color: #fff;
            width: max-content;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            color: #fff;
            text-decoration: none;
        }
        .no-vehicles {
            text-align: center;
            color: #555;
            font-style: italic;
            padding: 20px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🚪 Exit Vehicle</h2>

    <?php if (isset($_GET['exited'])): ?>
        <div class="alert alert-info text-center">✅ Vehicle exited parking successfully.</div>
    <?php endif; ?>

    <table class="table w-100">
        <thead>
            <tr>
                <th>Plate Number</th>
                <th>Owner Name</th>
                <th>Slot Location</th>
                <th>Entry Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($records->num_rows > 0): ?>
                <?php while ($r = $records->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['plate_number']) ?></td>
                        <td><?= htmlspecialchars($r['owner_name']) ?></td>
                        <td><?= htmlspecialchars($r['location']) ?></td>
                        <td><?= date('d M Y, H:i', strtotime($r['entry_time'])) ?></td>
                        <td>
                            <a href="exit_vehicle.php?record_id=<?= $r['record_id'] ?>" class="btn btn-warning btn-sm">
                                Exit
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="no-vehicles">No vehicles currently parked.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">⬅️ Back to Dashboard</a>
</div>

</body>
</html>
