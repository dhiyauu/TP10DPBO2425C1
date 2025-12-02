<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-straight/css/uicons-solid-straight.css'>
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <title>Home Inventory & Maintenance</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: #f1f5f9;
        }

        /* ===========================
           TOP NAVBAR
        ============================ */
        .navbar {
            width: 100%;
            background: #1e3a8a;
            padding: 15px 25px;
            display: flex;
            flex-direction: column;  /* navbar 2 baris */
            align-items: center;     /* <--- MEMBUAT ISI NAVBAR CENTER */
            text-align: center;      /* <--- AGAR TEKS JUGA CENTER */
            gap: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        @keyframes slideDown {
            from { transform: translateY(-80px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .navbar-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
            display: flex;
            gap: 8px;
            align-items: center;
            margin-left: 5px;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .nav-link {
            color: #cbd5e1;
            text-decoration: none;
            padding: 8px 14px;
            font-weight: 600;
            border-radius: 6px;
            font-size: 17px;
            vertical-align: middle;
            transition: 0.25s ease;
        }


        /* Hover modern glowing */
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(255,255,255,0.2);
        }

        .logo-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }


        /* ===========================
           CONTENT AREA
        ============================ */
        .content {
            padding: 30px;
            animation: fadeIn 0.45s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #1e293b;
            margin-bottom: 15px;
        }

        /* ===========================
           TABLE MODERN
        ============================ */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
        }

        th {
            background: #1e3a8a;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
            transition: 0.2s ease;
        }

        /* ===========================
           BUTTON STYLE
        ============================ */
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            transition: 0.25s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(37,99,235,0.25);
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-danger:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(220,38,38,0.25);
        }

        /* ===========================
           FORM STYLE
        ============================ */
        form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 520px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.08);
        }

        label {
            margin-top: 10px;
            font-weight: bold;
            display: block;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.25s ease;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 8px rgba(37,99,235,0.3);
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.25s ease;
        }

        button:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(22,163,74,0.25);
        }
    </style>
</head>

<body>

    <!-- TOP NAVBAR -->
    <div class="navbar">
        <div class="navbar-title">
            <img src="assets/logo.svg" 
                class="logo-circle">
            Home Inventory & Maintenance
        </div>


        <div class="nav-links">
            <a class="nav-link" href="index.php?entity=rooms">
    <i class="fi fi-ss-dorm-room" style="margin-right:6px;"></i> Rooms
        </a>

        <a class="nav-link" href="index.php?entity=categories">
            <i class="fi fi-ss-category-alt" style="margin-right:6px;"></i> Categories
        </a>

        <a class="nav-link" href="index.php?entity=items">
            <i class="fi fi-ss-box" style="margin-right:6px;"></i> Items
        </a>

        <a class="nav-link" href="index.php?entity=tasks">
            <i class="fi fi-ss-task-checklist" style="margin-right:6px;"></i> Tasks
        </a>

        <a class="nav-link" href="index.php?entity=logs">
            <i class="fi fi-ss-calendar" style="margin-right:6px;"></i> Logs
        </a>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">