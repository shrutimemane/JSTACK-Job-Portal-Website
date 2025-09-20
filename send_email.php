<?php

if($_SERVER["REQUEST_METHOD"] == 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $to = "shrutimemane007@gmail.com"
    $subject = "New contact from submission";
    $headers = "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-to: " . $email . "\r\n";
    $headers .= "Contact-Type: text/plain;
    charset=utf-8\r\n";

    if(mail($to, $subject, $message, $headers)) {
        http_response_code(200);
        echo "Email sent successfully!";
    }else {
        http_response_code(200);
        echo "Oops! Something went wrong"
    }
}else {
        http_response_code(403);
        echo "Access denied";
    }

?>