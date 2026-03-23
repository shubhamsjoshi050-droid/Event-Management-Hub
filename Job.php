<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eventmangement");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);}
$error = "";
$success = "";
$showSummary = false;
if (isset($_POST['submit'])) {
    $jobUsername = trim($_POST['jobUsername']);
    $password = trim($_POST['password']);
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $dob = $_POST['dob'];
    $JobType = $_POST['JobType'];
    $designation = isset($_POST['designation']) ? implode(", ", $_POST['designation']) : "";
    $locations = isset($_POST['location']) ? $_POST['location'] : [];
    $experience = $_POST['experience'];
    $salary = $_POST['salary'];
    $department = $_POST['department'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $fileName = $_FILES['photo']['name'];
        $fileTmp = $_FILES['photo']['tmp_name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        if (in_array($fileExt, $allowed)) {
            $newFileName = uniqid('photo_', true) . "." . $fileExt;
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            move_uploaded_file($fileTmp, $uploadDir . $newFileName);
            $photoPath = $uploadDir . $newFileName;} else {
            $error = "❌ Only JPG, JPEG, PNG files are allowed!";}} else {
        $error = "❌ Please upload a photo!";}
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
    if ($age < 18) $error = "❌ You must be at least 18 years old!";
    if (!str_starts_with($jobUsername, "job.")) $error = "❌ Username must start with 'job.'";
    if (empty($error)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $locationsStr = implode(", ", $locations);
        $stmt = $conn->prepare("INSERT INTO job (jobUsername, password, name, contact, dob, JobType, designation, location, experience, salary, department, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss",$jobUsername, $hashedPassword, $name, $contact, $dob, $JobType, $designation, $locationsStr, $experience, $salary, $department, $photoPath);
        if ($stmt->execute()) {
            $success = "✅ Job application submitted successfully!";
            $showSummary = true;} else {
            $error = "❌ Failed to submit application!";}$stmt->close();}}
$conn->close();
$interviewers = ["Tech Conference" => "Manish R. Solanki",
    "Marriage Ceremony" => "Abhilasha V. Maurya",
    "Music Concert" => "Pankaj D. Rathod",
    "Festival Celebration" => "Krishna V. Bhatt",
    "Sports Event" => "Pankaj D. Rathod",
    "Corporate Meetup" => "Manish R. Solanki" ];
$eventPrefix = [ "Tech Conference" => "TECHF",
    "Marriage Ceremony" => "MARGC",
    "Music Concert" => "MUSCC",
    "Festival Celebration" => "FESTC",
    "Sports Event" => "SPRTE",
    "Corporate Meetup" => "COOPM" ];
$cityDetails = [ "Mumbai" => ["Maharashtra","400001","Andheri"],
    "Delhi" => ["Delhi","110001","Connaught Place"],
    "Bangalore" => ["Karnataka","560001","MG Road"],
    "Pune" => ["Maharashtra","411001","Koregaon Park"],
    "Hyderabad" => ["Telangana","500001","Banjara Hills"] ];
