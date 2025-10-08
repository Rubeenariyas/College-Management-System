<?php
// Database connection
$host = "localhost";  // Database host
$db_name = "college_website";  // Database name
$username = "root";  // Database username
$password = "";  // Database password

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and validate inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $program = htmlspecialchars(trim($_POST['program']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($program) || empty($message)) {
        die("All fields are required.");
    }

    // Validate phone number (10 digits only)
    if (!preg_match('/^\d{10}$/', $phone)) {
        die("Invalid phone number. Please enter a 10-digit phone number.");
    }

    // Insert data into the database
    $sql = "INSERT INTO inquiries (name, email, phone, program, message) 
            VALUES (:name, :email, :phone, :program, :message)";
    $stmt = $conn->prepare($sql);

    try {
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,  // Store as plain text
            ':program' => $program,
            ':message' => $message
        ]);
        echo "<p>Inquiry submitted successfully. <a href='end.php'>Go back to the form</a>.</p>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
