<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>The Garage - Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f4f1ea; }
        .vintage-nav { border-bottom: 1px solid #3d2b1f; }
        .car-card {
            background: #fff;
            padding: 15px;
            border: 1px solid #d4c3a1;
            transition: transform 0.3s;
        }
        .car-card:hover {
            transform: translateY(-10px) rotate(1deg);
            box-shadow: 20px 20px 0px rgba(61, 43, 31, 0.1);
        }
        .price-tag { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
    <nav class="vintage-nav p-6 flex justify-between items-center bg-[#fdfbf7]">
        <h1 class="font-['Playfair_Display'] text-2xl italic font-bold text-[#3d2b1f]">Garasi Classic.</h1>
        <div class="space-x-6 text-xs uppercase tracking-widest font-bold text-[#3d2b1f]">
            <span>Collector: <?php echo $_SESSION['user']; ?></span>
            <a href="logout.php" class="border-l pl-6 border-[#3d2b1f]">Exit</a>
        </div>
    </nav>

    <header class="text-center py-16">
        <h2 class="text-6xl font-['Playfair_Display'] text-[#3d2b1f]">Koleksi Antik</h2>
        <p class="italic text-gray-500 mt-2">"Era Keemasan Mobil"</p>
    </header>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 p-6 pb-20">
        <!-- Car Item 1 -->
        <div class="car-card">
            <div class="h-56 bg-gray-200 mb-4 overflow-hidden shadow-inner grayscale hover:grayscale-0 transition duration-700">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=800" class="object-cover w-full h-full">
            </div>
            <p class="text-[10px] uppercase tracking-widest text-red-800 font-bold mb-1">Available</p>
            <h3 class="text-2xl font-['Playfair_Display'] text-[#3d2b1f]">1954 Mercedes-Benz SL</h3>
            <p class="text-sm italic text-gray-600 mb-4">The legendary gull-wing coupe in pristine condition.</p>
            <div class="flex justify-between items-baseline border-t border-[#f0e6d2] pt-4">
                <span class="price-tag text-xl font-bold">$1,400,000</span>
                <button class="text-xs font-bold underline uppercase">Acquire</button>
            </div>
        </div>

        <!-- Car Item 2 -->
        <div class="car-card">
            <div class="h-56 bg-gray-200 mb-4 overflow-hidden shadow-inner grayscale hover:grayscale-0 transition duration-700">
                <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?auto=format&fit=crop&q=80&w=800" class="object-cover w-full h-full">
            </div>
            <p class="text-[10px] uppercase tracking-widest text-red-800 font-bold mb-1">Reserved</p>
            <h3 class="text-2xl font-['Playfair_Display'] text-[#3d2b1f]">1961 Ferrari 250 GT</h3>
            <p class="text-sm italic text-gray-600 mb-4">A masterpiece of Italian engineering and style.</p>
            <div class="flex justify-between items-baseline border-t border-[#f0e6d2] pt-4">
                <span class="price-tag text-xl font-bold">$2,100,000</span>
                <button class="text-xs font-bold underline uppercase">Details</button>
            </div>
        </div>
    </div>
</body>
</html>