<?php 

    $conn = new mysqli('localhost', 'root', '', 'jakatour');

    if (isset($_GET['logout'])) {
        session_start();
        session_destroy();

        header("location:login.php?pesan=logout");
    }

    if(isset($_POST['login'])) {
        session_start();
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $data = mysqli_query($conn,"SELECT * FROM akun WHERE username='$username' and password='$password'")or die(mysqli_error($conn));
        $cek = mysqli_num_rows($data);
        
        if($cek > 0){
            $_SESSION['username'] = $username;
            $_SESSION['status'] = "login";
            header("location: index.php");
        }else{
            header("location:login.php?pesan=gagal");
        } 
    }
    
    function input($data) {
        global $conn;
        $namaLengkap = $data['namaLengkap'];
        $nomorIdentitas = $data['nomorIdentitas'];
        $noHp = $data['noHp'];
        $tempatWisata = $data['tempatWisata'];
        $tglKunjungan = $data['tglKunjungan'];
        $pengunjungDewasa = $data['pengunjungDewasa'];
        $anakAnak= $data['anakAnak'];
        switch ($tempatWisata) {
            case 'Taman Mini Indonesia Indah':
                $harga = "25000";
                break;
            case 'Kebun Binatang Ragunan':
                $harga = "45000";
                break;
            case 'Sea World':
                $harga = "110000";
                break;
            case 'Museum Nasional Indonesia':
                $harga = "7500";
                break;
        }

        $hargaTotal = $harga*($pengunjungDewasa + ($anakAnak/2));
        $query = "INSERT INTO `pemesanan`(`namaLengkap`, `nomorIdentitas`, `noHp`, `tempatWisata`, `tglKunjungan`, `pengunjungDewasa`, `anakAnak`, `harga`, `hargaTotal`) VALUES ('$namaLengkap','$nomorIdentitas','$noHp','$tempatWisata','$tglKunjungan','$pengunjungDewasa','$anakAnak','$harga','$hargaTotal')";
        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
        
    }

    function read($query) {
        global $conn;

        $result = mysqli_query($conn, $query);
        $rows = [];
        while($row = mysqli_fetch_row($result) )
        {
            $rows[] =$row;
        }

        return $rows;
    }

    function update($data) {
        global $conn;
        $id = $data['id'];
        $namaLengkap = $data['namaLengkap'];
        $nomorIdentitas = $data['nomorIdentitas'];
        $noHp = $data['noHp'];
        $tempatWisata = $data['tempatWisata'];
        $tglKunjungan = $data['tglKunjungan'];
        $pengunjungDewasa = $data['pengunjungDewasa'];
        $anakAnak= $data['anakAnak'];
        switch ($tempatWisata) {
            case 'Taman Mini Indonesia Indah':
                $harga = "25000";
                break;
            case 'Kebun Binatang Ragunan':
                $harga = "45000";
                break;
            case 'Sea World':
                $harga = "110000";
                break;
            case 'Museum Nasional Indonesia':
                $harga = "7500";
                break;
        }

        $hargaTotal = $harga*($pengunjungDewasa + ($anakAnak/2));
        $query = "UPDATE `pemesanan` SET `namaLengkap`='$namaLengkap',`nomorIdentitas`='$nomorIdentitas',`noHp`='$noHp',`tempatWisata`='$tempatWisata',`tglKunjungan`='$tglKunjungan',`pengunjungDewasa`='$pengunjungDewasa',`anakAnak`='$anakAnak',`harga`='$harga',`hargaTotal`='$hargaTotal' WHERE id = '$id'";

        mysqli_query($conn, $query);

        header("location:/pemesanan.php");
        return mysqli_affected_rows($conn);
        
    }
    function delete($data) {
        global $conn;
        $id = $data['id'];
        
        $query = "DELETE FROM pemesanan WHERE id = '$id'";

        mysqli_query($conn, $query);

        header("location:/pemesanan.php");
        return mysqli_affected_rows($conn);
        
    }
?>