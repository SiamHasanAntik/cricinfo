<?php
include 'config.php';
$message = "";

// ডাটা আপডেট লজিক
if (isset($_POST['update_site'])) {
    $quote_text = mysqli_real_escape_string($conn, $_POST['quote_text'] ?? "");
    $quote_author = mysqli_real_escape_string($conn, $_POST['quote_author'] ?? "");
    $key_series = mysqli_real_escape_string($conn, $_POST['key_series'] ?? "");
    $quick_links = mysqli_real_escape_string($conn, $_POST['quick_links'] ?? "");
    $social_links = mysqli_real_escape_string($conn, $_POST['social_links'] ?? "");
    $apps_links = mysqli_real_escape_string($conn, $_POST['apps_links'] ?? "");
    $espn_sites = mysqli_real_escape_string($conn, $_POST['espn_sites'] ?? "");
    $copyright = mysqli_real_escape_string($conn, $_POST['copyright_text'] ?? "");
    
    // নিউজ সেকশন
    $news_title = mysqli_real_escape_string($conn, $_POST['news_title'] ?? "");
    $news_desc = mysqli_real_escape_string($conn, $_POST['news_desc'] ?? "");
    $featured_tag = mysqli_real_escape_string($conn, $_POST['featured_tag'] ?? "");
    
    // ইমেজ হ্যান্ডলিং
    $news_image = $_POST['current_image'] ?? ""; 
    if (!empty($_FILES['news_image_file']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $file_name = time() . "_" . basename($_FILES["news_image_file"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["news_image_file"]["tmp_name"], $target_file)) {
            $news_image = $target_file;
        }
    }

    $update_sql = "UPDATE footer_settings SET 
        quote_text = '$quote_text', quote_author = '$quote_author',
        key_series = '$key_series', quick_links = '$quick_links',
        social_links = '$social_links', apps_links = '$apps_links',
        espn_sites = '$espn_sites', copyright_text = '$copyright',
        news_title = '$news_title', news_desc = '$news_desc',
        news_image = '$news_image', featured_tag = '$featured_tag'
        WHERE id = 1";

    if (mysqli_query($conn, $update_sql)) {
        $message = "<div class='bg-emerald-500 text-white p-4 rounded-2xl mb-6 text-center font-bold shadow-lg animate-bounce'>
                        ✓ Site Content Updated Successfully!
                    </div>";
    } else {
        $message = "<div class='bg-red-500 text-white p-4 rounded-2xl mb-6 text-center font-bold'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// বর্তমান ডাটা ফেচ করা
$data_res = mysqli_query($conn, "SELECT * FROM footer_settings WHERE id = 1");
$f = mysqli_fetch_assoc($data_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Site Controller | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-6 md:p-10">
        <div class="max-w-5xl mx-auto">
            <header class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 uppercase italic">Site <span class="text-blue-600">Controller</span></h1>
                    <p class="text-slate-500 text-sm font-bold uppercase">Update News, Sidebar & Footer Links</p>
                </div>
                <a href="add_news.php" class="bg-black hover:bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all flex items-center shadow-lg">
                    <i class="fa-solid fa-plus mr-2"></i> Add New News
                </a>
            </header>

            <?= $message ?>

            <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
                
                <!-- <section class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100">
                    <h2 class="text-xs font-black uppercase text-blue-600 mb-6 tracking-widest border-b pb-2">1. News Section (Main/Featured)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">News Title</label>
                            <input type="text" name="news_title" value="<?= $f['news_title'] ?? '' ?>" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Featured Tag</label>
                            <input type="text" name="featured_tag" value="<?= $f['featured_tag'] ?? '' ?>" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Upload Image</label>
                            <input type="file" name="news_image_file" class="text-xs font-bold">
                            <input type="hidden" name="current_image" value="<?= $f['news_image'] ?? '' ?>">
                            <?php if(!empty($f['news_image'])): ?>
                                <p class="text-[10px] text-emerald-600 font-bold mt-1">✓ Current Image: <?= basename($f['news_image']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Description</label>
                            <textarea name="news_desc" rows="3" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold"><?= $f['news_desc'] ?? '' ?></textarea>
                        </div>
                    </div>
                </section> -->

                <section class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100">
                    <h2 class="text-xs font-black uppercase text-blue-600 mb-6 tracking-widest border-b pb-2">2. Links & Categories (Use comma , to separate)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Quick Links (Sidebar)</label>
                            <textarea name="quick_links" rows="3" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold text-sm"><?= $f['quick_links'] ?? '' ?></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Key Series (Sidebar)</label>
                            <textarea name="key_series" rows="3" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold text-sm"><?= $f['key_series'] ?? '' ?></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Social Links (Footer)</label>
                            <textarea name="social_links" rows="3" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold text-sm"><?= $f['social_links'] ?? '' ?></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Apps Links (Footer)</label>
                            <textarea name="apps_links" rows="3" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold text-sm"><?= $f['apps_links'] ?? '' ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">ESPN Sites (Footer)</label>
                            <textarea name="espn_sites" rows="2" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold text-sm"><?= $f['espn_sites'] ?? '' ?></textarea>
                        </div>
                    </div>
                </section>

                <section class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100">
                    <h2 class="text-xs font-black uppercase text-blue-600 mb-6 tracking-widest border-b pb-2">3. Footer Quote & Copyright</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Quote Text</label>
                            <textarea name="quote_text" rows="2" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold"><?= $f['quote_text'] ?? '' ?></textarea>
                        </div>
                        <input type="text" name="quote_author" placeholder="Author" value="<?= $f['quote_author'] ?? '' ?>" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold">
                        <input type="text" name="copyright_text" placeholder="Copyright" value="<?= $f['copyright_text'] ?? '' ?>" class="w-full bg-slate-50 border p-4 rounded-2xl font-bold">
                    </div>
                </section>

                <button type="submit" name="update_site" class="w-full bg-blue-600 hover:bg-black text-white font-black uppercase py-5 rounded-3xl transition-all shadow-xl">Update Website Content</button>
            </form>
        </div>
    </main>

</body>
</html>