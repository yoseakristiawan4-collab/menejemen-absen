<?php
$nama = "";
$kelas = "";
$status = "";

if(isset($_POST['absen'])){
    $nama = htmlspecialchars($_POST['nama']);
    $kelas = htmlspecialchars($_POST['kelas']);
    $status = htmlspecialchars($_POST['status']);
    $tanggal = date("d-m-Y");
    $jam = date("H:i:s");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Absensi</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
    color:#0d6efd;
}

input,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    width:100%;
    padding:10px;
    background:#0d6efd;
    color:white;
    border:none;
    cursor:pointer;
}

.hasil{
    margin-top:20px;
    padding:15px;
    background:#e9ecef;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

<h2>Manajemen Absensi</h2>

<form method="post">

<label>Nama Siswa</label>
<input type="text" name="nama" required>

<label>Kelas</label>
<input type="text" name="kelas" required>

<label>Status</label>
<select name="status">
    <option>Hadir</option>
    <option>Izin</option>
    <option>Sakit</option>
</select>

<br><br>

<button name="absen">Simpan Absensi</button>

</form>

<?php if($nama!=""){ ?>

<div class="hasil">
<h3>Data Absensi</h3>

<p><b>Nama :</b> <?php echo $nama; ?></p>
<p><b>Kelas :</b> <?php echo $kelas; ?></p>
<p><b>Status :</b> <?php echo $status; ?></p>
<p><b>Tanggal :</b> <?php echo $tanggal; ?></p>
<p><b>Jam :</b> <?php echo $jam; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>