<?php
include 'config.php';
$message = "";

if (isset($_POST['save_page'])) {
    $title = mysqli_real_escape_string($conn, $_POST['page_title']);
    $content = mysqli_real_escape_string($conn, $_POST['page_content']);
    // স্লাগ তৈরি করা (টাইটেল থেকে লিঙ্ক তৈরি)
    $slug = strtolower(str_replace(' ', '-', $title));

    $sql = "INSERT INTO pages (page_title, page_slug, page_content) VALUES ('$title', '$slug', '$content')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-green-500 text-white p-3 rounded mb-4'>Page Created Successfully!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6">Create New Page</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block font-bold mb-2">Page Title</label>
                <input type="text" name="page_title" class="w-full border p-3 rounded" placeholder="e.g. IPL 2026" required>
            </div>
            <div class="mb-4">
                <label class="block font-bold mb-2">Page Content</label>
                <textarea id="summernote" name="page_content"></textarea>
            </div>
            <button type="submit" name="save_page" class="bg-blue-600 text-white px-6 py-2 rounded font-bold">Publish Page</button>
        </form>
    </div>

    <script>
      $('#summernote').summernote({
        placeholder: 'Write your content here...',
        height: 300
      });
    </script>
</body>
</html>