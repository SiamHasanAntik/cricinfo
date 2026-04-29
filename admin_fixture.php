<?php
include 'config.php';
$msg = "";

// ১. টুর্নামেন্ট অ্যাড করা
if(isset($_POST['add_tournament'])) {
    $t_name = mysqli_real_escape_string($conn, $_POST['tournament_name']);
    if(!empty($t_name)){
        mysqli_query($conn, "INSERT INTO tournaments (tournament_name) VALUES ('$t_name')");
        $msg = "<div class='bg-blue-600 text-white p-3 rounded-lg mb-4'>Tournament Created!</div>";
    }
}

// ২. টুর্নামেন্ট ডিলিট করা
if(isset($_GET['delete_t'])) {
    $id = $_GET['delete_t'];
    mysqli_query($conn, "DELETE FROM tournaments WHERE id = $id");
    // টুর্নামেন্ট ডিলিট হলে ওই টুর্নামেন্টের সব ম্যাচও ডিলিট করে দেওয়া ভালো
    mysqli_query($conn, "DELETE FROM fixtures WHERE tournament_id = $id");
    header("Location: " . $_SERVER['PHP_SELF']); 
    exit();
}

// ৩. টুর্নামেন্ট আপডেট লজিক
if(isset($_POST['update_tournament'])) {
    $t_id = $_POST['t_id'];
    $t_name = mysqli_real_escape_string($conn, $_POST['tournament_name']);
    mysqli_query($conn, "UPDATE tournaments SET tournament_name = '$t_name' WHERE id = $t_id");
    $msg = "<div class='bg-orange-600 text-white p-3 rounded-lg mb-4'>Tournament Updated!</div>";
}

// ৪. ম্যাচ অ্যাড করা
if(isset($_POST['add_match'])) {
    $t_id = isset($_POST['t_id']) ? $_POST['t_id'] : '';
    $t1 = mysqli_real_escape_string($conn, $_POST['team1']);
    $t2 = mysqli_real_escape_string($conn, $_POST['team2']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);

    if(!empty($t_id) && !empty($t1) && !empty($t2)){
        $sql = "INSERT INTO fixtures (tournament_id, team1, team2, match_date, match_time, venue) 
                VALUES ('$t_id', '$t1', '$t2', '$date', '$time', '$venue')";
        
        if(mysqli_query($conn, $sql)){
            $msg = "<div class='bg-emerald-600 text-white p-3 rounded-lg mb-4'>Match Added Successfully!</div>";
        }
    }
}

// ৫. ম্যাচ ডিলিট করা
if(isset($_GET['delete_match'])) {
    $m_id = $_GET['delete_match'];
    $t_id = $_GET['tid'];
    mysqli_query($conn, "DELETE FROM fixtures WHERE id = $m_id");
    header("Location: " . $_SERVER['PHP_SELF'] . "?edit_t=" . $t_id);
    exit();
}

// ৬. ম্যাচ আপডেট করা (Edit Match Logic)
if(isset($_POST['update_match'])) {
    $match_id = $_POST['match_id'];
    $t_id = $_POST['t_id'];
    $t1 = mysqli_real_escape_string($conn, $_POST['team1']);
    $t2 = mysqli_real_escape_string($conn, $_POST['team2']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);

    mysqli_query($conn, "UPDATE fixtures SET team1='$t1', team2='$t2', match_date='$date', match_time='$time', venue='$venue' WHERE id=$match_id");
    $msg = "<div class='bg-emerald-600 text-white p-3 rounded-lg mb-4'>Match Updated Successfully!</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Manage Fixtures</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.team-input {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='gray' viewBox='0 0 20 20'%3E%3Cpath d='M5.5 7l4.5 4 4.5-4'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 18px;
    padding-right: 40px;
}
</style>
</head>
<body class="bg-slate-100 flex min-h-screen">

<?php include 'sidebar.php'; ?>

