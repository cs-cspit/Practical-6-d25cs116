<?php
// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Store data in a text file
$file = fopen("registrations.txt", "a");  // append mode
fwrite($file, "Name: $name | Email: $email | Password: $password\n");
fclose($file);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 80px;
        }
        h2 {
            color: green;
        }
    </style>
</head>
<body>
    <h2>Registration Successful!</h2>
    <p>Thank you, <?php echo $name?>. Your details have been saved.</p>
</body>
</html>


