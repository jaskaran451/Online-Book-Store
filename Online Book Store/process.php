<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Welcome To Online Book Club </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Piedra&family=Quicksand&display=swap" rel="stylesheet">
    <!-- Compiled and minified JavaScript -->
    <link href="main.css" rel="stylesheet">
  </head>
  <body class="add">
    <div class="container">
    <header>
      <h1> Welcome To Online Book Club  </h1>
    </header>
    <main>
<?php
$user_id = filter_input(INPUT_POST, 'userid');
$first_name = filter_input(INPUT_POST, 'firstname');
$last_name = filter_input(INPUT_POST, 'lastname');
$photo= $_FILES['profileimage']['name'];
$photo_type= $_FILES['profileimage']['type'];
$photo_size= $_FILES['profileimage']['size'];
$review = filter_input(INPUT_POST, 'review');
$statement = null;

$id = null;
$id = filter_input(INPUT_POST, 'user_id');
//set up a flag variable
$ok = true;
define('UPLOADPATH','images/');
define('MAXFILESIZE',32786);
//validate
if (empty($user_id)) {
    echo "<p class='error'>Please provide id! </p>";
    $ok = false;
}
if (empty($first_name)) {
    echo "<p class='error'>Please provide your first name! </p>";
    $ok = false;
}

if (empty($last_name)) {
    echo "<p class='error'>Please provide your last name! </p>";
    $ok = false;
}

if (( ($photo_type!== 'image/gif') || ($photo_type !=='image/jpeg') || ($photo_type !=='image/jpg')|| ($photo_type !=='image/png') && ($photo_size<0) && ($photo_size>=MAXFILESIZE) ))
{
  if($_FILES['profileimage']['error'] !==0)
  {
    $ok=false;
    echo "Please submit a photo that is a jpg, png or gif and should be less than 32kb";
  }
}
if (empty($review)) {
    echo "<p class='error'>Please tell us about our book </p>";
    $ok = false;
}

$statement = null;

//if form validates, try to connect to database and add info
if ($ok === true) {
    try {
      $target=UPLOADPATH . $photo;
      move_uploaded_file($_FILES['profileimage']['tmp_name'],$target);
        // i do this to connect to the database in other words, we need to access database to store information
        require_once ('connect.php');
        //$id = null;
        //$id = filter_input(INPUT_POST, ':userid');

        //if we have an id,that means we are updating
        if (!empty($id)) {

            $sql = "UPDATE book_club SET user_id = :userid, first_name = :firstname, last_name = :lastname,  profile_image=:profileimage, review = :review  WHERE user_id = :user_id;";

        }
        else {

            // this statement allow to insert data to the database
            $sql = "INSERT INTO book_club(user_id,first_name,last_name,profile_image,review) VALUES (:userid, :firstname, :lastname, :profileimage, :review);";
        }
        // call the pdo object and that is going to return a pdo statement objects
        $statement = $db->prepare($sql); // fill in the correct method
        // these statements are mint for binding the parameters to actual values and this can be done by calling the bindparam() method
        $statement->bindParam(':userid', $user_id);
        $statement->bindParam(':firstname', $first_name);
        $statement->bindParam(':lastname', $last_name);
        $statement->bindParam(':profileimage',$photo);
        $statement->bindParam(':review', $review);
        //if we are updating, bind :user_id
        if (!empty($id)) {
            $statement->bindParam(':user_id', $id);
        }

        // this will atually execute the statement queries
        $statement->execute(); // fill in the correct method
        // show message
        echo "<p> added! Thanks for sharing! </p>";

        // statement to disconnect the connection with database
        $statement->closeCursor(); // fill in the correct method



    }
    catch(PDOException $e) {
        $error_message = $e->getMessage();
        //show error message to user
        echo "<p> Sorry! We weren't able to process your submission at this time. We've alerted our admins and will let you know when things are fixed! </p> ";
        echo $error_message;
        //email app admin with error
        mail('youremailhere@gmail.com', 'App Error ', 'Error :' . $error_message);
    }
}
?>
    <a href="index.php" class="error-btn"> Back to Form </a>
    </main>
    <footer>
      <p> &copy;  Welcome To Online Book Club </p>
    </footer>
   </div><!--end container-->
  </body>
</html>
