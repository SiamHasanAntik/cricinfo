<?php
include 'config.php';

$message = "";

// --- BACKEND LOGIC: Update General Settings ---
if (isset($_POST['update_general'])) {
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $header_color = mysqli_real_escape_string($conn, $_POST['header_color']);
    $edition_text = mysqli_real_escape_string($conn, $_POST['edition_text']);
    
    if (!empty($_FILES['site_logo']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES["site_logo"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["site_logo"]["tmp_name"], $target_file)) {
            $sql = "UPDATE site_settings SET site_name='$site_name', header_color='$header_color', edition_text='$edition_text', site_logo='$file_name' WHERE id=1";
        }
    } else {
        $sql = "UPDATE site_settings SET site_name='$site_name', header_color='$header_color', edition_text='$edition_text' WHERE id=1";
    }
    mysqli_query($conn, $sql);
    $message = "<div class='bg-emerald-600 text-white p-3 rounded-xl mb-6 font-bold shadow-lg text-center'>General Settings Updated!</div>";
}

// --- BACKEND LOGIC: Add New Menu Item ---
if (isset($_POST['add_menu'])) {
    $title = mysqli_real_escape_string($conn, $_POST['menu_title']);
    $link = mysqli_real_escape_string($conn, $_POST['menu_link']);
    $order = (int)$_POST['sort_order'];
    
    mysqli_query($conn, "INSERT INTO header_options (title, link, sort_order) VALUES ('$title', '$link', '$order')");
    $message = "<div class='bg-emerald-600 text-white p-3 rounded-xl mb-6 font-bold shadow-lg text-center'>New Menu Added!</div>";
}

// --- BACKEND LOGIC: Delete Menu Item ---
if (isset($_GET['delete_menu'])) {
    $id = (int)$_GET['delete_menu'];
    mysqli_query($conn, "DELETE FROM header_options WHERE id=$id");
    header("Location: update_header.php?msg=deleted");
}

$res = mysqli_query($conn, "SELECT * FROM site_settings WHERE id=1");
$current = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Header & Menu Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen font-sans">

    <?php if(file_exists('sidebar.php')) include 'sidebar.php'; ?>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-5xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Site <span class="text-blue-600">Control Panel</span></h1>
            </header>

            <?php echo $message; ?>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
                <h2 class="text-xl font-black text-slate-700 uppercase tracking-widest mb-6 flex items-center">
                    <i class="fa fa-cog mr-3 text-blue-600"></i> General Configuration
                </h2>
                <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Site Name</label>
                            <input type="text" name="site_name" value="<?php echo $current['site_name']; ?>" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Header Color</label>
                            <input type="color" name="header_color" value="<?php echo $current['header_color']; ?>" class="w-full h-12 rounded-xl cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Edition Text</label>
                            <input type="text" name="edition_text" value="<?php echo $current['edition_text']; ?>" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold">
                        </div>
                    </div>
                    <button type="submit" name="update_general" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black uppercase text-sm hover:bg-blue-700 transition">Update Settings</button>
                </form>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <h2 class="text-xl font-black text-slate-700 uppercase tracking-widest mb-6 flex items-center">
                    <i class="fa fa-list mr-3 text-blue-600"></i> Navigation Menu Management
                </h2>

                <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <input type="text" name="menu_title" placeholder="Menu Title (e.g. IPL 2026)" class="p-3 rounded-xl border border-slate-200 font-bold text-sm" required>
                    <input type="text" name="menu_link" placeholder="Link (e.g. ipl.php)" class="p-3 rounded-xl border border-slate-200 font-bold text-sm" required>
                    <input type="number" name="sort_order" placeholder="Order" class="p-3 rounded-xl border border-slate-200 font-bold text-sm">
                    <button type="submit" name="add_menu" class="bg-emerald-600 text-white rounded-xl font-black uppercase text-xs hover:bg-emerald-700 transition">Add Menu Item</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase border-b border-slate-100">
                                <th class="pb-4">Title</th>
                                <th class="pb-4">Link</th>
                                <th class="pb-4">Order</th>
                                <th class="pb-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-bold text-slate-600">
                            <?php
                            $menus = mysqli_query($conn, "SELECT * FROM header_options ORDER BY sort_order ASC");
                            while($m = mysqli_fetch_assoc($menus)):
                            ?>
                            <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                <td class="py-4"><?php echo $m['title']; ?></td>
                                <td class="py-4 text-blue-500"><?php echo $m['link']; ?></td>
                                <td class="py-4"><?php echo $m['sort_order']; ?></td>
                                <td class="py-4 text-right">
                                    <a href="?delete_menu=<?php echo $m['id']; ?>" onclick="return confirm('Delete this item?')" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>