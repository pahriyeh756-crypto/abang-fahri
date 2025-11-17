<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #1e3a5f; /* Biru tua untuk sidebar */
            --main-bg: #f4f7fc;    /* Abu-abu muda untuk background utama */
            --card-bg: #ffffff;
            --primary-blue: #4a90e2;
            --text-color: #333;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-color);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #2c5364, #203a43, #0f2027); /* Gradien biru gelap */
            color: #fff;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            font-weight: 600;
            margin: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            flex-grow: 1;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
        }

        .sidebar-menu li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-menu li.active a {
            background-color: var(--primary-blue);
            color: #fff;
            border-left: 4px solid #fff;
            padding-left: 21px;
        }

        .sidebar-menu li a i {
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            display: block;
            background-color: rgba(255, 255, 255, 0.05);
            color: #e0e0e0;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            transition: all 0.2s;
        }
        .logout-btn:hover {
            background-color: rgba(220, 53, 69, 0.8);
            color: #fff;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .page-header {
            margin-bottom: 25px;
        }
        
        .page-header h1 {
            font-weight: 600;
            color: #343a40;
        }

    </style>
</head>
<body>

<?php require_once 'sidebar.php'; ?>

<main class="main-content">
