<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Setup recipient email (your email from the HTML)
    $to = "AbigailAgyapong62@gmail.com"; 
    $subject = "New Consultation Request: " . $_POST['service'];

    // 2. Sanitize and collect input data
    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone   = strip_tags(trim($_POST["phone"]));
    $service = strip_tags(trim($_POST["service"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // 3. Simple Validation
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please complete the form and provide a valid email address.";
        exit;
    }

    // 4. Construct the Email Content
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Service Requested: $service\n\n";
    $email_content .= "Message:\n$message\n";

    // 5. Construct Email Headers
    $headers = "From: $name <$email>";

    // 6. Send the Email
    if (mail($to, $subject, $email_content, $headers)) {
        http_response_code(200);
        echo "Thank you! Your message has been sent.";
    } else {
        http_response_code(500);
        echo "Oops! Something went wrong and we couldn't send your message.";
    }

} else {
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>