<?php
require_once('auth.php');
require_once('navigation.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Course Project - Phase One </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Piedra&family=Quicksand&display=swap" rel="stylesheet">
  </head>
  <body>
    <div class="container">
    <header>
      <h1>  Welcome To Online Book Club</h1>
    </header>
    <main>
      <?php
try {
    // connect to our db
    require_once ('connect.php');
    // set up SQL statement
    $sql = "SELECT * FROM book_club;";
    // prepare the query
    $statement = $db->prepare($sql);
    // execute it
    $statement->execute();
    // use fetchAll to store the results
    $records = $statement->fetchAll();
    // echo out the top of the teble
    echo "<table><thead><th>User Id</th><th>First Name</th><th>Last Name</th>Profile Image</th><th>Review</th></thead></table>";
    foreach ($records as $record) {
        echo "<tr><td>" . $record['user_id'] .
         "</td><td>" . $record['first_name'] .
          "</td><td>" . $record['last_name'] .
          "</td><td><img src='images/". $record['profile_image']. "' alt='" .$record['profile_image'] . "'></td><td>"
          . $record['review'] .
           "</td></tr>";
    }
    echo "</tbody></table>";

    $statement->closeCursor();

    echo " <h5> You can delete and edit only your profile!!!To delete and edit your profile, you have to find your profile by clicking <a href=find.php>find your profile </a> </h5> ";
}
catch(PDOException $e) {
    $error_message = $e->getMessage();
    echo "<p> $error_message</p>";
}
?>

    </main>
    <footer>
      <p> &copy; Welcome To Online Book Club</p>
    </footer>
   </div><!--end container-->
  </body>
</html>
