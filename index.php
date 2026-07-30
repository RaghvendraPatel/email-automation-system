<?php

include "config/database.php";

// Contacts
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM contacts");
$contacts = mysqli_fetch_assoc($result);

// Templates
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM templates");
$templates = mysqli_fetch_assoc($result);

// Campaigns
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM campaigns");
$campaigns = mysqli_fetch_assoc($result);

// Sent
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM email_queue WHERE status='Sent'");
$sent = mysqli_fetch_assoc($result);

// Pending
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM email_queue WHERE status='Pending'");
$pending = mysqli_fetch_assoc($result);

// Failed
$result = mysqli_query($conn,"SELECT COUNT(*) AS total FROM email_queue WHERE status='Failed'");
$failed = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Email Automation Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.number{
    font-size:40px;
    font-weight:bold;
}

.navbar-brand{
    font-weight:bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="#">Email Automation</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Dashboard</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contacts/list.php">Contacts</a>
</li>

<li class="nav-item">
<a class="nav-link" href="templates/list.php">Templates</a>
</li>

<li class="nav-item">
<a class="nav-link" href="campaigns/list.php">Campaigns</a>
</li>

<li class="nav-item">
<a class="nav-link" href="cron/send_emails.php">Run Queue</a>
</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4">Dashboard</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Total Contacts</h5>

<div class="number text-primary">

<?php echo $contacts['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Total Templates</h5>

<div class="number text-success">

<?php echo $templates['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Total Campaigns</h5>

<div class="number text-warning">

<?php echo $campaigns['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Emails Sent</h5>

<div class="number text-success">

<?php echo $sent['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Pending Emails</h5>

<div class="number text-secondary">

<?php echo $pending['total']; ?>

</div>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body text-center">

<h5>Failed Emails</h5>

<div class="number text-danger">

<?php echo $failed['total']; ?>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>