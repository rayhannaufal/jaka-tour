<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>JakaTour</title>

        <!-- Bootstrap core CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="css/signin.css">
        <style> 
            .bd-placeholder-img {
                font-size: 1.125rem;
                text-anchor: middle;
                -webkit-user-select: none;
                -moz-user-select: none;
                user-select: none;
            }

            @media (min-width: 768px) {
                .bd-placeholder-img-lg {
                font-size: 3.5rem;
                }
            }
        </style>
    </head>
    <body class="text-center">
        <div class="container col-xl-10 col-xxl-8 px-4 py-5">
        <div class="row align-items-center g-lg-5 py-5">
            <div class="col-lg-7 text-center text-lg-start mb-3">
                <h1 class="display-4 fw-bold lh-1 mb-3"> <img src="img/icon.png" alt="" width="90" height="90"> JakaTour</h1>
                <p class="col-lg-10 fs-4">JakaTour adalah sebuah aplikasi yang bertujuan untuk membantu pengguna menemukan dan menjelajahi berbagai tempat wisata yang berlokasi di Jakarta, Indonesia.</p>
                <a class="btn btn-lg btn-outline-dark" href="index.php" type="button">Beranda</a>
            </div>
            <div class="col-md-10 mx-auto col-lg-5">
            <?php  
                include 'function.php';
                // if (isset($_POST['submit'])) {
                //     login();
                // }
                if(isset($_GET['pesan']))
                { ?>
                <div class="alert alert-danger" role="alert"> <?php
                    if($_GET['pesan'] == "gagal")
                    {
                        echo "Login gagal! username dan password salah!";
                    }else if($_GET['pesan'] == "logout")
                    {
                        echo "Anda telah berhasil logout";
                    }else if($_GET['pesan'] == "belum_login")
                    {
                        echo "Anda harus login untuk mengakses halaman";
                    } ?> 
                </div> <?php
                }
            ?>
            <form class="p-4 p-md-5 border rounded-3 bg-light" action="function.php" method="POST">
                <h2 class="fw-bold mb-3">Sign In</h2>
                <div class="form-floating mb-3">
                    <input type="username" class="form-control" name="username" id="floatingInput" placeholder="Username" autofocus>
                    <label for="floatingInput">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="floatingPassword" placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <div class="checkbox mb-3">
                    <label>
                        <input type="checkbox" value="remember-me"> Remember me
                    </label>
                </div>
                <button class="w-100 btn btn-lg btn-danger" type="submit" name="login">Sign in</button>
                <hr class="my-4">
                <small class="text-muted">By clicking Sign in, you will be redirected to the dashboard.</small>
            </form>
            </div>
        </div>
        </div>
    </body>
</html>
