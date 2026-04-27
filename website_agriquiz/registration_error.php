<?php
session_start();  
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Error</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Plus Jakarta Sans', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #d4edda, #f7f9fc);
}

/* Form card */
.form-card {
    background: #fff;
    padding: 40px 35px;
    border-radius: 16px;
    width: 360px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn .5s ease;
}

/* Fade in */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

/* Error icon */
.error-icon {
    font-size: 50px;
    color: #c62828;
    margin-bottom: 15px;
}

/* Title */
.error-title {
    font-size: 22px;
    font-weight: 700;
    color: #c62828;
    margin-bottom: 10px;
}

/* Text */
.error-text {
    font-size: 14px;
    color: #555;
    margin-bottom: 25px;
    line-height: 1.5;
}

/* Back button */
.back-btn {
    display: inline-block;
    width: 100%;
    text-align: center;
    background: #198754;
    color: #fff;
    font-weight: 600;
    padding: 12px 0;
    border-radius: 10px;
    text-decoration: none;
    transition: background 0.3s, transform 0.2s;
}
.back-btn:hover {
    background: #146c43;
    transform: translateY(-2px);
}

/* Responsive */
@media(max-width: 400px) {
    .form-card {
        width: 90%;
        padding: 30px 20px;
    }
}
</style>
</head>

<body>

<div class="form-card">
    <div class="error-icon">⚠</div>
    <div class="error-title">Email Already Registered</div>
    <div class="error-text">
        This email is already registered.<br>
        Please use another email address.
    </div>
    <a class="back-btn" href="admin_create_user.php">Go Back</a>
</div>

</body>
</html>