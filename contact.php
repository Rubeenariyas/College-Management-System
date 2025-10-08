<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        /* General Styles */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    color: #333;
}

h1, h2, h3 {
    margin: 0;
    color: #004953;
}

/* Contact Container */
.contact-container {
    width: 80%;
    margin: 30px auto;
    padding: 20px;
    background-color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    text-align: center;
}

.contact-header {
    font-size: 2.5em;
    margin-bottom: 20px;
}

/* Contact Info Cards */
.contact-info {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
   
}

.contact-card {
    background-color:#00a2b2;
    color: white;
    border-radius: 8px;
    padding: 20px;
    margin: 15px;
    width: 250px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.contact-icon {
    font-size: 2em;
 
}

.contact-card h3 {
    font-size: 1.5em;

}

.contact-card p {
    font-size: 1.1em;
}

/* Contact Form Styles */


/* Responsive Styles */
@media (max-width: 768px) {
    .contact-info {
        flex-direction: column;
        align-items: center;
    }

   
}

    </style>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
 
</head>
<body>
    <div class="contact-container">
        <h1 class="contact-header">Contact Us</h1>

        <div class="contact-info">
            <!-- Phone Number Card -->
            <div class="contact-card">
                <i class="fas fa-phone-alt contact-icon"></i>
                <h3>Phone Number</h3>
                <p>0484-2836162</p>
                <p>9539285654</p>
                <p>8129558445</p>
            </div>

            <!-- Email Card -->
            <div class="contact-card">
                <i class="fas fa-envelope contact-icon"></i>
                <h3>Email</h3>
                <p>alameencms@gmail.com</p>
            </div>

            <!-- Location Card -->
            <div class="contact-card">
                <i class="fas fa-map-marker-alt contact-icon"></i>
                <h3>Location</h3>
                <p>AL AMEEN COLLEGE OF MEDICAL SCIENCE</p>
                <p>EDATHALA NORTH .P.O ALUVA 883 564</p>
            </div>
        </div>

</div>
</body>
</html>
<?php include('includes/footer.php'); ?>