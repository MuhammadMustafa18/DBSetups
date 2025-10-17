<?php
include 'connect_db.php'; 

$sql = "create table books1 (
        ISBN_NO VARCHAR(20) PRIMARY KEY,
        Title varchar(100) not null,
        Author VARCHAR(100) NOT NULL

)";

if(mysqli_query($conn, $sql)){
    echo "Table Books1 created successfully";
}else{
    echo "Error creating table";
}


mysqli_close($conn)
?>