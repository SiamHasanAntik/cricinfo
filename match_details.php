<?php 
include 'header.php'; 
include 'config.php'; 

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$match_id = (int)$_GET['id'];

/**
 * ম্যাচ এবং টিমের লোগো ডাটা রিট্রিভ করা
 */
$match_query = "SELECT m.*, 
                t1.team_full_name as t1_full, t1.team_short_name as t1_short, t1.team_logo as t1_logo,
                t2.team_full_name as t2_full, t2.team_short_name as t2_short, t2.team_logo as t2_logo
                FROM live_matches m
                LEFT JOIN teams t1 ON m.team1_id = t1.id
                LEFT JOIN teams t2 ON m.team2_id = t2.id
                WHERE m.id = $match_id";

$match_res = mysqli_query($conn, $match_query);
$match = mysqli_fetch_assoc($match_res);

if(!$match) {
    echo "<div class='p-10 text-center font-bold text-red-500'>Match not found!</div>";
    exit();
}

function get_team_logo($logo_name, $short_name) {
    $path = "uploads/" . $logo_name;
    if (!empty($logo_name) && file_exists($path)) {
        return $path;
    }
    return "https://via.placeholder.com/48?text=" . ($short_name ?? 'Team');
}

function calc_rr($score_str, $overs) {
    $parts = explode('/', $score_str);
    $runs = (float)($parts[0] ?? 0);
    $overs = (float)$overs;
    return ($overs > 0) ? number_format($runs / $overs, 2) : '0.00';
}
?>

<main class="max-w-5xl mx-auto px-4 py-8">
    <div class="bg-[#1d1e1f] rounded-t-3xl p-6 text-white shadow-xl">
        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-4 border-b border-gray-700 pb-2">
            <?= htmlspecialchars($match['match_title']) ?> • <?= htmlspecialchars($match['venue']) ?> • 2026
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="flex justify-between items-center bg-[#2b2c2d] p-4 rounded-2xl border border-gray-700 shadow-inner">
                <div class="flex items-center space-x-4">
                    <img src="<?= get_team_logo($match['t1_logo'], $match['t1_short']) ?>" class="w-12 h-12 object-contain bg-white rounded-full p-1 border border-gray-600">
                    <div>
                        <h2 class="text-xl font-black italic uppercase tracking-tighter"><?= htmlspecialchars($match['t1_short']) ?></h2>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-black tracking-tighter text-blue-400"><?= htmlspecialchars($match['team1_score']) ?></div>
                    <p class="text-[10px] font-bold text-gray-500 italic"><?= $match['team1_overs'] ?> OV • RR: <?= calc_rr($match['team1_score'], $match['team1_overs']) ?></p>
                </div>
            </div>

            <div class="flex justify-between items-center bg-[#2b2c2d] p-4 rounded-2xl border border-gray-700 shadow-inner">
                <div class="flex items-center space-x-4">
                    <img src="<?= get_team_logo($match['t2_logo'], $match['t2_short']) ?>" class="w-12 h-12 object-contain bg-white rounded-full p-1 border border-gray-600">
                    <div>
                        <h2 class="text-xl font-black italic uppercase tracking-tighter"><?= htmlspecialchars($match['t2_short']) ?></h2>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-black tracking-tighter text-red-500"><?= htmlspecialchars($match['team2_score']) ?></div>
                    <p class="text-[10px] font-bold text-gray-500 italic"><?= $match['team2_overs'] ?> OV (Target: <?= $match['target'] ?>)</p>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <span class="bg-blue-600/20 text-blue-400 px-4 py-1.5 rounded-full text-xs font-black italic border border-blue-500/30">
                <?= htmlspecialchars($match['match_status']) ?>
            </span>
        </div>
    </div>

    <div class="flex bg-white border-x border-b border-gray-200 px-6 py-1 space-x-6 mb-8 shadow-sm">
        <button class="py-3 border-b-4 border-blue-600 text-blue-600 font-black text-[11px] uppercase">Full Scorecard</button>
        <button class="py-3 text-gray-400 font-bold text-[11px] uppercase">Commentary</button>
        <button class="py-3 text-gray-400 font-bold text-[11px] uppercase">Match Info</button>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden mb-10">
        <div class="bg-gray-100 px-6 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-xs font-black text-gray-800 uppercase italic"><?= htmlspecialchars($match['t1_full']) ?> Batting</h3>
            <span class="text-[10px] font-bold text-gray-500 italic"><?= htmlspecialchars($match['team1_score']) ?> (<?= $match['team1_overs'] ?> Ov)</span>
        </div>
        <?php render_batting_table($conn, $match_id, $match['team1_id']); ?>
        
        <div class="bg-gray-50 px-6 py-2 border-t border-b border-gray-100">
            <h4 class="text-[10px] font-black text-gray-400 uppercase italic">Bowling: <?= htmlspecialchars($match['t2_short']) ?></h4>
        </div>
        <?php render_bowling_table($conn, $match_id, $match['team2_id']); ?>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
        <div class="bg-gray-100 px-6 py-3 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-xs font-black text-gray-800 uppercase italic"><?= htmlspecialchars($match['t2_full']) ?> Batting</h3>
            <span class="text-[10px] font-bold text-gray-500 italic"><?= htmlspecialchars($match['team2_score']) ?> (<?= $match['team2_overs'] ?> Ov)</span>
        </div>
        <?php render_batting_table($conn, $match_id, $match['team2_id']); ?>
        
        <div class="bg-gray-50 px-6 py-2 border-t border-b border-gray-100">
            <h4 class="text-[10px] font-black text-gray-400 uppercase italic">Bowling: <?= htmlspecialchars($match['t1_short']) ?></h4>
        </div>
        <?php render_bowling_table($conn, $match_id, $match['team1_id']); ?>
    </div>
