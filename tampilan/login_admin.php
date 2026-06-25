<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | LADES</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<script>

function togglePassword(){

    const password = document.getElementById("password");

    if(password.type === "password"){

        password.type = "text";

    }else{

        password.type = "password";

    }

}

</script>
<body class="form-body">

<div class="form-container">

    <div class="form-header">

        <img src="../image/LogoDesa.jpg" alt="Logo Desa" style="width:80px; margin-bottom:15px;">

        <h2>Login Admin</h2>

        <p>
            Silakan masuk menggunakan akun administrator.
        </p>

    </div>

    <form action="../php/login_admin.php" method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
            required>

        <label>Password</label>

<div class="password-box">

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Masukkan Password"
        required>

    <span class="toggle-password" onclick="togglePassword()">
        👁
    </span>

</div>

        <div class="form-buttons">

            <button
                type="button"
                class="btn-cancel"
                onclick="window.location.href='home.html'">

                Kembali

            </button>

            <button
                type="submit"
                class="btn-save">

                Login

            </button>

        </div>

    </form>

</div>

</body>
</html>