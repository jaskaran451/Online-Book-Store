<?php
    $dsn = 'mysql:host=localhost;dbname=Jaskaran200447873';
    $username = 'Jaskaran200447873';
    $password = '2Eh0xcErN7';
    $db = new PDO($dsn, $username, $password);
    //set error mode to exception
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
