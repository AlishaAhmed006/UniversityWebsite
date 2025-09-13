<?php
$name=$_POST['name'];
$visitor_email=$_POST['email'];
$subject=$_POST['subject'];
$message=$_POST['message'];
$email_from="alahm0604@gmail.com";
$email_subject="New Form Submission";
$email_body="User Name:$name\n".
            "User email:$visitor_email\n".
            "Subjectl:$subject\n".
            "User Message:$message\n";
$to="alahm0604@gmail.com";
$headers="From:$email_from \r\n";
$headers .="Reply-To: $visitor_email";
mail($to,$email_subject,$headers);
header("Location:contact.html");
?>
 