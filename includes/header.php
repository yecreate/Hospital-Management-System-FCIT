<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS Professional | Innovation University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="assets/img/IU_Logo_icon.png?v=<?php echo time(); ?>">
    <style>
        :root { --hms-blue: #004a99; --hms-light-blue: #e7f1ff; }
        body { background-color: #f4f7fa; font-family: 'Inter', sans-serif; }
        
        /* Top Navbar Styling */
        .top-nav { background: white; height: 70px; border-bottom: 1px solid #e0e0e0; z-index: 1030; }
        .navbar-brand img { height: 40px; }
        
        /* Sidebar Styling */
        .sidebar { 
            width: 260px; height: 100vh; background: white; 
            position: fixed; top: 70px; left: 0; 
            border-right: 1px solid #e0e0e0; padding-top: 20px; 
            overflow-y: auto; z-index: 1020;
        }
        .nav-link { 
            color: #555; padding: 12px 25px; font-weight: 500; 
            border-radius: 0 50px 50px 0; margin-right: 15px;
            transition: all 0.3s;
        }
        .nav-link:hover { background: var(--hms-light-blue); color: var(--hms-blue); }
        .nav-link.active { background: var(--hms-blue); color: white; }
        .nav-link i { width: 25px; }

        /* Main Content area adjustment */
        .main-content { margin-left: 260px; padding: 30px; margin-top: 70px; }
        
        /* GitHub Button in Header */
        .github-link { 
            background: #24292e; color: white !important; 
            border-radius: 50px; padding: 5px 15px; font-size: 0.85rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg top-nav fixed-top shadow-sm px-4">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/img/innovation-university-Logo-448x142.png" alt="IU Logo" class="me-3">
            <div class="border-start ps-3 d-none d-md-block">
                <h6 class="mb-0 fw-bold text-dark">HMS Professional</h6>
                <small class="text-muted text-uppercase" style="font-size: 0.65rem;">Innovation University Portal</small>
            </div>
        </a>

        <div class="mx-auto d-none d-lg-block">
            <a href="https://github.com/yecreate/Hospital-Management-System-FCIT" target="_blank" class="nav-link github-link">
                <i class="fa-brands fa-github me-2"></i>Source Code Repository
            </a>
        </div>

        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle rounded-pill px-3 shadow-sm border" type="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-user-doctor me-2 text-primary"></i>
                <span class="fw-bold small"><?php echo $_SESSION['user_name']; ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li class="px-3 py-2 border-bottom">
                    <small class="text-muted d-block">Role</small>
                    <span class="badge bg-primary rounded-pill"><?php echo $_SESSION['user_role']; ?></span>
                </li>
                <li><a class="dropdown-item py-2" href="settings.php"><i class="fa-solid fa-cog me-2"></i>Account Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out</a></li>
            </ul>
        </div>
    </div>
</nav>

<aside class="sidebar d-none d-md-block">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                <i class="fa-solid fa-house-chimney-medical"></i> Dashboard
            </a>
        </li>
        <li class="px-4 mt-4 mb-2"><small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Clinical</small></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'patients.php') ? 'active' : ''; ?>" href="patients.php"><i class="fa-solid fa-user-injured"></i> Patients</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'staff.php') ? 'active' : ''; ?>" href="staff.php"><i class="fa-solid fa-user-md"></i> Hospital Staff</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'nurses.php') ? 'active' : ''; ?>" href="nurses.php"><i class="fa-solid fa-user-nurse"></i> Nursing</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'appointments.php') ? 'active' : ''; ?>" href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Appointments</a></li>
        
        <li class="px-4 mt-4 mb-2"><small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Operations</small></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'rooms.php') ? 'active' : ''; ?>" href="rooms.php"><i class="fa-solid fa-bed"></i> Rooms</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'medical_records.php') ? 'active' : ''; ?>" href="medical_records.php"><i class="fa-solid fa-file-waveform"></i> Medical Records</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'billing.php') ? 'active' : ''; ?>" href="billing.php"><i class="fa-solid fa-file-invoice-dollar"></i> Billing & Finance</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'architecture.php') ? 'active' : ''; ?>" href="architecture.php"><i class="fa-solid fa-layer-group"></i> System Architecture</a></li>
    </ul>
</aside>

<div class="main-content">