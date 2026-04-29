<?php
include 'config.php';

$message = "";

// ১. নতুন ম্যাচ অ্যাড করা (Updated with match_type)
if (isset($_POST['add_match'])) {
    $title = mysqli_real_escape_string($conn, $_POST['match_title'] ?? '');
    $venue = mysqli_real_escape_string($conn, $_POST['venue'] ?? ''); 
    $t1 = (int)($_POST['team1_id'] ?? 0);
    $t2 = (int)($_POST['team2_id'] ?? 0);
    $m_type = mysqli_real_escape_string($conn, $_POST['match_type'] ?? 'upcoming');

    // match_type কলামটি আপনার ডাটাবেজে থাকতে হবে
    $sql = "INSERT INTO live_matches (match_title, venue, team1_id, team2_id, team1_score, team2_score, team1_overs, team2_overs, target, match_status, match_type) 
            VALUES ('$title', '$venue', '$t1', '$t2', '0/0', '0/0', '0', '0', '0', 'Match yet to start', '$m_type')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-emerald-600 text-white p-4 rounded-xl mb-6 font-bold shadow-lg text-center uppercase tracking-widest'>Match Added Successfully!</div>";
    }
}

// ২. সরাসরি রান/উইকেট এবং ওভার আপডেট (Updated with match_type)
if (isset($_POST['update_score'])) {
    $id = (int)$_POST['match_id'];
    $t1_score = mysqli_real_escape_string($conn, $_POST['team1_score'] ?? '0/0');
    $t2_score = mysqli_real_escape_string($conn, $_POST['team2_score'] ?? '0/0');
    $t1_overs = mysqli_real_escape_string($conn, $_POST['team1_overs'] ?? '0');
    $t2_overs = mysqli_real_escape_string($conn, $_POST['team2_overs'] ?? '0');
    $target   = mysqli_real_escape_string($conn, $_POST['target'] ?? '0');
    $status   = mysqli_real_escape_string($conn, $_POST['match_status'] ?? '');
    $m_type   = mysqli_real_escape_string($conn, $_POST['match_type'] ?? 'live');

    $sql = "UPDATE live_matches SET 
            team1_score='$t1_score', 
            team2_score='$t2_score', 
            team1_overs='$t1_overs', 
            team2_overs='$t2_overs', 
            target='$target', 
            match_status='$status',
            match_type='$m_type' 
            WHERE id=$id";
            
    if(mysqli_query($conn, $sql)) {
        $message = "<div class='bg-blue-600 text-white p-3 rounded-lg mb-4 text-center font-bold'>Scores Updated!</div>";
    }
}

// ৩. ডিলিট ম্যাচ
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM live_matches WHERE id=$id");
    header("Location: manage_matches.php");
    exit();
}

$teams = mysqli_query($conn, "SELECT * FROM teams");

