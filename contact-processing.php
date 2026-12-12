<?php
error_reporting(E_ALL);
$message = "You have a new message from bajra.com. Please check the details below:\n";
$message.= "Name : ".$_POST['name']."\n";
$message.= "Phone : ".$_POST['phone_num']."\n";
$message.= "Email Address : ".$_POST['email_add']."\n";
$message.= "Address : ".$_POST['address_det']."\n";
$message.="Message \n".$_POST['comment_box'];
mail("lina.mbaj@gmail.com","Message from website - bajra.com",$message);
echo "<script language='javascript'>alert('Your message has been send to concern person. Thank you for your message.');window.location='index.html';</script>";
?>