<?php

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



if($_SERVER["REQUEST_METHOD"]=="POST"){


$mail = new PHPMailer(true);


try{


$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;


$mail->Username = 'vakar900589ahmad@gmail.com';

$mail->Password = 'bmrohwzcedpwfqje';


$mail->SMTPSecure = 'tls';

$mail->Port = 587;



$mail->setFrom(
'vakar900589ahmad@gmail.com',
'Portfolio Contact'
);


$mail->addAddress(
'vakar900589ahmad@gmail.com'
);



$name = $_POST['name'];

$email = $_POST['email'];

$subject = $_POST['subject'];

$message = $_POST['message'];



$mail->isHTML(true);


$mail->Subject = "Portfolio Message : ".$subject;



$mail->Body = "

<h2>New Portfolio Contact</h2>

Name : $name <br>

Email : $email <br>

Subject : $subject <br>

Message : $message


";



$mail->send();



echo "

<h2 class='success'>
✅ Message Sent Successfully
</h2>

";


}

catch(Exception $e){


echo "

<h2 class='error'>
Mailer Error: {$mail->ErrorInfo}
</h2>

";


}


}

?>