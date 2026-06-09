<?php
$root = (basename(dirname($_SERVER['PHP_SELF'])) === 'OPTICLOUD' || basename(dirname($_SERVER['PHP_SELF'])) === 'opticloud') ? '' : '../';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Outfit', sans-serif; }
        body { background: #f0f4f8; }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: linear-gradient(180deg, #0d3b6e 0%, #1a6fc4 100%);
            position: fixed;
            top: 0; left: 0;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            z-index: 100;
        }
        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        .sidebar-brand i { font-size: 2rem; color: #7ec8f7; }
        .sidebar-brand h4 { color: white; font-weight: 700; font-size: 1.2rem; letter-spacing: 3px; margin: 8px 0 2px; }
        .sidebar-brand p { color: rgba(255,255,255,0.6); font-size: 0.75rem; margin: 0; }

        .sidebar-menu { padding: 15px 0; }
        .menu-section {
            padding: 8px 20px 4px;
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 0.88rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #7ec8f7;
        }
        .sidebar a i { font-size: 1rem; width: 20px; }

        .main-content { margin-left: 220px; padding: 25px; }

        .topbar {
            background: white;
            border-radius: 12px;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }
        .topbar h5 { margin: 0; font-weight: 700; color: #0d3b6e; }
        .topbar .user-info { display: flex; align-items: center; gap: 10px; }
        .topbar .avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #1a6fc4, #0d3b6e);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700;
        }

        .page-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .page-card-header {
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f0f4f8;
            background: linear-gradient(135deg, #0d3b6e, #1a6fc4);
            color: white;
        }
        .page-card-header h4 { margin: 0; font-weight: 700; font-size: 1.1rem; }
        .page-card-body { padding: 25px; }

        .table thead th {
            background: #f8fafc;
            color: #0d3b6e;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 2px solid #e8edf5;
            padding: 12px 15px;
        }
        .table tbody td { padding: 12px 15px; vertical-align: middle; font-size: 0.88rem; }
        .table tbody tr:hover { background: #f8fafc; }

        .form-label { font-weight: 600; font-size: 0.85rem; color: #0d3b6e; margin-bottom: 6px; }
        .form-control, .form-select {
            border: 1px solid #e8edf5;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.88rem;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a6fc4;
            box-shadow: 0 0 0 3px rgba(26,111,196,0.1);
        }
        .input-group-text {
            background: #f0f4f8;
            border: 1px solid #e8edf5;
            color: #1a6fc4;
        }

        .btn { border-radius: 8px; padding: 9px 20px; font-weight: 500; font-size: 0.88rem; }
        .btn-primary { background: #1a6fc4; border-color: #1a6fc4; }
        .btn-primary:hover { background: #1558a0; border-color: #1558a0; }
        .btn-success { background: #198754; border-color: #198754; }
        .btn-warning { background: #f0a500; border-color: #f0a500; color: white; }
        .btn-danger { background: #dc3545; border-color: #dc3545; }

        .badge { font-size: 0.75rem; padding: 5px 10px; border-radius: 6px; }
    </style>
</head>
<body>