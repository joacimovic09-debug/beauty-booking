<?php
include "db.php";

$sql = "SELECT * FROM appointments 
        ORDER BY appointment_date ASC, appointment_time ASC";

$result = $conn->query($sql);

$appointments = [];

while ($row = $result->fetch_assoc()) {
    $appointments[] = [
        "id" => $row["id"],
        "name" => $row["client_name"],
        "service" => $row["service"],
        "date" => $row["appointment_date"],
        "time" => substr($row["appointment_time"], 0, 5)
    ];
}

header("Content-Type: application/json");
echo json_encode($appointments);
?>