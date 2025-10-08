<?php 
session_start();
include('includes/header.php'); 
?>

<!-- Main Container -->
<div class="container-fluid mt-4">
  <!-- Page Heading -->
  <h1 class="text-center" style="color: #004953; font-size:28px; font-weight:bold;">Department of Microbiology</h1>
  <hr class="w-25 mx-auto" style="border: 2px solid #004953;">

  <!-- Faculty Display Cards -->
  <div class="row mt-4">
    <?php
    // Database connection
    $connection = mysqli_connect("localhost", "root", "", "college_website");

    // Query to get faculty members of the Department of Microbiology
    $query = "SELECT * FROM faculty WHERE department = 'Microbiology'";
    $query_run = mysqli_query($connection, $query);

    // Check if there are any faculty members
    if (mysqli_num_rows($query_run) > 0) {
        // Loop through each faculty member
        while ($row = mysqli_fetch_assoc($query_run)) {
    ?>

    <!-- Faculty Card -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card border-0 shadow" style="border-radius: 15px;">
        <img src="admin/uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="Faculty Image" 
             style="object-fit: cover; border-radius: 15px 15px 0 0; height: 300px;">
        <div class="card-body text-center" style="background-color: #f9f9f9; border-radius: 0 0 15px 15px;">
          <h5 class="card-title" style="color: #004953; font-size:18px; font-weight:bold;"><?php echo $row['name']; ?></h5>
          <p class="card-text" style="color: #555; font-size:16px;"><?php echo $row['position']; ?></p>
        </div>
      </div>
    </div>

    <?php
        }
    } else {
        echo "<div class='col-12 text-center'><p class='text-muted'>No faculty members found in this department.</p></div>";
    }
    ?>
  </div>
</div>

<?php 
include('includes/footer.php');
?>
