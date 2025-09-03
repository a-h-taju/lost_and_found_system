<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>  
  <meta charset="UTF-8">
  <title>Lost and Found System</title>
  <link rel="stylesheet" href="style/portfolio.css">
</head>

<body>

  <header class="banner">
    <div>
      <img src="images/IUBAT-1.png" height="400px" width="400px">
    </div>
    <div>
          <h1 class="header-center">Lost & Found System</h1>
    <nav>
        <a href="#report">Report</a>
        <a href="#items">Items</a>
        <a href="logout.php">Logout</a>
    </nav>
    </div>
    <div>
      <img src="images/CSE-1.png" height="200px" width="200px">
    </div>
  </header>

  <section id="report" class="form-section">
    <h2>Report a Lost or Found Item</h2>
    

<form action="report_handler.php" method="POST" id="itemForm">
      <input type="text" id="item_name" name="item_name" placeholder="Item Name" required>
      <textarea id="description" name="item_description" placeholder="Item Description" required></textarea>
      <input type="text" id="location" name="locationName" placeholder="Location Found/Lost" required>
      <input type="date" id="date" name="report_date" required>
      <select id="status" name="status">
        <option value="Lost">Lost</option>
        <option value="Found">Found</option>
      </select>
      <input type="text" id="name" name="reporter_name" placeholder="Your Name" required>
      <input type="email" id="email" name="reporter_email" placeholder="Your Email" required>
      <input type="text" id="phone" name="reporter_phone" placeholder="Your Phone" required>
      <button type="submit" name="submit">Submit</button>
    </form>
  
  
  </section>

  <section id="items">
    <h2>Reported Items</h2>
    <div id="itemsContainer">
      <section id="items">
  <h2>Reported Items</h2>
  <div id="itemsContainer">
    <?php
      $con = mysqli_connect("localhost","root","","lost_and_found_system");
      if(!$con){
          die("Connection failed: " . mysqli_connect_error());
      }

      $sql = "SELECT * FROM reports ORDER BY report_date DESC";
      $result = mysqli_query($con, $sql);

      if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_assoc($result)){
              echo "<div class='item-card'>";
              echo "<h3>" . htmlspecialchars($row['item_name']) . " (" . htmlspecialchars($row['status']) . ")</h3>";
              echo "<p><strong>Description:</strong> " . htmlspecialchars($row['item_description']) . "</p>";
              echo "<p><strong>Location:</strong> " . htmlspecialchars($row['locationName']) . "</p>";
              echo "<p><strong>Date:</strong> " . htmlspecialchars($row['report_date']) . "</p>";
              echo "<p><strong>Reporter:</strong> " . htmlspecialchars($row['reporter_name']) . " (" . htmlspecialchars($row['reporter_email']) . ", " . htmlspecialchars($row['reporter_phone']) . ")</p>";
              echo "</div>";
          }
      } else {
          echo "<p>No items reported yet.</p>";
      }

      mysqli_close($con);
    ?>
  </div>
</section>

    </div>
  </section>

  <footer class="footer-design">
    <p>&copy; 2025 Lost and Found</p>
    <div class="designed">
      <p>Designed by~ AH Taju Mia</p>
    </div>
  </footer>

</body>

</html>