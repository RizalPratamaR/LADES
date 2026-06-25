<?php
session_start();

// Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pengaduan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Pastikan form dikirim dengan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn,
        "SELECT * FROM admin
        WHERE username='$username'
        AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['id_admin'] = $data['id_admin'];
        $_SESSION['username'] = $data['username'];

        header("Location: ../tampilan/admin.php");
        exit;

    } else {

        echo "<script>
                alert('Username atau Password salah!');
                window.location.href='../tampilan/login_admin.php';
              </script>";
    }

} else {

    header("Location: ../tampilan/login_admin.php");
    exit;

}

mysqli_close($conn);
?>