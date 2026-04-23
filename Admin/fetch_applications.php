<?php
include("config.php");

$sql = "SELECT * FROM applications ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$applications = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $applications[] = $row;
    }
}
echo json_encode($applications);
?>