<div class="flex-1 p-5 md:p-10">
    <div class="max-w-4xl mx-auto space-y-8">

        <h1 class="text-2xl font-black uppercase italic border-l-4 border-blue-600 pl-4">
            Fixture <span class="text-blue-600">Management</span>
        </h1>

        <?= $msg ?>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <?php 
            $edit_mode = false;
            $edit_name = "";
            $edit_id = "";
            if(isset($_GET['edit_t'])){
                $edit_mode = true;
                $edit_id = $_GET['edit_t'];
                $res = mysqli_query($conn, "SELECT * FROM tournaments WHERE id = $edit_id");
                if($res && mysqli_num_rows($res) > 0){
                    $edit_data = mysqli_fetch_assoc($res);
                    $edit_name = $edit_data['tournament_name'];
                }
            }
            ?>
            
            <h2 class="text-sm font-black uppercase mb-4 text-slate-500 tracking-widest">
                <?= $edit_mode ? 'Edit Tournament' : '১. Create Tournament' ?>
            </h2>
            
            <form method="POST" class="flex flex-col md:flex-row gap-4">
                <input type="hidden" name="t_id" value="<?= $edit_id ?>">
                <input type="text" name="tournament_name" value="<?= $edit_name ?>" placeholder="Tournament Name (e.g. IPL 2026)" class="flex-1 border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-blue-500" required>
                
                <?php if($edit_mode): ?>
                    <button type="submit" name="update_tournament" class="bg-orange-600 text-white px-8 py-3 rounded-xl font-black uppercase text-xs hover:bg-black transition">Update Name</button>
                    <a href="fixture.php" class="bg-slate-500 text-center text-white px-8 py-3 rounded-xl font-black uppercase text-xs hover:bg-black transition flex items-center justify-center">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_tournament" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-black uppercase text-xs hover:bg-black transition">Create</button>
                <?php endif; ?>
            </form>

            <?php if(!$edit_mode): ?>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] uppercase text-slate-400 border-b">
                            <th class="pb-2">Tournament Name</th>
                            <th class="pb-2 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-bold">
                        <?php
                        $ts_list = mysqli_query($conn, "SELECT * FROM tournaments ORDER BY id DESC");
                        while($t_row = mysqli_fetch_assoc($ts_list)):
                        ?>
                        <tr class="border-b last:border-0">
                            <td class="py-3"><?= $t_row['tournament_name'] ?></td>
                            <td class="py-3 text-right space-x-2">
                                <a href="?edit_t=<?= $t_row['id'] ?>" class="text-blue-600 hover:underline">Edit / Add Match</a>
                                <a href="?delete_t=<?= $t_row['id'] ?>" onclick="return confirm('Deleting tournament will delete all its matches. Sure?')" class="text-red-500 hover:underline">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <?php if($edit_mode): ?>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <?php
            // ম্যাচ এডিট লজিক
            $m_edit_mode = false;
            $m_data = ['team1'=>'', 'team2'=>'', 'match_date'=>'', 'match_time'=>'', 'venue'=>'', 'id'=>''];
            if(isset($_GET['edit_match'])){
                $m_edit_mode = true;
                $mid = $_GET['edit_match'];
                $m_res = mysqli_query($conn, "SELECT * FROM fixtures WHERE id = $mid");
                $m_data = mysqli_fetch_assoc($m_res);
            }
            ?>
            <h2 class="text-sm font-black uppercase mb-4 text-orange-600 tracking-widest italic">
                <?= $m_edit_mode ? 'Edit Match' : '২. Add Match Details for:' ?> <span class="text-black"><?= $edit_name ?></span>
            </h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="t_id" value="<?= $edit_id ?>">
                <input type="hidden" name="match_id" value="<?= $m_data['id'] ?>">

                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Team 1 Name</label>
                    <input type="text" name="team1" list="teams_list" value="<?= $m_data['team1'] ?>" placeholder="Team 1" class="team-input w-full border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Team 2 Name</label>
                    <input type="text" name="team2" list="teams_list" value="<?= $m_data['team2'] ?>" placeholder="Team 2" class="team-input w-full border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Match Date</label>
                    <input type="date" name="date" value="<?= $m_data['match_date'] ?>" class="w-full border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Match Time</label>
                    <input type="time" name="time" value="<?= $m_data['match_time'] ?>" class="w-full border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div class="col-span-2">
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1">Venue / Arena</label>
                    <input type="text" name="venue" value="<?= $m_data['venue'] ?>" placeholder="e.g. Lords, London" class="w-full border p-3 rounded-xl font-bold bg-slate-50 outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>

                <div class="col-span-2 flex gap-2">
                    <?php if($m_edit_mode): ?>
                        <button type="submit" name="update_match" class="flex-1 bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-black transition">Update Match</button>
                        <a href="?edit_t=<?= $edit_id ?>" class="bg-slate-500 text-white py-4 px-8 rounded-2xl font-black uppercase text-xs flex items-center">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_match" class="flex-1 bg-emerald-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-black transition">Add Match</button>
                    <?php endif; ?>
                </div>
            </form>

            <div class="mt-10 border-t pt-6">
                <h3 class="text-xs font-black uppercase mb-4 text-slate-400">Scheduled Matches</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs font-bold">
                        <thead>
                            <tr class="border-b text-slate-400 uppercase text-[9px]">
                                <th class="py-2">Teams</th>
                                <th class="py-2">Date & Time</th>
                                <th class="py-2">Venue</th>
                                <th class="py-2 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $match_list = mysqli_query($conn, "SELECT * FROM fixtures WHERE tournament_id = $edit_id ORDER BY match_date ASC");
                            while($m_row = mysqli_fetch_assoc($match_list)):
                            ?>
                            <tr class="border-b last:border-0 hover:bg-slate-50">
                                <td class="py-3"><?= $m_row['team1'] ?> <span class="text-red-500">vs</span> <?= $m_row['team2'] ?></td>
                                <td class="py-3"><?= $m_row['match_date'] ?> (<?= $m_row['match_time'] ?>)</td>
                                <td class="py-3"><?= $m_row['venue'] ?></td>
                                <td class="py-3 text-right space-x-2">
                                    <a href="?edit_t=<?= $edit_id ?>&edit_match=<?= $m_row['id'] ?>" class="text-emerald-600">Edit</a>
                                    <a href="?delete_match=<?= $m_row['id'] ?>&tid=<?= $edit_id ?>" onclick="return confirm('Delete match?')" class="text-red-500">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <datalist id="teams_list">
            <?php
            $team_fetch = mysqli_query($conn, "SELECT team_full_name FROM teams ORDER BY team_full_name ASC");
            while($t_row = mysqli_fetch_assoc($team_fetch)) {
                echo "<option value='".htmlspecialchars($t_row['team_full_name'])."'>";
            }
            ?>
        </datalist>

    </div>
</div>

</body>
</html>