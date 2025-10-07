 <?php
    session_start();
    ?>


 <header class="header">
     <a href="" class="logo">anish</a>
     <nav class="navbar">
         <a href="index.php">home</a>
         <a href="login.php">login</a>
         <a href="display.php">display</a>
     </nav>
     <div class="icons">
         <div class="fas fa-bars" id="bar"></div>
         <div class="fas fa-user-circle" id="user"></div>
     </div>

     <?php
        if (isset($_SESSION['email'])) {
            $pic = $_SESSION['pic'];
            $name = $_SESSION['name'];
            $email = $_SESSION['email'];
            echo "<div class='usericon'>
         <img src='./upload/$pic'/>
         <h4>$name</h4>
         <p>$email</p>
         <div class='btns'>
             <a href='logout.php' class='btn'>logout</a>
             <a href='' class='btn'>profile</a>
         </div>
     </div>";
        } else {
            echo "<div class='usericon'>
         <h4>not login</h4>
         <div class='btns'>
             <a href='login.php' class='btn'>login</a>
         </div>
     </div>";
        }

        ?>

 </header>