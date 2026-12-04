<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Welcome</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f4f6fb; color: #333; }
        .navbar { background: #5a2d82; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; font-weight: 500; }
        .hero { text-align: center; padding: 100px 20px; max-width: 700px; margin: 0 auto; }
        .hero h1 { font-size: 2.8rem; color: #5a2d82; margin-bottom: 15px; }
        .hero p { font-size: 1.15rem; color: #555; line-height: 1.6; margin-bottom: 35px; }
        .btn-group { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; }
        .btn { padding: 14px 28px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 1rem; transition: 0.2s; }
        .btn-primary { background: #5a2d82; color: white; }
        .btn-primary:hover { background: #431f63; }
        .btn-secondary { background: white; color: #5a2d82; border: 2px solid #5a2d82; }
        .btn-secondary:hover { background: #eee5f7; }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>Student Portal</strong></div>
    <div>
        <a href="index.php">Home</a>
        <a href="form.php">Application Form</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</div>

<div class="hero">
    <h1>Welcome to the Student Admission Portal</h1>
    <p>Submit your student application details online, track your JAMB score records, and check your admission status seamlessly.</p>
    <div class="btn-group">
        <a href="form.php" class="btn btn-primary">Fill Student Form &rarr;</a>
        <a href="dashboard.php" class="btn btn-secondary">View Dashboard Records</a>
    </div>
</div>

</body>
</html>
