<?php
$submitted = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$name = trim($_POST["name"] ?? "");
	$age = trim($_POST["age"] ?? "");
	$gender = $_POST["gender"] ?? "";
	$phone = trim($_POST["phone"] ?? "");
	$email = trim($_POST["email"] ?? "");
	$department = $_POST["department"] ?? "";
	$doctor = $_POST["doctor"] ?? "";
	$date = $_POST["date"] ?? "";
	$time = $_POST["time"] ?? "";
	$message = trim($_POST["message"] ?? "");

	if ($name == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
		|| !preg_match("/^[0-9]{10}$/", $phone)
		|| !filter_var($age, FILTER_VALIDATE_INT, [
			"options" => ["min_range" => 1, "max_range" => 120]
		])
		|| !in_array($gender, ["Male", "Female", "Other"])
		|| !in_array($department, ["Cardiology", "Neurology", "Orthopedics", "Dermatology", "General Medicine"])
		|| !in_array($doctor, ["Dr. Arun", "Dr. Priya", "Dr. Rahul", "Dr. Meera"])
		|| !preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)
		|| $date < date("Y-m-d")
		|| !in_array($time, ["09:00", "10:00", "11:00", "12:00", "14:00", "15:00", "16:00"])) {
		$error = "Please enter valid appointment details.";
	} else {
		$submitted = true;
	}
}

function safe($value) {
	return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Hospital Appointment</title>
	<link rel="stylesheet" href="style.css">
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="container">
	<h1>City Care Hospital</h1>
	<p class="subtitle">Online Appointment Registration</p>

	<?php if ($error != ""): ?>
		<p class="error"><?php echo safe($error); ?></p>
	<?php endif; ?>

	<?php if ($submitted): ?>

		<div class="success">
			<h2>Appointment Registered Successfully!</h2>
			<p>Thank you for choosing City Care Hospital.</p>

			<div class="details">
				<p><b>Patient Name:</b> <?php echo safe($name); ?></p>
				<p><b>Age:</b> <?php echo safe($age); ?></p>
				<p><b>Gender:</b> <?php echo safe($gender); ?></p>
				<p><b>Phone:</b> <?php echo safe($phone); ?></p>
				<p><b>Email:</b> <?php echo safe($email); ?></p>
				<p><b>Department:</b> <?php echo safe($department); ?></p>
				<p><b>Doctor:</b> <?php echo safe($doctor); ?></p>
				<p><b>Appointment Date:</b> <?php echo safe($date); ?></p>
				<p><b>Appointment Time:</b> <?php echo safe($time); ?></p>
				<p><b>Message:</b> <?php echo safe($message ?: "None"); ?></p>
			</div>

			<button onclick="window.print()">Print Appointment</button>
			<a href="index.php" class="back">Book Another Appointment</a>
		</div>

	<?php else: ?>

	<form method="POST" id="appointmentForm">

		<label>Patient Name</label>
		<input type="text" name="name" placeholder="Enter your full name" required>

		<label>Age</label>
		<input type="number" name="age" min="1" max="120" placeholder="Enter your age" required>

		<label>Gender</label>
		<select name="gender" required>
			<option value="">Select Gender</option>
			<option>Male</option>
			<option>Female</option>
			<option>Other</option>
		</select>

		<label>Phone Number</label>
		<input type="tel" name="phone" maxlength="10"
			   pattern="[0-9]{10}" placeholder="10 digit phone number" required>

		<label>Email Address</label>
		<input type="email" name="email" placeholder="Enter your email" required>

		<label>Hospital Department</label>
		<select name="department" required>
			<option value="">Select Department</option>
			<option>Cardiology</option>
			<option>Neurology</option>
			<option>Orthopedics</option>
			<option>Dermatology</option>
			<option>General Medicine</option>
		</select>

		<label>Select Doctor</label>
		<select name="doctor" required>
			<option value="">Select Doctor</option>
			<option>Dr. Arun</option>
			<option>Dr. Priya</option>
			<option>Dr. Rahul</option>
			<option>Dr. Meera</option>
		</select>

		<label>Appointment Date</label>
		<input type="date" name="date" id="date" required>

		<label>Appointment Time</label>
		<select name="time" required>
			<option value="">Select Time</option>
			<option value="09:00">09:00 AM</option>
			<option value="10:00">10:00 AM</option>
			<option value="11:00">11:00 AM</option>
			<option value="12:00">12:00 PM</option>
			<option value="14:00">02:00 PM</option>
			<option value="15:00">03:00 PM</option>
			<option value="16:00">04:00 PM</option>
		</select>

		<label>Additional Message</label>
		<textarea name="message" placeholder="Enter your message"></textarea>

		<button type="submit">Book Appointment</button>
	</form>

	<?php endif; ?>
</div>

<script src="scripy.js"></script>
</body>
</html>
