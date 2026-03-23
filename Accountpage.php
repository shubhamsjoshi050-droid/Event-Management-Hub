<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "eventmangement");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";
$success = "";

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: Accountpage.php");
    exit();
}

// Handle login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "⚠️ Please enter both email and password!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ Please enter a valid email address!";
    } else {
        $sql = "SELECT * FROM loginsignup WHERE email='$email' AND Userpass='$password' LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user'] = $user; // store in session
        } else {
            $error = "❌ Invalid email or password!";
        }
    }
}

// Handle edits and fetch events
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $userEmail = $user['Email']; // email of logged-in user

    // Fetch events if requested
    if (isset($_POST['show_events'])) {
        $stmt = $conn->prepare("SELECT EventName FROM events WHERE Email=?");
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        $events = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

// Handle edits (name/phone/password)
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
    $userEmail = $user['Email']; // email of logged-in user

    // Edit Name
    if (isset($_POST['edit_name'])) {
        $newFirstname = trim($_POST['firstname']);
        $newLastname = trim($_POST['lastname']);
        if (!empty($newFirstname) && !empty($newLastname)) {
            $stmt = $conn->prepare("UPDATE loginsignup SET Firstname=?, Lastname=? WHERE Email=?");
            $stmt->bind_param("sss", $newFirstname, $newLastname, $userEmail);
            if ($stmt->execute()) {
                $_SESSION['user']['Firstname'] = $newFirstname;
                $_SESSION['user']['Lastname'] = $newLastname;
                $success = "✅ Name updated successfully!";
            } else {
                $error = "❌ Failed to update name!";
            }
            $stmt->close();
        } else {
            $error = "⚠️ Both fields are required!";
        }
    }

    // Edit Phone
    if (isset($_POST['edit_phone'])) {
        $newNumber = trim($_POST['number']);
        if (!empty($newNumber)) {
            $stmt = $conn->prepare("UPDATE loginsignup SET number=? WHERE Email=?");
            $stmt->bind_param("ss", $newNumber, $userEmail);
            if ($stmt->execute()) {
                $_SESSION['user']['number'] = $newNumber;
                $success = "✅ Phone number updated successfully!";
            } else {
                $error = "❌ Failed to update phone number!";
            }
            $stmt->close();
        } else {
            $error = "⚠️ Phone number cannot be empty!";
        }
    }

    // Edit Password
    if (isset($_POST['edit_password'])) {
        $newPass = trim($_POST['new_password']);
        $confirmPass = trim($_POST['confirm_password']);
        if (empty($newPass) || empty($confirmPass)) {
            $error = "⚠️ Both password fields are required!";
        } elseif ($newPass !== $confirmPass) {
            $error = "❌ Passwords do not match!";
        } else {
            $stmt = $conn->prepare("UPDATE loginsignup SET Userpass=? WHERE Email=?");
            $stmt->bind_param("ss", $newPass, $userEmail);
            if ($stmt->execute()) {
                $_SESSION['user']['Userpass'] = $newPass;
                $success = "✅ Password updated successfully!";
            } else {
                $error = "❌ Failed to update password!";
            }
            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Account Page</title>
<style>
/* Page layout */
* { box-sizing: border-box; }
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}
body {
    font-family:'Segoe UI', Arial, sans-serif;
    background:#eaf2ff;
    display: flex;
    flex-direction: column; /* stack main + footer */
    min-height: 100vh;
}

/* main area that will center the card */
main.page-wrap {
    flex: 1;                  /* takes remaining space pushing footer down */
    display: flex;
    align-items: center;      /* vertical center when space available */
    justify-content: center;  /* horizontal center */
    padding: 20px;
}

/* card */
.container {
    width: 450px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-top: 6px solid #0056b3;
}

/* headings & forms */
h2 {
    text-align:center;
    margin-bottom:20px;
    color:#0056b3;
}
form {
    display:flex;
    flex-direction:column;
}
input {
    padding:10px;
    margin:5px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}
input:focus {
    border-color:#0056b3;
    outline:none;
}
button {
    padding:10px;
    background:#0056b3;
    color:white;
    font-size:16px;
    font-weight:bold;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin-top:10px;
    transition: background 0.2s, transform 0.08s;
}
button:hover { background:#004a99; transform: translateY(-1px); }
button:active { transform: translateY(0); }

/* edit link */
a.edit-link {
    color: #0056b3;
    text-decoration: none;
    float: right;
    font-size: 14px;
    font-weight: bold;
}
a.edit-link:hover { text-decoration: underline; }

/* messages */
.error { color:red; font-size:14px; margin:10px 0; text-align:center; }
.success { color:green; font-size:14px; margin:10px 0; text-align:center; }

/* details */
.details { font-size:16px; color:#333; margin-bottom:10px; }
.details strong { color:#0056b3; display:inline-block; width:120px; }

/* edit form */
.edit-form { margin:10px 0; display:none; }

/* events list */
.login-link { text-align: center; margin-top: 12px; }
.login-link a { color: #0056b3; text-decoration: none; font-weight: bold; }
.events-list { margin-top:15px; }
.events-list ul { list-style:none; padding-left:0; margin:0; }
.events-list li { padding:8px 10px; background:#e0f0ff; margin-bottom:5px; border-radius:6px; text-align:center; font-weight:bold; color:#0056b3; }

/* footer stays at bottom */
footer.site-footer {
    background: #333;
    color: white;
    text-align: center;
    padding: 15px;
    margin-top: 0;
}
footer.site-footer a { color: aqua; text-decoration: none; }
footer.site-footer a:hover { text-decoration: underline; }

/* responsive */
@media (max-width: 520px) {
    .container { width: 92%; padding: 18px; }
}
</style>
</head>
<body>

<main class="page-wrap">
  <div class="container">
    <?php if (!isset($_SESSION['user'])) { ?>
        <h2>Login</h2>
        <form method="POST" novalidate>
            <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($email)?htmlspecialchars($email):''; ?>" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="login-link">
                <p>Return <strong><a href="MAIN PAGE.html">HOME</a></strong></p>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <?php } else {
        $user = $_SESSION['user']; ?>
        <h2>Welcome <?php echo htmlspecialchars($user['Firstname']); ?>!</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

        <div class="details">
            <p>
                <strong>Name:</strong> <?php echo htmlspecialchars($user['Firstname'] . " " . $user['Lastname']); ?>
                <a href="#" class="edit-link" onclick="showForm('editNameForm'); return false;">Edit</a>
            </p>

            <p>
                <strong>Phone:</strong> <?php echo htmlspecialchars($user['number']); ?>
                <a href="#" class="edit-link" onclick="showForm('editPhoneForm'); return false;">Edit</a>
            </p>

            <p>
                <strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?>
            </p>

            <p>
                <strong>Password:</strong> ********
                <a href="#" class="edit-link" onclick="showForm('editPasswordForm'); return false;">Edit</a>
            </p>
        </div>

        <!-- Edit Forms -->
        <form method="POST" id="editNameForm" class="edit-form">
            <input type="text" name="firstname" placeholder="New First Name" required>
            <input type="text" name="lastname" placeholder="New Last Name" required>
            <button type="submit" name="edit_name">Update Name</button>
        </form>

        <form method="POST" id="editPhoneForm" class="edit-form">
            <input type="text" name="number" placeholder="New Phone Number" required>
            <button type="submit" name="edit_phone">Update Phone</button>
        </form>

        <form method="POST" id="editPasswordForm" class="edit-form">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="edit_password">Update Password</button>
        </form>

        <!-- My Events Button -->
        <form method="POST" style="margin-top:8px;">
            <button type="submit" name="show_events" style="background:#0073e6;">My Registered Events</button>
        </form>

        <!-- Events Names Only -->
        <?php if (!empty($events)) { ?>
            <div class="events-list" aria-live="polite">
                <ul>
                    <?php foreach($events as $event) { ?>
                        <li><?php echo htmlspecialchars($event['EventName']); ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } elseif(isset($_POST['show_events'])) { ?>
            <p style="text-align:center; margin-top:10px;">No events registered yet.</p>
        <?php } ?>

        <hr style="margin:18px 0;">
        <div class="login-link">
            <p>View Your <strong><a href="Bill.php" target="_blank">Event Bill</a></strong></p>
        </div>
        <hr style="margin:18px 0;">
        <div class="login-link">
            <p>Return <strong><a href="MAIN PAGE.html">HOME</a></strong></p>
        </div>

        <form method="POST" style="margin-top:12px;">
            <button type="submit" name="logout" style="background:#e03b3b;">Logout</button>
        </form>

        <script>
        function showForm(formId){
            // Hide all edit forms
            var forms = document.getElementsByClassName('edit-form');
            for(var i=0;i<forms.length;i++){
                forms[i].style.display = 'none';
            }
            // Show selected form
            var f = document.getElementById(formId);
            if (f) f.style.display = 'block';
            // scroll into view so user sees it
            if (f) f.scrollIntoView({behavior:'smooth', block:'center'});
        }
        </script>
    <?php } ?>
  </div>
</main>

<footer class="site-footer">
    <p>Official Social-Media Page: <a href="https://www.instagram.com/vidyut_event_management?igsh=MW1ramF5ZmFxbXVmcw==" target="_blank" rel="noopener noreferrer">www.instagrameventmanagement.com</a></p>
    <p>&copy; 2025 Event Hub. All rights reserved.</p>
</footer>

</body>
</html>
