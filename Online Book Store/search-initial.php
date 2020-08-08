<?php
// get the users search terms
$search_term = filter_input(INPUT_GET, 'usersearch');
// then we need to create a query to search for that info in our database

$sql = "SELECT * FROM final_table WHERE user_id = :user_id;";

//connect to database and run the query

require_once('connect.php');
//prepare
$statement = $db->prepare($sql);
//bind
$statement->bindParam(':user_id',$search_term);
//execute
$statement->execute();

//then we need to display in the browser for our user to see
//use fetchAll to return all data
$results = $statement->fetchAll();

//use foreach loop to loop through and display in a table

echo "<table>";
foreach($results as $result) {
  echo "<tr><td>" . $result['user_id'] .
   "</td><td>" . $result['first_name'] .
   "</td><td>" . $result['last_name'] .
    "</td><td><img src='images/". $result['profile_image']. "' alt='" .$result['profile_image'] . "'></td><td>"
    "</td><td>" . $result['review'] .

     "<td><a href='delete.php?id=" . $result['user_id'] . "'>Delete</a></td><td><a href='index.php?id=" . $result['user_id'] . "'>Edit</a></td></tr>";
}
echo "</table>";

//close the db connection

$statement->closeCursor();

?>
