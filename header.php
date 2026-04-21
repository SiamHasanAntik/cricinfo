<?php
// Database connection file call
require_once 'config.php';

// Global scope check
if (!isset($conn) || $conn === null) {
    die("Database connection variable (\$conn) not found. Make sure config.php is in the same folder.");
}

// Fetch Site Settings
$settings_query = mysqli_query($conn, "SELECT * FROM site_settings LIMIT 1");
$settings = ($settings_query) ? mysqli_fetch_assoc($settings_query) : null;

// Default values handling
$site_name = $settings['site_name'] ?? 'ESPNcricinfo';
$header_bg = $settings['header_color'] ?? '#03a9f4';
$site_logo = $settings['site_logo'] ?? '';

// Fetch Menu Options (Live Scores, IPL 2026, etc. will come from here)
$nav_query = mysqli_query($conn, "SELECT * FROM header_options ORDER BY sort_order ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - Live Cricket Scores</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Smooth transition for hover effects */
        .nav-link { transition: all 0.2s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100">

<header style="background-color: <?php echo $header_bg; ?>;" class="text-white sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-14">
            
            <div class="flex items-center space-x-6">
                <a href="index.php" class="flex-shrink-0">
                    <?php if(!empty($site_logo) && file_exists('uploads/'.$site_logo)): ?>
                        <img src="uploads/<?php echo $site_logo; ?>" alt="Logo" class="h-7 md:h-8">
                    <?php else: ?>
                        <span class="text-xl md:text-2xl font-black italic tracking-tighter uppercase">
                            <?php echo $site_name; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <nav class="hidden lg:flex items-center space-x-5 text-[14px] font-bold tracking-wide">
                    <?php 
                    if ($nav_query && mysqli_num_rows($nav_query) > 0):
                        while($menu = mysqli_fetch_assoc($nav_query)): 
                    ?>
                        <a href="<?php echo $menu['link']; ?>" class="nav-link hover:opacity-80 uppercase border-b-2 border-transparent hover:border-white py-1">
                            <?php echo $menu['title']; ?>
                        </a>
                    <?php endwhile; endif; ?>
                </nav>
            </div>

            <div class="flex items-center space-x-5 text-sm">
                <div class="hidden md:flex items-center border-l border-white/20 pl-4 cursor-pointer hover:opacity-80">
                    <span class="font-bold mr-1">Edition BD</span>
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </div>

                <div class="flex items-center space-x-4 md:space-x-6">
                    <button class="hover:bg-white/10 p-1.5 rounded-full"><i class="fa-regular fa-moon text-lg"></i></button>
                    <button class="hover:bg-white/10 p-1.5 rounded-full"><i class="fa-regular fa-bell text-lg"></i></button>
                    <button class="hover:bg-white/10 p-1.5 rounded-full"><i class="fa-solid fa-magnifying-glass text-lg"></i></button>
                </div>
            </div>

        </div>
    </div>
</header>

<div style="background-color: <?php echo $header_bg; ?>;" class="lg:hidden text-white overflow-x-auto no-scrollbar border-t border-white/10 brightness-95">
    <div class="flex whitespace-nowrap px-4 py-2 space-x-6 text-xs font-bold uppercase">
        <?php 
        if ($nav_query && mysqli_num_rows($nav_query) > 0):
            mysqli_data_seek($nav_query, 0); // Reset pointer to start
            while($m_menu = mysqli_fetch_assoc($nav_query)): 
        ?>
            <a href="<?php echo $m_menu['link']; ?>" class="active:opacity-50">
                <?php echo $m_menu['title']; ?>
            </a>
        <?php endwhile; endif; ?>
    </div>
</div>

<div class="mt-2">