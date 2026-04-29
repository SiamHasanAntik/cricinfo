<?php
include 'config.php';
$message = "";

// ১. প্রথমে পেজের আইডি অনুযায়ী ডাটা নিয়ে আসা
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM pages WHERE id=$id");
    $page = mysqli_fetch_assoc($res);
}

// ২. আপডেট বাটন ক্লিক করলে ডাটা সেভ করা
if (isset($_POST['update_page'])) {
    $title = mysqli_real_escape_string($conn, $_POST['page_title']);
    $content = mysqli_real_escape_string($conn, $_POST['page_content']);
    $slug = strtolower(str_replace(' ', '-', $title)); // টাইটেল চেঞ্জ করলে স্লাগও চেঞ্জ হবে

    $sql = "UPDATE pages SET page_title='$title', page_slug='$slug', page_content='$content' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-emerald-600 text-white p-3 rounded mb-4 font-bold'>Page Updated Successfully!</div>";
        // আপডেট হওয়ার পর নতুন ডাটা রিফ্রেশ করা
        $res = mysqli_query($conn, "SELECT * FROM pages WHERE id=$id");
        $page = mysqli_fetch_assoc($res);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black text-slate-800 uppercase italic">Edit <span class="text-blue-600">Page</span></h2>
            <a href="manage_pages.php" class="text-slate-400 hover:text-blue-600 font-bold text-sm">Back to List</a>
        </div>

        <?php echo $message; ?>

        <form method="POST">
            <div class="mb-4">
                <label class="block font-bold mb-2 text-slate-600">Page Title</label>
                <input type="text" name="page_title" value="<?php echo $page['page_title']; ?>" class="w-full border border-slate-200 p-3 rounded-xl font-bold" required>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-2 text-slate-600">Page Content</label>
                <textarea id="summernote" name="page_content"><?php echo $page['page_content']; ?></textarea>
            </div>
            <button type="submit" name="update_page" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-lg">Update Changes</button>
        </form>
    </div>

    <script>
      $('#summernote').summernote({
        height: 300
      });
    </script>
</body>
</html>