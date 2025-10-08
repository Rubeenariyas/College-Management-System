<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');
?>

<!-- Modal to Add PTA -->
<div class="modal fade" id="addPTA" tabindex="-1" role="dialog" aria-labelledby="addPTALabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPTALabel">Add PTA Event</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="pta_code.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Heading</label>
            <input type="text" name="heading" class="form-control" placeholder="Enter Event Heading" required>
          </div>
          <div class="form-group">
            <label>Event Description</label>
            <textarea name="event" class="form-control" rows="5" placeholder="Enter Event Details" ></textarea>
          </div>
          <div class="form-group">
            <label>PTA Members</label>
            <textarea name="members" class="form-control" rows="5" placeholder="Enter PTA Members (one per line)" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_pta" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold " style="color:#004953;">Parent-Teacher Association (PTA)
        <button type="button" class="btn " style="background-color:#004953; color:white;" data-toggle="modal" data-target="#addPTA">
          Add PTA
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
      $query = "SELECT * FROM pta";
      $query_run = mysqli_query($connection, $query);
      ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Heading</th>
              <th>Event</th>
              <th>Members</th>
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
              <td><?php echo nl2br($row['event']); ?></td>
              <td>
                <ul>
                  <?php
                  $members = explode("\n", $row['members']);
                  foreach ($members as $member) {
                      echo "<li>" . htmlspecialchars($member) . "</li>";
                  }
                  ?>
                </ul>
              </td>
              <td>
                <form action="edit_pta.php" method="post">
                  <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                </form>
              </td>
              <td>
                <form action="pta_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_pta" class="btn btn-danger">DELETE</button>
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
