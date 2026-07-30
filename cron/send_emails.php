<?php

include "../config/database.php";
include "../config/mail.php";

$sql = "SELECT
            email_queue.id AS queue_id,
            contacts.email,
            templates.subject,
            templates.email_body
        FROM email_queue
        INNER JOIN contacts
            ON email_queue.contact_id = contacts.id
        INNER JOIN campaigns
            ON email_queue.campaign_id = campaigns.id
        INNER JOIN templates
            ON campaigns.template_id = templates.id
        WHERE email_queue.status='Pending'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

    try{

        $mail = getMailer();

        $mail->addAddress($row['email']);

        $mail->isHTML(true);

        $mail->Subject = $row['subject'];

        $mail->Body = $row['email_body'];

        $mail->send();

        // Update Queue
        $update = "UPDATE email_queue
                   SET status='Sent'
                   WHERE id='".$row['queue_id']."'";

        mysqli_query($conn,$update);

        // Insert Log
        $log = "INSERT INTO email_logs
                (email,subject,status,response)
                VALUES
                (
                '".$row['email']."',
                '".$row['subject']."',
                'Sent',
                'Email Sent Successfully'
                )";

        mysqli_query($conn,$log);

    }
    catch(Exception $e){

        // Update Queue
        $update = "UPDATE email_queue
                   SET status='Failed'
                   WHERE id='".$row['queue_id']."'";

        mysqli_query($conn,$update);

        // Insert Log
        $log = "INSERT INTO email_logs
                (email,subject,status,response)
                VALUES
                (
                '".$row['email']."',
                '".$row['subject']."',
                'Failed',
                '".$mail->ErrorInfo."'
                )";

        mysqli_query($conn,$log);

    }

}

echo "Queue Process Completed";

?>