<?php
session_start();

include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
      :root {
        --udinus-blue: #112b58;
        --udinus-gold: #fdb913;
        --page-bg: #f4f6f9;
      }

      body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--page-bg);
      }

      .bg-udinus {
        background-color: var(--udinus-blue) !important;
      }

      .text-udinus {
        color: var(--udinus-blue) !important;
      }

      .text-gold {
        color: var(--udinus-gold) !important;
      }

      .navbar-udinus {
        background-color: #ffffff;
        border-bottom: 3px solid var(--udinus-gold);
      }

      .navbar-udinus .navbar-brand {
        color: var(--udinus-blue);
        font-weight: 700;
      }

      .navbar-udinus .nav-link {
        color: #495057;
        font-weight: 500;
        transition: color 0.2s ease;
      }

      .navbar-udinus .nav-link:hover,
      .navbar-udinus .nav-link.active {
        color: var(--udinus-blue);
        font-weight: 600;
      }

      .btn-udinus {
        background-color: var(--udinus-blue);
        color: var(--udinus-gold);
        border: 2px solid var(--udinus-gold);
        transition: all 0.3s ease;
      }

      .btn-udinus:hover,
      .btn-udinus:focus {
        background-color: var(--udinus-gold);
        color: var(--udinus-blue);
        border-color: var(--udinus-gold);
      }

      .footer-udinus {
        background-color: var(--udinus-blue);
        color: #ffffff;
        border-top: 3px solid var(--udinus-gold);
      }

      .footer-udinus a {
        color: var(--udinus-gold);
        transition: transform 0.2s ease;
        display: inline-block;
      }

      .footer-udinus a:hover {
        transform: translateY(-2px);
      }

      .border-udinus-gold {
        border-color: var(--udinus-gold) !important;
      }
    </style>
  </head>
  <body class="d-flex flex-column min-vh-100">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm sticky-top navbar-udinus shadow-sm py-3">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" target="_blank" href="index.php">
          <i class="bi bi-journal-bookmark-fill text-gold me-2 fs-4"></i>
          <span>My Daily <span class="text-gold">Journal</span></span>
        </a>
        <button
          class="navbar-toggler border-0"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center gap-1 gap-lg-2">
            <li class="nav-item">
              <a class="nav-link <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'active' : '' ?>" href="admin.php?page=dashboard">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= (isset($_GET['page']) && $_GET['page'] == 'article') ? 'active' : '' ?>" href="admin.php?page=article">
                <i class="bi bi-newspaper me-1"></i> Article
              </a>
            </li>
            <li class="nav-item dropdown ms-lg-2">
              <a
                class="nav-link dropdown-toggle text-udinus fw-bold border rounded-pill px-3 py-1 bg-light"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="bi bi-person-circle text-gold me-1"></i> <?= htmlspecialchars($_SESSION['username']) ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                <li>
                  <a class="dropdown-item text-danger fw-medium" href="logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-4 p-md-5 flex-grow-1">
      <div class="container">
        <?php
        $allowedPages = ['dashboard', 'article'];
        if (isset($_GET['page']) && in_array($_GET['page'], $allowedPages, true)) {
            $page = $_GET['page'];
        } else {
            $page = "dashboard";
        }

        echo '<h4 class="fw-bold text-udinus pb-2 mb-4 border-bottom border-udinus-gold border-3 d-flex align-items-center"><i class="bi bi-stars text-gold me-2"></i>' . ucfirst($page) . '</h4>';
        include($page . ".php");
        ?>
      </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
    <footer class="text-center p-3 footer-udinus mt-auto">
      <div class="mb-2 fs-4">
        <a href="https://www.instagram.com/dhinielathifatu" target="_blank" class="mx-2"><i class="bi bi-instagram"></i></a>
        <a href="https://wa.me/6281328609335" target="_blank" class="mx-2"><i class="bi bi-whatsapp"></i></a>
      </div>
      <div class="small text-white-50">Dhinie Lathifatu Wachidia &copy; 2026. Universitas Dian Nuswantoro</div>
    </footer>
    <!-- footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
