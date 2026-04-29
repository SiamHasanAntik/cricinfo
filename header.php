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
$edition_text = $settings['edition_text'] ?? 'Edition BD'; // Admin থেকে কন্ট্রোল করার জন্য নতুন ফিল্ড

// Fetch Menu Options (Live Scores, IPL 2026, Series, Teams, News, Stats)
// নিশ্চিত করুন আপনার ডাটাবেজে 'header_options' টেবিলে এই ডাটাগুলো আছে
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
    
    <script>
        // Tailwind dark mode configuration
        tailwind.config = {
            darkMode: 'class',
        }
    </script>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .nav-link { transition: all 0.2s ease-in-out; }

        /* Dark Mode Colors Customization */
        .dark body { background-color: #111827; color: white; }
        .dark header { background-color: #1f2937 !important; border-bottom: 1px solid #374151; }
        .dark .mobile-nav { background-color: #111827 !important; }
    </style>
</head>
<body class="bg-gray-100 transition-colors duration-300">

<header style="background-color: <?php echo $header_bg; ?>;" class="text-white sticky top-0 z-50 shadow-lg transition-colors">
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
                    <span class="font-bold mr-1"><?php echo $edition_text; ?></span>
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </div>

                <div class="flex items-center space-x-4 md:space-x-6">
                    <button id="darkModeToggle" class="hover:bg-white/10 p-1.5 rounded-full transition-all">
                        <i id="modeIcon" class="fa-regular fa-moon text-lg"></i>
                    </button>

                    <button onclick="alert('Notifications enabled!')" class="hover:bg-white/10 p-1.5 rounded-full transition-all">
                        <i class="fa-regular fa-bell text-lg"></i>
                    </button>

                    <button class="hover:bg-white/10 p-1.5 rounded-full transition-all">
                        <i class="fa-solid fa-magnifying-glass text-lg"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
</header>

<div style="background-color: <?php echo $header_bg; ?>;" class="mobile-nav lg:hidden text-white overflow-x-auto no-scrollbar border-t border-white/10 brightness-95 transition-colors">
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
    </div>

<script>
    const darkModeToggle = document.getElementById('darkModeToggle');
    const modeIcon = document.getElementById('modeIcon');
    const htmlElement = document.documentElement;

    // Check Local Storage for saved theme preference
    if (localStorage.getItem('theme') === 'dark') {
        htmlElement.classList.add('dark');
        modeIcon.classList.replace('fa-moon', 'fa-sun');
    }

    darkModeToggle.addEventListener('click', () => {
        if (htmlElement.classList.contains('dark')) {
            // Switch to Light Mode
            htmlElement.classList.remove('dark');
            modeIcon.classList.replace('fa-sun', 'fa-moon');
            localStorage.setItem('theme', 'light');
        } else {
            // Switch to Dark Mode
            htmlElement.classList.add('dark');
            modeIcon.classList.replace('fa-moon', 'fa-sun');
            localStorage.setItem('theme', 'dark');
        }
    });
</script>

</body>
</html>