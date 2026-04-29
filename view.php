<?php
include 'config.php';
include 'header.php'; 

$page = null; // শুরুতে নাল সেট করে রাখা

if (isset($_GET['slug'])) {
    $slug = mysqli_real_escape_string($conn, $_GET['slug']);
    $query = mysqli_query($conn, "SELECT * FROM pages WHERE page_slug = '$slug'");
    if(mysqli_num_rows($query) > 0) {
        $page = mysqli_fetch_assoc($query);
    }
}
?>

<main class="max-w-7xl mx-auto px-4 mt-10">
    <?php if ($page): ?>
        <div class="bg-white p-8 rounded-xl shadow-lg dark:bg-gray-800 dark:text-white">
            <h1 class="text-4xl font-black mb-6 uppercase italic"><?php echo $page['page_title']; ?></h1>
            <hr class="mb-6 border-gray-100 dark:border-gray-700">
            
            <div class="prose max-w-none dark:prose-invert">
                <?php echo $page['page_content']; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white p-20 rounded-xl shadow-lg text-center dark:bg-gray-800 dark:text-white">
            <h1 class="text-2xl font-bold text-red-500">Page Not Found!</h1>
            <p class="text-gray-500 mt-2">Please select a valid menu or provide a slug in the URL.</p>
            <a href="index.php" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">Back to Home</a>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>