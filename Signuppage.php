<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "eventmangement";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert into database on form submit
$generalMessage = "";
$emailError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $lastname  = $conn->real_escape_string($_POST['lastname']);
    $email     = $conn->real_escape_string($_POST['email']);
    $number    = $conn->real_escape_string($_POST['number']);
    $password  = $conn->real_escape_string($_POST['password']);

    // Check if email already exists
    $checkEmail = "SELECT * FROM loginsignup WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result && $result->num_rows > 0) {
        // Show error under email field
        $emailError = "❌ The account already exists!";
    } else {
        if (!empty($firstname) && !empty($lastname) && !empty($email) && !empty($number) && !empty($password)) {
            $sql = "INSERT INTO loginsignup (Firstname, Lastname, email, number, Userpass) 
                    VALUES ('$firstname', '$lastname', '$email', '$number', '$password')";
            if ($conn->query($sql) === TRUE) {
                $generalMessage = "✅ Signup Successful! You can now login.";
            } else {
                $generalMessage = "❌ Error: " . $conn->error;
            }
        } else {
            $generalMessage = "⚠️ Please fill all fields!";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup Page</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #eaf2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .signup-container {
            width: 400px;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
            border-top: 6px solid #0056b3;
        }
        .signup-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0056b3;
        }
        .signup-container form {
            display: flex;
            flex-direction: column;
        }
        .signup-container input {
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }
        .signup-container input:focus {
            border-color: #0056b3;
            outline: none;
        }
        .signup-container button {
            padding: 12px;
            background: #0056b3;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        .signup-container button:hover {
            background: #003d80;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #333;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-top: -5px;
            margin-bottom: 10px;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #0056b3;
            text-decoration: none;
            font-weight: bold;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Create Account</h2>
        <form action="" method="POST">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <?php if (!empty($emailError)) { echo "<div class='error'>$emailError</div>"; } ?>
            <input type="text" name="number" placeholder="Phone Number" maxlength="10" required>
            <input type="password" name="password" placeholder="Password (min 6 chars)" minlength="6" required>
            <button type="submit">Sign Up</button>
        </form>

        <div class="message"><?php echo $generalMessage; ?></div>
        <div class="login-link">
        <p align="center">Return  <strong><a href="MAIN PAGE.html">HOME</a></strong></p>
        </div>
        <div class="login-link">
            Already have an account? <a href="Accountpage.php">Login</a>
        </div>
    </div>
</body>
</html>
