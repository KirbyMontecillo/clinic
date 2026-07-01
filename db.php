<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database = "clinic";

$conn = mysqli_connect ($hostname, $username, $password, $database);

// connection testing
// if (!$conn)
//     {
//         echo ("Error DB" . mysqli_connection_error());
//     } else {
//         echo ("Connect successfully");
//     };
?>