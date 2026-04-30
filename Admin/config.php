<?php
$servername = "localhost";
$username = "u214808607_rcmbindbuser";
$password = "TX1FAmWU8DvuLJn1fu";
$dbname = "u214808607_rcmbindb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function fetchData($conn, $sql) {
    $result = $conn->query($sql);
    $data = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}
function fetchSingleRow($conn, $sql) {
    $result = $conn->query($sql);
    return ($result->num_rows > 0) ? $result->fetch_assoc() : null;
}
?>
