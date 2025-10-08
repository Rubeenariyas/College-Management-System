<?php
session_start();
include('includes/header.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Fetch courses from the database
$query = "SELECT * FROM courses_offered";
$query_run = mysqli_query($connection, $query);
?>

<div class="container mt-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-4" style="color: #004953;">Courses We Offer</h1>
        <p style="font-size: 2.2rem; color: #555;">Explore a wide range of opportunities to build your future</p>
    </div>

    <!-- Courses List -->
    <div class="row">
        <?php
        if (mysqli_num_rows($query_run) > 0) {
            while ($row = mysqli_fetch_assoc($query_run)) {
                // Image logic with fallback (if needed)
                $image_path = "admin/uploads/" . $row['image']; // Image path from the database
        ?>
        <div class="col-md-12 ">
            <!-- Card Structure for each Course -->
            <div class="card" style="background-color: #fff; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <!-- Course Image -->
                <div class="col-md-4">
                <img src="<?php echo $image_path; ?>" class="card-img-top img-fluid" alt="Course Image" style="object-fit: cover;; height: 200px; padding:10px;">
                </div>
                <!-- Course Details -->
                <div class="card-body" style="padding: 20px;">
                    <h5>B.Sc MLT</h5>
                    <h5 class="card-title" style="color: #555; font-size: 16px;"><?php echo $row['course_name']; ?></h5>
                    <p class="card-text" style="color: #555; font-size: 16px;"><strong>Duration:</strong> <?php echo $row['duration']; ?></p>
                    <p class="card-text" style="color: #555; font-size: 16px;"><strong>Eligibility:</strong> <?php echo $row['eligibility']; ?></p>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<div class='col-12'><p class='text-center' style='color: #333;'>No courses found.</p></div>";
        }
        ?>
    </div>
</div>

<?php
include('includes/footer.php');
?>
