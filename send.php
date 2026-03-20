<?php
$name=$_REQUEST['fullname'];
$dob=$_REQUEST['dob'];
$age=$_REQUEST['gender'];
$mobile=$_REQUEST['email'];
$email=$_REQUEST['phone'];
$interest=$_REQUEST['qualification'];
$city=$_REQUEST['job'];
$password=$_REQUEST['address'];
$password=$_REQUEST['resume'];
$connect=mysqli_connect("localhost","root","","p1");
echo $sql="insert into user(fullname,dob,gender,email,phone,qualification,job,address,resume) values ('$name','$dob','$age','$mobile','$email','$interest','$city','$password')";
mysqli_query($connect,$sql);
?>