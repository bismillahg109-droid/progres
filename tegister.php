<?php
include 'config.php';
$message = "";
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if (mysqli_query($conn, $sql)) { $message = "Identity Confirmed. Please Sign In."; }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registry - Vintage Auto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Lora:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lora', serif; background-color: #f4f1ea; }
        h2 { font-family: 'Playfair Display', serif; }
        .vintage-card {
            background: #fdfbf7;
            border: 2px solid #d4c3a1;
            box-shadow: 15px 15px 0px #3d2b1f; /* 3D Retro Shadow */
        }
        .vintage-input {
            background: transparent;
            border-bottom: 2px solid #d4c3a1;
            transition: all 0.3s;
        }
        .vintage-input:focus { border-bottom-color: #3d2b1f; outline: none; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">
    <div class="vintage-card p-10 w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-4xl text-[#3d2b1f]">New Membership</h2>
            <p class="text-sm italic text-gray-600 border-b border-[#d4c3a1] pb-2 inline-block">Established 1920</p>
        </div>
        
        <?php if($message) echo "<p class='text-center text-green-700 mb-4'>$message</p>"; ?>

        <form method="POST" class="space-y-6">
            <input type="text" name="username" placeholder="Full Name" class="vintage-input w-full p-2" required>
            <input type="email" name="email" placeholder="Email Address" class="vintage-input w-full p-2" required>
            <input type="password" name="password" placeholder="Secure Password" class="vintage-input w-full p-2" required>
            <button name="register" class="w-full bg-[#3d2b1f] text-[#f4f1ea] py-3 font-bold tracking-widest hover:bg-[#5a4030] transition shadow-lg">REGISTER</button>
        </form>
        <p class="mt-6 text-center text-xs uppercase tracking-widest text-gray-500">Already a member? <a href="login.php" class="underline">Login here</a></p>
    </div>
</body>
</html>