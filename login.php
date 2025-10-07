<?php
error_reporting(0);
session_start();
include './conn.php';
$message = '';
if (isset($_POST['login'])) {

  $email  = $_POST['email'];
  $password  = $_POST['password'];


  if (empty($email) || empty($password)) {
    $message = "<p>all input field are required</p>";
  } else {
    $select  = "SELECT * FROM `register` WHERE `email`='$email' AND `password`='$password'";
    $selectrun  = mysqli_query($con, $select);
    $num = mysqli_num_rows($selectrun);
    $data  = mysqli_fetch_assoc($selectrun);
    if ($num > 0) {
      $_SESSION['email'] = $data['email'];
      $_SESSION['name'] = $data['name'];
      $_SESSION['pic'] = $data['image'];
      $message = "<p>login  successfully !</p>";
      header("refresh:2; url=http://localhost/Projects/index.php");
    } else {
      $message = "<p> invalid login details !</p>";
    }
  }
}



?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/all.css" />
</head>

<body>
  <?php
  include('./navbar.php');
  ?>
  <section class="register">
    <form action="" class="login" method="POST">
      <h2>Login form</h2>
      <h3>
        <?php
        echo $message;
        ?>
      </h3>
      <div class="field">
        <label for="">email</label>
        <input type="email" name="email" value="<?php if (isset($message)) {
                                                  echo $email;
                                                } ?>" />
      </div>
      <div class="field">
        <label for="">password</label>
        <input type="password" name="password" value="<?php if (isset($message)) {
                                                        echo $password;
                                                      } ?>" />
      </div>
      <div class="field">
        <input type="submit" value="Login Now" class="btn" name="login" />
      </div>
      <p>
        you don't have register please ?
        <a href="regiter.php">Register </a>
      </p>
    </form>
  </section>
  <script src="./js/main.js"></script>
</body>

</html>