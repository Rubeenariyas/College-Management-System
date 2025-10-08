
<?php 
session_start();
include('includes/header.php'); 
?>

<!-- Main Container -->
<div class="container-fluid mt-4 text-center">
  <!-- Page Heading -->
  <p class="display-4" style="color: #004953; font-size:22px">MANAGEMENT TRUST</p>                                            

  <!-- Trust Members Display Cards -->
  <div class="row">
    
    <?php
    // Database connection
    $connection = mysqli_connect("localhost", "root", "", "college_website");

    // Query to get all trust members
    $query = "SELECT * FROM management_trust";
    $query_run = mysqli_query($connection, $query);

    // Check if there are any trust members
    if(mysqli_num_rows($query_run) > 0) {
        // Loop through each trust member
        while($row = mysqli_fetch_assoc($query_run)) {
    ?>

    <!-- Trust Member Card -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card" style="background-color: white; color: #004953;">
        <!-- Trust Member Image -->
        <img src="admin/uploads/<?php echo $row['image']; ?>" class="img-fluid" alt="Trust Member Image" style="object-fit: cover; border-radius: 15px; height: 350px; padding:30px">
        <div class="card-body">
          <h5 class="card-title" style="text-align:center;font-size:20px"><?php echo $row['name']; ?></h5>
          <p class="card-text" style="text-align:center;font-size:18px"><strong>Position:</strong> <?php echo $row['position']; ?></p>
          <p class="card-text" style="text-align:center;font-size:16px"><strong>Phone:</strong> <?php echo $row['phone']; ?></p>
          <p class="card-text" style="text-align:center;font-size:16px"><strong>Email:</strong> <?php echo $row['email']; ?></p>
        </div>
      </div>
    </div>

    <?php
        }
    } else {
        echo "<div class='col-12 text-center text-white'><p>No trust members found.</p></div>";
    }
    ?>
  </div>
</div>

<?php 
include('includes/footer.php');
?>
