<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>SI Inventory ATK - Login</title>

  <link href="<?= base_url('template/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
  <link
    href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
    rel="stylesheet">
  <link href="<?= base_url('template/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

  <!-- Full-height container untuk centering vertikal & horizontal -->
  <div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="row w-100 justify-content-center">
      <div class="col-xl-5 col-lg-6 col-md-10">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-5 text-center">

            <div class="text-center mb-4">
              <img src="<?= base_url('image/logo.png') ?>" alt="Logo" style="max-width: 300px;">
            </div>

            <h1 class="h4 text-gray-900 mb-2">Selamat Datang</h1>
            <h1 class="h4 text-gray-900 mb-4">di Sistem Inventory ATK</h1>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
              <div class="alert alert-success">
                  <?= session()->getFlashdata('success') ?>
              </div>
          <?php endif; ?>

            <form 
            action="<?= site_url('login') ?>" 
            method="post" 
            class="user mx-auto" 
            style="max-width:320px;"
            >
            <div class="form-group">
                <input
                type="text"
                class="form-control form-control-user"
                id="inputUsername"
                name="username"
                placeholder="Masukkan Username..."
                required
                >
            </div>
            <div class="form-group">
                <input
                type="password"
                class="form-control form-control-user"
                id="inputPassword"
                name="password"
                placeholder="Password"
                required
                >
            </div>
            <button 
                type="submit" 
                class="btn btn-primary btn-user btn-block"
            >
                Login
            </button>

            <a href="<?= base_url('register') ?>" class="btn btn-link btn-user btn-block">
                Register
            </a>
            </form>

          </div>
        </div>

      </div>
    </div>
  </div>


  <!-- Bootstrap core JavaScript-->
  <script src="<?= base_url('template/vendor/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('template/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

  <!-- Core plugin JavaScript-->
  <script src="<?= base_url('template/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

  <!-- Custom scripts for all pages-->
  <script src="<?= base_url('template/js/sb-admin-2.min.js') ?>"></script>

</body>

</html>
