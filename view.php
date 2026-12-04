<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = isset($_POST['is_admitted']) ? 'Admitted' : 'Undecided';
    $updateStmt = $pdo->prepare("UPDATE students SET admission_status = ? WHERE id = ?");
    $updateStmt->execute([$newStatus, $id]);
    $statusMessage = "Admission status updated to: " . $newStatus;
}


$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student record not found. <a href='dashboard.php'>Return to Dashboard</a>");
}

$fullName = trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - <?= htmlspecialchars($fullName) ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f4f6fb; color: #333; }
        .navbar { background: #5a2d82; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .profile-header { display: flex; align-items: center; gap: 25px; border-bottom: 2px solid #eee; padding-bottom: 25px; margin-bottom: 25px; flex-wrap: wrap; }
        .profile-img { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 4px solid #5a2d82; }
        .profile-title h2 { margin: 0 0 8px 0; color: #5a2d82; }
        .badge { padding: 6px 14px; border-radius: 20px; font-size: 0.9rem; font-weight: bold; }
        .badge-admitted { background: #d4edda; color: #155724; }
        .badge-undecided { background: #fff3cd; color: #856404; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .detail-item { background: #f9f7fc; padding: 14px; border-radius: 8px; }
        .detail-label { font-size: 0.82rem; color: #666; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .detail-value { font-size: 1.05rem; font-weight: 600; color: #222; }
        .full-width { grid-column: span 2; }
        .admission-box { background: #eee5f7; padding: 20px; border-radius: 8px; border: 1px solid #d1bce8; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .checkbox-label { display: flex; align-items: center; gap: 10px; font-size: 1.1rem; font-weight: bold; color: #5a2d82; cursor: pointer; }
        .checkbox-label input[type="checkbox"] { width: 20px; height: 20px; accent-color: #5a2d82; cursor: pointer; }
        .btn-save { background: #5a2d82; color: white; border: none; padding: 12px 24px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-save:hover { background: #431f63; }
        .alert { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        @media (max-width: 600px) { .details-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>Student Portal</strong></div>
    <div>
        <a href="dashboard.php">&larr; Back to Dashboard</a>
        <a href="form.php">Application Form</a>
    </div>
</div>

<div class="container">
    <?php if ($statusMessage): ?>
        <div class="alert"><?= htmlspecialchars($statusMessage) ?></div>
    <?php endif; ?>

    <div class="profile-header">
        <img src="<?= htmlspecialchars($student['profile_image']) ?>" alt="Profile Picture" class="profile-img">
        <div class="profile-title">
            <h2><?= htmlspecialchars($fullName) ?></h2>
            <p style="margin: 0 0 10px 0; color: #666;"><?= htmlspecialchars($student['email']) ?></p>
            <?php $statusClass = ($student['admission_status'] === 'Admitted') ? 'badge-admitted' : 'badge-undecided'; ?>
            <span class="badge <?= $statusClass ?>">Status: <?= htmlspecialchars($student['admission_status']) ?></span>
        </div>
    </div>

    <div class="details-grid">
        <div class="detail-item">
            <div class="detail-label">First Name</div>
            <div class="detail-value"><?= htmlspecialchars($student['first_name']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Middle Name</div>
            <div class="detail-value"><?= htmlspecialchars($student['middle_name'] ?: 'N/A') ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Last Name</div>
            <div class="detail-value"><?= htmlspecialchars($student['last_name']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Date of Birth</div>
            <div class="detail-value"><?= htmlspecialchars($student['dob']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Gender</div>
            <div class="detail-value"><?= htmlspecialchars($student['gender']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Phone Number</div>
            <div class="detail-value"><?= htmlspecialchars($student['phone']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">State of Origin</div>
            <div class="detail-value"><?= htmlspecialchars($student['state_of_origin']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Local Government</div>
            <div class="detail-value"><?= htmlspecialchars($student['local_government']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">JAMB Score</div>
            <div class="detail-value"><?= htmlspecialchars($student['jamb_score']) ?></div>
        </div>

        <div class="detail-item">
            <div class="detail-label">Next of Kin</div>
            <div class="detail-value"><?= htmlspecialchars($student['next_of_kin']) ?></div>
        </div>

        <div class="detail-item full-width">
            <div class="detail-label">Residential Address</div>
            <div class="detail-value"><?= htmlspecialchars($student['address']) ?></div>
        </div>
    </div>

    <form method="POST" action="view.php?id=<?= $student['id'] ?>" class="admission-box">
        <label class="checkbox-label">
            <input type="checkbox" name="is_admitted" <?= ($student['admission_status'] === 'Admitted') ? 'checked' : '' ?>>
            Grant Admission (Checked = Admitted, Unchecked = Undecided)
        </label>
        <button type="submit" name="update_status" class="btn-save">Save Admission Status</button>
    </form>
</div>

</body>
</html>
