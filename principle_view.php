<?php
session_start();
include('includes/header.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Fetch principles from the database
$query = "SELECT * FROM principle_page";
$query_run = mysqli_query($connection, $query);
?>

<div class="container mt-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-4" style="color: #004953;">Our Principal</h1>
        <p style="font-size: 2.2rem; color: #555;">Guiding values that lead us towards a better future</p>

    </div>

    <!-- Principles List -->
    <div class="row">
        <?php
        if (mysqli_num_rows($query_run) > 0) {
            while ($row = mysqli_fetch_assoc($query_run)) {
                // Image logic with fallback (if needed)
                $image_path = "admin/uploads/" . $row['image']; // Image path from the database
        ?>
        <div class="col-md-12 mb-4">
            <!-- Card Structure for each Principle -->
            <div class="card" style="background-color: #fff; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="row no-gutters">
                    <!-- Image Column -->
                    <div class="col-md-4">
                        <img src="<?php echo $image_path; ?>" class="img-fluid" alt="Principle Image" style="object-fit: cover; border-radius: 15px; height: 300px; padding:30px">
                    </div>
                    <!-- Content Column -->
                    <div class="col-md-12">
                        <div class="card-body" style="padding: 20px;">
                            <h5 class="card-title" style="color: #004953; font-size: 30px;padding-left: 20px;"><?php echo $row['heading']; ?></h5>
                            <p class="card-text" style="color: #555; text-align: justify;"><?php echo nl2br($row['description']); ?></p>
           
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<div class='col-12'><p class='text-center' style='color: #333;'>No principles found.</p></div>";
        }
        ?>
    </div>
</div>

<?php
include('includes/footer.php');
?>
