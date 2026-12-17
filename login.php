<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$loginError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    if ($userInput == "") {
        $loginError = '<span class="text-danger fw-semibold">Username tidak boleh kosong!</span>';
    } elseif ($passInput == "") {
        $loginError = '<span class="text-danger fw-semibold">Password tidak boleh kosong!</span>';
    } else {
        $username = $userInput;
        $password = md5($passInput);

        //prepared statement
        $stmt = $conn->prepare("SELECT username 
                                FROM user 
                                WHERE username=? AND password=?");

        //parameter binding 
        $stmt->bind_param("ss", $username, $password);

        //database executes the statement
        $stmt->execute();

        //menampung hasil eksekusi
        $hasil = $stmt->get_result();

        //mengambil baris dari hasil sebagai array asosiatif
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        //check apakah ada baris hasil data user yang cocok
        if (!empty($row)) {
            //jika ada, simpan variable username pada session
            $_SESSION['username'] = $row['username'];

            //mengalihkan ke halaman admin
            header("location:admin.php");
            exit;
        } else {
            //jika data tidak ada (gagal), tampilkan pesan gagal login
            $loginError = '<span class="text-danger fw-semibold">Username atau password salah!</span>';
        }

        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png" type="image/png" />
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
    <style>
      :root {
        --udinus-blue: #112b58;
        --udinus-gold: #fdb913;
        --page-bg: #f4f6f9;
      }

      body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--udinus-blue);
        background-image: radial-gradient(rgba(253, 185, 19, 0.18) 1.5px, transparent 1.5px);
        background-size: 25px 25px;
        min-height: 100vh;
      }

      .text-udinus {
        color: var(--udinus-blue) !important;
      }

      .text-gold {
        color: var(--udinus-gold) !important;
      }

      .login-card {
        border-top: 5px solid var(--udinus-gold) !important;
      }

      .form-control:focus {
        border-color: var(--udinus-gold);
        box-shadow: 0 0 0 0.25rem rgba(253, 185, 19, 0.25);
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

      .result-box {
        border-left: 5px solid var(--udinus-gold) !important;
      }
    </style>
  </head>
  <body>
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow-lg rounded-5 login-card">
            <div class="card-body p-4 p-md-5">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4 text-udinus"></i>
                <p class="fw-bold fs-5 mt-2 mb-2 text-udinus">
                  My Daily <span class="text-gold">Journal</span>
                </p>
                <hr style="border-color: var(--udinus-gold); opacity: 0.75;" />
              </div>

              <form action="" method="post" id="loginForm">
                <input
                  type="text"
                  name="user"
                  id="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />
                <input
                  type="password"
                  name="pass"
                  id="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />
                <div class="text-center my-3 d-grid">
                  <button type="submit" class="btn btn-udinus rounded-4 fw-bold py-2">
                    Login
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if ($loginError !== ""): ?>
    <div class="container mt-3 pb-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="bg-white rounded-4 shadow-sm p-3 result-box text-udinus">
            <?= $loginError ?>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Validasi sisi client menggunakan JavaScript -->
    <script>
      document.getElementById("loginForm").addEventListener("submit", function (event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        // Cek username kosong
        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault();
          return;
        }

        // Cek password kosong
        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault();
          return;
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
