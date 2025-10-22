<?php
require_once 'db.php';

// Variabel pesan
$success = '';
$error = '';

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && $email !== '' && $message !== '') {
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Pesan berhasil dikirim!";
            } else {
                $error = "Terjadi kesalahan saat menyimpan data.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan pada query.";
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Notifikasi Pesan</title>

  <!-- ✅ Tambahkan SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- ✅ Tambahkan sedikit styling biar halus -->
  <style>
    body {
      background: #f6f8fb;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
  </style>
</head>
<body>

<script>
<?php if (!empty($success)) : ?>
    // notifikasi sukses
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: '<?= $success ?>',
      showConfirmButton: false,
      timer: 2500,
      background: '#ffffff',
      color: '#001f3f', 
      confirmButtonColor: '#001f3f'
    }).then(() => {
      window.location.href = 'index.php#contact';
    });

<?php elseif (!empty($error)) : ?>
    // notifikasi gagal
    Swal.fire({
      icon: 'error',
      title: 'Oops...',
      text: '<?= $error ?>',
      confirmButtonText: 'Coba Lagi',
      background: '#fff8f8',
      color: '#8b0000'
    }).then(() => {
      window.location.href = 'index.php#contact';
    });
<?php endif; ?>
</script>

</body>
</html>
