<?php
include "db.php";

$id = $_POST["id"] ?? "";

if ($id == "") {
    echo "Nedostaje ID termina!";
    exit;
}

$sql = "DELETE FROM appointments WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    echo "Termin je obrisan!";
} else {
    echo "Greška: " . $conn->error;
}
?>