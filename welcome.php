<?php
   // yahan hum form ke data ko receive kar rahe hai
   $username = $_POST['username'];
   $password = $_POST['password'];

   if(empty($username) || empty($password)) {
    echo "<h2 style='color:red;'>Error: Please fill all the details in the form</h2>";
   } else {
    echo "<h2>Welcome, $username! </h2>";
    echo "<p>Your password is: $password</p>";
   }
?>