</main>

<?php
/**
 * ব্যাটিং টেবিল রেন্ডারার
 */
function render_batting_table($conn, $match_id, $team_id) {
    // শুধুমাত্র ঐ টিমের ব্যাটসম্যানদের কুয়েরি করা
    $query = "SELECT * FROM match_scorecard 
              WHERE match_id = $match_id 
              AND team_id = $team_id 
              AND player_role = 'batsman'";
              
    $result = mysqli_query($conn, $query);
    
    echo '<table class="w-full text-left border-collapse">
            <thead><tr class="text-[10px] font-black text-gray-400 uppercase border-b border-gray-100">
                <th class="px-6 py-4 w-1/2">Batting</th>
                <th class="px-4 py-4 text-center">R</th>
                <th class="px-4 py-4 text-center">B</th>
                <th class="px-4 py-4 text-center">4s</th>
                <th class="px-4 py-4 text-center">6s</th>
                <th class="px-4 py-4 text-center">SR</th>
            </tr></thead><tbody class="divide-y divide-gray-50">';
    
    if(mysqli_num_rows($result) > 0) {
        while($p = mysqli_fetch_assoc($result)) {
            $sr = ($p['balls'] > 0) ? number_format(($p['runs'] / $p['balls']) * 100, 2) : '0.00';
            echo "<tr class='hover:bg-blue-50/30 transition'>
                    <td class='px-6 py-3'>
                        <div class='text-sm font-black text-blue-700'>".htmlspecialchars($p['player_name'])."</div>
                        <div class='text-[10px] text-gray-400 font-bold italic'>".($p['is_out'] ? htmlspecialchars($p['out_type']) : 'not out')."</div>
                    </td>
                    <td class='px-4 py-3 text-center font-black text-sm'>{$p['runs']}</td>
                    <td class='px-4 py-3 text-center font-bold text-gray-500 text-sm'>{$p['balls']}</td>
                    <td class='px-4 py-3 text-center font-bold text-gray-500 text-sm'>{$p['fours']}</td>
                    <td class='px-4 py-3 text-center font-bold text-gray-500 text-sm'>{$p['sixes']}</td>
                    <td class='px-4 py-3 text-center font-bold text-gray-400 text-[11px]'>$sr</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='px-6 py-6 text-center text-gray-400 text-xs italic font-bold'>No batting records available</td></tr>";
    }
    echo '</tbody></table>';
}

/**
 * বোলিং টেবিল রেন্ডারার
 */
function render_bowling_table($conn, $match_id, $team_id) {
    // শুধুমাত্র ঐ টিমের বোলারদের কুয়েরি করা (যাতে পাকিস্তান ব্যাটিং করলে বাংলাদেশের বোলার আসে)
    $query = "SELECT * FROM match_scorecard 
              WHERE match_id = $match_id 
              AND team_id = $team_id 
              AND player_role = 'bowler'";
              
    $result = mysqli_query($conn, $query);
    
    echo '<table class="w-full text-left border-collapse bg-gray-50/20">
            <thead><tr class="text-[9px] font-black text-gray-400 uppercase border-b border-gray-100">
                <th class="px-6 py-3 w-1/2">Bowling</th>
                <th class="px-4 py-3 text-center">O</th>
                <th class="px-4 py-3 text-center">M</th>
                <th class="px-4 py-3 text-center">R</th>
                <th class="px-4 py-3 text-center">W</th>
                <th class="px-4 py-3 text-center">ECON</th>
            </tr></thead><tbody class="divide-y divide-gray-50">';
    
    if(mysqli_num_rows($result) > 0) {
        while($b = mysqli_fetch_assoc($result)) {
            $overs = (float)$b['bowling_overs'];
            $runs = (int)$b['bowling_runs'];
            $econ = ($overs > 0) ? number_format($runs / $overs, 2) : '0.00';
            
            echo "<tr class='hover:bg-red-50/30 transition'>
                    <td class='px-6 py-3 text-sm font-black text-slate-800 uppercase italic'>".htmlspecialchars($b['player_name'])."</td>
                    <td class='px-4 py-3 text-center font-bold text-xs'>{$b['bowling_overs']}</td>
                    <td class='px-4 py-3 text-center font-bold text-xs'>".($b['bowling_maidens'] ?? 0)."</td>
                    <td class='px-4 py-3 text-center font-bold text-xs'>{$runs}</td>
                    <td class='px-4 py-3 text-center font-black text-red-500 text-sm'>{$b['wickets']}</td>
                    <td class='px-4 py-3 text-center font-bold text-gray-400 text-[10px]'>$econ</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='px-6 py-6 text-center text-gray-400 text-xs italic font-bold'>No bowling records available</td></tr>";
    }
    echo '</tbody></table>';
}
?>