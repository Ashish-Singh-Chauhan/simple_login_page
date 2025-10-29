<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gmail.com</title>
  <link rel="stylesheet" href="login.css">
</head>

<body>
  <form method="post">
    <h1>Login Page</h1>
    <div class="container">
      <div class="email_class">
        <p class="email email_text" name="email_text">Enter your Email :</p>
        <input class="email email_input " type="text " name="email_input" placeholder="email">
      </div>

      <div class="password_class">
        <p class="password password_text" name="password_text">Enter you password: </p>
        <input class="password password_input" type="password" name="password_input" placeholder="password">
      </div>
      <div>
        <input class="submit" type="submit" name="submit" id="">
      </div>
    </div>
  </form>
  <p></p>
</body>
<?php
$conn = mysqli_connect("localhost", "root", "", "login");
if (!$conn) {
  echo ("❌ error while connecting");
} else {
  echo ("🤝 connection successfull");
}
if (isset($_POST['submit'])) {
  $email = $_POST['email_input'];
  $password = $_POST['password_input'];
  $query = mysqli_query($conn, "INSERT INTO login_table(email,password)VALUES('$email','$password')");
  if ($query) {
    echo "<br>✔️ successfully inserted";
  } else {
    echo "<br>❌ error while inserting";
  }
}


?>

</html>