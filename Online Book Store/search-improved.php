<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Welcome To Online Book Club</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Piedra&family=Quicksand&display=swap" rel="stylesheet">
  </head>
  <body>
    <div class="container">
    <header>
      <h1> Welcome To Online Book Club</h1>
    </header>
    <main>
<?php
// get the users search terms
$search_term = filter_input(INPUT_GET, 'usersearch');
// then we need to create a query to search for that info in our database

$searchwords = explode(' ', $search_term);

$sql = "SELECT * FROM book_club WHERE ";

$where = "";

foreach($searchwords as $word) {
 $where = $where . "first_name LIKE '%$word%' OR ";
}

$where = substr($where, 0, strlen($where) - 4);

$finalsql = $sql . $where;

//connect to database and run the query

require_once('connect.php');
//prepare
$statement = $db->prepare($finalsql);
//execute
$statement->execute();

//then we need to display in the browser for our user to see
//use fetchAll to return all data
$results = $statement->fetchAll();

//use foreach loop to loop through and display in a table
echo $finalsql;
echo "<table>";
echo "<table><thead><th>User Id</th><th>First Name</th><th>Last Name</th><th>Profile Image</th><th>Review</th></thead></table>";
foreach($results as $result) {
  echo "<tr><td>" . $result['user_id'] .
   "</td><td>" . $result['first_name'] .
   "</td><td>" . $result['last_name'] .
    "</td><td><img src='images/". $result['profile_image']. "' alt='" .$result['profile_image'] . "'></td><td>"
  . $result['review'] .
     "<td><a href='delete.php?id=" . $result['user_id'] . "'>Delete</a></td><td><a href='index.php?id=" . $result['user_id'] . "'>Edit</a></td></tr>";
}
echo "</table>";

//close the db connection

$statement->closeCursor();

?>
</main>
<footer>
  <p> &copy; Welcome To Online Book Club</p>
</footer>
</div><!--end container-->
</body>
</html>
