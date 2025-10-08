<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");
?>

<!-- Modal to Add Faculty -->
<div class="modal fade" id="addFaculty" tabindex="-1" role="dialog" aria-labelledby="addFacultyLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addFacultyLabel">Add Faculty</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="faculty_code.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Faculty Name" required>
          </div>
          <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" class="form-control" placeholder="Enter Position" required>
          </div>
          <div class="form-group">
            <label>Department</label>
            <select name="department" class="form-control" required>
              <option value="Microbiology">Microbiology</option>
              <option value="ANATOMY & PHYSIOLOGY">ANATOMY & PHYSIOLOGY</option>
              <option value="BIOCHEMISTRY">BIOCHEMISTRY</option>
              <option value="PATHOLOGY">PATHOLOGY</option>
              <option value="Administration">Administration,Library,Laboratory</option>
            </select>
          </div>
          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_faculty" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Faculty Table -->
<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold" style="color:#004953;">Faculty Management
        <button type="button" class="btn" style="background-color:#004953; color:white;" data-toggle="modal" data-target="#addFaculty">Add Faculty</button>
      </h6>
    </div>
    <div class="card-body">

      <!-- Filter by Department -->
      <form method="GET" action="">
        <select name="filter_department" onchange="this.form.submit()" class="form-control mb-3">
          <option value="">All Departments</option>
          <option value="Microbiology">Microbiology</option>
          <option value=" ANATOMY & PHYSIOLOGY"> ANATOMY & PHYSIOLOGY</option>
          <option value="BIOCHEMISTRY">BIOCHEMISTRY</option>
          <option value="PATHOLOGY">PATHOLOGY</option>
          <option value="Administration">Administration, Library, Laboratory</option>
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

      // Fetch Faculty Records
      $query = "SELECT * FROM faculty";
      if (isset($_GET['filter_department']) && $_GET['filter_department'] != '') {
          $selected_department = $_GET['filter_department'];
          $query .= " WHERE department='$selected_department'";
      }
      $query_run = mysqli_query($connection, $query);
      ?>

      <!-- Faculty Table -->
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Position</th>
              <th>Department</th>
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
              <td><?php echo $row['name']; ?></td>
              <td><?php echo $row['position']; ?></td>
              <td><?php echo $row['department']; ?></td>
              <td><img src="uploads/<?php echo $row['image']; ?>" width="100" height="100" alt="image"></td>
              <td>
                <form action="edit_faculty.php" method="post">
                  <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                </form>
              </td>
              <td>
                <form action="faculty_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_faculty" class="btn btn-danger">DELETE</button>
                </form>
              </td>
              <td><?php echo $row['created_at']; ?></td>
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
