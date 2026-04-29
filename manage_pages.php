<?php
include 'config.php';

// পেজ ডিলিট করার লজিক
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM pages WHERE id=$id");
    header("Location: manage_pages.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM pages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Pages - Admin</title>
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
        <div class="max-w-5xl mx-auto">
            <header class="mb-10 text-center md:text-left">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Content <span class="text-blue-600">Manager</span></h1>
                <p class="text-slate-500 font-medium">View, edit, or remove your dynamic pages.</p>
            </header>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 border-b border-slate-100 pb-6">
                    <h2 class="text-xl font-black text-slate-700 uppercase tracking-widest flex items-center mb-4 md:mb-0">
                        <i class="fa fa-file-alt mr-3 text-blue-600"></i> All Published Pages
                    </h2>
                    <a href="add_page.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-100 active:scale-95">
                        <i class="fa fa-plus mr-2"></i> Add New Page
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-2">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-4">
                                <th class="pb-4 pl-4">ID</th>
                                <th class="pb-4">Page Title</th>
                                <th class="pb-4">Slug / Link</th>
                                <th class="pb-4 text-right pr-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-bold text-slate-600">
                            <?php if(mysqli_num_rows($query) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($query)): ?>
                                <tr class="bg-slate-50/50 hover:bg-white hover:shadow-md border border-transparent hover:border-slate-200 transition-all duration-200 rounded-2xl">
                                    <td class="py-5 pl-4 text-slate-400 rounded-l-2xl">#<?php echo $row['id']; ?></td>
                                    <td class="py-5">
                                        <span class="text-slate-800"><?php echo $row['page_title']; ?></span>
                                    </td>
                                    <td class="py-5">
                                        <code class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-blue-600 text-[11px] font-mono shadow-sm">
                                            view.php?slug=<?php echo $row['page_slug']; ?>
                                        </code>
                                    </td>
                                    <td class="py-5 text-right pr-4 rounded-r-2xl space-x-1">
                                        <a href="view.php?slug=<?php echo $row['page_slug']; ?>" target="_blank" title="View Page" 
                                           class="inline-flex items-center justify-center w-9 h-9 text-emerald-500 hover:bg-emerald-500 hover:text-white rounded-xl transition-colors">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <a href="edit_page.php?id=<?php echo $row['id']; ?>" title="Edit Page" 
                                           class="inline-flex items-center justify-center w-9 h-9 text-blue-500 hover:bg-blue-500 hover:text-white rounded-xl transition-colors">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this page?')" title="Delete Page" 
                                           class="inline-flex items-center justify-center w-9 h-9 text-red-500 hover:bg-red-500 hover:text-white rounded-xl transition-colors">
                                            <i class="fa fa-trash text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-20 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <i class="fa fa-folder-open text-4xl mb-4 opacity-20"></i>
                                            <p class="italic">No pages found. Start by creating one!</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>