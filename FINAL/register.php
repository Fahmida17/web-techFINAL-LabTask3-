<?php

if(isset($_POST['register']))
{
$name=trim($_POST['name']);
$email=trim($_POST['email']);
$username=trim($_POST['username']);
$password=$_POST['password'];
$confirm=$_POST['confirm_password'];
$age=$_POST['age'];
$gender=isset($_POST['gender']) ? $_POST['gender'] : "";
$course=$_POST['course'];
$terms=isset($_POST['terms']);

$errors=array();

if(empty($name)||empty($email)||empty($username)
||empty($password)||empty($confirm)||empty($age))
{
$errors[]="All fields are required";
}

if(!preg_match("/^[a-zA-Z ]+$/",$name))
{
$errors[]="Name must contain only letters and spaces";
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{
$errors[]="Invalid email format";
}

if(strlen($username)<5)
{
$errors[]="Username must be at least 5 characters";
}

if(strlen($password)<6)
{
$errors[]="Password must be at least 6 characters";
}

if($password!=$confirm)
{
$errors[]="Passwords do not match";
}

if($age<18)
{
$errors[]="Age must be 18 or above";
}

if(empty($gender))
{
$errors[]="Select a gender";
}

if($course=="")
{
$errors[]="Select a course";
}

if(!$terms)
{
$errors[]="Accept Terms and Conditions";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Validation Result</title>
<style>
body{
font-family:Arial;
background:#f2f2f2;
}
.container{
width:500px;
margin:auto;
background:white;
padding:25px;
margin-top:30px;
border-radius:10px;
box-shadow:0 0 10px gray;
}
.error{
color:red;
}
.success{
color:green;
}
</style>
</head>
<body>

<div class="container">

<?php

if(count($errors)>0)
{
echo "<h3 class='error'>Validation Errors</h3>";
echo "<ul class='error'>";
foreach($errors as $e)
{
echo "<li>$e</li>";
}
echo "</ul>";
}

else
{
echo "<h2 class='success'>Registration Successful!</h2>";
echo "<p><b>Name:</b> $name</p>";
echo "<p><b>Email:</b> $email</p>";
echo "<p><b>Username:</b> $username</p>";
echo "<p><b>Age:</b> $age</p>";
echo "<p><b>Gender:</b> $gender</p>";
echo "<p><b>Course:</b> $course</p>";
}

?>

<br>
<a href="index.html">Go Back</a>

</div>
</body>
</html>

<?php
}
?>