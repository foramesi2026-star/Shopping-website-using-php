<?php
$email=$_post['email'];
$to=$email;
$subject="order confirmation";

$html_msg="
<html>
<head>
<h2>order confirmation</h2>
<p>Thank you for purchasing from style vault</p>
<p>you will recieve update from us soon...</p>
</body>
</html>

";
$header="MIME-version:1.0\r\n";
$header="content-type:plain/html;charset=utf8\r\n";
$header.="from:admin@example.com";

if(mail $to,subject,$html_msg,$header)
{
	echo"email sended successfully";
}
else
{
	echo"email sending fail";
}

?>