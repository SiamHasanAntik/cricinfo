<?php
include 'config.php';

if (!isset($_GET['match_id'])) {
    header("Location: manage_matches.php");
    exit();
}

$match_id = (int)$_GET['match_id'];

// ১. প্লেয়ার স্কোরকার্ডে অ্যাড করা
if (isset($_POST['add_player'])) {
    $player_name = mysqli_real_escape_string($conn, $_POST['player_name']);
    $team_id = (int)$_POST['team_id'];
    $out_type = mysqli_real_escape_string($conn, $_POST['initial_out_type']);
    $initial_bowler = mysqli_real_escape_string($conn, $_POST['initial_bowler']);
    
    $status = 'not out';
    $is_out = 0;
    if ($out_type != 'not out') {
        $status = ($initial_bowler != '') ? "$out_type b $initial_bowler" : $out_type;
        $is_out = 1;
    }

    mysqli_query($conn, "INSERT INTO match_scorecard (match_id, team_id, player_name, out_type, is_out) 
                        VALUES ($match_id, $team_id, '$player_name', '$status', $is_out)");
}

// ২. মূল ম্যাচের টোটাল, ওভার এবং টার্গেট আপডেট (Update All Button)
if (isset($_POST['update_match_total'])) {
    $t1_score = mysqli_real_escape_string($conn, $_POST['t1_score']);
    $t2_score = mysqli_real_escape_string($conn, $_POST['t2_score']);
    $t1_overs = mysqli_real_escape_string($conn, $_POST['t1_overs']);
    $t2_overs = mysqli_real_escape_string($conn, $_POST['t2_overs']);
    $target = mysqli_real_escape_string($conn, $_POST['target']);
    
    // এখানে আপনার ডাটাবেসের কলাম নাম অনুযায়ী আপডেট হবে। 
    // যদি team1_overs কলাম না থাকে তবে ALTER TABLE live_matches ADD team1_overs VARCHAR(10); রান করুন।
    mysqli_query($conn, "UPDATE live_matches SET 
                        team1_score='$t1_score', 
                        team2_score='$t2_score', 
                        team1_overs='$t1_overs', 
                        team2_overs='$t2_overs', 
                        target='$target' 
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
    
    if ($out_type_only == 'not out') {
        $out_status = 'not out';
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
}

// ম্যাচের তথ্য
$match_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT m.*, t1.team_full_name as t1_name, t2.team_full_name as t2_name 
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
<body class="bg-slate-100 min-h-screen font-sans pb-20">

    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <a href="manage_matches.php" class="bg-white border p-3 rounded-2xl text-slate-600 hover:bg-slate-50 transition shadow-sm">
                    <i class="fa fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-xl font-black text-slate-800 italic uppercase">Update <span class="text-blue-600">Scorecard</span></h1>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><?= $match_info['t1_name'] ?> VS <?= $match_info['t2_name'] ?></p>
                </div>
            </div>
            <button form="main-score-form" type="submit" name="update_match_total" class="bg-emerald-500 text-white px-6 py-3 rounded-2xl font-black uppercase text-xs shadow-lg shadow-emerald-100 hover:bg-emerald-600 transition">
                <i class="fa fa-sync-alt mr-2"></i> Update All Data
            </button>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-8">
            <form id="main-score-form" action="" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-[10px] font-black text-blue-600 uppercase"><?= $match_info['t1_name'] ?></p>
                            <span class="bg-blue-600 text-white text-[8px] px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">1st Innings</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="text" name="t1_score" value="<?= $match_info['team1_score'] ?>" class="w-full border p-2 rounded-xl font-black text-center" placeholder="Score">
                            <input type="text" name="t1_overs" value="<?= isset($match_info['team1_overs']) ? $match_info['team1_overs'] : '' ?>" class="w-24 border p-2 rounded-xl font-black text-center" placeholder="Over">
                        </div>
                    </div>

                    <div class="bg-red-50/50 p-4 rounded-2xl border border-red-100">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-[10px] font-black text-red-600 uppercase"><?= $match_info['t2_name'] ?></p>
                            <span class="bg-red-600 text-white text-[8px] px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">2nd Innings</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="text" name="t2_score" value="<?= $match_info['team2_score'] ?>" class="w-full border p-2 rounded-xl font-black text-center" placeholder="Score">
                            <input type="text" name="t2_overs" value="<?= isset($match_info['team2_overs']) ? $match_info['team2_overs'] : '' ?>" class="w-24 border p-2 rounded-xl font-black text-center" placeholder="Over">
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        <p class="text-[10px] font-black text-slate-500 uppercase mb-3">Match Target</p>
                        <input type="text" name="target" value="<?= $match_info['target'] ?>" class="w-full border p-2 rounded-xl font-black text-center text-blue-600" placeholder="Set Target">
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
            <h3 class="text-xs font-black uppercase text-slate-400 mb-6 tracking-widest">Add Player to Match</h3>
            <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-[8px] font-black text-slate-400 uppercase mb-1">1. Team</label>
                    <select name="team_id" id="team_select" class="w-full bg-slate-50 border p-3 rounded-xl font-bold text-xs" onchange="filterPlayersByTeam()">
                        <option value="<?= $match_info['team1_id'] ?>"><?= $match_info['t1_name'] ?></option>
                        <option value="<?= $match_info['team2_id'] ?>"><?= $match_info['t2_name'] ?></option>
                    </select>
                </div>
                <div>
                    <label class="block text-[8px] font-black text-slate-400 uppercase mb-1">2. Player</label>
                    <select name="player_name" id="player_select" class="w-full bg-slate-50 border p-3 rounded-xl font-bold text-xs" required>
                        <option value="">-- Choose --</option>
                        <?php 
                        $all_players = mysqli_query($conn, "SELECT * FROM players ORDER BY player_name ASC");
                        while($p = mysqli_fetch_assoc($all_players)): ?>
                            <option value="<?= $p['player_name'] ?>" data-team="<?= $p['running_team_id'] ?>"><?= $p['player_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-[8px] font-black text-slate-400 uppercase mb-1">3. Status & Bowler</label>
                    <div class="flex gap-1">
                        <select name="initial_out_type" class="w-1/2 bg-slate-50 border p-3 rounded-xl font-bold text-[10px]">
                            <option value="not out">Not Out</option>
                            <option value="caught">Caught</option>
                            <option value="bowled">Bowled</option>
                            <option value="lbw">LBW</option>
                            <option value="run out">Run Out</option>
                        </select>
                        <select name="initial_bowler" id="opp_bowler_select" class="w-1/2 bg-slate-50 border p-3 rounded-xl font-bold text-[10px]">
                            <option value="">Bowler</option>
                        </select>
                    </div>
                </div>
                <div class="flex items-end">
                    <button type="submit" name="add_player" class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-black uppercase text-[10px] hover:bg-black transition shadow-lg">Add Player</button>
                </div>
            </form>
        </div>

        <?php 
        $display_teams = [
            ['id' => $match_info['team1_id'], 'name' => $match_info['t1_name'], 'opp_id' => $match_info['team2_id'], 'opp_name' => $match_info['t2_name'], 'label' => '1st Innings'],
            ['id' => $match_info['team2_id'], 'name' => $match_info['t2_name'], 'opp_id' => $match_info['team1_id'], 'opp_name' => $match_info['t1_name'], 'label' => '2nd Innings']
        ];
        foreach($display_teams as $t): 
        ?>
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <h2 class="text-lg font-black text-slate-800 uppercase italic border-l-4 border-blue-600 pl-3"><?= $t['name'] ?> Scorecard</h2>
                <span class="bg-slate-200 text-slate-600 text-[8px] px-2 py-1 rounded font-black uppercase tracking-widest"><?= $t['label'] ?></span>
            </div>
            
            <div class="space-y-4 mb-10">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-2">Batsmen Performance</p>
                <?php 
                $t_id = $t['id']; $opp_id = $t['opp_id'];
                $batsmen = mysqli_query($conn, "SELECT * FROM match_scorecard WHERE match_id = $match_id AND team_id = $t_id");
                
                $bowlers_list = [];
                $bq = mysqli_query($conn, "SELECT player_name FROM match_scorecard WHERE match_id = $match_id AND team_id = $opp_id");
                while($br = mysqli_fetch_assoc($bq)) { $bowlers_list[] = $br['player_name']; }

                while($s = mysqli_fetch_assoc($batsmen)):
                ?>
                <form action="" method="POST" class="bg-white p-5 rounded-2xl border border-slate-200 grid grid-cols-1 xl:grid-cols-12 gap-4 items-end shadow-sm">
                    <input type="hidden" name="stat_id" value="<?= $s['id'] ?>">
                    <div class="xl:col-span-2">
                        <div class="font-black text-slate-800 text-sm uppercase italic truncate"><?= $s['player_name'] ?></div>
                        <span class="text-[9px] text-blue-500 font-bold uppercase"><?= $s['out_type'] ?></span>
                    </div>

                    <div class="xl:col-span-4 grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-[8px] font-bold text-slate-400 uppercase">Wicket Type</label>
                            <select name="out_type_only" class="w-full bg-slate-50 border p-1.5 rounded text-[10px] font-bold">
                                <option value="not out" <?= (strpos($s['out_type'], 'not out') !== false) ? 'selected' : '' ?>>Not Out</option>
                                <option value="bowled" <?= (strpos($s['out_type'], 'bowled') !== false && strpos($s['out_type'], ' b ') === false) ? 'selected' : '' ?>>Bowled</option>
                                <option value="lbw" <?= (strpos($s['out_type'], 'lbw') !== false) ? 'selected' : '' ?>>LBW</option>
                                <option value="caught" <?= (strpos($s['out_type'], 'caught') !== false) ? 'selected' : '' ?>>Caught</option>
                                <option value="run out" <?= (strpos($s['out_type'], 'run out') !== false) ? 'selected' : '' ?>>Run Out</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[8px] font-bold text-slate-400 uppercase">Bowler</label>
                            <select name="bowled_by" class="w-full bg-slate-50 border p-1.5 rounded text-[10px] font-bold">
                                <option value="">None</option>
                                <?php foreach($bowlers_list as $bn): ?>
                                    <option value="<?= $bn ?>" <?= (strpos($s['out_type'], "b $bn") !== false) ? 'selected' : '' ?>><?= $bn ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="xl:col-span-4 grid grid-cols-4 gap-2 bg-blue-50/30 p-2 rounded-xl border border-blue-100">
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">R</label>
                        <input type="number" name="runs" value="<?= $s['runs'] ?>" class="w-full bg-white border p-1 rounded font-black text-center text-blue-600"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">B</label>
                        <input type="number" name="balls" value="<?= $s['balls'] ?>" class="w-full bg-white border p-1 rounded font-black text-center"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">4s</label>
                        <input type="number" name="fours" value="<?= $s['fours'] ?>" class="w-full bg-white border p-1 rounded font-black text-center"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">6s</label>
                        <input type="number" name="sixes" value="<?= $s['sixes'] ?>" class="w-full bg-white border p-1 rounded font-black text-center"></div>
                    </div>

                    <div class="xl:col-span-2 flex gap-2">
                        <button type="submit" name="update_stats" class="flex-1 bg-slate-800 text-white p-2.5 rounded-xl hover:bg-black transition"><i class="fa fa-save"></i></button>
                        <a href="?match_id=<?= $match_id ?>&delete_stat=<?= $s['id'] ?>" class="flex-1 bg-red-50 text-red-500 p-2.5 rounded-xl text-center hover:bg-red-500 transition" onclick="return confirm('Remove?')"><i class="fa fa-trash"></i></a>
                    </div>
                    <input type="hidden" name="b_overs" value="<?= $s['bowling_overs'] ?>"><input type="hidden" name="b_maidens" value="<?= $s['bowling_maidens'] ?>"><input type="hidden" name="b_runs" value="<?= $s['bowling_runs'] ?>"><input type="hidden" name="wickets" value="<?= $s['wickets'] ?>">
                </form>
                <?php endwhile; ?>
            </div>

            <div class="space-y-4">
                <p class="text-[10px] font-bold text-red-400 uppercase tracking-widest ml-2"><?= $t['opp_name'] ?> Bowling Analysis</p>
                <?php 
                $opp_bowlers = mysqli_query($conn, "SELECT * FROM match_scorecard WHERE match_id = $match_id AND team_id = $opp_id");
                while($bw = mysqli_fetch_assoc($opp_bowlers)):
                ?>
                <form action="" method="POST" class="bg-white p-5 rounded-2xl border border-slate-200 grid grid-cols-1 xl:grid-cols-12 gap-4 items-end shadow-sm">
                    <input type="hidden" name="stat_id" value="<?= $bw['id'] ?>">
                    <div class="xl:col-span-3">
                        <div class="font-black text-slate-800 text-sm uppercase italic"><?= $bw['player_name'] ?></div>
                        <span class="text-[9px] text-red-500 font-bold uppercase">Bowling</span>
                    </div>

                    <div class="xl:col-span-7 grid grid-cols-4 gap-2 bg-red-50/30 p-2 rounded-xl border border-red-100">
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">Over</label>
                        <input type="text" name="b_overs" value="<?= $bw['bowling_overs'] ?>" class="w-full bg-white border p-1 rounded font-black text-center" placeholder="0.0"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">Maiden</label>
                        <input type="number" name="b_maidens" value="<?= $bw['bowling_maidens'] ?>" class="w-full bg-white border p-1 rounded font-black text-center"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">Run</label>
                        <input type="number" name="b_runs" value="<?= $bw['bowling_runs'] ?>" class="w-full bg-white border p-1 rounded font-black text-center"></div>
                        <div><label class="text-[8px] font-black text-slate-400 block text-center">Wicket</label>
                        <input type="number" name="wickets" value="<?= $bw['wickets'] ?>" class="w-full bg-white border p-1 rounded font-black text-center text-red-600"></div>
                    </div>

                    <div class="xl:col-span-2">
                        <button type="submit" name="update_stats" class="w-full bg-red-600 text-white p-2.5 rounded-xl hover:bg-red-700 transition font-black text-[10px] uppercase">Update Bowl</button>
                    </div>
                    <input type="hidden" name="runs" value="<?= $bw['runs'] ?>"><input type="hidden" name="balls" value="<?= $bw['balls'] ?>"><input type="hidden" name="fours" value="<?= $bw['fours'] ?>"><input type="hidden" name="sixes" value="<?= $bw['sixes'] ?>"><input type="hidden" name="out_type_only" value="not out"><input type="hidden" name="bowled_by" value="">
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
        let bowlerSelect = document.getElementById('opp_bowler_select');
        let options = playerSelect.options;

        for (let i = 1; i < options.length; i++) {
            options[i].style.display = (options[i].getAttribute('data-team') == teamId) ? "block" : "none";
        }
        playerSelect.value = ""; 

        bowlerSelect.innerHTML = '<option value="">Bowler</option>';
        for (let i = 1; i < options.length; i++) {
            if (options[i].getAttribute('data-team') != teamId) {
                let opt = document.createElement('option');
                opt.value = options[i].value;
                opt.innerHTML = options[i].innerHTML;
                bowlerSelect.appendChild(opt);
            }
        }
    }
    window.onload = filterPlayersByTeam;
    </script>
</body>
</html>