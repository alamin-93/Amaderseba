<?php
include 'db.php';
if(isset($_POST['register'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);
if($stmt->execute()){ echo "রেজিস্ট্রেশন সফল হয়েছে!"; } else { echo "ত্রুটি: ".$stmt->error; }
}
?>