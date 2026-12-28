<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $phone    = htmlspecialchars(trim($_POST['phone']));
    $dob      = htmlspecialchars(trim($_POST['dob']));
    $gender   = htmlspecialchars(trim($_POST['gender']));
    $course   = htmlspecialchars(trim($_POST['course']));
    $address  = nl2br(htmlspecialchars(trim($_POST['address'])));
    $appId    = "APP-" . rand(10000, 99999);
} else {
    // Redirect back if accessed directly without submitting
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Successful</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="container">
    <div class="success-banner">
      Registration Submitted Successfully!
    </div>

    <h2>Application Summary</h2>
    <p class="subtitle">Reference ID: <strong><?php echo $appId; ?></strong></p>

    <table class="details-table">
      <tr>
        <th>Full Name</th>
        <td><?php echo $fullname; ?></td>
      </tr>
      <tr>
        <th>Email Address</th>
        <td><?php echo $email; ?></td>
      </tr>
      <tr>
        <th>Phone Number</th>
        <td><?php echo $phone; ?></td>
      </tr>
      <tr>
        <th>Date of Birth</th>
        <td><?php echo $dob; ?></td>
      </tr>
      <tr>
        <th>Gender</th>
        <td><?php echo $gender; ?></td>
      </tr>
      <tr>
        <th>Selected Course</th>
        <td><?php echo $course; ?></td>
      </tr>
      <tr>
        <th>Address</th>
        <td><?php echo $address; ?></td>
      </tr>
    </table>

    <div class="action-buttons">
      <button type="button" onclick="window.print()" class="btn-print">Print Application</button>
      <a href="index.html" class="btn-back">Register Another Candidate</a>
    </div>
  </div>

</body>
</html>
