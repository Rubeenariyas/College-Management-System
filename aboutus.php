<?php include('includes/header.php'); ?>
<?php 
// Start a session
// session_start();

// Database connection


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
    <!-- Bootstrap CSS -->
    <style>
        body {
            background-color: #f4f4f4; /* Light gray background for contrast */
            color: #004953; /* Primary theme color */
        }
        .about-section {
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .about-section h1 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: #004953;
        }
        .about-content {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .about-content img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-right: 40px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .about-text {
            flex: 1;
        }
        .about-text h3 {
            color: #004953;
        }
        .about-text p {
            line-height: 1.8;
            color: #333;
        }
        .updated-at {
            font-size: 0.9rem;
            color: #777;
        }
        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }
            .about-content img {
                margin-right: 0;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="about-section">
            <h1>About Us</h1>
            <?php 
            // Check if the query returned any rows
            if (mysqli_num_rows($query_run) > 0) {
                // Fetch each row and display it
                while ($row = mysqli_fetch_assoc($query_run)) {
                    ?>
                    <div class="about-content">
                        <!-- Replace 'example.jpg' with your image column or a static image path -->
                        <img src="assets/img/mlt.jpg" alt="About Image" width="300">
                        <div class="about-text">
                            <h3><?php echo $row['title']; ?></h3>
                            <p><?php echo $row['description']; ?></p>
                            <p class="updated-at"><small>Last Updated: <?php echo $row['updated_at']; ?></small></p>
                        </div>
                    </div>
                    <hr>
                    <?php
                }
            } else {
                // If no rows found
                echo "<p class='text-center'>No content found.</p>";
            }
            ?>
        </div>
    </div>

   
</body>
</html>
<?php include('includes/footer.php'); ?>

