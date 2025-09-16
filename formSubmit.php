<?php
$errors = '';

if (isset($_POST['submit']) == 'submit') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    if (!empty($_POST['message'])) {
        $_message = $_POST['message'];
    }
    
    $ip = $_SERVER['REMOTE_ADDR'];
    
    // Store submitted data in a log file
    $log_message = "-------------------- START --------------------" . "\n\n";
    $log_message .= "Date: " . date("Y-m-d H:i:s") . "\n";
    $log_message .= "Customer Name: " . $name . "\n";
    $log_message .= "Email: " . $email . "\n";
    $log_message .= "Phone: " . $phone . "\n";
    if (!empty($_POST['message'])) {
        $log_message .= "Message: " . $_POST['message'] . "\n";
    }
    
    $log_message .= "User IP: " . $ip . "\n\n";
    $log_message .= "-------------------- END --------------------" . "\n\n\n";
    
    // Path to the log file
    $log_file = "form_submissions.log";
    
    // Append the data to the log file
    file_put_contents($log_file, $log_message, FILE_APPEND);
    
    $to = 'customerservice@americanguncrafters.com';
    $from = 'noreply@americanguncrafters.com';
    $subject = 'Customer Inquery';
    
    $headers = "From: " . strip_tags($from) . "\r\n";
    $headers .= "Reply-To: " . strip_tags($from) . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
    
    if (empty($errors)) {
        $message = "<html><body style='padding: 30px'>";
        $message .= "<p><b>Customer Name:</b> " . $name . "<br>";
        $message .= "<b>Email:</b> " . $email . "<br>";
        $message .= "<b>Phone:</b> " . $phone . "<br><br>";
        if (!empty($_POST['message'])) {
            $message .= "<b>Message:</b> " . $_message . "<br>";
        }
        $message .= "&nbsp;<br>";
        $message .= "<b>User IP:</b> " . $ip . "<br>";
        $message .= "</body></html>";
        
        mail($to, $subject, $message, $headers);
        
        // Return success message for AJAX to process
        echo "<script>window.location.href = 'thank-you';</script>";
    } else {
        echo "There was an error processing your request.";
    }
} else {
    echo "<script>alert('Something went wrong.')</script>";
}