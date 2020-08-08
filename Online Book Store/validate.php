<?php
require_once ('connect.php');
//define a flag define_syslog_variables
$ok = true;
//grab the information from the form and also InvalidArgumentException
if (empty(trim($_POST['username']))) {
    echo "<p> please provide your username!</p>";
    $ok = false;
}
else {
    $uname = trim($_POST['username']);
}

if (empty(trim($_POST['passward']))) {
    echo "<p> please provide your passward!</p>";
    $ok = false;
}
else {
    $upassword = trim($_POST['passward']);
}
//validate the credentials
if ($ok === true) {
    $sql = "SELECT id,username,passward FROM users WHERE username=:username";
    //prepare
    $stmt = $db->prepare($sql);
    //bind
    $stmt->bindParam(':username', $uname);
    //execute
    $stmt->execute();
    if ($stmt->rowCount() == 1) {
        if ($row = $stmt->fetch()) {
            $id = $row['id'];
            $user_name = $row['username'];
            $hashed_password = $row['passward'];
            if (password_verify($upassword, $hashed_password)) {
                session_start();
                $_SESSION['id'] = $id;
                $_SESSION['username'] = $user_name;
                header('location:view.php');
            }
        }
    }
    else {
        echo "<p> Sorry Something went wrong</p>";
    }
}
$stmt->closeCursor();

?>
