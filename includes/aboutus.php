<?php include('includes/header.php'); ?>
<?php 
// Start a session
session_start();

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Check connection
if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Query to fetch data from the about_us table
$query = "SELECT * FROM about_us";
$query_run = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">About Us</h1>
        <div class="row">
            <?php 
            // Check if the query returned any rows
            if (mysqli_num_rows($query_run) > 0) {
                // Fetch each row and display it
                while ($row = mysqli_fetch_assoc($query_run)) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['title']; ?></h5>
                                <p class="card-text"><?php echo $row['description']; ?></p>
                                <p class="text-muted"><small>Last Updated: <?php echo $row['updated_at']; ?></small></p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                // If no rows found
                echo "<p class='text-center'>No content found.</p>";
            }
            ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
