
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Blogs</title>

    <!-- Bootstrap CSS -->
    

    <style>
        .blog-card {
            margin: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .blog-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .blog-title {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .blog-description {
            font-size: 1rem;
            color: #666;
            margin-bottom: 15px;
        }

        .read-more-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
        }

        .read-more-btn:hover {
            background-color: #0056b3;
            text-decoration: none;
        }

        /* Responsive card layout */
        .card-columns {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .card-columns .card {
            flex: 1 0 30%;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2>Recent Blogs</h2>

    <!-- PHP Block: Displaying Blog Cards -->
    <div class="card-columns">
        <?php
        // Example blog data (replace with dynamic data from a database or API)
        $blogs = [
            [
                'title' => 'Blog Post 1',
                'image' => 'assets\img\stud.jpg',
                'description' => 'This is a short description of Blog Post 1. It covers a wide range of topics and provides insightful information.',
                'link' => '#'
            ],
            [
                'title' => 'Blog Post 2',
                'image' => 'assets\img\stud.jpg',
                'description' => 'This is a brief overview of Blog Post 2. A deep dive into the latest trends and best practices.',
                'link' => '#'
            ],
            [
                'title' => 'Blog Post 3',
                'image' => 'assets\img\stud.jpg',
                'description' => 'Blog Post 3 explores the evolution of technology and its impact on the modern world.',
                'link' => '#'
            ]
        ];

        // Loop through the blogs array and generate a card for each
        foreach ($blogs as $blog) {
            echo '<div class="card blog-card" style="width: 18rem;">';
            echo '  <img src="' . $blog['image'] . '" class="card-img-top blog-image" alt="Blog Image">';
            echo '  <div class="card-body">';
            echo '    <h5 class="card-title blog-title">' . $blog['title'] . '</h5>';
            echo '    <p class="card-text blog-description">' . $blog['description'] . '</p>';
            echo '    <a href=" assets\img\stud.jpg" class="read-more-btn">Read More</a>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<!-- Bootstrap JS (Optional, for interactive elements) -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script> -->


</body>
</html>
