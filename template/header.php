<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title> SBS (Sistem Bantuan Sosial) Kelurahan Tobeu </title>

  <!-- Custom fonts for this template-->
  <link href="logo_konawe-removebg-preview" rel="stylesheet" type="text/css">
  <link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon">
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">

  <style>
    /* Custom styles untuk navbar horizontal */
    .navbar-nav .nav-link {
      color: #f0ededff !important;
      padding: 0.5rem 1rem !important;
    }

    .navbar-nav .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 0.25rem;
    }

    .navbar-nav .nav-link.active {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 0.25rem;
    }

    .dropdown-menu {
      background-color: #8d50efff;
      border: none;
    }

    .dropdown-item {
      color: #fff !important;
    }

    .dropdown-item:hover {
      background-color: rgba(255, 255, 255, 0.1);
      color: #fff !important;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: bold;
    }

    .navbar-brand:hover {
      color: #fff !important;
    }

    .bg-gradient-primary {
      background: linear-gradient(135deg, #3351d8ff 0%, #764ba2 100%) !important;
    }

    /* Penyesuaian layout tanpa sidebar */
    #wrapper {
      margin-left: 0 !important;
    }

    #content-wrapper {
      margin-left: 0 !important;
      width: 100% !important;
    }

    #content {
      margin-left: 0 !important;
      width: 100% !important;
    }

    .container-fluid {
      padding-top: 1rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .navbar-nav .nav-link {
        padding: 0.25rem 0.5rem !important;
      }

      .navbar-brand {
        font-size: 1rem;
      }
    }
  </style>
</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar dengan Navigation -->
        <nav class="navbar navbar-expand-lg bg-gradient-primary navbar-dark shadow">
          <div class="container-fluid">

            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="index.php">
              <i class="fas fa-hands-helping mr-2"></i>
              <span>Sistem Bantuan Sosial</span>
            </a>

            <!-- Toggle button untuk mobile -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav mr-auto">

                <!-- Dashboard -->
                <li class="nav-item <?= ($page == 'Dashboard') ? 'active' : '' ?>">
                  <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span>
                  </a>
                </li>

                <?php
                $user_role = get_role();
                if ($user_role == 'admin') {
                  ?>

                  <!-- Master Data Dropdown -->
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="masterDataDropdown" role="button"
                      data-toggle="dropdown">
                      <i class="fas fa-fw fa-database"></i>
                      <span>Master Data</span>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="masterDataDropdown">
                      <a class="dropdown-item <?= ($page == "Data Latih") ? "active" : '' ?>" href="data-latih.php">
                        <i class="fas fa-fw fa-graduation-cap mr-2"></i>Data Latih
                      </a>
                      <a class="dropdown-item <?= ($page == "Data Warga") ? "active" : '' ?>" href="data-warga.php">
                        <i class="fas fa-fw fa-users mr-2"></i>Data Warga
                      </a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="list-user.php">
                        <i class="fas fa-fw fa-user mr-2"></i>User Management
                      </a>
                    </div>
                  </li>

                <?php } ?>

                <!-- Proses Decision Tree -->
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="prosesDropdown" role="button" data-toggle="dropdown">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Proses C4.5</span>
                  </a>
                  <div class="dropdown-menu" aria-labelledby="prosesDropdown">
                    <a class="dropdown-item <?= ($page == "Proses C4.5") ? "active" : '' ?>" href="proses-c45.php">
                      <i class="fas fa-fw fa-calculator mr-2"></i>Perhitungan C4.5
                    </a>
                    <a class="dropdown-item <?= ($page == "Pohon Keputusan") ? "active" : '' ?>"
                      href="pohon-keputusan.php">
                      <i class="fas fa-fw fa-project-diagram mr-2"></i>Pohon Keputusan
                    </a>
                    <a class="dropdown-item <?= ($page == "Rule IF-THEN") ? "active" : '' ?>" href="rule-ifthen.php">
                      <i class="fas fa-fw fa-code-branch mr-2"></i>Rule IF-THEN
                    </a>
                  </div>
                </li>

                <!-- Hasil & Laporan -->
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="hasilDropdown" role="button" data-toggle="dropdown">
                    <i class="fas fa-fw fa-chart-line"></i>
                    <span>Hasil & Laporan</span>
                  </a>
                  <div class="dropdown-menu" aria-labelledby="hasilDropdown">
                    <?php if ($user_role != 'admin'): ?>
                      <a class="dropdown-item <?= ($page == "Data Warga") ? "active" : '' ?>" href="data-warga.php">
                        <i class="fas fa-fw fa-users mr-2"></i>Input Data Warga
                      </a>
                      <div class="dropdown-divider"></div>
                    <?php endif; ?>
                    <a class="dropdown-item <?= ($page == "Hasil Keputusan") ? "active" : '' ?>"
                      href="hasil-keputusan.php">
                      <i class="fas fa-fw fa-chart-pie mr-2"></i>Hasil Keputusan
                    </a>
                    <a class="dropdown-item" href="laporan.php">
                      <i class="fas fa-fw fa-file-pdf mr-2"></i>Laporan
                    </a>
                  </div>
                </li>

              </ul>

              <!-- User Information -->
              <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown no-arrow">
                  <a class="nav-link dropdown-toggle" href="#" id="userInfoDropdown" role="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="text-uppercase mr-2 d-none d-lg-inline text-white small">
                      <?php echo $_SESSION['username']; ?>
                    </span>
                    <img class="img-profile rounded-circle" src="assets/img/user.png"
                      style="width: 32px; height: 32px;">
                  </a>
                  <!-- Dropdown - User Information -->
                  <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                    aria-labelledby="userInfoDropdown">
                    <a class="dropdown-item" href="list-profile.php">
                      <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                      Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                      <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                      Logout
                    </a>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <!-- End of Topbar -->

        <div class="container-fluid">