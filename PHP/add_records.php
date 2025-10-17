<?php
include 'connect_db.php';

if (isset($_POST['submit'])){
    // php treast single double same way, my sql needs single
    $isbn = $_POST['isbn']; // here also single? both allowed
    $title = $_POST['title'];
    $author = $_POST['author'];

    // whole query double quotes within mysql single quotes
    $sql = "INSERT INTO BOOKS (ISBN_NO, TITLE, AUTHOR) 
    VALUES ('$isbn', '$title', '$author')";

    if (mysqli_query($conn, $sql)){
        echo "Added record";
    }else{
        echo "Coulnt add record, ". mysqli_error($conn); // mysqli_error is a function, not a variable.
    }


}

?>

<h2>Add a New Book</h2>
<form method="POST" action="">
  <label>ISBN Number:</label><br>
  <input type="text" name="isbn" required><br><br> 

  <label>Title:</label><br>
  <input type="text" name="title" required><br><br>

  <label>Author:</label><br>
  <input type="text" name="author" required><br><br>

  <button type="submit" name="submit">Add Book</button>
</form>