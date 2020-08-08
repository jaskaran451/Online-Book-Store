<?php
//require_once('header.php');
//grab the info that the user entered
$user = trim(filter_input(INPUT_POST, 'username'));
$passward = trim(filter_input(INPUT_POST, 'passward'));
$confirm = trim(filter_input(INPUT_POST, 'passward'));
//set a flag variable
$ok = true;
//validation
if (empty($user)) {
    $ok = false;
    echo "<p> Please enter a username!</p>";
}

if (empty($passward)) {
    $ok = false;
    echo "<p> Please enter your password!</p>";
}

if ($passward != $confirm) {
    $ok = false;
    echo "<p> Your passwords must match!</p>";
}
if ($ok == true) {
    //connect
    require_once ('connect.php');
    //set up our SQLquery
    $sql = "INSERT INTO users(username, passward) VALUES (:username, :passward)";
    //prepare the query
    $statement = $db->prepare($sql);
    $hashed_password = password_hash($passward, PASSWORD_DEFAULT);
    //bind parameters
    $statement->bindParam(':username', $user);
    $statement->bindParam(':passward', $hashed_password);
    //executable
    $statement->execute();
    $statement->closeCursor();

    echo "<p> You are registered! click <a href='login.php'>here</a> to login </p>";
}
//require_once('footer.php');

?>
