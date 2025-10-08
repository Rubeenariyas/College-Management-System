 
  <?php
// Your PHP code for handling dynamic data or any logic goes here

// For example, if you want to get the current year dynamically:
$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Al- AMEEN COLLEGE OF MEDICAL SCIENCES</title>
  <!-- Bootstrap 4 CSS -->


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <style>
    /* Custom styles */
    body {
      font-family: 'Arial', sans-serif;
    }

    .navbar {
      background-color: #004953;
    }

    .navbar-brand {
      font-family: 'Courier New', Courier, monospace;
      font-size: 24px;
    }

    .navbar-nav .nav-link {
      font-family: 'Arial', sans-serif;
      font-size: 12px;
      font-weight: 700;
      color: white !important;
    }

    .navbar-nav .nav-link:hover {
      color: #005053 !important;
      background-color: #005053;
    }

    .navbar-brand img {
      height: 40px;
    }

    .dropdown-menu {
      background-color:white 
      ;
      border: none;
    }

    .dropdown-item {
      color:   !important;
    }

    .dropdown-item:hover {
      color:white !important;
      background-color:#005053;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="#">
        <img src="assets/img/rkyxiebb.png" alt="Logo" style="width:200px;height:60px;padding-left:10px;" >
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
        <li class=>
                <a class="nav-link " href="index.php"  role="button" style="font-size:bold;" >
                    Home
                </a>
                
            </li>
            <li class="nav-item dropdown">
                <a  style="font-size:bold;" class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Campus
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="principle_view.php">Our principle</a>
                    <a class="dropdown-item" href="Faculities.php">Faculties</a>
                    <a class="dropdown-item" href="aboutus.php">About College</a>
                    <a class="dropdown-item" href="vissionmiss.php">Vision&Mission</a>
                    <a class="dropdown-item" href="25.pdf">Orgonogram of the institution</a>
                    <a class="dropdown-item" href="management.php">Management</a>
                    
                    <a class="dropdown-item" href="admin/login.php">Login</a>


                </div>
            </li>
            <li class="nav-item dropdown">
                <a style="font-size:bold;"  class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Academics
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                 
                    <a class="dropdown-item" href="sylabb.pdf">Syllabus</a>
                    <a class="dropdown-item" href="course.php">Programs</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a  style="font-size:bold;" class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Admission
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="fee.php">Fee structure</a>
                    <a class="dropdown-item" href="admission.php">UG Admission</a>
                  
                    <a class="dropdown-item" href="end.php">Admission Inquiry</a>
                  
                </div>
            </li>
            <li class="nav-item dropdown">
                <a  style="font-size:bold;" class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Students
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
           
                    <a class="dropdown-item" href="career.php">Career oppurtunites</a>
           
                </div>
            </li>
            <li class="nav-item dropdown">
                <a style="font-size:bold;"  class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Gallery
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="pic.php">Image</a>
                 
                    
                </div>
            </li>
            <li class="nav-item dropdown">
                <a style="font-size:bold;" class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Activites
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="pta.php">PTA</a>
                  
                </div>
            </li>
            <li class=>
                <a class="nav-link " href="contact.php"  role="button" >
                    Contact
                </a>
                
            </li>
       
        </ul>
    </div>
</nav>


  <!-- Bootstrap JS, Popper.js, and jQuery (Correct Order) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</body>
</html>

