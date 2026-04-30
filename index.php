<?php
$name = $email = $subject = $message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $errors[] = "Name is required.";
    } else {
        $name = sanitizeInput($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $errors[] = "Only letters and spaces are allowed in the name.";
        }
    }

    if (empty($_POST["email"])) {
        $errors[] = "Email is required.";
    } else {
        $email = sanitizeInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }
    }

    if (empty($_POST["subject"])) {
        $errors[] = "Subject is required.";
    } else {
        $subject = sanitizeInput($_POST["subject"]);
    }

    if (empty($_POST["message"])) {
        $errors[] = "Message is required.";
    } else {
        $message = sanitizeInput($_POST["message"]);
    }

    if (empty($errors)) {
        echo "<p style='color: green;'>Form submitted successfully!</p>";
        $name = $email = $subject = $message = "";
    }
}

function sanitizeInput($data) {
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Form Validation</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Contact Form</h1>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="name">Name:</label><br>
        <input type="text" name="name" value="<?php echo $name; ?>"><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" value="<?php echo $email; ?>"><br>
        <label for="subject">Subject:</label><br>
        <input type="text" name="subject" value="<?php echo $subject; ?>"><br>
        <label for="message">Message:</label><br>
        <textarea name="message"><?php echo $message; ?></textarea><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if (!empty($errors)) {
        echo "<div class='error'>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    }
    ?>
</body>
</html>