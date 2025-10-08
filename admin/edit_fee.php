<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<div class="container-fluid">

  <!-- DataTales Example -->
  <div class="card shadow mb-4">

    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Edit Fee Structure</h6>
    </div>

    <div class="card-body">
      <?php
      // Database connection
      $connection = mysqli_connect("localhost", "root", "", "college_website");

      // Check if the 'edit_btn' is clicked and edit ID is passed
      if(isset($_POST['edit_btn'])) {
          $id = $_POST['edit_id'];  // Get the edit ID

          // Query to get the Fee Structure data
          $query = "SELECT * FROM fee_structure WHERE id='$id'";
          $query_run = mysqli_query($connection, $query);

          // Check if a record was found
          if(mysqli_num_rows($query_run) > 0) {
              // Fetch the fee structure data from the database
              $row = mysqli_fetch_assoc($query_run);
      ?>

      <!-- Edit Fee Structure Form -->
      <form action="fee_code.php" method="POST">

        <!-- Particulars -->
        <div class="form-group">
          <label for="particulars">Particulars</label>
          <input type="text" name="particulars" class="form-control" id="particulars" placeholder="Enter Particulars" value="<?php echo $row['particulars']; ?>" required>
        </div>

        <!-- First Year Fee -->
        <div class="form-group">
          <label for="first_year">First Year Fee</label>
          <input type="number" name="first_year" class="form-control" id="first_year" placeholder="Enter First Year Fee" value="<?php echo $row['first_year']; ?>" required>
        </div>

        <!-- Second Year Fee -->
        <div class="form-group">
          <label for="second_year">Second Year Fee</label>
          <input type="number" name="second_year" class="form-control" id="second_year" placeholder="Enter Second Year Fee" value="<?php echo $row['second_year']; ?>" required>
        </div>

        <!-- Third Year Fee -->
        <div class="form-group">
          <label for="third_year">Third Year Fee</label>
          <input type="number" name="third_year" class="form-control" id="third_year" placeholder="Enter Third Year Fee" value="<?php echo $row['third_year']; ?>" required>
        </div>

        <!-- Fourth Year Fee -->
        <div class="form-group">
          <label for="fourth_year">Fourth Year Fee</label>
          <input type="number" name="fourth_year" class="form-control" id="fourth_year" placeholder="Enter Fourth Year Fee" value="<?php echo $row['fourth_year']; ?>" required>
        </div>

        <!-- Hidden field to store the Fee Structure ID -->
        <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

        <!-- Form action buttons -->
        <div class="form-group d-flex justify-content-between">
          <a href="fee.php" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
          <button type="submit" name="update_fee" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
        </div>
      </form>

      <?php
          } else {
              echo "<div class='alert alert-danger'>No record found for Fee Structure.</div>";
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
