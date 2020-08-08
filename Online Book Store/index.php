<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Piedra&family=Quicksand&display=swap" rel="stylesheet">
  </head>
  <body>
    <div class="container">
    <header>
      <h1> Welcome To Online Book Club</h1>
    </header>

    <?php
$id = null;
$userid = null;
$firstname = null;
$lastname=null;
$review = null;
$profile=null;

$sql = "";

if (!empty($_GET['id']) && (is_numeric($_GET['id']))) {
    $id = filter_input(INPUT_GET, 'id'); //grabing the id
    require_once ('connect.php'); //connect to the Database
    $sql = "SELECT * FROM phase_two WHERE user_id=:user_id;"; // set up our Query
    $statement = $db->prepare($sql); //prepare our statement
    $statement->bindParam(':user_id', $id); // bind
    $statement->execute(); //execute
    $records = $statement->fetchAll(); //use fetchall to store
    foreach ($records as $record) {
        $userid = $record['user_id'];
        $username = $record['user_name'];
        $profilepic=$record['profile_image'];
        $skills = $record['skills'];
    }
    $statement->closeCursor();

}

?>
    <main>
      <h4>please enter your information</h4>
      <form action="process.php" method="post" enctype="multipart/form-data" class="form">
        <input type="hidden" name="user_id" value="<?php echo $id; ?>">
        <label for="userid"> your id  </label>
        <input type="text" name="userid" class="form-control" id="userid" value="<?php echo $userid; ?>">
        <label for="fname">your first name </label>
        <input type="text" name="firstname" class="form-control" id="firstname" value="<?php echo $firstname; ?>">
        <label for="fname">your last name </label>
        <input type="text" name="lastname" class="form-control" id="lastname" value="<?php echo $lastname; ?>">
        <div class="form-group">
          <label for="profileimage"> Profile Pic</label>
          <input type="file" name="profileimage" id="profileimage" value="<?php echo $profile;?>">
        </div>
        <label for="skills"> Book Review </label>
        <input type="text" name="review" class="form-control" id="review" value="<?php echo $review; ?>">
        <input type="submit" name="submit" value="Send & Share" class="btn">
      </form>
    </main>
    <footer>
      <p> &copy; 2 Welcome To Online Book Club </p>
    </footer>
   </div><!--end container-->
  </body>
</html>
