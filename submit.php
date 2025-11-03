<?php
function clean($data) {
  return htmlspecialchars(trim($data));
}

$name = clean($_POST['fullname']);
$email = clean($_POST['email']);
$phone = clean($_POST['phone']);
$dob = clean($_POST['dob']);
$gender = clean($_POST['gender']);
$course = clean($_POST['course']);
$address = clean($_POST['address']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>Application Submitted Successfully</h1>
    <div id="print-card">
      <p><span class="field-label">Full Name:</span> <?php echo $name; ?></p>
      <p><span class="field-label">Email:</span> <?php echo $email; ?></p>
      <p><span class="field-label">Phone:</span> <?php echo $phone; ?></p>
      <p><span class="field-label">Date of Birth:</span> <?php echo $dob; ?></p>
      <p><span class="field-label">Gender:</span> <?php echo $gender; ?></p>
      <p><span class="field-label">Course:</span> <?php echo $course; ?></p>
      <p><span class="field-label">Address:</span> <?php echo nl2br($address); ?></p>
    </div>

    <button onclick="window.print()">Print</button>
    <a href="index.html"><button class="ghost" type="button">Back</button></a>
  </main>
</body>
</html>
