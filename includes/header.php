<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --blood-red: #C0392B;
            --blood-dark: #922B21;
            --blood-light: #FADBD8;
            --cream: #FDF9F6;
            --charcoal: #2C3E50;
            --muted: #7F8C8D;
            --success-green: #1E8449;
            --warning-amber: #D4AC0D;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            min-height: 100vh;
        }
        h1, h2, h3, .brand {
            font-family: 'Playfair Display', serif;
        }
        /* NAVBAR */
        .navbar {
            background: var(--blood-red) !important;
            box-shadow: 0 2px 20px rgba(192,57,43,0.3);
            padding: 0.8rem 1.5rem;
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand .drop-icon {
            font-size: 1.6rem;
            filter: drop-shadow(0 0 6px rgba(255,255,255,0.4));
            animation: pulse-drop 2s ease-in-out infinite;
        }
        @keyframes pulse-drop {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .navbar .badge { font-size: 0.65rem; }

        /* SIDEBAR */
        .sidebar {
            background: #fff;
            min-height: calc(100vh - 60px);
            border-right: 1px solid #EAECEE;
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
        }
        .sidebar .nav-link {
            color: var(--charcoal) !important;
            padding: 0.6rem 1.5rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: var(--blood-red) !important;
            background: var(--blood-light);
            border-left-color: var(--blood-red);
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 22px; }
        .sidebar-section {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 1rem 1.5rem 0.3rem;
        }

        /* CARDS */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #EAECEE;
            padding: 1.2rem 1.5rem;
            font-weight: 600;
        }
        .stat-card {
            border-radius: 14px;
            padding: 1.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }
        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        .stat-card .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            line-height: 1;
        }
        .bg-blood { background: linear-gradient(135deg, var(--blood-red), var(--blood-dark)); }
        .bg-teal { background: linear-gradient(135deg, #16A085, #1ABC9C); }
        .bg-navy { background: linear-gradient(135deg, #2C3E50, #34495E); }
        .bg-amber { background: linear-gradient(135deg, #D4AC0D, #F39C12); }

        /* TABLES */
        .table { font-size: 0.9rem; }
        .table thead th {
            background: var(--charcoal);
            color: #fff;
            font-weight: 600;
            border: none;
            white-space: nowrap;
        }
        .table tbody tr:hover { background: var(--blood-light); }
        .badge-blood { background: var(--blood-red); color: #fff; }
        .badge-pending { background: #F0B429; color: #fff; }
        .badge-approved { background: var(--success-green); color: #fff; }
        .badge-rejected { background: #636E72; color: #fff; }

        /* BUTTONS */
        .btn-blood {
            background: var(--blood-red);
            color: #fff;
            border: none;
            font-weight: 600;
        }
        .btn-blood:hover { background: var(--blood-dark); color: #fff; }
        .btn-outline-blood {
            border: 2px solid var(--blood-red);
            color: var(--blood-red);
            font-weight: 600;
        }
        .btn-outline-blood:hover { background: var(--blood-red); color: #fff; }

        /* FORMS */
        .form-control:focus, .form-select:focus {
            border-color: var(--blood-red);
            box-shadow: 0 0 0 0.2rem rgba(192,57,43,0.15);
        }
        .form-label { font-weight: 600; font-size: 0.88rem; color: var(--charcoal); }

        /* FLASH MESSAGES */
        .flash-alert { border-radius: 10px; border-left: 4px solid; }
        .flash-alert.alert-success { border-left-color: var(--success-green); }
        .flash-alert.alert-danger { border-left-color: var(--blood-red); }
        .flash-alert.alert-warning { border-left-color: var(--warning-amber); }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, var(--blood-red) 0%, var(--blood-dark) 100%);
            color: #fff;
            padding: 1.5rem 2rem;
            border-radius: 14px;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .page-header::before {
            content: '🩸';
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 4rem;
            opacity: 0.15;
        }
        .page-header h2 { font-family: 'Playfair Display', serif; margin: 0; }
        .page-header p { margin: 0; opacity: 0.85; font-size: 0.9rem; }

        /* AUTH PAGES */
        .auth-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #922B21 0%, #C0392B 40%, #E74C3C 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .auth-logo .drop { font-size: 3rem; }
        .auth-logo h1 { font-size: 1.5rem; color: var(--blood-red); margin: 0; }
        .auth-logo p { color: var(--muted); font-size: 0.85rem; margin: 0; }

        /* BLOOD TYPE BADGE */
        .blood-badge {
            display: inline-block;
            background: var(--blood-red);
            color: #fff;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.85rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { display: none; }
        }
        .main-content { padding: 1.5rem; }
    </style>
</head>
<body>