function generateID($department,$prefixes){
    $num = rand(100000,999999);
    return $prefixes[$department] . "#" . $num; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Job Application Form</title>
<style>
body { font-family:'Poppins',sans-serif; background: linear-gradient(135deg,#e3f2ff,#cfdfff); margin:0; padding:0; }
.container { max-width:650px; margin:50px auto; background:#fff; padding:40px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1); border-top:6px solid #0073e6; }
h2 { text-align:center; color:#003d80; margin-bottom:25px; }
label { display:block; margin-top:12px; font-weight:600; color:#002a5e; }
label span { color:red; }
input, select, .multi-select { width:100%; padding:10px; margin-top:6px; border:1px solid #ccc; border-radius:8px; font-size:14px; transition:all 0.3s; }
input:focus, select:focus { border-color:#0073e6; box-shadow:0 0 6px rgba(0,115,230,0.3); outline:none; }
.multi-select { height:100px; }
button { width:100%; margin-top:25px; padding:12px; background:#0073e6; color:white; border:none; border-radius:10px; font-size:16px; cursor:pointer; transition:background 0.3s; }
button:hover { background:#005bb5; }
.error { color:red; text-align:center; margin-top:10px; }
.success { color:green; text-align:center; margin-top:10px; }
.note { font-size:13px; color:#555; }
footer { text-align:center; margin-top:40px; padding:15px; background:#222; color:white; }
.summary, .idcard { max-width:400px; margin:30px auto; background:#f0f8ff; padding:20px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
.summary h3 { text-align:center; color:#003366; }
.idcard { background:white; border:2px solid #0073e6; padding:25px; position:relative; }
.idcard h2 { text-align:center; color:#0073e6; margin-bottom:15px; font-weight:500; }
.idcard .photo { width:120px; height:120px; border-radius:50%; border:3px solid #0073e6; overflow:hidden; margin:0 auto 15px auto; }
.idcard .photo img { width:100%; height:100%; object-fit:cover; }
.idcard p { font-size:14px; margin:4px 0; color:#003366; }
.idcard .uniqueID { margin-top:5px; font-weight:bold; color:#ff6600; }
@media (max-width:600px) { .container { width:90%; padding:25px; } .idcard, .summary { width:90%; } }
.download-btn {
    align-content: center;
    align-items: center;
    text-align: center;
    margin: 20px 0;
    text-decoration: none;
    color: #fff;
    background: #0073e6;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
.download-btn:hover {
    background: #005bb5;
}
.download-btn-container {
    display: inline-block;
    justify-content: center; /* centers horizontally */
    margin: 20px 0;

}

#downloadBtn {
    background: #0073e6;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    align-content: center;
    align-items: center;
    text-align: center;
}

#downloadBtn:hover {
    background: #005bb5;
    transform: scale(1.05); /* subtle pop effect */
}
</style>
</head>
<body>

<?php if(!$showSummary): ?>
<div class="container">
<h2>Job Application Form</h2>
<?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
<?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

<form name="jobForm" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();"> 
    <label>Username <span>*</span></label> 
    <input type="text" name="jobUsername" required placeholder="e.g. job.yourname">
    <p class="note">Username must start with 'job.'</p> 
    <label>Password <span>*</span></label> 
    <input type="password" name="password" required> 
    <label>Full Name <span>*</span></label> 
    <input type="text" name="name" required> 
    <label>Contact Number <span>*</span></label> 
    <input type="text" name="contact" required> 
    <label>Date of Birth <span>*</span></label> 
    <input type="date" name="dob" required> 
    <label>Job Type <span>*</span></label> 
    <select name="JobType" required> 
        <option value="">-- Select Job Type --</option> 
        <option value="Full-time">Full-time</option> 
        <option value="Part-time">Part-time</option>
        <option value="Internship">Internship</option> 
        <option value="Contract">Contract</option> 
    </select> 
    <label>Designation / Role <span>*</span></label> 
    <select name="designation[]" class="multi-select" multiple required> 
        <option value="Event Manager">Event Manager</option> 
        <option value="Event Coordinator">Event Coordinator</option> 
        <option value="Marketing Executive">Marketing Executive</option> 
        <option value="Social Media Manager">Social Media Manager</option> 
        <option value="Technical Support / IT">Technical Support / IT</option> 
        <option value="Content Writer">Content Writer</option> 
    </select> 
    <label>Preferred Location <span>*</span></label> 
    <select name="location[]" class="multi-select" multiple required> 
        <option value="Mumbai">Mumbai</option> 
        <option value="Delhi">Delhi</option> 
        <option value="Bangalore">Bangalore</option> 
        <option value="Pune">Pune</option> 
        <option value="Hyderabad">Hyderabad</option> 
    </select> 
    <label>Experience <span>*</span></label> 
    <select name="experience" required> 
        <option value="">-- Select Experience --</option> 
        <option value="Fresher">Fresher</option> 
        <option value="1–2 Years">1–2 Years</option> 
        <option value="3–5 Years">3–5 Years</option> 
        <option value="5+ Years">5+ Years</option> 
    </select> 
    <label>Salary Range <span>*</span></label> 
    <select name="salary" required> 
        <option value="">-- Select Salary Range --</option> 
        <option value="₹10,000–₹25,000">₹10,000–₹25,000</option> 
        <option value="₹25,001–₹50,000">₹25,001–₹50,000</option> 
        <option value="₹50,001–₹75,000">₹50,001–₹75,000</option> 
        <option value="₹75,001+">₹75,001+</option> 
    </select> 
    <label>Department / Event <span>*</span></label> 
    <select name="department" required> 
        <option value="">-- Select Event --</option> 
        <option value="Tech Conference">Tech Conference</option> 
        <option value="Marriage Ceremony">Marriage Ceremony</option> 
        <option value="Music Concert">Music Concert</option> 
        <option value="Festival Celebration">Festival Celebration</option> 
        <option value="Sports Event">Sports Event</option> 
        <option value="Corporate Meetup">Corporate Meetup</option> 
    </select> 
    <label>Upload Photo <span>*</span></label> 
    <input type="file" name="photo" accept=".jpg,.jpeg,.png" required> 
    <button type="submit" name="submit">Submit Application</button> 
</form>
</div>
<?php else: 
$interviewer = $interviewers[$department];
$city = $locations[0]; // first city selected
$state = $cityDetails[$city][0];
$pincode = $cityDetails[$city][1];
$subcity = $cityDetails[$city][2];
$fullAddress = "Room 717, Floor 7, Event Hubs, $subcity, $city, $state, $pincode, India";

$uniqueID = generateID($department,$eventPrefix);
$submissionDate = new DateTime(); // today
$interviewDate = (clone $submissionDate)->modify('+5 days');
$submissionDateStr = $submissionDate->format('d-m-Y');
$interviewDateStr = $interviewDate->format('d-m-Y');
?>

<div class="summary">
<h3>Application Submitted Successfully!</h3>
<p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
<p><strong>Contact:</strong> <?= htmlspecialchars($contact) ?></p>
<p><strong>Experience:</strong> <?= htmlspecialchars($experience) ?></p>
<p><strong>Job Type:</strong> <?= htmlspecialchars($JobType) ?></p>
<p><strong>Department:</strong> <?= htmlspecialchars($department) ?></p>
<p><strong>Interview Location:</strong> <?= $fullAddress ?></p>
<p><strong>Interviewer:</strong> <?= $interviewer ?></p>
<p><strong>Interview Date:</strong> <?= $interviewDateStr ?></p>
</div>

<div class="summary">
<div class="download-btn-container">
    <button id="downloadBtn">Download ID Card</button>
    </div>

<div class="idcard" id="idcard">
    <h2>INTERVIEW</h2>
    <div class="photo"><img src="<?= $photoPath ?>" alt="Photo"></div>
    <h2><strong style="color: black;"> <?= htmlspecialchars($name) ?></strong></h2>
    <p class="uniqueID">ID: <?= $uniqueID ?></p>
    <p><strong>Interview Date:</strong> <?= $interviewDateStr ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($contact) ?></p>
    <p><strong>Department:</strong> <?= htmlspecialchars($department) ?></p>
    <p><strong>Designation:</strong> <?= htmlspecialchars($designation) ?></p>
    <p><strong>Job Type:</strong> <?= htmlspecialchars($JobType) ?></p>
    <p><strong>Interviewer:</strong> <?= $interviewer ?></p>
    <p><strong>Address:</strong> <?= $fullAddress ?></p>
    <footer>
    &copy; 2025 Event Hub 
</footer>
</div>
</div>
<!-- Include html2canvas library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
document.getElementById("downloadBtn").addEventListener("click", function() {
    const idCard = document.getElementById("idcard");
    html2canvas(idCard).then(canvas => {
        const link = document.createElement("a");
        link.download = "ID_Card_<?= $uniqueID ?>.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
});
</script>

<?php endif; ?>

<footer>
    &copy; 2025 Event Hub Job Opportunities
</footer>
</body>
</html>
