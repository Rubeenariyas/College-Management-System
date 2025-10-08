<?php 
session_start();
include('includes/header.php'); 

?>

<div class="container-fluid">
  <!-- Page Heading -->
  <div class=" p-3 mb-4 text-center">
    <h1 class="h3 mb-0 text-gray-800 ">Fee Structure</h1>
  </div>

  <!-- Fee Structure Table -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold" style="color: #004953;">Fee Structure Details</h6>
    </div>

    <div class="card-body">
      <?php
      // Database connection
      $connection = mysqli_connect("localhost", "root", "", "college_website");

      // Fetch fee structure data
      $query = "SELECT * FROM fee_structure";
      $query_run = mysqli_query($connection, $query);
      ?>

      <!-- Display the table -->
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr style="background-color: #004953; color: white;">
              
              <th>Particulars</th>
              <th>First Year</th>
              <th>Second Year</th>
              <th>Third Year</th>
              <th>Fourth Year</th>
            
            </tr>
          </thead>
          <tbody>
            <?php 
            if (mysqli_num_rows($query_run) > 0) {
                while ($row = mysqli_fetch_assoc($query_run)) {
            ?>
            <tr>
            
              <td><?php echo $row['particulars']; ?></td>
              <td><?php echo $row['first_year']; ?></td>
              <td><?php echo $row['second_year']; ?></td>
              <td><?php echo $row['third_year']; ?></td>
              <td><?php echo $row['fourth_year']; ?></td>
           
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='8'>No records found</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php 

include('includes/footer.php');
?>
