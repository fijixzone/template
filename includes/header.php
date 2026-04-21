<?php
include_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple CRUD System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/tabulator-tables@6.3.0/dist/css/tabulator_bootstrap5.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;           
        }

        body {
            padding: 0px 20px;
            background: #f8f9fa;
            transition: background-color 0.3s ease;
        }

        .navbar-brand { 
            font-weight: bold; 
        }

        .tabulator {
            font-size: 0.95rem;
        }

        /* ==================== COMPACT TABLE ==================== */
        .tabulator-row .tabulator-cell {
            padding: 3px 8px !important;
            vertical-align: middle;
        }

        .tabulator-row {
            min-height: 32px !important;
        }

        /* Action buttons - reduce top/bottom space */
        .action-buttons {
            padding: 2px 0;
        }

        /* ==================== PAGINATION + PAGE SIZE FIX ==================== */

        /* ==================== LIGHT MODE - SMOKY ==================== */
        .tabulator-footer {
            background-color: #e9ecef !important; /* smoky */
            color: #212529 !important;
            border-top: 1px solid #ced4da;
        }

        /* paginator text */
        .tabulator-paginator,
        .tabulator-page-counter {
            color: #212529 !important;
        }

        /* ✅ FIX: ensure gap works */
        .tabulator-paginator {
            margin-left: 6px;
        }

        /* Page size dropdown - FIXED for light mode */
        .tabulator-footer select.form-select {
            height: 30px !important;
            padding: 4px 8px !important;
            font-size: 0.875rem;
            line-height: 1.2;

            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da !important;
        }

        /* focus */
        .tabulator-footer select.form-select:focus {
            background-color: #ffffff !important;
            color: #212529 !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        /* pagination buttons */
        .tabulator-page {
            height: 30px !important;
            padding: 4px 10px !important;
            font-size: 0.875rem;
            line-height: 1.2;
            min-width: 32px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da;
        }

        /* hover */
        .tabulator-page:hover:not(.active) {
            background-color: #dee2e6 !important;
        }

        /* Active page button */
        .tabulator-page.active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }

        /* ✅ FIX: correct light mode text color */
        .tabulator-page-counter {
            color: #212529 !important;
            font-size: 0.875rem;
        }

        /* ==================== DARK MODE STYLING ==================== */
        [data-bs-theme="dark"] body {
            background: #212529;
        }

        /* Header */
        [data-bs-theme="dark"] .tabulator-bootstrap5 .tabulator-header,
        [data-bs-theme="dark"] .tabulator-bootstrap5 .tabulator-header .tabulator-col {
            background-color: #212529 !important;
            color: #fff !important;
            border-color: #343a40;
        }

        /* Rows */
        [data-bs-theme="dark"] .tabulator-row {
            background-color: #2b2f35 !important;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .tabulator-row:hover {
            background-color: #343a40 !important;
        }

        [data-bs-theme="dark"] .tabulator-row .tabulator-cell {
            border-color: #343a40;
        }

        /* ==================== PAGINATION DARK MODE FIX ==================== */
        [data-bs-theme="dark"] .tabulator-footer {
            background-color: #212529 !important;
            color: #e9ecef !important;
            border-top: 1px solid #343a40;
        }

        [data-bs-theme="dark"] .tabulator-paginator,
        [data-bs-theme="dark"] .tabulator-page-counter {
            color: #e9ecef !important;
        }

        [data-bs-theme="dark"] .tabulator-page {
            color: #e9ecef !important;
            background-color: #343a40 !important;
            border-color: #495057;
        }

        [data-bs-theme="dark"] .tabulator-page.active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }

        [data-bs-theme="dark"] .tabulator-page:hover:not(.active) {
            background-color: #495057 !important;
            color: #fff !important;
        }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>index.php">My System</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item d-flex align-items-center me-3">
                    <button id="theme-toggle" class="btn btn-outline-light d-flex align-items-center gap-1" 
                            title="Toggle Light/Dark Mode" style="padding: 5px 10px;">
                        <i id="theme-icon" class="bi bi-sun-fill"></i>
                    </button>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=faq">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=contact">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=lookups">Lookups</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=accounts">Accounts</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php?page=transactions">Transactions</a></li>
                <li class="nav-item"> <a class="nav-link" href="<?= BASE_URL ?>index.php?page=registry">Registry</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4 px-2"></div>