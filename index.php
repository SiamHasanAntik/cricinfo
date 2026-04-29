<?php 
include 'header.php'; 
include 'config.php'; 

/**
 * ডাটাবেস থেকে ফুটার, নিউজ এবং সাইডবার ডাটা নিয়ে আসা
 */
$footer_query = mysqli_query($conn, "SELECT * FROM footer_settings WHERE id=1");
$f = mysqli_fetch_assoc($footer_query);

// কমা সেপারেটেড স্ট্রিং থেকে অ্যারে করার ফাংশন (সাইডবার লিংকের জন্য)
function getArray($str) {
    return !empty($str) ? array_map('trim', explode(',', $str)) : [];
}

/**
 * লাইভ, আপকামিং এবং শেষ হওয়া (End) সব ম্যাচ কুয়েরি
 */
$query = "SELECT m.*, t1.team_short_name as t1_short, t1.team_logo as t1_logo, 
                 t2.team_short_name as t2_short, t2.team_logo as t2_logo 
          FROM live_matches m 
          LEFT JOIN teams t1 ON m.team1_id = t1.id 
          LEFT JOIN teams t2 ON m.team2_id = t2.id 
          ORDER BY FIELD(m.match_type, 'live', 'upcoming', 'end'), m.id DESC";

$result = mysqli_query($conn, $query);

/**
 * নতুন নিউজ কুয়েরি (news টেবিল থেকে)
 */
