<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');
?>

<!-- Modal to Add Principle -->
<div class="modal fade" id="addPrinciple" tabindex="-1" role="dialog" aria-labelledby="addPrincipleLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPrincipleLabel">Add Principle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="principle_code.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Heading</label>
            <input type="text" name="heading" class="form-control" placeholder="Enter Heading" required>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="5" placeholder="Enter Description" required></textarea>
          </div>
          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_principle" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Principle Page
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addPrinciple">
          Add Principle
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
      $query = "SELECT * FROM principle_page";
      $query_run = mysqli_query($connection, $query);
      ?>
      <div class="table-responsive">
        
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Heading</th>
              <th>Description</th>
              <th>Image</th>
              <th>EDIT</th>
              <th>DELETE</th>
              <th>Created_at</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (mysqli_num_rows($query_run) > 0) {
                while ($row = mysqli_fetch_assoc($query_run)) {
            ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['heading']; ?></td>
              <td><?php echo $row['description']; ?></td>
              <td><?php echo '<img src="uploads/'.$row['image'].'"width="100px";heigth="100px"; alt="image">'?></td>
            
              <td>
                <form action="edit_principle.php" method="post">
                  <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                </form>
              </td>
              <td>
                <form action="principle_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_principle" class="btn btn-danger">DELETE</button>
                </form>
              </td>
              <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7'>No records found</td></tr>";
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
