<?php
include 'db.php';
$records = $conn->query("
    SELECT v.plate_number, v.owner_name, p.location, r.entry_time,
      TIMESTAMPDIFF(MINUTE, r.entry_time, IFNULL(r.exit_time, NOW())) AS minutes_parked
    FROM parking_records r
    JOIN vehicles v ON r.vehicle_id = v.vehicle_id
    JOIN parking_slots p ON r.slot_id = p.slot_id
    WHERE r.exit_time IS NULL
    ORDER BY r.entry_time DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Parked Vehicles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            background: white;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            margin: auto;
        }
        h2 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        table {
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        thead tr th {
            background-color: #007bff;
            color: white;
            padding: 14px 20px;
            border-radius: 12px 12px 0 0;
            font-weight: 600;
            text-align: center;
        }
        tbody tr {
            background-color: #f1f3f5;
            transition: background-color 0.3s ease;
            border-radius: 12px;
        }
        tbody tr:hover {
            background-color: #d0e2ff;
        }
        tbody tr td {
            padding: 15px 20px;
            vertical-align: middle;
            text-align: center;
            font-size: 15px;
            color: #34495e;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #7f8c8d;
            padding: 30px 0;
        }
        .btn-back {
            display: block;
            width: max-content;
            margin: 30px auto 0 auto;
            background-color: #6c757d;
            color: white;
            border-radius: 50px;
            padding: 10px 28px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-back:hover {
            background-color: #5a6268;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🚗 Currently Parked Vehicles</h2>

    <table class="w-100">
        <thead>
            <tr>
                <th>Plate Number</th>
                <th>Owner Name</th>
                <th>Slot Location</th>
                <th>Entry Time</th>
                <th>Duration Parked</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($records->num_rows > 0): ?>
                <?php while($r = $records->fetch_assoc()):
                    $hrs = floor($r['minutes_parked'] / 60);
                    $mins = $r['minutes_parked'] % 60;
                    $dur = "{$hrs}h {$mins}m";
                ?>
                <tr>
                    <td><?= htmlspecialchars($r['plate_number']) ?></td>
                    <td><?= htmlspecialchars($r['owner_name']) ?></td>
                    <td><?= htmlspecialchars($r['location']) ?></td>
                    <td><?= date('d M Y, H:i', strtotime($r['entry_time'])) ?></td>
                    <td><?= $dur ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="no-data">No vehicles parked currently.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn-back">⬅️ Back to Dashboard</a>
</div>

</body>
</html>
