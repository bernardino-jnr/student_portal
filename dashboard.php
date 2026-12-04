<?php
require 'config.php';

$search_name      = trim($_GET['name'] ?? '');
$filter_status    = $_GET['admission_status'] ?? '';
$filter_gender    = $_GET['gender'] ?? '';
$filter_jamb      = trim($_GET['jamb_score'] ?? '');

$sql = "SELECT * FROM students WHERE 1=1";
$params = [];

if ($search_name !== '') {
    $sql .= " AND CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE ?";
    $params[] = "%$search_name%";
}

if ($filter_status !== '') {
    $sql .= " AND admission_status = ?";
    $params[] = $filter_status;
}

if ($filter_gender !== '') {
    $sql .= " AND gender = ?";
    $params[] = $filter_gender;
}

if ($filter_jamb !== '' && is_numeric($filter_jamb)) {
    $sql .= " AND jamb_score >= ?";
    $params[] = (int)$filter_jamb;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f4f6fb; color: #333; }
        .navbar { background: #5a2d82; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .container { max-width: 1050px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { color: #5a2d82; margin-top: 0; }
        .filter-box { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; background: #f9f7fc; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #e3d9f0; }
        .filter-box input, .filter-box select { padding: 10px; border: 1px solid #ccc; border-radius: 6px; width: 100%; box-sizing: border-box; }
        .filter-actions { display: flex; gap: 10px; }
        .btn { padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; text-align: center; }
        .btn-filter { background: #5a2d82; color: white; flex: 1; }
        .btn-reset { background: #e0e0e0; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #5a2d82; color: white; }
        tr:hover { background: #faf8fd; }
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
        .badge-admitted { background: #d4edda; color: #155724; }
        .badge-undecided { background: #fff3cd; color: #856404; }
        .btn-view { background: #5a2d82; color: white; padding: 7px 14px; border-radius: 5px; text-decoration: none; font-size: 0.9rem; }
        .btn-view:hover { background: #431f63; }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>Student Portal Dashboard</strong></div>
    <div>
        <a href="index.php">Home</a>
        <a href="form.php">Application Form</a>
    </div>
</div>

<div class="container">
    <h2>Submitted Student Records</h2>

    <form method="GET" action="dashboard.php" class="filter-box">
        <div>
            <input type="text" name="name" placeholder="Search by Name..." value="<?= htmlspecialchars($search_name) ?>">
        </div>

        <div>
            <select name="admission_status">
                <option value="">All Admission Status</option>
                <option value="Admitted" <?= $filter_status === 'Admitted' ? 'selected' : '' ?>>Admitted</option>
                <option value="Undecided" <?= $filter_status === 'Undecided' ? 'selected' : '' ?>>Undecided</option>
            </select>
        </div>

        <div>
            <select name="gender">
                <option value="">All Genders</option>
                <option value="Male" <?= $filter_gender === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $filter_gender === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
        </div>

        <div>
            <input type="number" name="jamb_score" placeholder="Min JAMB Score (e.g. 200)" value="<?= htmlspecialchars($filter_jamb) ?>">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-filter">Filter</button>
            <a href="dashboard.php" class="btn btn-reset">Reset</a>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Gender</th>
                <th>JAMB Score</th>
                <th>Admission Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                    <?php 
                        $fullName = trim($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']);
                        $statusClass = ($student['admission_status'] === 'Admitted') ? 'badge-admitted' : 'badge-undecided';
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($fullName) ?></td>
                        <td><?= htmlspecialchars($student['gender']) ?></td>
                        <td><strong><?= htmlspecialchars($student['jamb_score']) ?></strong></td>
                        <td>
                            <span class="badge <?= $statusClass ?>">
                                <?= htmlspecialchars($student['admission_status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="view.php?id=<?= $student['id'] ?>" class="btn-view">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 25px; color: #777;">No student records found matching your criteria.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
