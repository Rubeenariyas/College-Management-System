<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");
?>

<!-- Modal to Add Page -->
<div class="modal fade" id="addPage" tabindex="-1" role="dialog" aria-labelledby="addPageLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addPageLabel">Add Page</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="page_code.php" method="POST">
        <div class="modal-body">
          <div class="form-group">
            <label>Page Type</label>
            <select name="page_type" class="form-control" required>
              <option value="about_us">About Us</option>
              <option value="principal">Principal</option>
            </select>
          </div>
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter Page Title" required>
          </div>
          <div class="form-group">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Enter Page Content" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_page" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Main Content -->
<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">
        Page Management
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addPage">Add Page</button>
      </h6>
    </div>
    <div class="card-body">

      <!-- Filter by Page Type -->
      <form method="GET" action="">
        <select name="filter_page_type" onchange="this.form.submit()" class="form-control mb-3">
          <option value="">All Pages</option>
          <option value="about_us" <?= isset($_GET['filter_page_type']) && $_GET['filter_page_type'] == 'about_us' ? 'selected' : '' ?>>About Us</option>
          <option value="principal" <?= isset($_GET['filter_page_type']) && $_GET['filter_page_type'] == 'principal' ? 'selected' : '' ?>>Principal</option>
        </select>
      </form>

      <?php
      // Feedback Messages
      if (isset($_SESSION['success']) && $_SESSION['success'] != '') {
          echo '<h2 class="text-success">' . $_SESSION['success'] . '</h2>';
          unset($_SESSION['success']);
      }

      if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
          echo '<h2 class="text-danger">' . $_SESSION['status'] . '</h2>';
          unset($_SESSION['status']);
      }

      // Fetch Pages
      $query = "SELECT * FROM pages";
      if (isset($_GET['filter_page_type']) && $_GET['filter_page_type'] != '') {
          $selected_page_type = $_GET['filter_page_type'];
          $query .= " WHERE page_type='$selected_page_type'";
      }
      $query_run = mysqli_query($connection, $query);
      ?>

      <!-- Page Table -->
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Page Type</th>
              <th>Title</th>
              <th>Content</th>
              <th>Created At</th>
              <th>Updated At</th>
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
              <td><?= $row['id']; ?></td>
              <td><?= ucfirst($row['page_type']); ?></td>
              <td><?= $row['title']; ?></td>
              <td><?= substr($row['content'], 0, 50) . '...'; ?></td>
              <td><?= $row['created_at']; ?></td>
              <td><?= $row['updated_at']; ?></td>
              <td>
                <form action="edit_page.php" method="post">
                  <input type="hidden" name="edit_id" value="<?= $row['id']; ?>">
                  <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                </form>
              </td>
              <td>
                <form action="page_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?= $row['id']; ?>">
                  <button type="submit" name="delete_page" class="btn btn-danger">DELETE</button>
                </form>
              </td>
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
include('includes/scripts.php');
include('includes/footer.php');
?>
