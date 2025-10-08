
<?php
// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Fetch images
$query = "SELECT * FROM gallery";
$query_run = mysqli_query($connection, $query);

$images = [];
if (mysqli_num_rows($query_run) > 0) {
    while ($row = mysqli_fetch_assoc($query_run)) {
        $images[] = $row['image'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container-fluid {
            margin-top: 30px;
        }

        .text-info {
            color: #004953 !important;
            font-weight: bold;
            font-size: 30px;
        }

        .carousel-item {
            padding: 20px;
        }

        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .card img {
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            color: #004953;
            margin: 10px 0;
        }

        footer {
            background-color: #004953;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
        }

        footer p {
            margin: 0;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #004953;
        }
    </style>
</head>
<body>
    <div class="container-fluid text-center">
        <p class="display-4 text-info">COLLEGE GALLERY</p>
    </div>

    <div class="container-fluid my-4">
        <div id="imageCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <?php
                $groupSize = 4; // Number of images per row
                $chunks = array_chunk($images, $groupSize);

                foreach ($chunks as $index => $group) {
                    $activeClass = $index === 0 ? 'active' : '';
                ?>
                    <div class="carousel-item <?php echo $activeClass; ?>">
                        <div class="row justify-content-center">
                            <?php foreach ($group as $image) { ?>
                                <div class="col-md-3">
                                    <div class="">
                                        <img src="admin/uploads/<?php echo $image; ?>" alt="Image" class="card-img-top">
                                       
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <a class="carousel-control-prev" href="#imageCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#imageCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>


  
</body>
</html>
