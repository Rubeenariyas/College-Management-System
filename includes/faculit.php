<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Departments</title>

    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
            color: #004953;
            margin: 20px 0;
        }

        /* Card Container */
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 20px;
            gap: 20px;
        }

        /* Individual Card */
        .card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: left;
            width: 30%;
            margin-bottom: 20px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        /* Card Image */
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* Card Content */
        .card-content {
            padding: 10px 15px;
        }

        /* Card Header */
        .card-header {
            color: #004953;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Button Styles */
        .card button {
            background-color: #004953;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            text-align: left;
        }

        .card button:hover {
            background-color: #003d42;
        }

        /* Media Query for responsiveness */
        @media screen and (max-width: 600px) {
            .card {
                width: 30%;
            }
        }

        @media screen and (max-width: 480px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <h1>Our Departments</h1>

    <div class="card-container">
        <?php
        // Array of departments (replace with dynamic data as needed)
        $departments = [
            [
                'title' => 'Department of Microbiology',
                'image' => 'assets/img/micro.jpg',
                  
                      'link' => 'faculty_viewer.php'
             
            ],
            [
                'title' => 'Department of Basic Science',
                'image' => 'assets/img/sc.jpg',
                  'link' => 'basic_sce.php'

                
            ],
            [
                'title' => 'Department of Biochemistry',
                'image' => 'assets/img/bio.jpg',
                'link' => 'bioo.php',

               
            ],
            [
                'title' => 'Department of Pathology',
                'image' => 'assets/img/path.jpg',
                'link' => 'path.php',

               
              
            ],
            [
                'title' => '
              Administration, Library, Laboratory',
                'image' => 'assets/img/ad.jpg',
               
          
               'link' => 'adm.php',
            
            ]
        ];

        // Loop through departments array and create card for each
        foreach ($departments as $department) {
            echo '<div class="card">';
            echo '  <img src="' . $department['image'] . '" alt="' . $department['title'] . '">';
            echo '  <div class="card-content">';
            echo '    <div class="card-header">' . $department['title'] . '</div>';
            echo '    <button><a href="' . $department['link'] . '" style="color: white; text-decoration: none;">Faculties</a></button>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>

</body>
</html>
