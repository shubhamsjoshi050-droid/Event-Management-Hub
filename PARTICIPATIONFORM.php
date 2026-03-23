<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eventmangement");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);}
$success = "";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['cn']);
    $eventname = trim($_POST['event']);
    if (empty($name) || empty($email) || empty($number) || empty($eventname)) {
        $error = "⚠️ All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ Please enter a valid email address!";} else {
        $stmt = $conn->prepare("INSERT INTO events (name, number, email, eventname) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $number, $email, $eventname);
        if ($stmt->execute()) {
            $success = "🎉 Form Submitted Successfully! We will get back to you shortly!";} else {
            $error = "❌ Failed to submit form. Please try again.";}$stmt->close();}}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Participation Form</title>
<style>
/* General Styling */
body {
    background: radial-gradient(circle at top, #1e3c72, #2a5298, #000);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Poppins", sans-serif;
    color: white;
}

/* Form Container */
.form-container {
    background: linear-gradient(135deg, #667dc8, #33cebc);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    width: 350px;
    text-align: center;
    animation: fadeIn 0.5s ease-in-out;
}

h2 {
    color: #333;
    margin-bottom: 15px;
}

/* Input Fields */
.input-group {
    text-align: left;
    margin-bottom: 15px;
    padding: 12px;
    display: block;
}

label {
    font-weight: 600;
    color: black;
    display: block;
    margin-bottom: 5px;
}

/* General Styling for Select Dropdown */
select {
    width: 100%;
    padding: 12px;
    display: block;
    border: 2px solid #6e8efb;
    border-radius: 8px;
    font-size: 16px;
    background: white;
    font-family: "Poppins", sans-serif;
    color: black;
    cursor: pointer;
    transition: 0.3s;
    background-position: right 12px center;
    background-size: 16px;
}
select:hover,
select:focus {
    border-color: #5a7bef;
    box-shadow: 0 0 8px rgba(110, 142, 251, 0.5);
    outline: none;
}

/* Dropdown Options */
option {
    font-size: 16px;
    background: white;
    color: #333;
}

input {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: 0.3s;
}

input:focus {
    border-color: #6e8efb;
    outline: none;
    box-shadow: 0 0 8px rgba(110, 142, 251, 0.5);
}

/* Submit Button */
button {
    background: #6e8efb;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #5a7bef;
}

/* Floating Success/Error Message */
.success-popup, .error-popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.8);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    text-align: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
}
.success-popup { background: #d4edda; color: #155724; }
.error-popup { background: #f8d7da; color: #721c24; }

.show-popup {
    opacity: 1;
    visibility: visible;
    transform: translate(-50%, -50%) scale(1);
}

/* Close Button */
.close-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 15px;
    background: #ff4c4c;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: 0.3s;
}
.close-btn:hover { background: #d93f3f; }

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="form-container">
    <h2>&#127757; Participation in Events &#127757;</h2>

    <?php if($success) echo "<div class='success-popup show-popup'>$success<br><a href='#' class='close-btn'>Close</a></div>"; ?>
    <?php if($error) echo "<div class='error-popup show-popup'>$error<br><a href='#' class='close-btn'>Close</a></div>"; ?>

    <form method="POST" action="">
        <div class="input-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>
        </div>

        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label for="cn">Contact Number</label>
            <input type="text" id="cn" name="cn" placeholder="Enter your contact number" required>
        </div>

        <div class="input-group">
            <label for="event">Choose the Event:</label>
            <select id="event" name="event" required>
                <option>Tech Conference</option>
                <option>Marriage Ceremony</option>
                <option>Music Concert</option>
                <option>Festival Celebration</option>
                <option>Sports Event</option>
                <option>Corporate Meetup</option>
            </select>
        </div>

        <button type="submit">Submit</button>
    </form>
    
</div>
<script>
// Close popup when clicking the close button
document.querySelectorAll('.close-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault(); // prevent default link behavior
        this.parentElement.classList.remove('show-popup'); // hide popup
    });
});
</script>

</body>
</html>
