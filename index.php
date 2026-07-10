<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">


    <title>Halaman Login | Sistem Informasi Buku Tamu Desa Langkan</title>

    <link rel="icon" href="assets/img/aderizki.png" type="image/x-icon">

    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body style="background: linear-gradient(-45deg, #1f3a5a, #3e5c76, #5a7b8c, #87a9c7); animation: gradientAnimation 15s ease infinite;">
    <!-- Konten Anda di sini -->
</body>

<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg-6 d-lg-block shadow-lg p-5 text-center" style="background-color:#155E95;">
                            <img src="assets/img/aderizki.png" style="position: relative; top: -10px; left: -100px text-center;" width="400">
                            <h3 class="text-white" style="font-family: 'Helvetica Neue', sans-serif; font-weight: bold; text-align: center; line-height: 1.5; text-transform: uppercase; letter-spacing: 2px; background: linear-gradient(45deg, #FF6F61, #4E73DF, #28B463); -webkit-background-clip: text; color: transparent; text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.4);">
                                <span style="color:rgb(248, 248, 247);">Sistem Informasi</span>
                                <br>
                                <span style="color:rgb(251, 250, 251);">Buku Tamu</span>
                                <br>
                                <span style="color:rgb(58, 244, 123);">Desa Langkan</span>
                                <br>
                                <span style="color:rgb(255, 255, 255);">Kec.Banyuasin III</span>
                            </h3>

                        </div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-dark mb-4" style="font-family: 'Poppins', sans-serif; font-weight: 500; text-align: center; color: #333; text-transform: uppercase; letter-spacing: 1px; background: none; text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.25);">
                                        Selamat Datang
                                    </h1>
                                </div>
                                <form class="user" action="cek.login.php" method="POST">
                                    <div class="form-group">
                                        <input type="text" name="username" class="form-control form-control-user"
                                            id="exampleInputEmail" aria-describedby="emailHelp"
                                            placeholder="Enter username...">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Password">
                                    
                                    </div>
                                    <button class="btn btn-primary btn-user btn-block">Login</button>
                                    <hr>
                                </form>
                                <hr>
                                <div class="text-center">
                                    <a class="small" href="forgot-password.html">by. Aldipratama | 2024- <?= date('Y') ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Bootstrap core JavaScript-->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript-->
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages-->
<script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>