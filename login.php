<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["username"] = $username;
            header("Location: index.php");
            exit;
        } else {
            $error = "Pogrešna lozinka!";
        }
    } else {
        $error = "Korisnik ne postoji!";
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Prijava</title>
  <link rel="stylesheet" href="style.css?v=22">
</head>
<body>

<div class="auth-page">
  <div class="auth-box">
    <h1>Prijava</h1>
    <p>Prijavi se i nastavi sa zakazivanjem termina.</p>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Korisničko ime">
      <input type="password" name="password" placeholder="Lozinka">
      <button type="submit">Prijavi se</button>
    </form>

    <a href="register.php">Nemaš nalog? Registruj se</a>
  </div>
</div>

</body>
</html>