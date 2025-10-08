<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">

    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Faculty - Edit</h6>
    </div>

    <div class="card-body">
      <?php
      // Database connection
      $connection = mysqli_connect("localhost", "root", "", "college_website");

      // Check if the 'edit_btn' is clicked and edit ID is passed
      if(isset($_POST['edit_btn'])) {
          $id = $_POST['edit_id'];  // Get the edit ID

          // Query to get the Faculty data
          $query = "SELECT * FROM faculty WHERE id='$id'";
          $query_run = mysqli_query($connection, $query);

          // Check if a record was found
          if(mysqli_num_rows($query_run) > 0) {
              // Fetch the faculty data from the database
              $row = mysqli_fetch_assoc($query_run);
      ?>

      <!-- Edit Faculty Form -->
      <form action="faculty_code.php" method="POST" enctype="multipart/form-data">
        
        <!-- Faculty Name -->
        <div class="form-group">
          <label for="name">Faculty Name</label>
          <input type="text" name="name" class="form-control" id="name" placeholder="Enter Faculty Name" value="<?php echo $row['name']; ?>" required>
        </div>

        <!-- Faculty Position -->
        <div class="form-group">
          <label for="position">Position</label>
          <input type="text" name="position" class="form-control" id="position" placeholder="Enter Position" value="<?php echo $row['position']; ?>" required>
        </div>

        <!-- Current Image -->
        <div class="form-group">
          <label>Current Image</label>
          <div>
              <img src="uploads/<?php echo $row['image']; ?>" width="150px" class="img-fluid rounded" alt="Current Image">
          </div>
        </div>

        <!-- New Image (optional) -->
        <div class="form-group">
          <label for="image">New Image (optional)</label>
          <input type="file" name="image" class="form-control" id="image" accept="image/*">
        </div>

        <!-- Hidden field to store the Faculty ID -->
        <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

        <!-- Form action buttons -->
        <div class="form-group d-flex justify-content-between">
          <a href="faculty.php" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
          <button type="submit" name="update_faculty" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
        </div>
      </form>

      <?php
          } else {
              echo "<div class='alert alert-danger'>No record found for Faculty.</div>";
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
