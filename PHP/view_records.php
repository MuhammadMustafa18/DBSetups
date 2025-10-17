

<?php
include "connect_db.php";

$result = mysqli_query($conn, "SELECT * FROM BOOKS");
// agr sql query ka result kisi variable mein store hai
echo '<h2>Book Records</h2>
<table border="1" cellpadding="6" cellspacing="0">
  <tr>
    <th>ISBN_NO</th>
    <th>Title</th>
    <th>Author</th>
  </tr>
';
if(mysqli_num_rows($result)){
     while ($row = mysqli_fetch_assoc($result)) {
        // So if we created your table as Title, Author mysqli_fetch_assoc() will give us:
//          Array
//         (
//              [ISBN_NO] => 12345
//              [Title] => A
//              [Author] => b
//          )
// so here echo must also have same sensitivity as in the create table
          echo "<tr>
                  <td>{$row['ISBN_NO']}</td>
                  <td>{$row['Title']}</td>
                  <td>{$row['Author']}</td>
                </tr>";
      }
}
 else {
      echo "<tr><td colspan='3'>No records found</td></tr>";
  }

echo "</table>";

?>