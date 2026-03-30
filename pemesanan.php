<?php
    session_start();
    if(empty($_SESSION['username']))
    {
        header("location:login.php?pesan=belum_login");
    }
?>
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
            include "navbar.php";  
            include "function.php";
            $data = read("SELECT * FROM pemesanan");
            if (! isset($data)) { 
                ?>
                <script>
                    alert("Daftar belum tersedia");
                    window.location.href="index.php";
                </script>
                <?php    
            }

            if (isset($_POST['update'])) {
                update($_POST);
            }

            if (isset($_POST['delete'])) {
                delete($_POST);
            }
            $no = 1;
            
        ?>  

        <div class="container">
            <div class="row my-4">
                <h3 class="text-center">Daftar Pemesanan</h3>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <table class="table table-hover text-center">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No. Telp</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($data as $baris) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $baris[1] ?></td>
                                <td><?= $baris[3] ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal<?= $baris[0]?>">Detail</button>
                                </td>
                            </tr>
                         <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <?php foreach($data as $detail) : ?>
            <!-- Modal -->
            <div class="modal fade" id="modal<?= $detail[0] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Pemesanan</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                    <input type="hidden" name="id" value="<?= $detail[0] ?>">
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-8">
                                <input type="text" name="namaLengkap" class="form-control" require value="<?= $detail[1] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Nomor Indentitas</label>
                            <div class="col-sm-8">
                                <input type="text" name="nomorIdentitas" class="form-control" require value="<?= $detail[2] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">No. Telp</label>
                            <div class="col-sm-8">
                                <input type="text" name="noHp" class="form-control" require value="<?= $detail[3] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Tempat Wisata</label>
                            <div class="col-sm-8">
                                <select class="form-select" name="tempatWisata" aria-label="Default select example">
                                    <option selected><?= $detail[4] ?></option>
                                    <option value="Taman Mini Indonesia Indah">Taman Mini Indonesia Indah (Rp 25.000,00) </option>
                                    <option value="Kebun Binatang Ragunan">Kebun Binatang Ragunan (Rp 45.000,00)</option>
                                    <option value="Sea World">Sea World (Rp 110.000,00)</option>
                                    <option value="Museum Nasional Indonesia">Museum Nasional Indonesia (7.500,00)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Tanggal Kunjungan</label>
                            <div class="col-sm-8">
                                <input type="date" name="tglKunjungan" class="form-control" require value="<?= $detail[5] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Pengunjung Dewasa</label>
                            <div class="col-sm-8">
                                <input type="text" name="pengunjungDewasa" class="form-control" require value="<?= $detail[6] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Anak-anak</label>
                            <div class="col-sm-8">
                                <input type="text" name="anakAnak" class="form-control" require value="<?= $detail[7] ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Harga</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" readonly value="<?=number_format($detail[8]) ?>">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label">Harga Total</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" readonly value='<?= number_format( $detail[9], 2) ?>'>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger" name="update" >Update</button>
                            <button type="submit" class="btn btn-outline-danger" name="delete" >Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
            </div>
        <?php endforeach ?>


        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
    </body>
</html>