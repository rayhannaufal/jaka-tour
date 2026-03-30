<div class="container">
        <div class="row my-3">
            <div class="col-3 col-md-2 col-lg-1">
                <img src="img/icon.png" width="80px">
            </div>
            <div class="col-9 col-md-10 col-lg-11">
                <h3 class="m-0">Dinas Pariwisata & Ekonomi Kreatif</h3>
                <h4 class="fw-light m-0">DKI Jakarta</h4>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg bg-danger bg-gradient navbar-dark p-3 rounded-3">
            <a class="navbar-brand fw-semibold fst-italic" href="/index.php">JakaTour</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" href="/index.php">Beranda</a>
                <a class="nav-link" href="/pemesanan.php">Daftar Pemesanan</a>
                <a class="nav-link" href="/tentang.php">Tentang</a>
            </div>
            <div class="navbar-nav ms-auto">
                <?php 
                    if (isset($_SESSION['username'])) { ?>
                        <div class="dropdown">
                            <a class="btn text-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php echo ucwords($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="function.php?logout">Logout</a></li>
                            </ul>
                        </div>
                        <?php
                    }else {?>
                        <a class="nav-link fw-bold" href="/login.php">Login</a>
                    <?php }
                ?>
            </div>
            </div>
        </nav>
    </div>