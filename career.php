<?php include('includes/header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Career Opportunities</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        header {
            background-color: white;
            color: #004953;
            padding: 40px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.5em;
        }

        .content {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
            gap: 40px;
        }

        .content .image {
            width: 300px;  /* Makes the image a square */
            height: 300px; /* Makes the image a square */
            border-radius: 8px;
            overflow: hidden;
        }

        .content .image img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures the image covers the area without distortion */
        }

        .content .description {
            max-width: 600px;
            width: 100%;
        }

        .content .description h2 {
            color: #004953;
            font-size: 1.8em;
            margin-bottom: 20px;
        }

        .content .description p {
            font-size: 1.1em;
            color: #333;
         
        }

      
    </style>
</head>
<body>
    <header>
        <h1>Career Opportunities</h1>
    </header>

    <section class="content">
        <div class="image">
            <img src="assets/img/mlt.jpg" alt="Career Opportunities Image" />
        </div>
        <div class="description">
            <h2>Medical Laboratory Technology Careers</h2>
            <p>
                Medical laboratory technology is one among the best courses with high employability nationally and abroad. Career opportunities are wide ranging and include employment in clinical laboratory service departments, teaching institutions, and research centers in public as well as private sectors. Various opportunities are open in the field of instrument, reagent, and kit manufacturing industries as well as in marketing. Graduates will be equipped to start their own entrepreneurship in the laboratory profession.
            </p>
            <p>
                The graduates will be able to assume responsible positions in the following situations:
            </p>
            <ul>
                <li>As part of the healthcare team in patient care and with basic and applied clinical research.</li>
                <li>As part of the research team in allied medical disciplines, food and pharmaceutical industries, molecular medicine, and public health.</li>
            </ul>
        </div>
    </section>

    
</body>
</html>

<?php include('includes/footer.php'); ?>
