<?php
include 'config.php';
$message = "";

// ১. ফুটার টেক্সট সেটিংস আপডেট (আগের কোড)
if(isset($_POST['update_footer'])) {
    $quote = mysqli_real_escape_string($conn, $_POST['quote_text']);
    $author = mysqli_real_escape_string($conn, $_POST['quote_author']);
    $series = mysqli_real_escape_string($conn, $_POST['key_series']);
    $links = mysqli_real_escape_string($conn, $_POST['quick_links']);
    $social = mysqli_real_escape_string($conn, $_POST['social_links']);
    $apps = mysqli_real_escape_string($conn, $_POST['apps_links']);
    $sites = mysqli_real_escape_string($conn, $_POST['espn_sites']);
    $copy = mysqli_real_escape_string($conn, $_POST['copyright_text']);

    $sql = "UPDATE footer_settings SET 
            quote_text='$quote', quote_author='$author', 
            key_series='$series', quick_links='$links', 
            social_links='$social', apps_links='$apps', 
            espn_sites='$sites', copyright_text='$copy' 
            WHERE id=1";

    if(mysqli_query($conn, $sql)) {
        $message = "<div class='bg-green-600 text-white p-3 rounded-lg mb-4 text-center font-bold shadow-lg'>Footer Settings Updated!</div>";
    }
}

// ২. নতুন লিঙ্ক যোগ করা (Manage Footer কোড)
if (isset($_POST['add_link'])) {
    $cat = $_POST['category'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    mysqli_query($conn, "INSERT INTO footer_links (category, title, link) VALUES ('$cat', '$title', '$link')");
    $message = "<div class='bg-blue-600 text-white p-3 rounded-lg mb-4 text-center font-bold shadow-lg'>New Link Added!</div>";
}

// ৩. লিঙ্ক ডিলিট করা
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM footer_links WHERE id=$id");
    // রিফ্রেশ করার জন্য একই ফাইলে রিডাইরেক্ট
    echo "<script>window.location.href='update_footer.php';</script>";
}

// ডাটা রিড করা
$footer_data = mysqli_query($conn, "SELECT * FROM footer_settings WHERE id=1");
$f = mysqli_fetch_assoc($footer_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Footer Settings - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 flex min-h-screen">
    <?php include 'sidebar.php'; ?>
    
    <main class="flex-1 p-10">
        <h1 class="text-3xl font-black mb-6 uppercase italic text-slate-800">Footer <span class="text-blue-600">Settings</span></h1>
        
        <?= $message ?>

        <form action="" method="POST" class="bg-white p-8 rounded-3xl shadow-sm border space-y-6 mb-10">
            <h2 class="text-xl font-bold text-slate-700 border-b pb-2 uppercase tracking-tight">General Info & Quick Text</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Quote Text</label>
                    <textarea name="quote_text" class="w-full border p-3 rounded-xl font-bold bg-slate-50"><?= $f['quote_text'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Quote Author</label>
                    <input type="text" name="quote_author" value="<?= $f['quote_author'] ?>" class="w-full border p-3 rounded-xl font-bold bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Copyright Text</label>
                    <input type="text" name="copyright_text" value="<?= $f['copyright_text'] ?>" class="w-full border p-3 rounded-xl font-bold bg-slate-50">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Key Series (Comma separated)</label>
                    <textarea name="key_series" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['key_series'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Quick Links (Comma separated)</label>
                    <textarea name="quick_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['quick_links'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Social Links (Comma separated)</label>
                    <textarea name="social_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['social_links'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Apps & Sites (Comma separated)</label>
                    <textarea name="apps_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['apps_links'] ?></textarea>
                </div>
            </div>
            <button type="submit" name="update_footer" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest hover:bg-black transition shadow-lg shadow-blue-200">Save Footer Settings</button>
        </form>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
            <h2 class="text-xl font-bold text-slate-700 border-b pb-2 uppercase tracking-tight mb-6">Database <span class="text-blue-600">Link Manager</span></h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10 p-6 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                <select name="category" class="p-3 rounded-xl border border-slate-200 font-bold text-sm outline-none">
                    <option value="Key Series">Key Series</option>
                    <option value="Quick Links">Quick Links</option>
                    <option value="Follow Us">Follow Us</option>
                    <option value="Apps">Apps</option>
                    <option value="ESPN Sites">ESPN Sites</option>
                </select>
                <input type="text" name="title" placeholder="Link Title" class="p-3 rounded-xl border border-slate-200 font-bold text-sm" required>
                <input type="text" name="link" placeholder="URL (e.g. view.php?slug=ipl)" class="p-3 rounded-xl border border-slate-200 font-bold text-sm" required>
                <button type="submit" name="add_link" class="bg-emerald-600 text-white rounded-xl font-black uppercase text-xs hover:bg-black transition">Add New Link</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $categories = ['Key Series', 'Quick Links', 'Follow Us', 'Apps', 'ESPN Sites'];
                foreach($categories as $cat):
                ?>
                <div class="border border-slate-100 p-4 rounded-2xl bg-white shadow-sm">
                    <h3 class="font-black text-blue-600 uppercase text-[10px] mb-4 border-b pb-1 tracking-widest"><?= $cat ?></h3>
                    <ul class="space-y-2">
                        <?php
                        $db_links = mysqli_query($conn, "SELECT * FROM footer_links WHERE category='$cat'");
                        if(mysqli_num_rows($db_links) > 0):
                            while($l = mysqli_fetch_assoc($db_links)):
                        ?>
                        <li class="flex justify-between items-center text-xs font-bold bg-slate-50 p-2 rounded-lg border border-slate-100 hover:bg-white transition group">
                            <div class="flex flex-col">
                                <span class="text-slate-700"><?= $l['title'] ?></span>
                                <span class="text-[9px] text-slate-400 font-normal"><?= $l['link'] ?></span>
                            </div>
                            <a href="?delete=<?= $l['id'] ?>" onclick="return confirm('Delete this link?')" class="text-red-400 hover:text-red-600 p-1 opacity-0 group-hover:opacity-100 transition">
                                <i class="fa fa-trash"></i>
                            </a>
                        </li>
                        <?php 
                            endwhile; 
                        else:
                            echo "<p class='text-[10px] text-slate-300 italic'>No links added.</p>";
                        endif;
                        ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>