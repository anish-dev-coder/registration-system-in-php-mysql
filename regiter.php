<?php
error_reporting(0);
include './conn.php';
$message = '';
if (isset($_POST['register'])) {

  $name  = $_POST['name'];
  $email  = $_POST['email'];
  $phone  = $_POST['phone'];
  $gender  = $_POST['gen'];
  $password  = $_POST['password'];
  $cpassword  = $_POST['cpassword'];
  $address  = $_POST['address'];

  $lang  = $_POST['language'];
  $store_lang = implode(',', $lang);

  $img = $_FILES['img']['name'];
  $tmp_img = $_FILES['img']['tmp_name'];


  if (empty($name) || empty($email) || empty($password) || empty($cpassword) || empty($phone)) {
    $message = "<p>all input field are required</p>";
  } else {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message = "<p>email is not matching</p>";
    }
    if (!preg_match("/^[a-zA-Z]*$/", $name)) {
      $message = "<p>name is not valid</p>";
    }
    if (strlen($phone)  > 9 || strlen($phone) < 11) {
      $message = "<p>mobile number is not valid</p>";
    }
    if ($password != $cpassword) {
      $message = "<p>password is not matching</p>";
    } else {
      $select  = "SELECT * FROM register WHERE email='$email'";
      $selectrun  = mysqli_query($con, $select);
      $num = mysqli_num_rows($selectrun);
      if ($num > 0) {
        $message = "<p>email is already exist !</p>";
      } else {
        move_uploaded_file($tmp_img, "upload/$img");
        $insert  = "INSERT INTO `register`(`id`, `name`, `email`, `phone`, `gender`, `language`, `password`, `image`, `address`) VALUES ('','$name','$email','$phone','$gender','$store_lang','$password','$img','$address')";
        $run  = mysqli_query($con, $insert);
        if ($run) {
          $message = "<p>Data inserted successfully !</p>";
          header("refresh:2; url=http://localhost/Projects/login.php");
        } else {
          $message = "<p>Error !</p>";
        }
      }
    }
  }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/all.css" />
</head>

<body>
  <?php
  include('./navbar.php');
  ?>
  <section class="register">
    <form method="POST" enctype="multipart/form-data">
      <h2>registration form</h2>
      <h3>
        <?php
        echo $message;
        ?>
      </h3>
      <div class="row">
        <div class="field">
          <label>name</label>
          <input type="text" name="name" value="<?php
                                                if (isset($message)) {
                                                  echo $name;
                                                }
                                                ?>" />
        </div>
        <div class="field">
          <label>image</label>
          <input type="file" name="img">
        </div>
      </div>
      <div class="row">
        <div class="field">
          <label>email</label>
          <input type="text" name="email" value="<?php
                                                  if (isset($message)) {
                                                    echo $email;
                                                  }
                                                  ?>" />
        </div>
        <div class="field">
          <label>languages</label>
          <div class="lang">
            <input type="checkbox" value="Hindi" name="language[]"> <span> Hindi </span>
            <input type="checkbox" value="English" name="language[]"><span> English </span>
            <input type="checkbox" value="Gujarati" name="language[]"><span> Gujarati </span>
          </div>

        </div>
      </div>
      <div class="row">
        <div class="field">
          <label>phone</label>
          <input type="number" name="phone" value="<?php
                                                    if (isset($message)) {
                                                      echo $phone;
                                                    }
                                                    ?>" />
        </div>
        <div class="field">
          <label>gender</label>
          <select name="gen">
            <option value="Not Selected">Not Selected</option>
            <option value="male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="field">
          <label>password</label>
          <input type="password" name="password" value="<?php
                                                        if (isset($message)) {
                                                          echo $password;
                                                        }
                                                        ?>" />
        </div>
        <div class="field">
          <label>confirm password</label>
          <input type="password" name="cpassword" value="<?php
                                                          if (isset($message)) {
                                                            echo $cpassword;
                                                          }
                                                          ?>" />
        </div>
      </div>
      <div class="field">
        <label>address</label>
        <textarea name="address" rows="2"><?php if (isset($message)) {
                                            echo $address;
                                          } ?>
        </textarea>
      </div>
      <div class="field">
        <input type="submit" value="Register Now" class="btn" name="register" />
      </div>
      <p>you have already register please ? <a href="login.php">Login</a></p>
    </form>
  </section>
  <script src="./js/main.js"></script>
</body>

</html>