<?php
// Database config
$host = "localhost";
$dbname = "u685038689_porfolio";
$username = "u685038689_hassanyaseen";
$password = "2650351923HHs?";

// Email to send messages to
$toEmail = "m.hassan265035@gmail.com";  // <-- Change to your email if needed

// Get form inputs
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

// Basic validation
if (empty($name) || empty($email) || empty($message)) {
    die("Please fill out all fields.");
}

// Store in database
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)");
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message
    ]);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Send email
$subject = "New Portfolio Message from $name";
$headers = "From: $email\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";

$emailBody = "Name: $name\nEmail: $email\n\nMessage:\n$message";

if (mail($toEmail, $subject, $emailBody, $headers)) {
    echo "<script>
        alert('Message sent successfully!');
        window.location.href = 'index.html#contact';
    </script>";
} else {
    echo "<script>
        alert('Message stored, but failed to send email.');
        window.location.href = 'index.html#contact';
    </script>";
}
?>
