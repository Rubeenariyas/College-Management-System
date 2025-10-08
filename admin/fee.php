<?php 
session_start();
include('includes/header.php'); 
include('includes/navbar.php'); 
?>

<!-- Add Fee Modal -->
<div class="modal fade" id="addFeeModal" tabindex="-1" role="dialog" aria-labelledby="addFeeModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addFeeModalLabel">Add Fee Structure</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="fee_code.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Particulars</label>
            <input type="text" name="particulars" class="form-control" placeholder="Enter particulars">
          </div>
          <div class="form-group">
            <label>First Year</label>
            <input type="number" name="first_year" class="form-control" placeholder="Enter first year fee">
          </div>
          <div class="form-group">
            <label>Second Year</label>
            <input type="number" name="second_year" class="form-control" placeholder="Enter second year fee" >
          </div>
          <div class="form-group">
            <label>Third Year</label>
            <input type="number" name="third_year" class="form-control" placeholder="Enter third year fee" >
          </div>
          <div class="form-group">
            <label>Fourth Year</label>
            <input type="number" name="fourth_year" class="form-control" placeholder="Enter fourth year fee">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_fee" class="btn btn-primary" style="background-color:#004953;">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Main Container -->
<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold" style="color:#004953;">Fee Structure 
        <button type="button" class="btn btn-primary" style="background-color:#004953;" data-toggle="modal" data-target="#addFeeModal">
          Add Fee
        </button>
      </h6>
    </div>
    <div class="card-body">
      <?php
        if (isset($_SESSION['success']) && $_SESSION['success'] != '') {
          echo '<h2 class="text-success">' . $_SESSION['success'] . '</h2>';
          unset($_SESSION['success']);
        }
        if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
          echo '<h2 class="text-danger">' . $_SESSION['status'] . '</h2>';
          unset($_SESSION['status']);
        }

        $connection = mysqli_connect("localhost", "root", "", "college_website");
        $query = "SELECT * FROM fee_structure";
        $query_run = mysqli_query($connection, $query);
      ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Particulars</th>
              <th>First Year</th>
              <th>Second Year</th>
              <th>Third Year</th>
              <th>Fourth Year</th>
              <th>EDIT</th>
              <th>DELETE</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (mysqli_num_rows($query_run) > 0) {
              while ($row = mysqli_fetch_assoc($query_run)) {
                ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['particulars']; ?></td>
                  <td><?php echo $row['first_year']; ?></td>
                  <td><?php echo $row['second_year']; ?></td>
                  <td><?php echo $row['third_year']; ?></td>
                  <td><?php echo $row['fourth_year']; ?></td>
                  <td>
                    <form action="edit_fee.php" method="POST">
                      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                      <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                    </form>
                  </td>
                  <td>
                    <form action="fee_code.php" method="POST">
                      <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                      <button type="submit" name="delete_fee" class="btn btn-danger">DELETE</button>
                    </form>
                  </td>
                </tr>
                <?php
              }
            } else {
              echo "<tr><td colspan='8'>No Records Found</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php 
include('includes/scripts.php');
include('includes/footer.php');
?>
