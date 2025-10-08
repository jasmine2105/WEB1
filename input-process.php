<?php
// Collect inputs via POST
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
$lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$passwordVerify = isset($_POST['passwordVerify']) ? trim($_POST['passwordVerify']) : '';

$errors = [];

// Check for empty fields
if ($username == '') {
    $errors[] = "Username is required";
}
if ($firstname == '') {
    $errors[] = "First name is required";
}
if ($lastname == '') {
    $errors[] = "Last name is required";
}
if ($password == '') {
    $errors[] = "Password is required";
}
if ($passwordVerify == '') {
    $errors[] = "Password verification is required";
}

// Check if passwords match
if ($password != '' && $passwordVerify != '' && $password != $passwordVerify) {
    $errors[] = "Passwords do not match";
}

// Redirect back if errors exist
if (!empty($errors)) {
    $errorString = implode(",", $errors);
    header("Location: index.php?errors=" . urlencode($errorString));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Processed</title>
</head>
<body>
    <h2>Form Submitted Successfully</h2>
    <p><strong>Username:</strong> <?php echo $username; ?></p>
    <p><strong>First Name:</strong> <?php echo $firstname; ?></p>
    <p><strong>Last Name:</strong> <?php echo $lastname; ?></p>
</body>
</html>



