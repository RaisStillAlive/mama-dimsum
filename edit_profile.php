<?php
require 'function.php';

if (isset($_POST['update_profil'])) {
    $id_pembeli = $_POST['id_pembeli'];
    $nama = $_POST['nama_pembeli'];
    $telepon = $_POST['nomor_telepon'];
    $password = $_POST['password'];

    $fotoBaru = null;
    if (!empty($_FILES['foto_profil']['name'])) {
        $namaFile = $_FILES['foto_profil']['name'];
        $tmpName = $_FILES['foto_profil']['tmp_name'];
        $ekstensi = pathinfo($namaFile, PATHINFO_EXTENSION);
        $namaBaru = 'user_' . $id_pembeli . '_' . time() . '.' . $ekstensi;
        $folderTujuan = 'uploads/profil/' . $namaBaru;

        // Validasi ukuran & ekstensi
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array(strtolower($ekstensi), $allowed) && $_FILES['foto_profil']['size'] < 2 * 1024 * 1024) {
            move_uploaded_file($tmpName, $folderTujuan);
            $fotoBaru = $namaBaru;

            // Hapus foto lama (jika ada)
            $cek = mysqli_query($conn, "SELECT foto_profil FROM user_pembeli WHERE id_pembeli='$id_pembeli'");
            $old = mysqli_fetch_assoc($cek);
            if (!empty($old['foto_profil']) && file_exists('uploads/profil/' . $old['foto_profil'])) {
                unlink('uploads/profil/' . $old['foto_profil']);
            }
        }
    }

    $query = "UPDATE user_pembeli SET 
              nama_pembeli='$nama',
              nomor_telepon='$telepon'";

    if (!empty($password)) {
        $query .= ", password='" . password_hash($password, PASSWORD_DEFAULT) . "'";
    }

    if ($fotoBaru) {
        $query .= ", foto_profil='$fotoBaru'";
    }

    $query .= " WHERE id_pembeli='$id_pembeli'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profil.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil.'); window.location='profil.php';</script>";
    }
}
?>
