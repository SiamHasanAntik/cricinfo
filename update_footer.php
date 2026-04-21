<?php
include 'config.php';
$message = "";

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
        $message = "<div class='bg-green-600 text-white p-3 rounded-lg mb-4 text-center font-bold'>Footer Updated!</div>";
    }
}

$footer_data = mysqli_query($conn, "SELECT * FROM footer_settings WHERE id=1");
$f = mysqli_fetch_assoc($footer_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Footer Settings - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-10">
        <h1 class="text-3xl font-black mb-6 uppercase italic">Footer <span class="text-blue-600">Settings</span></h1>
        <?= $message ?>
        
        <form action="" method="POST" class="bg-white p-8 rounded-3xl shadow-sm border space-y-6">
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
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Key Series (Separate with comma ,)</label>
                    <textarea name="key_series" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['key_series'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Quick Links (Separate with comma ,)</label>
                    <textarea name="quick_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['quick_links'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Social Links (Separate with comma ,)</label>
                    <textarea name="social_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['social_links'] ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-slate-400 mb-2">Apps & Sites (Separate with comma ,)</label>
                    <textarea name="apps_links" class="w-full border p-3 rounded-xl font-bold bg-slate-50" rows="3"><?= $f['apps_links'] ?></textarea>
                </div>
            </div>

            <button type="submit" name="update_footer" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black uppercase tracking-widest hover:bg-black transition">Save Footer Settings</button>
        </form>
    </main>
</body>
</html>