

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $email = htmlspecialchars($_POST['email']);
    
    $message = htmlspecialchars($_POST['message']);

    $to = "anantenterprises009@gmail.com"; // CHANGE THIS
    $subject = "New Interior Enquiry";

    $body = "
    Name: $name
    Mobile: $mobile
    Email: $email
    
    Message: $message
    ";

    $headers = "From: noreply@yourwebsite.com";

    if(mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Thank you! We will contact you soon.'); window.location.href='index.html';</script>";
    } else {
        echo "Error sending enquiry.";
    }
}

?>