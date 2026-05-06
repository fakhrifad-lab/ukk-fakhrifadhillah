<?php
session_start();
include '../config/koneksi.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

if (isset($_POST["login_admin"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        session_regenerate_id(true);

        $_SESSION['username'] = $data['username'];
        $_SESSION['status'] = "login";

        header("Location: index.php");
        exit();
    } else {
?>
        <!DOCTYPE html>
        <html>

        <head>
            <title>Login Gagal</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>

        <body>

            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: 'Username atau Password salah',
                    confirmButtonColor: '#d33'
                }).then(function() {
                    window.location = 'login_admin.php';
                });
            </script>

        </body>

        </html>

<?php
    }
}
?>
