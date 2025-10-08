<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<div class="container-fluid">

<!-- Edit PTA Event -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Edit PTA Event</h6>
  </div>

  <div class="card-body">
    <?php
    // Database connection
    $connection = mysqli_connect("localhost", "root", "", "college_website");

    // Check if the 'edit_btn' is clicked and edit ID is passed
    if(isset($_POST['edit_btn'])) {
        $id = $_POST['edit_id'];  // Get the edit ID

        // Query to get the PTA data
        $query = "SELECT * FROM pta WHERE id='$id'";
        $query_run = mysqli_query($connection, $query);

        // Check if a record was found
        if(mysqli_num_rows($query_run) > 0) {
            // Fetch the PTA event data from the database
            $row = mysqli_fetch_assoc($query_run);
    ?>

    <!-- Edit PTA Form -->
    <form action="pta_code.php" method="POST">
      <div class="form-group">
        <label>Heading</label>
        <input type="text" name="heading" class="form-control" placeholder="Enter Heading" value="<?php echo $row['heading']; ?>" required>
      </div>

      <div class="form-group">
        <label>Event Description</label>
        <textarea name="event" class="form-control" rows="5" placeholder="Enter Event Description" ><?php echo $row['event']; ?></textarea>
      </div>

      <div class="form-group">
        <label>PTA Members</label>
        <textarea name="members" class="form-control" rows="5" placeholder="Enter PTA Members (one per line)" ><?php echo $row['members']; ?></textarea>
      </div>

      <!-- Hidden field to store the PTA ID -->
      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">

      <!-- Form action buttons -->
      <a href="pta.php" class="btn btn-danger">Cancel</a>
      <button type="submit" name="update_pta" class="btn btn-primary">Update</button>
    </form>

    <?php
        } else {
            echo "No record found for PTA event.";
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
