<?php
include 'config.php';
$footer_res = mysqli_query($conn, "SELECT * FROM footer_settings LIMIT 1");
$f = mysqli_fetch_assoc($footer_res);

// কমা দিয়ে সেপারেট করা টেক্সটকে অ্যারেতে রূপান্তর করার ফাংশন
function stringToArray($str) {
    return array_map('trim', explode(',', $str));
}
?>

<footer class="bg-[#1a1e26] text-gray-400 py-12 mt-10 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <i class="fa-solid fa-quote-right text-3xl text-gray-600 mb-4"></i>
            <h2 class="text-white text-xl md:text-2xl font-bold italic max-w-3xl mx-auto">
                "<?= $f['quote_text'] ?>"
            </h2>
            <p class="mt-3 text-sm font-medium text-gray-500 uppercase tracking-widest">
                <?= $f['quote_author'] ?>
            </p>
            <div class="flex justify-center space-x-4 mt-4 text-xs font-bold uppercase">
                <a href="#" class="hover:text-white">Share</a>
                <span>•</span>
                <a href="#" class="hover:text-white">See All</a>
            </div>
        </div>

        <hr class="border-gray-800 mb-10">

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 text-sm">
            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter">Key Series</h3>
                <ul class="space-y-2">
                    <?php foreach(stringToArray($f['key_series']) as $item): ?>
                        <li><a href="#" class="hover:text-white"><?= $item ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter">Quick Links</h3>
                <ul class="space-y-2">
                    <?php foreach(stringToArray($f['quick_links']) as $item): ?>
                        <li><a href="#" class="hover:text-white"><?= $item ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter">Follow Us</h3>
                <ul class="space-y-2">
                    <?php foreach(stringToArray($f['social_links']) as $item): ?>
                        <li><a href="#" class="hover:text-white"><?= $item ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter">Apps</h3>
                <ul class="space-y-2">
                    <?php foreach(stringToArray($f['apps_links']) as $item): ?>
                        <li><a href="#" class="hover:text-white"><?= $item ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-black uppercase text-xs mb-4 tracking-tighter">ESPN Sites</h3>
                <ul class="space-y-2">
                    <?php foreach(stringToArray($f['espn_sites']) as $item): ?>
                        <li><a href="#" class="hover:text-white"><?= $item ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center text-[11px] font-bold uppercase tracking-widest text-gray-600">
            <div class="flex space-x-4 mb-4 md:mb-0">
                <a href="#" class="hover:text-white">Terms of Use</a>
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Feedback</a>
            </div>
            <div><?= $f['copyright_text'] ?></div>
        </div>
    </div>
</footer>