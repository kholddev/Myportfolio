<?php
$name =$_POST['name'] ??'';
$email =$_POST['email'] ??'';
$message =$_POST['message']??'';

//Format one entry
$entry='Name:$name | Email:$email | Message:$message';
//Append to text file(FILE_APPEND keeps old entries)
file_put_contents('responses.txt',$entry,FILE_APPEND);
//show a response to the user
echo "Thank you! Your response was saved.";
?>