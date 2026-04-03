<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Contact Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

    <h3>Contact Us</h3>

    <?php
    if(isset($_SESSION['success'])){
        echo "<p class='success'>".$_SESSION['success']."</p>";
        unset($_SESSION['success']);
    }

    if(isset($_SESSION['error'])){
        echo "<p class='error'>".$_SESSION['error']."</p>";
        unset($_SESSION['error']);
    }
    ?>

    <form id="form" action="process.php" method="POST" novalidate>

        <div class="input-group">
            <input type="text" id="name" name="name" placeholder=" ">
            <label>Name</label>
            <small id="nameError"></small>
        </div>

        <div class="input-group">
            <input type="email" id="email" name="email" placeholder=" ">
            <label>Email</label>
            <small id="emailError"></small>
        </div>

        <div class="input-group">
            <input type="text" id="phone" name="phone" placeholder=" ">
            <label>Phone</label>
            <small id="phoneError"></small>
        </div>

        <div class="input-group">
            <select name="subject">
                <option value="">Select Subject</option>
                <option>Query</option>
                <option>Feedback</option>
                <option>Complaint</option>
            </select>
        </div>

        <div class="input-group">
            <textarea id="message" name="message" placeholder=" "></textarea>
            <label>Message</label>
            <small id="msgError"></small>
        </div>

        <p id="counter">0 / 200</p>

        <button type="submit">Submit</button>

    </form>

</div>

<script src="script.js"></script>
</body>
</html>