<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');
?>

<!-- Modal to Add Image -->
<div class="modal fade" id="addImageModal" tabindex="-1" role="dialog" aria-labelledby="addImageLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addImageLabel">Add Image</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="image_code.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required accept="image/*">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_image" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Image Table -->
<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold " style="color:#004953;">Image Gallery
        <button type="button" class="btn " style="background-color:#004953; color:white;" data-toggle="modal" data-target="#addImageModal">Add Image</button>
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
      $query = "SELECT * FROM gallery";
      $query_run = mysqli_query($connection, $query);
      ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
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
              <td><img src="uploads/<?php echo $row['image']; ?>" width="100" height="100" alt="image"></td>
              
              <!-- Edit Button -->
         
              <!-- Delete Button -->
              <td>
                <form action="image_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_image" class="btn btn-danger">DELETE</button>
                </form>
              </td>
              
              <td><?php echo $row['created_at']; ?></td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>No records found</td></tr>";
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
