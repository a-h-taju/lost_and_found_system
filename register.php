<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Lost & Found</title>
  <link rel="stylesheet" href="style/portfolio.css">
</head>
<body>
  <div class="form-section">
    <h2>Register</h2>
    <form action="" method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="register">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>

<?php
if(isset($_POST['register'])){
    $con = mysqli_connect("localhost","root","","lost_and_found_system");

    if(!$con){
        die("Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($con, $check);

    if(mysqli_num_rows($res) > 0){
        echo "<p style='color:red; text-align:center;'>Email already registered!</p>";
    } else {
        $sql = "INSERT INTO users(name, email, password) VALUES('$name','$email','$password')";
        if(mysqli_query($con, $sql)){
            echo "<p style='color:green; text-align:center;'>Registration successful! <a href='login.php'>Login here</a></p>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }
    mysqli_close($con);
}
?>