$matches = mysqli_query($conn, "SELECT m.*, 
                                t1.team_full_name as t1_name, t1.team_short_name as t1_short, t1.team_logo as t1_logo, 
                                t2.team_full_name as t2_name, t2.team_short_name as t2_short, t2.team_logo as t2_logo 
                                FROM live_matches m 
                                JOIN teams t1 ON m.team1_id = t1.id 
                                JOIN teams t2 ON m.team2_id = t2.id 
                                ORDER BY m.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Match Controller - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen font-sans">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Match <span class="text-red-600">Controller</span></h1>
                <p class="text-slate-500 font-medium italic">Manage live scores, overs and match status.</p>
            </header>

            <?php echo $message; ?>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 mb-10">
                <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Series/Title</label>
                        <input type="text" name="match_title" placeholder="e.g. IPL 2026" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Team 1</label>
                        <select name="team1_id" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold" required>
                            <?php mysqli_data_seek($teams, 0); while($t = mysqli_fetch_assoc($teams)): ?>
                                <option value="<?= $t['id'] ?>"><?= $t['team_full_name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Team 2</label>
                        <select name="team2_id" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold" required>
                            <?php mysqli_data_seek($teams, 0); while($t = mysqli_fetch_assoc($teams)): ?>
                                <option value="<?= $t['id'] ?>"><?= $t['team_full_name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Status</label>
                        <select name="match_type" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold">
                            <option value="upcoming">Upcoming</option>
                            <option value="live">Live</option>
                            <option value="end">Finished</option>
                        </select>
                    </div>
                    <button type="submit" name="add_match" class="bg-blue-600 text-white py-3.5 rounded-xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-lg">Start Match</button>
                </form>
            </div>

            <div class="space-y-6">
                <?php while($m = mysqli_fetch_assoc($matches)): 
                    $logo1 = (!empty($m['t1_logo']) && file_exists("uploads/" . $m['t1_logo'])) ? "uploads/" . $m['t1_logo'] : "https://via.placeholder.com/40?text=" . $m['t1_short'];
                    $logo2 = (!empty($m['t2_logo']) && file_exists("uploads/" . $m['t2_logo'])) ? "uploads/" . $m['t2_logo'] : "https://via.placeholder.com/40?text=" . $m['t2_short'];
                ?>
                <div class="bg-white rounded-3xl shadow-sm border-l-8 <?= $m['match_type'] == 'live' ? 'border-l-red-600' : ($m['match_type'] == 'end' ? 'border-l-emerald-600' : 'border-l-blue-600') ?> border border-slate-200 overflow-hidden p-6">
                    <form action="" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <input type="hidden" name="match_id" value="<?= $m['id'] ?>">
                        
                        <div class="lg:col-span-3">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="<?= $logo1 ?>" class="w-10 h-10 object-contain border rounded-full p-1 bg-white shadow-sm" alt="logo">
                                <span class="text-xs font-black text-slate-300">VS</span>
                                <img src="<?= $logo2 ?>" class="w-10 h-10 object-contain border rounded-full p-1 bg-white shadow-sm" alt="logo">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[9px] font-black text-slate-400 uppercase"><?= htmlspecialchars($m['match_title']) ?></span>
                                <div class="text-lg font-black text-slate-700 uppercase italic">
                                    <?= htmlspecialchars($m['t1_short']) ?> <span class="text-blue-600">v</span> <?= htmlspecialchars($m['t2_short']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-1">Status Type</label>
                            <select name="match_type" class="w-full bg-slate-100 border border-slate-200 p-2 rounded-lg font-bold text-xs">
                                <option value="upcoming" <?= $m['match_type'] == 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                <option value="live" <?= $m['match_type'] == 'live' ? 'selected' : '' ?>>Live</option>
                                <option value="end" <?= $m['match_type'] == 'end' ? 'selected' : '' ?>>Finished</option>
                            </select>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-1"><?= $m['t1_short'] ?> Score/Overs</label>
                            <input type="text" name="team1_score" value="<?= $m['team1_score'] ?>" class="w-full bg-slate-50 border border-slate-200 p-2 rounded-lg font-black text-center text-blue-600 mb-1" placeholder="Runs/Wkt">
                            <input type="text" name="team1_overs" value="<?= $m['team1_overs'] ?>" class="w-full bg-slate-50 border border-slate-200 p-2 rounded-lg font-bold text-center text-xs" placeholder="Overs">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-1"><?= $m['t2_short'] ?> Score/Overs</label>
                            <input type="text" name="team2_score" value="<?= $m['team2_score'] ?>" class="w-full bg-slate-50 border border-slate-200 p-2 rounded-lg font-black text-center text-red-600 mb-1" placeholder="Runs/Wkt">
                            <input type="text" name="team2_overs" value="<?= $m['team2_overs'] ?>" class="w-full bg-slate-50 border border-slate-200 p-2 rounded-lg font-bold text-center text-xs" placeholder="Overs">
                        </div>

                        <div class="lg:col-span-3 flex flex-wrap gap-2">
                            <button type="submit" name="update_score" class="flex-1 bg-slate-800 text-white p-3 rounded-xl hover:bg-black transition shadow-md font-bold text-[10px] uppercase">
                                <i class="fa fa-save mr-1"></i> Save
                            </button>
                            
                            <a href="edit_scorecard.php?match_id=<?= $m['id'] ?>" class="flex-1 bg-blue-100 text-blue-600 p-3 rounded-xl hover:bg-blue-600 hover:text-white transition text-center shadow-sm font-bold text-[10px] uppercase whitespace-nowrap">
                                Edit Scorecard
                            </a>

                            <a href="?delete_id=<?= $m['id'] ?>" onclick="return confirm('Delete this match?')" class="bg-red-50 text-red-500 p-3 rounded-xl hover:bg-red-500 hover:text-white transition text-center shadow-sm">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>

                        <div class="lg:col-span-12 mt-2">
                            <label class="block text-[9px] font-black text-slate-400 uppercase mb-1">target and /Live Commentary Status</label>
                            <div class="flex gap-2">
                                <input type="text" name="target" value="<?= $m['target'] ?>" class="w-32 bg-amber-50 border border-amber-200 p-3 rounded-xl font-black text-center text-amber-700" placeholder="Target">
                                <input type="text" name="match_status" value="<?= htmlspecialchars($m['match_status']) ?>" placeholder="Example: Mumbai Indians need 20 runs" class="flex-1 bg-slate-100 border-none p-3 rounded-xl text-xs font-bold italic text-blue-600">
                            </div>
                        </div>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

</body>
</html>