<?php
// Connect mysql first
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lab7";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
echo "Connected successfully<br>";
// mysqli_close($conn); removed this taake har file manually khud hi karle close


?>
