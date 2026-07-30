<?php

include "config/mail.php";

try{

    $mail = getMailer();

    $mail->addAddress("r.patel6263@gmail.com");

    $mail->Subject = "Testing PHPMailer";

    $mail->Body = "Congratulations! Your Email Automation System is working.";

    $mail->send();

    echo "Email Sent Successfully.";

}catch(Exception $e){

    echo "Error : ".$mail->ErrorInfo;

}

?>