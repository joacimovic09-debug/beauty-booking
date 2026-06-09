<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username == "" || $password == "") {
        $error = "Popuni sva polja!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      $check = $conn->query("SELECT * FROM users WHERE username='$username'");

if ($check->num_rows > 0) {

    $error = "Korisnik već postoji!";

} else {

    $sql = "INSERT INTO users (username, password)
            VALUES ('$username', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Greška prilikom registracije!";
    }
}
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
  <meta charset="UTF-8">
  <title>Registracija</title>
  <link rel="stylesheet" href="style.css?v=22">
</head>
<body>

<div class="auth-page">
  <div class="auth-box">
    <h1>Registracija</h1>
    <p>Napravi nalog i zakaži svoj beauty termin.</p>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
      <input type="text" name="username" placeholder="Korisničko ime">
      <input type="password" name="password" placeholder="Lozinka">
      <button type="submit">Registruj se</button>
    </form>

    <a href="login.php">Već imaš nalog? Prijavi se</a>
  </div>
</div>

</body>
</html>