


<?php 
include('includes/header.php'); 
 include('includes/navbar.php'); 
 
 if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);


if ($result->num_rows ==1) {
    header("Location: admin/login.php");
    exit();
}}?>



        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                 
                    <div><h2 style="color:#004953"  >Welcome to the College Admin Panel
        
       </h2></div>
                    
                  
                    <!-- Topbar Search -->
                 

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                      

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                               
                                <a class="dropdown-item" href="login.php" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <div class="row text-center">
        <!-- Students Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-primary">Manage About us</h5>
                    <p class="card-text">Add, view, edit, or delete student information.</p>
                    <a href="aboutus.php" class="btn btn-primary">Go to about us</a>
                </div>
            </div>
        </div>

        <!-- Faculty Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-success">Manage Faculty</h5>
                    <p class="card-text">View and update faculty details and positions.</p>
                    <a href="faculty.php" class="btn btn-success">Go to Faculty</a>
                </div>
            </div>
        </div>

        <!-- Fees Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-danger">Manage Fee Structure</h5>
                    <p class="card-text">View, edit, and manage the fee structure.</p>
                    <a href="fee.php" class="btn btn-danger">Go to Fees</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row text-center">
        <!-- Courses Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-info">Manage PTA</h5>
                    <p class="card-text">Add, update, or remove courses offered.</p>
                    <a href="pta.php" class="btn btn-info">Go to PTA</a>
                </div>
            </div>
        </div>

        <!-- Events Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-warning">Manage Gallery</h5>
                    <p class="card-text">Plan and schedule college events and activities.</p>
                    <a href="image.php" class="btn btn-warning">Go to Gallery</a>
                </div>
            </div>
        </div>

        <!-- Reports Section -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Manage Principal</h5>
                    <p class="card-text">   View, edit, and manage the principal details</p>
                    <a href="principle_page.php" class="btn btn-secondary">Go to Principal</a>
                </div>
            </div>
        </div>
    </div>
</div>
                <!-- End of Topbar -->

               

                    <!-- Content Row -->


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

    </div>
    <!-- End of Page Wrapper -->

    
<?php 
include('includes/scripts.php');
include('includes/footer.php');

?>
   

   