$news_result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<main class="max-w-7xl mx-auto px-2 md:px-4 py-6 bg-transparent dark:bg-transparent min-h-screen">
    
    <section class="bg-white dark:bg-[#1a1e26] overflow-hidden shadow-sm rounded-2xl mb-8 border border-slate-200 dark:border-gray-800 transition-colors duration-300">
        <div class="flex items-center bg-slate-50 dark:bg-[#242933] px-5 py-3 border-b border-slate-200 dark:border-gray-700">
            <span class="text-[10px] font-black text-red-500 animate-pulse uppercase tracking-[2px] flex items-center">
                <i class="fa-solid fa-circle text-[6px] mr-2"></i> Matches Overview
            </span>
        </div>
        
        <div class="flex overflow-x-auto no-scrollbar p-5 space-x-5">
            <?php 
            if(mysqli_num_rows($result) > 0): 
                while($row = mysqli_fetch_assoc($result)): 
                    $logo1_path = "uploads/" . $row['t1_logo'];
                    $logo2_path = "uploads/" . $row['t2_logo'];

                    $logo1 = (!empty($row['t1_logo']) && file_exists($logo1_path)) 
                             ? $logo1_path 
                             : "https://via.placeholder.com/48?text=" . ($row['t1_short'] ?? 'T1');
                             
                    $logo2 = (!empty($row['t2_logo']) && file_exists($logo2_path)) 
                             ? $logo2_path 
                             : "https://via.placeholder.com/48?text=" . ($row['t2_short'] ?? 'T2');

                    // স্ট্যাটাস লজিক
                    $match_type = strtolower($row['match_type'] ?? 'upcoming');
                ?>
                <a href="match_details.php?id=<?= $row['id'] ?>" class="min-w-[320px] bg-white dark:bg-[#242933] rounded-2xl p-5 border border-slate-200 dark:border-gray-700 hover:border-blue-500 dark:hover:border-blue-500 transition-all cursor-pointer group shadow-sm block">
                    <div class="flex justify-between items-center text-[10px] text-slate-500 dark:text-gray-400 font-bold uppercase mb-4 tracking-wider">
                        <span class="truncate pr-2"><?= htmlspecialchars($row['match_title']) ?> • <?= htmlspecialchars($row['venue']) ?></span>
                        
                        <?php if($match_type == 'live'): ?>
                            <span class="text-red-500 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-ping"></span> LIVE
                            </span>
                        <?php elseif($match_type == 'end'): ?>
                            <span class="text-slate-400 flex items-center gap-1">
                                <i class="fa-solid fa-check-circle"></i> FINISHED
                            </span>
                        <?php else: ?>
                            <span class="text-blue-500 flex items-center gap-1">
                                <i class="fa-regular fa-clock"></i> UPCOMING
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <img src="<?= $logo1 ?>" class="w-7 h-7 rounded shadow-sm object-contain bg-slate-50 p-1" alt="Logo">
                                <span class="font-black text-slate-800 dark:text-slate-100 text-sm tracking-wide uppercase"><?= htmlspecialchars($row['t1_short'] ?? 'T1') ?></span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="font-black text-slate-900 dark:text-slate-100 text-lg"><?= htmlspecialchars($row['team1_score'] ?: '0/0') ?></span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <img src="<?= $logo2 ?>" class="w-7 h-7 rounded shadow-sm object-contain bg-slate-50 p-1" alt="Logo">
                                <span class="font-black text-slate-800 dark:text-slate-100 text-sm tracking-wide uppercase"><?= htmlspecialchars($row['t2_short'] ?? 'T2') ?></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <?php 
                                // এখানে team2_overs ব্যবহার করা হয়েছে যা আপনার ডাটাবেস কলামের সাথে মিলবে
                                $display_overs = $row['team2_overs'] ?: ($row['team1_overs'] ?: '0.0');
                                ?>
                                <?php if(!empty($row['target']) && $row['target'] != '0'): ?>
                                    <span class="text-[10px] font-bold text-slate-400 italic">(<?= htmlspecialchars($display_overs) ?> ov, T:<?= htmlspecialchars($row['target']) ?>)</span>
                                <?php else: ?>
                                    <span class="text-[10px] font-bold text-slate-400 italic">(<?= htmlspecialchars($display_overs) ?> ov)</span>
                                <?php endif; ?>
                                <span class="font-black text-slate-900 dark:text-slate-100 text-lg"><?= htmlspecialchars($row['team2_score'] ?: '0/0') ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-3 border-t border-slate-100 dark:border-gray-700/50 text-[11px] <?= $match_type == 'end' ? 'text-slate-400' : 'text-blue-600 dark:text-blue-400' ?> font-bold italic">
                        <?= htmlspecialchars($row['match_status'] ?: 'Updating match details...') ?>
                    </div>

                    <div class="flex space-x-4 mt-3">
                        <span class="text-[9px] font-black text-slate-400 uppercase hover:text-blue-600 dark:hover:text-white transition">Schedule</span>
                        <span class="text-[9px] font-black text-slate-400 uppercase hover:text-blue-600 dark:hover:text-white transition">Scorecard</span>
                    </div>
                </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-slate-400 text-xs font-bold p-4 italic uppercase">No matches available right now.</div>
            <?php endif; ?>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="hidden lg:block lg:col-span-2">
            <div class="bg-white dark:bg-[#1a1e26] rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-gray-800 sticky top-24">
                <h3 class="text-[10px] font-black uppercase text-slate-400 dark:text-gray-500 mb-5 tracking-[2px]">Quick Links</h3>
                <ul class="space-y-5 text-[11px] font-black uppercase italic text-slate-600 dark:text-gray-400">
                    <?php 
                    $q_links = getArray($f['quick_links']);
                    foreach($q_links as $link): 
                    ?>
                    <li>
                        <a href="all_news.php?query=<?= urlencode($link) ?>" class="hover:text-blue-600 dark:hover:text-blue-400 flex items-center transition group">
                            <i class="fa-solid fa-bolt mr-3 text-blue-400 group-hover:scale-125 transition"></i> <?= htmlspecialchars($link) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-8">
            <?php 
            if(mysqli_num_rows($news_result) > 0): 
                while($news = mysqli_fetch_assoc($news_result)): 
            ?>
            <a href="full_news.php?id=<?= $news['id'] ?>" class="block bg-white dark:bg-[#1a1e26] rounded-[2rem] overflow-hidden shadow-sm border border-slate-100 dark:border-gray-800 group transition-all mb-8">
                <div class="relative overflow-hidden aspect-video">
                    <img src="<?= htmlspecialchars($news['image'] ?: 'https://via.placeholder.com/800x450') ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="News">
                    <div class="absolute top-5 left-5 bg-blue-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase italic shadow-xl">
                        <?= htmlspecialchars($news['tag'] ?: 'Hot News') ?>
                    </div>
                </div>
                <div class="p-8">
                    <h1 class="text-2xl md:text-3xl font-black text-slate-800 dark:text-slate-100 leading-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition italic uppercase">
                        <?= htmlspecialchars($news['title']) ?>
                    </h1>
                    <p class="text-slate-500 dark:text-gray-400 mt-4 text-sm leading-relaxed font-medium line-clamp-3">
                        <?= htmlspecialchars($news['description']) ?>
                    </p>
                </div>
            </a>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="bg-white dark:bg-[#1a1e26] rounded-3xl p-12 text-center text-slate-400 font-bold uppercase italic border border-dashed border-slate-200 dark:border-gray-700">
                No recent stories available.
            </div>
            <?php endif; ?>
        </div>

        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white dark:bg-[#1a1e26] rounded-2xl shadow-sm p-6 border border-slate-100 dark:border-gray-800">
                <h3 class="text-[10px] font-black uppercase text-slate-800 dark:text-slate-100 border-b border-slate-50 dark:border-gray-700 pb-4 mb-5 tracking-[2px]">Trending Series</h3>
                <div class="space-y-3">
                    <?php 
                    $k_series = getArray($f['key_series']);
                    foreach($k_series as $key => $series): 
                        $isFirst = ($key === 0);
                    ?>
                    <a href="series.php?name=<?= urlencode($series) ?>" class="block text-[11px] font-black uppercase italic pl-4 py-3 transition rounded-xl <?= $isFirst ? 'border-l-4 border-blue-600 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400' : 'hover:bg-slate-50 dark:hover:bg-gray-800 text-slate-500 dark:text-gray-400' ?>">
                        <?= htmlspecialchars($series) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    body { @apply bg-white dark:bg-[#0f172a]; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<?php include 'footer.php'; ?>