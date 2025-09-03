<?php

if(isset($_POST['submit'])){


    $con = mysqli_connect("localhost","root","","lost_and_found_system");

    if(!$con){
        die("Connection failed: " . mysqli_connect_error());
    }


    $item_name        = $_POST['item_name'] ?? '';
    $item_description = $_POST['item_description'] ?? '';
    $locationName     = $_POST['locationName'] ?? '';
    $report_date      = $_POST['report_date'] ?? '';
    $status           = $_POST['status'] ?? '';
    $reporter_name    = $_POST['reporter_name'] ?? '';
    $reporter_email   = $_POST['reporter_email'] ?? '';
    $reporter_phone   = $_POST['reporter_phone'] ?? '';


    if(empty($item_name) || empty($item_description) || empty($locationName) || empty($report_date) || empty($status) || empty($reporter_name) || empty($reporter_email) || empty($reporter_phone)){
        die("All fields are required.");
    }


    $sql = "INSERT INTO reports(item_name, item_description, locationName, report_date, status, reporter_name, reporter_email, reporter_phone)
            VALUES('$item_name', '$item_description', '$locationName', '$report_date', '$status', '$reporter_name', '$reporter_email', '$reporter_phone')";


    if(mysqli_query($con, $sql)){
        echo "Data saved successfully!";
    } else {
        echo "Error: " . mysqli_error($con);
    }


    mysqli_close($con);

} else {
    echo "Submit the form first!";
}
?>
