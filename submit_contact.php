<?php
session_start();
include("conn.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        // Prepare and execute SQL statement
        $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Thank you for your message! We'll get back to you soon.";
        } else {
            $_SESSION['msg'] = "Oops! Something went wrong. Please try again later.";
        }

        $stmt->close();
    } else {
        $_SESSION['msg'] = "All fields are required.";
    }
} else {
    $_SESSION['msg'] = "Invalid request.";
}

header("Location: contact.php");
exit;
