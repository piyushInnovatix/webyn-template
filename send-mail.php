<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = strip_tags(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // if (!$name || !$email || !$message) {
    //     echo "All fields are required.";
    //     exit;
    // }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format."]);
        exit;
    }

    // Protect against header injection
    if (preg_match("/[\r\n]/", $name) || preg_match("/[\r\n]/", $email)) {
        echo json_encode(["success" => false, "message" => "Invalid input detected."]);
        exit;
    }

    $to = "contact@innovatixtechnologies.com";
    $subject = "New Contact Form Submission from $name";

    $body  = "Name: $name\n";
    $body .= "Email: $email\n\n";
    $body .= "Message:\n$message\n";

    $headers  = "From: Your Website <no-reply@yourdomain.com>\r\n";
    $headers .= "Reply-To: $name <$email>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $body, $headers)) {
         echo json_encode(["success" => true, "message" => "Congratulations! Your mail has been sent successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Something went wrong. Please try again."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}
?>