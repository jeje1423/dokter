<?php
/**
 * Layout Component: Header
 * Klinik Gigi Dinda Dental Smile Jambi
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helper::e($title ?? 'Klinik Gigi Dinda Dental Smile Jambi') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --bs-primary: #0d6efd;
            --bs-primary-rgb: 13, 110, 253;
            --sidebar-width: 260px;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
        }
        #sidebar .sidebar-brand {
            padding: 1.5rem 1rem;
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            color: #ffffff;
            text-align: center;
        }
        #sidebar .nav-link {
            color: #495057;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0.75rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: #0d6efd;
            background-color: #e7f1ff;
        }
        #sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 8px;
        }
        #main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
        }
        .navbar-top {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            height: 70px;
        }
        .card-stat {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-3px);
        }
        @media (max-width: 992px) {
            #sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }
            #sidebar.active {
                margin-left: 0;
            }
            #main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
