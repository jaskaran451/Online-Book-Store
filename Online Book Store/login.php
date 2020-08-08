<?php
require ('navigation.php');
?>
<main class="container login">
  <h1> Log In!</h1>
  <form action="validate.php" method="post">
    <fieldset class="form-group">
      <label for="username" class="col-sm-2"> User Name:</label>
      <input name="username" type="text" class="form-control" id="username" required>
    </fieldset>
    <fieldset class="form-group">
      <label for="passward" class="col-sm-2">Password:</label>
      <input name="passward" required type="passward" class="form-control">
    </fieldset>
    <input type="submit" value="Log In!" name="submit">
  </form>
  <a href="register.php"> Not a member yet? sign up now </a>
</main>
