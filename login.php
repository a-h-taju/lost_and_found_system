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
  <title>Login - Lost & Found</title>
  <link rel="stylesheet" href="style/portfolio.css">
</head>
<body>
  <div class="form-section">
    <h2>Login</h2>
    <form action="" method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register</a></p>
  </div>
</body>
</html>

<?php
if(isset($_POST['login'])){
    $con = mysqli_connect("localhost","root","","lost_and_found_system");

    if(!$con){
        die("Connection failed: " . mysqli_connect_error());
    }

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: index.php");
            exit; 
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid Password!</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>No account found!</p>";
    }
    mysqli_close($con);
}
?>
