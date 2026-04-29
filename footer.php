<?php
include 'config.php';
$footer_res = mysqli_query($conn, "SELECT * FROM footer_settings LIMIT 1");
$f = mysqli_fetch_assoc($footer_res);

// ক্যাটাগরি অনুযায়ী লিঙ্ক তুলে আনার ফাংশন
function getFooterLinks($conn, $category) {
    return mysqli_query($conn, "SELECT * FROM footer_links WHERE category='$category' ORDER BY sort_order ASC");
}
?>

<footer class="bg-[#1a1e26] text-gray-400 py-12 mt-10 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <i class="fa-solid fa-quote-right text-3xl text-gray-600 mb-4"></i>
            <h2 class="text-white text-xl md:text-2xl font-bold italic max-w-3xl mx-auto">"<?= $f['quote_text'] ?>"</h2>
            <p class="mt-3 text-sm font-medium text-gray-500 uppercase tracking-widest"><?= $f['quote_author'] ?></p>
        </div>

        <hr class="border-gray-800 mb-10">

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 text-sm">
            <?php 
            $sections = ['Key Series', 'Quick Links', 'Follow Us', 'Apps', 'ESPN Sites'];
            foreach($sections as $section): 
            ?>
            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter"><?= $section ?></h3>
                <ul class="space-y-2">
                    <?php 
                    $links = getFooterLinks($conn, $section);
                    while($row = mysqli_fetch_assoc($links)): 
                    ?>
                        <li><a href="<?= $row['link'] ?>" class="hover:text-white transition"><?= $row['title'] ?></a></li>
                    <?php endwhile; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center text-[11px] font-bold uppercase tracking-widest text-gray-600">
            <div class="flex space-x-4 mb-4 md:mb-0">
                <a href="#" class="hover:text-white text-[#888b90]">Terms of Use</a>
                <a href="#" class="hover:text-white text-[#888b90]">Privacy Policy</a>
                <a href="#" class="hover:text-white text-[#888b90]">Feedback</a>
            </div>
            <div><?= $f['copyright_text'] ?></div>
        </div>
    </div>
</footer>