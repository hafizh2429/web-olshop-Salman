<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - GreenFood</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif;background:#f8fafc}
      .navbar-brand{color:#065f46 !important}
      .btn-outline-success{border-color:#059669;color:#059669}
      .btn-outline-success:hover{background:#059669;color:#fff}
      #sidebar{background:#ffffff}
      #sidebar .nav-link{color:#334155}
      #sidebar .nav-link.active{color:#065f46;font-weight:600}
    </style>
    </head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-success" href="/">GreenFood</a>
    <div class="d-flex align-items-center gap-2">
      <a href="/" class="btn btn-outline-success btn-sm">Belanja</a>
      <a href="/logout" class="btn btn-outline-secondary btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-white sidebar border-end collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/account/profile">
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/account/orders">
                            My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/account/address">
                            Address
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/account/change-password">
                            Change Password
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
