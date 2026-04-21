<?php
include 'config.php';

$message = "";

// --- BACKEND LOGIC: Update Settings ---
if (isset($_POST['update_general'])) {
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $header_color = mysqli_real_escape_string($conn, $_POST['header_color']);
    
    // Logo Upload Handling
    if (!empty($_FILES['site_logo']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["site_logo"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["site_logo"]["tmp_name"], $target_file)) {
            $sql = "UPDATE site_settings SET site_name='$site_name', header_color='$header_color', site_logo='$file_name' WHERE id=1";
        }
    } else {
        $sql = "UPDATE site_settings SET site_name='$site_name', header_color='$header_color' WHERE id=1";
    }

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-emerald-600 text-white p-3 rounded-xl mb-6 font-bold shadow-lg'>Settings updated successfully!</div>";
    } else {
        $message = "<div class='bg-red-500 text-white p-3 rounded-xl mb-6 font-bold shadow-lg'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch current settings for the form
$res = mysqli_query($conn, "SELECT * FROM site_settings WHERE id=1");
$current = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Header Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen font-sans">

    <?php 
    if(file_exists('sidebar.php')){
        include 'sidebar.php'; 
    }
    ?>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-4xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Site <span class="text-blue-600">Settings</span></h1>
                <p class="text-slate-500 font-medium">Customize your brand logo, colors, and header appearance.</p>
            </header>

            <?php echo $message; ?>

            <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-8 border-b border-slate-100 pb-6">
                    <h2 class="text-xl font-black text-slate-700 uppercase tracking-widest flex items-center">
                        <i class="fa fa-cog mr-3 text-blue-600"></i> Header Configuration
                    </h2>
                    <a href="index.php" target="_blank" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-600 hover:text-white transition">
                        View Live Site <i class="fa fa-external-link-alt ml-1"></i>
                    </a>
                </div>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Site Name / Brand Text</label>
                            <input type="text" name="site_name" value="<?php echo $current['site_name']; ?>" 
                                   class="w-full bg-slate-50 border-slate-200 border p-4 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-slate-700">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Header Background Color</label>
                            <div class="flex items-center space-x-4 bg-slate-50 border border-slate-200 p-2 rounded-2xl">
                                <input type="color" name="header_color" value="<?php echo $current['header_color']; ?>" 
                                       class="h-12 w-20 cursor-pointer bg-transparent border-none">
                                <span class="text-slate-500 text-xs font-bold uppercase"><?php echo $current['header_color']; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-6 rounded-3xl border border-dashed border-slate-300">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-4">Site Logo (Replaces Text)</label>
                        <div class="flex items-center space-x-8">
                            <?php if(!empty($current['site_logo'])): ?>
                                <div class="p-4 bg-white border border-slate-200 rounded-2xl shadow-sm">
                                    <img src="uploads/<?php echo $current['site_logo']; ?>" class="h-10">
                                </div>
                            <?php else: ?>
                                <div class="h-16 w-16 bg-slate-200 rounded-2xl flex items-center justify-center italic text-slate-400 text-xs font-bold">
                                    No Logo
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex-1">
                                <input type="file" name="site_logo" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                                <p class="text-[10px] text-slate-400 mt-2 font-bold uppercase tracking-tighter">Recommended size: 200x50px (PNG/SVG)</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" name="update_general" 
                                class="w-full md:w-auto px-12 bg-blue-600 text-white font-black py-4 rounded-2xl hover:bg-blue-700 transition shadow-xl shadow-blue-200 uppercase tracking-widest active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>