<?php
session_start();
if(!isset($_SESSION['user'])){
 header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="dashboard.css">

<h2 style="color: white;">Wellcome to Students Management System</h2>
<div class="dash">
    <a class="viw" href="add_student.php">Add Student</a> |
    <a class="viw" href="view_students.php">View Registered Students</a> |
    <a class="viw" href="logout.php">Logout</a>
</div>
<h1 class="h1" style="color: black; margin-top:80px; padding:50px;">History of our school</h1>
<div class="all_c">

    <div class="card">
        <img class="img1" src="image/child1.jpg" alt="childern study">
        
        <div class="card-text">
            <h3>join school in 2026 is your luck.</h3>
            <p>Joining a school helps students learn knowledge and develop important skills for life. School provides education in different subjects like science, mathematics, and language. It also teaches discipline, teamwork, and good manners. Through learning and activities, students become confident and prepared for their fut</p>
            
        </div>
    </div>
    
    <div class="card">
        <img class="img1" src="image/child2.jpg" alt="this just for test">
        
        <div class="card-text">
            <h3>Improve your skills with us and discover your true potential</h3>
            <p>Improve your skills with us and discover your true potential. We provide a supportive environment where learning becomes easy and enjoyable. Our guidance helps you build confidence, knowledge, and practical abilities. Join us to grow, learn new things, and achieve success in your future.</p>
            
        </div>
    </div>
    <div class="card">
        <img class="img1" src="image/child3.jpg" alt="this just for test">
        <div class="card-text">
            <h3>“Your skills and knowledge are our responsibility.”</h3>
            <p>Your skills and knowledge are our responsibility, and we are dedicated to helping you grow. We provide quality learning and proper guidance to improve your abilities. Our goal is to support you in building confidence and achieving success. With our help, you can develop strong skills for a bright future.</p>
        </div>
    </div>
    
</div>