<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Set the destination and basic email details
    $to = "admin@aredgroup.com";
    $form_type = $_POST['form_type'] ?? 'Website Submission';
    $subject = "ARED - " . $form_type;

    // 2. Automatically build the email body from all submitted fields
    $message_body = "You have received a new $form_type submission.\n";
    $message_body .= "------------------------------------------\n\n";

    // This loop goes through every input field in your form automatically
    foreach ($_POST as $key => $value) {
        if ($key != 'form_type') { // Skip the hidden identifier field
            // Clean up the label: replace underscores with spaces and capitalize
            $label = ucfirst(str_replace('_', ' ', $key));
            $message_body .= "$label: $value\n";
        }
    }

    $message_body .= "\n------------------------------------------\n";
    $message_body .= "Sent from: " . $_SERVER['HTTP_REFERER'];

    // 3. Set headers for delivery
    $headers = "From: noreply@aredgroup.com\r\n";
    $headers .= "Reply-To: " . ($_POST['email'] ?? 'noreply@aredgroup.com') . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 4. Send the email and redirect back with a status message
    if (mail($to, $subject, $message_body, $headers)) {
        header("Location: index.php?status=success#partner-form");
    } else {
        header("Location: index.php?status=error#partner-form");
    }
    exit();
}
?>