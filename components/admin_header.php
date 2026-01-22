<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenFood Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css" rel="stylesheet">
    <style>
      body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif;background:#f8fafc;color:#0f172a}
      .nav_title{background:#ffffff;border-bottom:1px solid #e5e7eb}
      .nav_title .site_title{display:flex;align-items:center;gap:8px;color:#065f46;padding:16px;font-weight:700}
      .nav_title .site_title i{color:#059669}
      .left_col{background:#ffffff;border-right:1px solid #e5e7eb;position:fixed;left:0;top:0;bottom:0;overflow-y:auto}
      .profile_info span{color:#64748b}
      .profile_info h2{color:#0f172a}
      #sidebar-menu .menu_section h3{color:#0f172a}
      .nav.side-menu{padding:8px}
      .nav.side-menu>li>a{color:#334155;border-radius:8px;padding:8px 12px}
      .nav.side-menu>li>a:hover{background:#ecfdf5;color:#065f46}
      .top_nav{margin-top:0}
      .top_nav .nav_menu{background:#ffffff;border-bottom:1px solid #e5e7eb;padding:8px 16px}
      .nav-md .top_nav{margin-left:230px}
      .nav-sm .top_nav{margin-left:70px}
      .right_col{background:#f8fafc;padding:24px}
      .x_panel{background:#ffffff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 1px 2px rgba(16,24,40,.06);padding:16px;margin-bottom:24px}
      .x_title{padding:0 0 8px 0;border-bottom:1px solid #e5e7eb;margin-bottom:12px}
      .x_title h2{font-size:18px;font-weight:700;color:#065f46;margin:0}
      .x_content{padding-top:8px}
      .btn-success{background-color:#059669;border-color:#059669}
      .btn-success:hover{background-color:#047857;border-color:#047857}
      .label-success{background-color:#10b981}
      .nav-md .left_col{width:230px}
      .nav-md .right_col{margin-left:230px}
      .nav-sm .left_col{width:70px}
      .nav-sm .right_col{margin-left:70px}
      .navbar-right>li>a{color:#0f172a}
    </style>
</head>

<body class="bg-light">
<nav class="navbar navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="/admin" style="color:#065f46">GreenFood Admin</a>
    <div class="d-flex align-items-center gap-2">
      <a href="/" class="btn btn-outline-success btn-sm">Belanja</a>
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="/admin_template/images/img.jpg" alt="" class="rounded-circle me-2" width="32" height="32">Admin
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="/logout"><i class="fa fa-sign-out"></i> Log Out</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-white sidebar border-end collapse show">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item"><a class="nav-link" href="/admin?page=dashboard"><i class="fa fa-home me-2"></i>Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=products"><i class="fa fa-edit me-2"></i>Products</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=categories"><i class="fa fa-desktop me-2"></i>Categories</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=orders"><i class="fa fa-table me-2"></i>Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=users"><i class="fa fa-user me-2"></i>Users</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=reports"><i class="fa fa-line-chart me-2"></i>Sales Reports</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=topups"><i class="fa fa-credit-card me-2"></i>Topups</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin?page=settings"><i class="fa fa-cog me-2"></i>Settings</a></li>
        </ul>
      </div>
    </nav>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4" role="main">

        

        
