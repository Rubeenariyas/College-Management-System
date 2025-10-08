<?php
$connection = mysqli_connect("localhost", "root", "", "college_website");

if (isset($_POST['save_fee'])) {
    $particulars = $_POST['particulars'];
    $first_year = $_POST['first_year'];
    $second_year = $_POST['second_year'];
    $third_year = $_POST['third_year'];
    $fourth_year = $_POST['fourth_year'];

    $query = "INSERT INTO fee_structure (particulars, first_year, second_year, third_year, fourth_year) 
              VALUES ('$particulars', '$first_year', '$second_year', '$third_year', '$fourth_year')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Fee Structure Added Successfully";
        header("Location: fee.php");
    } else {
        $_SESSION['status'] = "Fee Structure Not Added";
        header("Location: fee.php");
    }
}

if (isset($_POST['delete_fee'])) {
    $id = $_POST['delete_id'];

    $query = "DELETE FROM fee_structure WHERE id='$id'";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Fee Structure Deleted Successfully";
        header("Location: fee.php");
    } else {
        $_SESSION['status'] = "Fee Structure Not Deleted";
        header("Location: fee.php");
    }
}

if (isset($_POST['update_fee'])) {
    $id = $_POST['edit_id'];
    $particulars = $_POST['particulars'];
    $first_year = $_POST['first_year'];
    $second_year = $_POST['second_year'];
    $third_year = $_POST['third_year'];
    $fourth_year = $_POST['fourth_year'];

    // Update query
    $query = "UPDATE fee_structure SET 
              particulars='$particulars', 
              first_year='$first_year', 
              second_year='$second_year', 
              third_year='$third_year', 
              fourth_year='$fourth_year' 
              WHERE id='$id'";
              
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
        $_SESSION['success'] = "Fee Structure Updated Successfully";
        header("Location: fee.php");
    } else {
        $_SESSION['status'] = "Fee Structure Update Failed";
        header("Location: fee.php");
    }
}


?>
