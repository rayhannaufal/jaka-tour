<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <title>JakaTour</title>
</head>
<body>
    <?php
        session_start();
        include "navbar.php";
        include "function.php";

        if (isset($_POST["submit"])) {
            input($_POST);
        }
    ?>
    <div class="container mt-3">
        <div class="row my-4">
            <?php
                if (isset($_SESSION['username'])) { ?>
                    <h3>Selamat datang, <?php echo ucwords($_SESSION['username']) ?></h3> <?php
                }else { ?>
            <h3>Tempat Wisata di Jakarta</h3> <?php
            } ?>
        </div>
        <div class="row justify-content-start">
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card">
                    <img src="img/tmii.jpeg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Taman Mini Indonesia Indah</h5>
                        <p class="card-text">Taman Mini "Indonesia Indah" merupakan suatu taman hiburan bertema budaya Indonesia di Jakarta Timur, DKI Jakarta.</p>
                        <p class="card-text text-muted">Rp 25.000,00</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Pesan Tiket
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card">
                    <img src="img/ragunan.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Kebun Binatang Ragunan</h5>
                        <p class="card-text">Kebun Binatang Ragunan adalah sebuah kebun binatang yang terletak di daerah Ragunan, Pasar Minggu, Jakarta Selatan, Indonesia.</p>
                        <p class="card-text text-muted">Rp 45.000,00</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Pesan Tiket
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card">
                    <img src="img/seaworld.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Sea World</h5>
                        <p class="card-text">Seaworld Ancol merupakan miniatur pesona laut yang terletak di kawasan objek wisata terpadu Taman Impian Jaya Ancol, Jakarta Utara.</p>
                        <p class="card-text text-muted">Rp 110.000,00</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Pesan Tiket
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <div class="card">
                    <img src="img/MNI.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Museum Nasional Indonesia</h5>
                        <p class="card-text">Museum Nasional Indonesia adalah sebuah museum arkeologi, sejarah, etnografi, dan geografi yang terletak di Jakarta Pusat.</p>
                        <p class="card-text text-muted">Rp 7.500,00</p>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Pesan Tiket
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Form Pemesanan</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="">
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Nama Lengkap</label>
                    <div class="col-sm-8">
                        <input type="text" name="namaLengkap" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Nomor Indentitas</label>
                    <div class="col-sm-8">
                        <input type="text" name="nomorIdentitas" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">No. Telp</label>
                    <div class="col-sm-8">
                        <input type="text" name="noHp" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Tempat Wisata</label>
                    <div class="col-sm-8">
                        <select class="form-select" name="tempatWisata" aria-label="Default select example">
                            <option selected>Pilih tempat wisata</option>
                            <option value="Taman Mini Indonesia Indah">Taman Mini Indonesia Indah (Rp 25.000,00) </option>
                            <option value="Kebun Binatang Ragunan">Kebun Binatang Ragunan (Rp 45.000,00)</option>
                            <option value="Sea World">Sea World (Rp 110.000,00)</option>
                            <option value="Museum Nasional Indonesia">Museum Nasional Indonesia (7.500,00)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Tanggal Kunjungan</label>
                    <div class="col-sm-8">
                        <input type="date" name="tglKunjungan" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Pengunjung Dewasa</label>
                    <div class="col-sm-8">
                        <input type="text" name="pengunjungDewasa" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="inputPassword" class="col-sm-4 col-form-label">Anak-anak</label>
                    <div class="col-sm-8">
                        <input type="text" name="anakAnak" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit" class="btn btn-danger">Beli Tiket</button>
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
</body>
</html>