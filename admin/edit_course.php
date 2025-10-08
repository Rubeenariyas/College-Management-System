<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">

  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Course - Edit</h6>
  </div>

  <div class="card-body">
    <?php
    // Database connection
    $connection = mysqli_connect("localhost", "root", "", "college_website");

    // Check if the 'edit_btn' is clicked and edit ID is passed
    if(isset($_POST['edit_btn'])) {
        $id = $_POST['edit_id'];  // Get the edit ID

        // Query to get the Course data
        $query = "SELECT * FROM courses_offered WHERE id='$id'";
        $query_run = mysqli_query($connection, $query);

        // Check if a record was found
        if(mysqli_num_rows($query_run) > 0) {
            // Fetch the course data from the database
            $row = mysqli_fetch_assoc($query_run);
    ?>

    <!-- Edit Course Form -->
    <form action="course_code.php" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Course Name</label>
        <input type="text" name="course_name" class="form-control" id="course_name" placeholder="Enter Course Name" value="<?php echo $row['course_name']; ?>" required>
      </div>

      <div class="form-group">
        <label>Duration</label>
        <input type="text" name="duration" class="form-control" id="duration" placeholder="Enter Duration" value="<?php echo $row['duration']; ?>" required>
      </div>

      <div class="form-group">
        <label>Eligibility</label>
        <input type="text" name="eligibility" class="form-control" id="eligibility" placeholder="Enter Eligibility" value="<?php echo $row['eligibility']; ?>" required>
      </div>

      <div class="form-group">
        <label>Current Image</label>
        <div>
            <img src="uploads/<?php echo $row['image']; ?>" width="150px" alt="Current Image">
        </div>
      </div>

      <div class="form-group">
        <label>New Image (optional)</label>
        <input type="file" name="image" class="form-control">
      </div>

      <!-- Hidden field to store the Course ID -->
      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

      <!-- Form action buttons -->
      <a href="course_offered.php" class="btn btn-danger">Cancel</a>
      <button type="submit" name="update_course" class="btn btn-primary">Update</button>
    </form>

    <?php
        } else {
            echo "No record found for Course.";
        }
    }
    ?>

  </div>
</div>

</div>

<?php 
include('includes/scripts.php');
include('includes/footer.php');
?>
