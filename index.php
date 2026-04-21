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
 * লাইভ ম্যাচ কুয়েরি
 */
$query = "SELECT m.*, t1.team_short_name as t1_short, t1.team_logo as t1_logo, 
                 t2.team_short_name as t2_short, t2.team_logo as t2_logo 
          FROM live_matches m 
          LEFT JOIN teams t1 ON m.team1_id = t1.id 
          LEFT JOIN teams t2 ON m.team2_id = t2.id 
          ORDER BY m.id DESC";

$result = mysqli_query($conn, $query);

/**
 * নতুন নিউজ কুয়েরি (news টেবিল থেকে)
 */
$news_result = mysqli_query($conn, "SELECT * FROM news ORDER BY id DESC");

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}
?>

<main class="max-w-7xl mx-auto px-2 md:px-4">
    
    <section class="bg-[#1a1e26] overflow-hidden shadow-lg rounded-xl mb-6">
        <div class="flex items-center bg-[#242933] px-4 py-2 border-b border-gray-700">
            <span class="text-[10px] font-black text-red-500 animate-pulse uppercase tracking-[2px] flex items-center">
                <i class="fa-solid fa-circle text-[6px] mr-2"></i> Live Matches
            </span>
        </div>
        
        <div class="flex overflow-x-auto no-scrollbar p-4 space-x-4">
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
                ?>
                <a href="match_details.php?id=<?= $row['id'] ?>" class="min-w-[300px] bg-[#242933] rounded-xl p-4 border border-gray-700 hover:border-blue-500 transition-all cursor-pointer group shadow-sm block">
                    <div class="flex justify-between items-center text-[10px] text-gray-400 font-bold uppercase mb-3 tracking-wider">
                        <span><?= htmlspecialchars($row['match_title']) ?> • <?= htmlspecialchars($row['venue']) ?></span>
                        <span class="text-blue-400 animate-pulse">Live</span>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <img src="<?= $logo1 ?>" 
                                     onerror="this.src='https://via.placeholder.com/24'"
                                     class="w-6 h-6 rounded shadow-sm object-contain bg-white p-0.5" alt="Logo">
                                <span class="font-black text-slate-100 text-sm tracking-wide"><?= htmlspecialchars($row['t1_short'] ?? 'T1') ?></span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="font-black text-slate-100 text-base"><?= htmlspecialchars($row['team1_score']) ?></span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <img src="<?= $logo2 ?>" 
                                     onerror="this.src='https://via.placeholder.com/24'"
                                     class="w-6 h-6 rounded shadow-sm object-contain bg-white p-0.5" alt="Logo">
                                <span class="font-black text-slate-100 text-sm tracking-wide"><?= htmlspecialchars($row['t2_short'] ?? 'T2') ?></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <?php if(!empty($row['target'])): ?>
                                    <span class="text-[10px] font-bold text-gray-500 italic">(<?= htmlspecialchars($row['overs']) ?> ov, T:<?= htmlspecialchars($row['target']) ?>)</span>
                                <?php else: ?>
                                    <span class="text-[10px] font-bold text-gray-500 italic">(<?= htmlspecialchars($row['overs']) ?> ov)</span>
                                <?php endif; ?>
                                <span class="font-black text-slate-100 text-base"><?= htmlspecialchars($row['team2_score']) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-gray-700/50 text-[11px] text-blue-400 font-bold italic group-hover:text-blue-300">
                        <?= htmlspecialchars($row['match_status'] ?: 'Match in progress...') ?>
                    </div>

                    <div class="flex space-x-4 mt-2">
                        <span class="text-[10px] font-black text-gray-500 uppercase hover:text-white transition">Schedule</span>
                        <span class="text-[10px] font-black text-gray-500 uppercase hover:text-white transition">Scorecard</span>
                    </div>
                </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-gray-500 text-xs font-bold p-2 italic uppercase">No live matches available.</div>
            <?php endif; ?>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="hidden lg:block lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100 sticky top-24">
                <h3 class="text-[10px] font-black uppercase text-slate-400 mb-4 tracking-[2px]">Quick Links</h3>
                <ul class="space-y-4 text-xs font-black uppercase italic text-slate-600">
                    <?php 
                    $q_links = getArray($f['quick_links']);
                    foreach($q_links as $link): 
                    ?>
                    <li>
                        <a href="all_news.php?query=<?= urlencode($link) ?>" class="hover:text-blue-600 flex items-center cursor-pointer transition">
                            <i class="fa-solid fa-bolt mr-3 text-blue-400"></i> <?= htmlspecialchars($link) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-6">
            <?php 
            if(mysqli_num_rows($news_result) > 0): 
                while($news = mysqli_fetch_assoc($news_result)): 
            ?>
            <a href="full_news.php?id=<?= $news['id'] ?>" class="block bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100 group cursor-pointer mb-6">
                <div class="relative overflow-hidden">
                    <img src="<?= htmlspecialchars($news['image'] ?: 'https://via.placeholder.com/800x450') ?>" class="w-full h-72 object-cover group-hover:scale-105 transition duration-500" alt="News">
                    <div class="absolute top-4 left-4 bg-blue-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase italic shadow-lg">
                        <?= htmlspecialchars($news['tag'] ?: 'Featured') ?>
                    </div>
                </div>
                <div class="p-6 md:p-8">
                    <h1 class="text-2xl md:text-3xl font-black text-slate-800 leading-tight group-hover:text-blue-600 transition italic uppercase">
                        <?= htmlspecialchars($news['title']) ?>
                    </h1>
                    <p class="text-slate-500 mt-4 text-sm leading-relaxed font-medium line-clamp-3">
                        <?= htmlspecialchars($news['description']) ?>
                    </p>
                </div>
            </a>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="bg-white rounded-3xl p-8 text-center text-slate-400 font-bold uppercase italic border border-dashed">
                No news posts found in database.
            </div>
            <?php endif; ?>
        </div>

        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-5 border border-slate-100">
                <h3 class="text-[10px] font-black uppercase text-slate-800 border-b border-slate-50 pb-3 mb-4 tracking-[2px]">Key Series</h3>
                <div class="space-y-2">
                    <?php 
                    $k_series = getArray($f['key_series']);
                    foreach($k_series as $key => $series): 
                        $isFirst = ($key === 0);
                    ?>
                    <a href="series.php?name=<?= urlencode($series) ?>" class="block text-[11px] font-black uppercase italic pl-3 py-2 transition cursor-pointer <?= $isFirst ? 'border-l-4 border-blue-600 bg-blue-50 text-blue-700' : 'hover:bg-slate-50 text-slate-500' ?>">
                        <?= htmlspecialchars($series) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<?php include 'footer.php'; ?> </body>
</html>