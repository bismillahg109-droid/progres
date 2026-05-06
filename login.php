<?php
session_start();
include 'config.php';
$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $row = mysqli_fetch_assoc($result);
    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        header("Location: dashboard.php");
    } else { $error = "Invalid Credentials."; }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Classic Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@900&family=Lora&display=swap" rel="stylesheet">
    <style>
        body { background-color: #e5e0d3; font-family: 'Lora', serif; }
        .login-box {
            background: #fdfbf7;
            border: 8px double #3d2b1f;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
        }
        /* Efek 3D pada tombol */
        .btn-vintage {
            transition: all 0.2s;
            box-shadow: 0 4px 0 #1a120b;
        }
        .btn-vintage:active {
            transform: translateY(4px);
            box-shadow: none;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="login-box p-12 w-96 text-center">
        <h1 class="font-['Playfair_Display'] text-5xl mb-2 text-[#3d2b1f]">VINTAGE</h1>
        <p class="uppercase tracking-[0.3em] text-[10px] mb-10 border-t border-b border-[#3d2b1f] py-1">Automobile Society</p>
        
        <?php if($error) echo "<p class='text-red-700 italic mb-4 text-sm'>$error</p>"; ?>

        <form method="POST" class="text-left">
            <label class="text-[10px] uppercase font-bold text-[#3d2b1f]">Username</label>
            <input type="text" name="username" class="w-full mb-6 border-b border-gray-300 bg-transparent focus:border-[#3d2b1f] outline-none py-1" required>
            
            <label class="text-[10px] uppercase font-bold text-[#3d2b1f]">Password</label>
            <input type="password" name="password" class="w-full mb-8 border-b border-gray-300 bg-transparent focus:border-[#3d2b1f] outline-none py-1" required>
            
            <button name="login" class="btn-vintage w-full bg-[#3d2b1f] text-white py-3 font-bold uppercase tracking-widest hover:bg-[#5a4030]">
                Sign In
            </button>
        </form>

        <!-- Bagian Tombol Register -->
        <div class="mt-10 pt-6 border-t border-dashed border-gray-300">
            <p class="text-[11px] uppercase tracking-widest text-gray-500 mb-4">New to the society?</p>
            <a href="tegister.php" class="inline-block w-full border-2 border-[#3d2b1f] text-[#3d2b1f] py-2 font-bold hover:bg-[#f4f1ea] transition duration-300 uppercase text-sm tracking-tighter">
                Create an Account
            </a>
        </div>
    </div>
</body>
</html>