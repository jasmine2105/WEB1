<?php
$errors = [];
if (isset($_GET['errors'])) {
    $errors = explode(",", $_GET['errors']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Form Validation Lab</title>
    
</head>
<body>
    <h2>User Registration Form</h2>

    <?php if (!empty($errors)): ?>
    <div style="color: red;">
        <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form action="input-process.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br><br>

        <label>First Name:</label><br>
        <input type="text" name="firstname"><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="lastname"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password"><br><br>

        <label>Verify Password:</label><br>
        <input type="password" name="passwordVerify"><br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>



