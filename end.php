<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Inquiry - Al-Ameen College</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #004953;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            color: #004953;
            font-weight: bold;
        }
        input, select, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background-color: #004953;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }
        button:hover {
            background-color: #006f74;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inquiry Form</h1>
        <form action="submit.php" method="post" onsubmit="return validateForm()">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>

            <label for="program">Select Program</label>
            <select id="program" name="program" required>
                <option value="">-- Select Program --</option>
                <option value="aided">Aided Program</option>
                <option value="self-financing">Self-Financing Program</option>
            </select>

            <label for="message">Your Inquiry</label>
            <textarea id="message" name="message" rows="5" placeholder="Write your inquiry here..." required></textarea>

            <button type="submit">Submit Inquiry</button>
        </form>
    </div>
    <script>
        function validateForm() {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();

            // Ensure the first letter of the name is capitalized
            if (name[0] !== name[0].toUpperCase()) {
                alert('Please capitalize the first letter of your full name.');
                return false;
            }

            // Validate phone number length and digits
            const phoneRegex = /^\d{10}$/;
            if (!phoneRegex.test(phone)) {
                alert('Please enter a valid 10-digit phone number.');
                return false;
            }

            return true;
        }
    </script>
</body>
<?php include('includes/footer.php'); ?>
</html>
