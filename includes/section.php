<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Example</title>
  <!-- Bootstrap CSS -->
   
  

  <?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Fetch Scope and Courses data
$scope_query = "SELECT * FROM scope_paramedical WHERE type='Scope' ORDER BY created_at DESC LIMIT 1";
$scope_result = mysqli_query($connection, $scope_query);
$scope_row = mysqli_fetch_assoc($scope_result);

$courses_query = "SELECT * FROM scope_paramedical WHERE type='Courses' ORDER BY created_at DESC LIMIT 1";
$courses_result = mysqli_query($connection, $courses_query);
$courses_row = mysqli_fetch_assoc($courses_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scope of Paramedical Sciences</title>
    <style>
      body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.ru {
    background-image: url('assets/img/ba.jpg');
    height: 500px;
    background-size: cover;
    background-position: center;
}

.content-container {
    max-width: 450px;
    margin: 70px ;
    padding: 50px 00px 0px 0px; /* Added top padding of 40px */
   

    text-align: left; /* Align content to the left */
}

h2 {
    font-size: 32px; /* Larger size for headings */
    color: #2c3e50;
    font-weight: bold;
    font-family: 'Georgia', serif; /* Changed to a more attractive font */
    margin-bottom: 2000px; /* Added space below heading */
}

p {
    font-size: 16px;
    color: #555555;
    line-height: 1.6;
    margin-bottom: 200px; /* Added bottom margin for paragraphs */
}

    </style>
</head>
<body>
    <div class="ru">
        <div class="content-container">
            <h2>Scope of Paramedical Sciences</h2>
            <p><?php echo $scope_row ? $scope_row['description'] : "No scope information available."; ?></p>

            <h2>Courses Offered</h2>
            <p><?php echo $courses_row ? $courses_row['description'] : "No courses information available."; ?></p>
        </div>
    </div>
</body>
</html>