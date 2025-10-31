<?php include "koneksi.php"; ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen</title>
</head>
<body>
    <h3>masukan dosen</h3>
    <form method="POST">
        <input type="text" name="id_dosen" placeholder="masukan id dosen">
        <input type="text" name="nama_dosen" placeholder="masukan nama dosen">
        <button type="submit" name="tambah">tambah</button>
    </form>
    <?php
    if(isset($_POST['tambah'])) {
        $id_dosen=mysqli_real_escape_string($koneksi,$_POST['id_dosen']);
        $nama_dosen=mysqli_real_escape_string($koneksi,$_POST['nama_dosen']);

        $sql="INSERT INTO dosen (id_dosen,nama_dosen)
                VALUES ('$id_dosen','$nama_dosen')";

            if(mysqli_query($koneksi,$sql)) {

            } else 
            echo "koneksi error" . $sql . "<br>" . mysqli_error($koneksi);

    }
    ?>
    <h3>tabel dosen</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>id dosen</th>
            <th>nama dosen</th>
            <th>aksi</th>
        </tr>

        <?php 
        $query="SELECT * FROM dosen";
        $result=mysqli_query($koneksi,$query);

        while($ambil=mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?=$ambil ['id_dosen']?></td>
                <td><?=$ambil ['nama_dosen']?></td>
                <td>
                <a href="dosen.php?edit=<?= $ambil['id_dosen'] ?>">Edit</a>      
                <a href="dosen.php?hapus=<?=$ambil['id_dosen']?>" 
                           onclick="return confirm ('hapus data ini?')" >hapus</a>
                    </td>
            </tr>

            <?php
        }
        ?>



    </table>

</body>
</html>
<!-- edit mhs -->
 <?php 
    if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM dosen WHERE id='$id'");
    echo "<script>alert('Data berhasil dihapus!'); window.location='dosen.php';</script>";
}

//edit
if (isset($_GET['edit'])) {
    $edit_dosen=mysqli_real_escape_string($koneksi,$_GET['edit']);
    $query = "SELECT * FROM dosen WHERE id_dosen='$edit_dosen'";
    $result = mysqli_query($koneksi,$query);
    $ambil=mysqli_fetch_array($result);
}
if ($ambil){


    ?>
    <h3>Edit dosen <?= ($ambil['nama_dosen']) ?> </h3>
<form method="POST">
    <input type="hidden" name="old" value="<?= $ambil['id_dosen']?>">
    <input type="text" name="id_dosen" value="<?= $ambil['id_dosen']?>">
    <input type="text" name="nama_dosen" value="<?= $ambil['nama_dosen']?>">
  
    <button type="submit" name="update">update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $old =mysqli_real_escape_string($koneksi, $_POST['old']);
    $nama_dosen = $_POST['nama_dosen'];
    $id_dosen = $_POST['id_dosen'];
   

    $update = "UPDATE dosen SET id_dosen='$id_dosen', nama_dosen='$nama_dosen' WHERE id_dosen='$old'";
    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='dosen.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
}
?>