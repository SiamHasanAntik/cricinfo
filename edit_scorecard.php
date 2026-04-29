<?php
include 'config.php';

if (!isset($_GET['match_id'])) {
    header("Location: manage_matches.php");
    exit();
}

$match_id = (int)$_GET['match_id'];

// ১. প্লেয়ার স্কোরকার্ডে অ্যাড করা (ব্যাটসম্যান অথবা বোলার)
if (isset($_POST['add_player'])) {
    $selected_team_id = (int)$_POST['team_id'];
    $player_name = isset($_POST['player_name']) ? mysqli_real_escape_string($conn, $_POST['player_name']) : '';
    $initial_bowler = isset($_POST['initial_bowler']) ? mysqli_real_escape_string($conn, $_POST['initial_bowler']) : '';
    
    // ম্যাচের টিম আইডিগুলো বের করা (বিপরীত টিম বের করার জন্য)
    $m_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT team1_id, team2_id FROM live_matches WHERE id = $match_id"));
    $opp_team_id = ($selected_team_id == $m_info['team1_id']) ? $m_info['team2_id'] : $m_info['team1_id'];

    // Batsman add kora
    if (!empty($player_name)) {
        $check_bat = mysqli_query($conn, "SELECT id FROM match_scorecard WHERE match_id = $match_id AND team_id = $selected_team_id AND player_name = '$player_name' AND player_role = 'batsman'");
        if (mysqli_num_rows($check_bat) == 0) {
            mysqli_query($conn, "INSERT INTO match_scorecard (match_id, team_id, player_name, out_type, is_out, player_role) 
                                VALUES ($match_id, $selected_team_id, '$player_name', 'not out', 0, 'batsman')");
        }
    } 
    
    // Bowler add kora
    if (!empty($initial_bowler)) {
        $check_bowler = mysqli_query($conn, "SELECT id FROM match_scorecard WHERE match_id = $match_id AND team_id = $opp_team_id AND player_name = '$initial_bowler' AND player_role = 'bowler'");
        if (mysqli_num_rows($check_bowler) == 0) {
            mysqli_query($conn, "INSERT INTO match_scorecard (match_id, team_id, player_name, out_type, is_out, player_role) 
                                VALUES ($match_id, $opp_team_id, '$initial_bowler', 'Bowling', 0, 'bowler')");
        }
    }
    
    header("Location: edit_scorecard.php?match_id=$match_id");
    exit();
}

// ২. মূল ম্যাচের টোটাল আপডেট (Updated to include match_status)
if (isset($_POST['update_match_total'])) {
    $t1_score = mysqli_real_escape_string($conn, $_POST['t1_score']);
    $t2_score = mysqli_real_escape_string($conn, $_POST['t2_score']);
    $t1_overs = mysqli_real_escape_string($conn, $_POST['t1_overs']);
    $t2_overs = mysqli_real_escape_string($conn, $_POST['t2_overs']);
    $target = mysqli_real_escape_string($conn, $_POST['target']);
    $status = mysqli_real_escape_string($conn, $_POST['match_status']); // New
    
    mysqli_query($conn, "UPDATE live_matches SET 
                        team1_score='$t1_score', 
                        team2_score='$t2_score', 
                        team1_overs='$t1_overs', 
                        team2_overs='$t2_overs', 
                        target='$target',
                        match_status='$status' 
                        WHERE id=$match_id");
}

// ৩. প্লেয়ারের স্ট্যাটাস আপডেট
if (isset($_POST['update_stats'])) {
    $id = (int)$_POST['stat_id'];
    $runs = (int)$_POST['runs'];
    $balls = (int)$_POST['balls'];
    $fours = (int)$_POST['fours'];
    $sixes = (int)$_POST['sixes'];
    $wickets = (int)$_POST['wickets'];
    $b_overs = mysqli_real_escape_string($conn, $_POST['b_overs']);
    $b_maidens = (int)$_POST['b_maidens'];
    $b_runs = (int)$_POST['b_runs'];
    
    $out_type_only = $_POST['out_type_only'];
    $bowled_by = $_POST['bowled_by'];
    
    if ($out_type_only == 'not out' || $out_type_only == 'Bowling') {
        $out_status = $out_type_only;
        $is_out = 0;
    } else {
        $out_status = ($bowled_by != '') ? "$out_type_only b $bowled_by" : $out_type_only;
        $is_out = 1;
    }

    mysqli_query($conn, "UPDATE match_scorecard SET 
            runs=$runs, balls=$balls, fours=$fours, sixes=$sixes, 
            wickets=$wickets, bowling_overs='$b_overs', bowling_maidens=$b_maidens, bowling_runs=$b_runs,
            out_type='$out_status', is_out=$is_out 
            WHERE id=$id");
}

// ডিলিট প্লেয়ার
if (isset($_GET['delete_stat'])) {
    $del_id = (int)$_GET['delete_stat'];
    mysqli_query($conn, "DELETE FROM match_scorecard WHERE id=$del_id");
    header("Location: edit_scorecard.php?match_id=$match_id");
    exit();
}

$match_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT m.*, t1.team_full_name as t1_name, t1.team_short_name as t1_s, t2.team_full_name as t2_name, t2.team_short_name as t2_s
    FROM live_matches m 
    JOIN teams t1 ON m.team1_id = t1.id 
    JOIN teams t2 ON m.team2_id = t2.id 
    WHERE m.id = $match_id"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Edit Scorecard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen font-sans pb-20 text-[11px]">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-5">
                <a href="manage_matches.php" class="bg-white border p-3 rounded-2xl text-slate-600 shadow-sm hover:bg-slate-50">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-black text-slate-800 italic uppercase">Cric <span class="text-blue-600">Control</span> Admin</h1>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><?= $match_info['t1_name'] ?> VS <?= $match_info['t2_name'] ?></p>
                </div>
            </div>
            <button form="main-score-form" type="submit" name="update_match_total" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-black uppercase text-[10px] shadow-lg flex items-center gap-2 transition-all">
                <i class="fa fa-save"></i> Update All Process
            </button>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 mb-8">
            <form id="main-score-form" action="" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                    <p class="text-[10px] font-black text-blue-600 uppercase mb-2"><?= $match_info['t1_s'] ?></p>
                    <div class="flex gap-2">
                        <input type="text" name="t1_score" value="<?= $match_info['team1_score'] ?>" class="w-full p-2 rounded-xl font-black text-center" placeholder="Score">
                        <input type="text" name="t1_overs" value="<?= $match_info['team1_overs'] ?>" class="w-24 p-2 rounded-xl font-black text-center" placeholder="Over">
                    </div>
                </div>
                <div class="bg-red-50/50 p-4 rounded-2xl border border-red-100">
                    <p class="text-[10px] font-black text-red-600 uppercase mb-2"><?= $match_info['t2_s'] ?></p>
                    <div class="flex gap-2">
                        <input type="text" name="t2_score" value="<?= $match_info['team2_score'] ?>" class="w-full p-2 rounded-xl font-black text-center" placeholder="Score">
                        <input type="text" name="t2_overs" value="<?= $match_info['team2_overs'] ?>" class="w-24 p-2 rounded-xl font-black text-center" placeholder="Over">
                    </div>
                </div>
                <div class="bg-slate-900 p-4 rounded-2xl text-white">
                    <p class="text-[10px] font-black text-slate-400 uppercase mb-2">Target</p>
                    <input type="text" name="target" value="<?= $match_info['target'] ?>" class="w-full bg-slate-800 p-2 rounded-xl font-black text-center text-emerald-400" placeholder="0">
                </div>

                <div class="md:col-span-3 bg-blue-600/5 p-4 rounded-2xl border border-blue-200">
                    <label class="block text-[10px] font-black text-blue-600 uppercase mb-2">Live Commentary Status</label>
                    <input type="text" name="match_status" value="<?= htmlspecialchars($match_info['match_status']) ?>" class="w-full bg-white border border-blue-200 p-3 rounded-xl font-bold italic text-blue-700 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Example: Team A need 50 runs to win...">
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 mb-10">
            <h3 class="text-[10px] font-black uppercase text-slate-400 mb-4 flex items-center gap-2">
                <i class="fa fa-user-plus"></i> Quick Add Players
            </h3>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select name="team_id" id="team_select" class="bg-slate-50 border p-3 rounded-xl font-bold" onchange="filterPlayersByTeam()">
                    <option value="<?= $match_info['team1_id'] ?>"><?= $match_info['t1_name'] ?></option>
                    <option value="<?= $match_info['team2_id'] ?>"><?= $match_info['t2_name'] ?></option>
                </select>
                <select name="player_name" id="player_select" class="bg-slate-50 border p-3 rounded-xl font-bold">
                    <option value="">-- Choose Batsman --</option>
                    <?php 
                    $all_players = mysqli_query($conn, "SELECT * FROM players ORDER BY player_name ASC");
                    while($p = mysqli_fetch_assoc($all_players)): ?>
                        <option value="<?= $p['player_name'] ?>" data-team="<?= $p['running_team_id'] ?>"><?= $p['player_name'] ?></option>
                    <?php endwhile; ?>
                </select>
                <select name="initial_bowler" id="bowler_select" class="bg-slate-50 border p-3 rounded-xl font-bold">
                    <option value="">-- Choose Bowler --</option>
                </select>
                <button type="submit" name="add_player" class="bg-slate-900 text-white rounded-xl font-black uppercase text-[10px] hover:bg-black transition">Add to List</button>
            </form>
        </div>

        <?php 
        $teams = [
            ['id' => $match_info['team1_id'], 'name' => $match_info['t1_name'], 'short' => $match_info['t1_s'], 'opp_id' => $match_info['team2_id'], 'opp_short' => $match_info['t2_s']],
            ['id' => $match_info['team2_id'], 'name' => $match_info['t2_name'], 'short' => $match_info['t2_s'], 'opp_id' => $match_info['team1_id'], 'opp_short' => $match_info['t1_s']]
        ];
        foreach($teams as $t): 
        ?>
        <div class="mb-12">
            <h2 class="text-lg font-black text-slate-800 uppercase italic mb-6 border-l-4 border-blue-600 pl-4"><?= $t['name'] ?> Innings</h2>
            
            <div class="space-y-4 mb-8">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest ml-2">Batting Performance (<?= $t['short'] ?>)</p>
                <?php 
                $batsmen = mysqli_query($conn, "SELECT * FROM match_scorecard WHERE match_id = $match_id AND team_id = {$t['id']} AND player_role = 'batsman'");
                
                $all_bowlers = [];
                $bq = mysqli_query($conn, "SELECT player_name FROM match_scorecard WHERE match_id = $match_id AND player_role = 'bowler'");
                while($br = mysqli_fetch_assoc($bq)) { $all_bowlers[] = $br['player_name']; }

                while($s = mysqli_fetch_assoc($batsmen)): ?>
                <form action="" method="POST" class="bg-white p-4 rounded-2xl border grid grid-cols-12 gap-3 items-center">
                    <input type="hidden" name="stat_id" value="<?= $s['id'] ?>">
                    
                    <div class="col-span-2">
                        <div class="font-black text-blue-700 truncate"><?= $s['player_name'] ?></div>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[7px] font-bold text-slate-400 uppercase mb-1">Status</label>
                        <select name="out_type_only" class="w-full p-1 border rounded text-[9px] font-bold bg-slate-50">
                            <option value="not out" <?= ($s['is_out'] == 0) ? 'selected' : '' ?>>Not Out</option>
                            <option value="bowled" <?= (strpos($s['out_type'], 'bowled') !== false) ? 'selected' : '' ?>>Bowled</option>
                            <option value="caught" <?= (strpos($s['out_type'], 'caught') !== false) ? 'selected' : '' ?>>Caught</option>
                            <option value="lbw" <?= (strpos($s['out_type'], 'lbw') !== false) ? 'selected' : '' ?>>LBW</option>
                            <option value="run out" <?= (strpos($s['out_type'], 'run out') !== false) ? 'selected' : '' ?>>Run Out</option>
                            <option value="caught & b" <?= (strpos($s['out_type'], 'caught & b') !== false) ? 'selected' : '' ?>>Caught & b</option>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[7px] font-bold text-slate-400 uppercase mb-1">By Bowler</label>
                        <select name="bowled_by" class="w-full p-1 border rounded text-[9px] font-bold bg-slate-50">
                            <option value="">N/A</option>
                            <?php foreach($all_bowlers as $bn): ?>
                                <option value="<?= $bn ?>" <?= (strpos($s['out_type'], "b $bn") !== false) ? 'selected' : '' ?>><?= $bn ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-span-4 grid grid-cols-4 gap-1">
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-slate-400 mb-1">RUNS</label>
                            <input type="number" name="runs" value="<?= $s['runs'] ?>" class="w-full p-1 border rounded text-center font-bold text-blue-600 bg-blue-50">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-slate-400 mb-1">BALLS</label>
                            <input type="number" name="balls" value="<?= $s['balls'] ?>" class="w-full p-1 border rounded text-center">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-slate-400 mb-1">4s</label>
                            <input type="number" name="fours" value="<?= $s['fours'] ?>" class="w-full p-1 border rounded text-center">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-slate-400 mb-1">6s</label>
                            <input type="number" name="sixes" value="<?= $s['sixes'] ?>" class="w-full p-1 border rounded text-center">
                        </div>
                    </div>

                    <div class="col-span-2 flex gap-1 pt-3">
                        <button type="submit" name="update_stats" class="bg-slate-800 text-white p-2 rounded-lg flex-1" title="Update"><i class="fa fa-sync"></i></button>
                        <a href="?match_id=<?= $match_id ?>&delete_stat=<?= $s['id'] ?>" class="bg-red-50 text-red-500 p-2 rounded-lg text-center flex-1 border border-red-100" onclick="return confirm('Delete?')" title="Delete"><i class="fa fa-trash"></i></a>
                    </div>
                    
                    <input type="hidden" name="b_overs" value="<?= $s['bowling_overs'] ?>"><input type="hidden" name="b_maidens" value="<?= $s['bowling_maidens'] ?>"><input type="hidden" name="b_runs" value="<?= $s['bowling_runs'] ?>"><input type="hidden" name="wickets" value="<?= $s['wickets'] ?>">
                </form>
                <?php endwhile; ?>
            </div>

            <div class="space-y-3">
                <p class="text-[9px] font-bold text-red-400 uppercase tracking-widest ml-2">Bowling Analysis (<?= $t['opp_short'] ?> vs <?= $t['short'] ?>)</p>
                <?php 
                $bowlers = mysqli_query($conn, "SELECT * FROM match_scorecard WHERE match_id = $match_id AND team_id = {$t['opp_id']} AND player_role = 'bowler'");
                while($bw = mysqli_fetch_assoc($bowlers)): ?>
                <form action="" method="POST" class="bg-white p-4 rounded-2xl border-l-4 border-l-red-500 border-y border-r grid grid-cols-12 gap-3 items-center">
                    <input type="hidden" name="stat_id" value="<?= $bw['id'] ?>">
                    <div class="col-span-3">
                        <div class="font-black text-slate-800 uppercase italic"><?= $bw['player_name'] ?></div>
                        <div class="text-[8px] text-red-500 font-bold uppercase">Bowling For <?= $t['opp_short'] ?></div>
                    </div>
                    <div class="col-span-7 grid grid-cols-4 gap-2">
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-gray-400 uppercase">Overs</label>
                            <input type="text" name="b_overs" value="<?= $bw['bowling_overs'] ?>" class="w-full p-1 border rounded text-center font-bold">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-gray-400 uppercase">Mdn</label>
                            <input type="number" name="b_maidens" value="<?= $bw['bowling_maidens'] ?>" class="w-full p-1 border rounded text-center">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-gray-400 uppercase">Runs</label>
                            <input type="number" name="b_runs" value="<?= $bw['bowling_runs'] ?>" class="w-full p-1 border rounded text-center">
                        </div>
                        <div class="text-center">
                            <label class="block text-[7px] font-bold text-red-400 uppercase">Wkt</label>
                            <input type="number" name="wickets" value="<?= $bw['wickets'] ?>" class="w-full p-1 border rounded text-center font-black text-red-600">
                        </div>
                    </div>
                    <div class="col-span-2 flex gap-1">
                        <button type="submit" name="update_stats" class="bg-red-600 text-white p-2 rounded-lg flex-1 text-[8px] font-bold uppercase">Update</button>
                        <a href="?match_id=<?= $match_id ?>&delete_stat=<?= $bw['id'] ?>" class="bg-slate-50 text-slate-400 p-2 rounded-lg text-center" onclick="return confirm('Remove?')"><i class="fa fa-times"></i></a>
                    </div>
                    <input type="hidden" name="runs" value="<?= $bw['runs'] ?>"><input type="hidden" name="balls" value="<?= $bw['balls'] ?>"><input type="hidden" name="fours" value="<?= $bw['fours'] ?>"><input type="hidden" name="sixes" value="<?= $bw['sixes'] ?>"><input type="hidden" name="out_type_only" value="Bowling"><input type="hidden" name="bowled_by" value="">
                </form>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <script>
    function filterPlayersByTeam() {
        let teamId = document.getElementById('team_select').value;
        let playerSelect = document.getElementById('player_select');
        let bowlerSelect = document.getElementById('bowler_select');
        
        let allOptions = Array.from(playerSelect.options);
        
        allOptions.forEach(opt => {
            if(opt.value === "") opt.style.display = "block";
            else opt.style.display = (opt.getAttribute('data-team') == teamId) ? "block" : "none";
        });
        playerSelect.value = "";

        bowlerSelect.innerHTML = '<option value="">-- Choose Bowler --</option>';
        allOptions.forEach(opt => {
            if (opt.value !== "" && opt.getAttribute('data-team') != teamId) {
                let newOpt = document.createElement('option');
                newOpt.value = opt.value;
                newOpt.innerHTML = opt.innerHTML;
                bowlerSelect.appendChild(newOpt);
            }
        });
        bowlerSelect.value = "";
    }
    window.onload = filterPlayersByTeam;
    </script>
</body>
</html>