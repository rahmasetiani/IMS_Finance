<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Finance Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .footer {
            box-shadow: 0 -2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-cash-stack"></i> IMS Finance</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-semibold">
                <li class="nav-item">
                    <a class="nav-link active" href="kredit.php"><i class="bi bi-speedometer2"></i> Hitung Kredit </a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link active" href="total_angsuran.php"><i class="bi bi-speedometer2"></i> Hitung Total Angsuran </a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link active" href="denda.php"><i class="bi bi-speedometer2"></i> Hitung Denda </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard_otomatis.php"><i class="bi bi-bar-chart"></i> Dashboard Otomatis - Pak Sugus</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
