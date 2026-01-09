<?php
// connect to database
include 'config.php';

// check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // get values from form
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Thank you, $name. Your message has been sent!";
    } else {
        echo "❌ Error: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Form not submitted correctly.";
}
?>
