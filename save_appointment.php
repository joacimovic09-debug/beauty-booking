<?php
include "db.php";

$client_name = $_POST["client_name"] ?? "";
$service = $_POST["service"] ?? "";
$appointment_date = $_POST["appointment_date"] ?? "";
$appointment_time = $_POST["appointment_time"] ?? "";

if ($client_name == "" || $service == "" || $appointment_date == "" || $appointment_time == "") {
    echo "Popuni sva polja!";
    exit;
}

$sql_check = "SELECT * FROM appointments 
              WHERE appointment_date='$appointment_date' 
              AND appointment_time='$appointment_time'";

$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    echo "Ovaj termin je već zauzet!";
    exit;
}

$sql = "INSERT INTO appointments (client_name, service, appointment_date, appointment_time)
        VALUES ('$client_name', '$service', '$appointment_date', '$appointment_time')";

if ($conn->query($sql) === TRUE) {
    echo "Termin je uspešno zakazan!";
} else {
    echo "Greška: " . $conn->error;
}
?>