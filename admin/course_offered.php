<?php
session_start();
include('includes/header.php');
include('includes/navbar.php');
?>

<!-- Modal to Add Course -->
<div class="modal fade" id="addCourse" tabindex="-1" role="dialog" aria-labelledby="addCourseLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addCourseLabel">Add Course</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="course_code.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control" placeholder="Enter Course Name" required>
          </div>
          <div class="form-group">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" placeholder="Enter Duration" required>
          </div>
          <div class="form-group">
            <label>Eligibility</label>
            <input type="text" name="eligibility" class="form-control" placeholder="Enter Eligibility" required>
          </div>
          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="save_course" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold " style="color:#004953;">Courses Offered
        <button type="button" class="btn btn-primary" style="background-color:#004953; color:white;" data-toggle="modal" data-target="#addCourse">
          Add Course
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
      $query = "SELECT * FROM courses_offered";
      $query_run = mysqli_query($connection, $query);
      ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Course Name</th>
              <th>Duration</th>
              <th>Eligibility</th>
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
              <td><?php echo $row['course_name']; ?></td>
              <td><?php echo $row['duration']; ?></td>
              <td><?php echo $row['eligibility']; ?></td>
              <td><?php echo '<img src="uploads/'.$row['image'].'" width="100px" height="100px" alt="Course Image">'; ?></td>
              <td>
                <form action="edit_course.php" method="post">
                  <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="edit_btn" class="btn btn-success">EDIT</button>
                </form>
              </td>
              <td>
                <form action="course_code.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_course" class="btn btn-danger">DELETE</button>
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
