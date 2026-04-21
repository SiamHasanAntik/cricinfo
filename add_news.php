<?php
include 'config.php';
$msg = "";

// নিউজ ডিলিট করার লজিক
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // প্রথমে ইমেজ পাথটা নিয়ে নিচ্ছি যাতে সার্ভার থেকে ফাইল ডিলিট করা যায়
    $res = mysqli_query($conn, "SELECT image FROM news WHERE id = $id");
    $row = mysqli_fetch_assoc($res);
    if($row && !empty($row['image']) && file_exists($row['image'])){
        unlink($row['image']); // ইমেজ ডিলিট
    }

    $delete_sql = "DELETE FROM news WHERE id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        $msg = "<div class='bg-red-500 text-white p-3 rounded-xl mb-5 animate-pulse'>News Deleted Successfully!</div>";
    }
}

// নিউজ পোস্ট করার লজিক
if (isset($_POST['post_news'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['desc']);
    $tag = mysqli_real_escape_string($conn, $_POST['tag']);
    
    $image_path = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $image_path = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_path);
    }

    $sql = "INSERT INTO news (title, description, image, tag) VALUES ('$title', '$desc', '$image_path', '$tag')";
    
    if (mysqli_query($conn, $sql)) {
        $msg = "<div class='bg-green-500 text-white p-3 rounded-xl mb-5'>News Added Successfully!</div>";
    } else {
        $msg = "<div class='bg-red-500 text-white p-3 rounded-xl mb-5'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// সব নিউজ রিড করার কুয়েরি
$news_list = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage News | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen">
    <?php include 'sidebar.php'; ?>
    
    <main class="flex-1 p-6 md:p-10">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-black mb-6 uppercase tracking-tight">Manage <span class="text-blue-600">News Portal</span></h1>
            
            <?= $msg ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <section>
                    <h2 class="text-xs font-black uppercase text-slate-400 mb-4 tracking-widest">Add New Post</h2>
                    <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-[2rem] shadow-sm border space-y-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400">News Title</label>
                            <input type="text" name="title" class="w-full border p-3 rounded-xl font-bold bg-slate-50 focus:outline-blue-500" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400">Tag</label>
                                <input type="text" name="tag" placeholder="Featured" class="w-full border p-3 rounded-xl font-bold bg-slate-50">
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-slate-400">Image</label>
                                <input type="file" name="image" class="text-[10px] mt-2">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-slate-400">Description</label>
                            <textarea name="desc" rows="4" class="w-full border p-3 rounded-xl font-bold bg-slate-50" required></textarea>
                        </div>
                        <button type="submit" name="post_news" class="w-full bg-blue-600 text-white font-black p-4 rounded-2xl hover:bg-black transition shadow-lg">PUBLISH NEWS</button>
                    </form>
                </section>

                <section>
                    <h2 class="text-xs font-black uppercase text-slate-400 mb-4 tracking-widest">Existing News</h2>
                    <div class="bg-white rounded-[2rem] shadow-sm border overflow-hidden">
                        <div class="max-h-[500px] overflow-y-auto p-2">
                            <?php if(mysqli_num_rows($news_list) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($news_list)): ?>
                                    <div class="flex items-center justify-between p-4 border-b last:border-0 hover:bg-slate-50 transition rounded-2xl">
                                        <div class="flex items-center space-x-3">
                                            <img src="<?= !empty($row['image']) ? $row['image'] : 'https://via.placeholder.com/50' ?>" class="w-12 h-12 rounded-xl object-cover border">
                                            <div>
                                                <h4 class="text-xs font-black text-slate-800 line-clamp-1 italic uppercase"><?= htmlspecialchars($row['title']) ?></h4>
                                                <span class="text-[9px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full font-bold"><?= htmlspecialchars($row['tag']) ?></span>
                                            </div>
                                        </div>
                                        <a href="?delete_id=<?= $row['id'] ?>" 
                                           onclick="return confirm('Are you sure you want to delete this news?')"
                                           class="text-red-100 bg-red-500 hover:bg-red-600 w-8 h-8 flex items-center justify-center rounded-xl transition shadow-md">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-center p-10 text-xs font-bold text-slate-400 uppercase italic">No news found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <style>
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</body>
</html>