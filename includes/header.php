<!DOCTYPE html>
<html>
<head>
    <title>SE Ghana Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<div class="navbar">
    <span class="brand">SE Ghana System</span>
    <span class="user-info"><?= htmlspecialchars($_SESSION['full_name']) ?> | <?= htmlspecialchars($role_name) ?></span>
</div>
<div class="container">
