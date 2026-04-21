<?php
$db_host = "localhost";
$db_user = "root";       
$db_pass = "";           
$db_name = "cricket_db"; 

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) { die("Connection Failed: " . mysqli_connect_error()); }

// আইডি চেক করা
$t_id = isset($_GET['t_id']) ? (int)$_GET['t_id'] : 0;

if ($t_id === 0) {
    header("Location: manage_tournaments.php");
    exit();
}

// টুর্নামেন্টের তথ্য আনা
$t_info_res = mysqli_query($conn, "SELECT * FROM tournaments WHERE id = $t_id");
$t_info = mysqli_fetch_assoc($t_info_res);

// যদি ডাটাবেসে এই আইডি না থাকে
if (!$t_info) {
    echo "<script>alert('Invalid Tournament ID!'); window.location.href='manage_tournaments.php';</script>";
    exit();
}

$message = "";

// ফিক্সচার অ্যাড করার লজিক
if (isset($_POST['add_fixture'])) {
    $team1 = (int)$_POST['team1_id'];
    $team2 = (int)$_POST['team2_id'];
    $match_date = mysqli_real_escape_string($conn, $_POST['match_date']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $match_type = mysqli_real_escape_string($conn, $_POST['match_type']);

    if ($team1 == $team2) {
        $message = "<div class='bg-red-500 text-white p-3 rounded mb-4'>Error: Same teams!</div>";
    } else {
        $sql = "INSERT INTO fixtures (tournament_id, team1_id, team2_id, match_date, venue, match_type) 
                VALUES ($t_id, $team1, $team2, '$match_date', '$venue', '$match_type')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='bg-emerald-600 text-white p-3 rounded mb-4'>Match added!</div>";
        }
    }
}

// ডাটা রিড করা
$teams_res = mysqli_query($conn, "SELECT t.id, t.team_full_name FROM teams t 
                                JOIN tournament_teams tt ON t.id = tt.team_id 
                                WHERE tt.tournament_id = $t_id");

$fixtures_res = mysqli_query($conn, "SELECT f.*, t1.team_full_name as team1_name, t2.team_full_name as team2_name 
                                    FROM fixtures f 
                                    JOIN teams t1 ON f.team1_id = t1.id 
                                    JOIN teams t2 ON f.team2_id = t2.id 
                                    WHERE f.tournament_id = $t_id 
                                    ORDER BY f.match_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fixtures - <?php echo $t_info['tournament_name']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-10">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-3xl font-black italic uppercase"><?php echo $t_info['tournament_name']; ?> <span class="text-blue-600">Fixtures</span></h1>
            <p class="mb-8 text-gray-500">Manage matches for this tournament.</p>
            
            <?php echo $message; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border h-fit">
                    <form action="" method="POST" class="space-y-4">
                        <select name="team1_id" class="w-full border p-3 rounded-xl font-bold" required>
                            <option value="">Select Team 1</option>
                            <?php while($t = mysqli_fetch_assoc($teams_res)): ?>
                                <option value="<?php echo $t['id']; ?>"><?php echo $t['team_full_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                        <p class="text-center font-bold">VS</p>
                        <select name="team2_id" class="w-full border p-3 rounded-xl font-bold" required>
                            <option value="">Select Team 2</option>
                            <?php mysqli_data_seek($teams_res, 0); while($t = mysqli_fetch_assoc($teams_res)): ?>
                                <option value="<?php echo $t['id']; ?>"><?php echo $t['team_full_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                        <input type="text" name="match_type" placeholder="Match Type" class="w-full border p-3 rounded-xl" required>
                        <input type="datetime-local" name="match_date" class="w-full border p-3 rounded-xl" required>
                        <input type="text" name="venue" placeholder="Venue" class="w-full border p-3 rounded-xl" required>
                        <button type="submit" name="add_fixture" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold uppercase">Add Match</button>
                    </form>
                </div>

                <div class="lg:col-span-2 space-y-4">
                    <?php if(mysqli_num_rows($fixtures_res) > 0): while($f = mysqli_fetch_assoc($fixtures_res)): ?>
                        <div class="bg-white p-5 rounded-2xl border flex justify-between items-center shadow-sm">
                            <div class="flex-1">
                                <p class="text-xs font-bold text-blue-500"><?php echo $f['match_type']; ?></p>
                                <div class="text-lg font-black italic uppercase">
                                    <?php echo $f['team1_name']; ?> <span class="text-gray-300 mx-2">VS</span> <?php echo $f['team2_name']; ?>
                                </div>
                                <p class="text-[10px] text-gray-400 font-bold"><?php echo $f['match_date']; ?> | <?php echo $f['venue']; ?></p>
                            </div>
                        </div>
                    <?php endwhile; else: ?>
                        <div class="p-10 bg-white rounded-2xl border-2 border-dashed text-center text-gray-400 font-bold">No matches scheduled.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>