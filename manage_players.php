<?php
// ১. ডাটাবেস কানেকশন
$db_host = "localhost";
$db_user = "root";       
$db_pass = "";           
$db_name = "cricket_db"; 

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

$message = "";

// ২. প্লেয়ার অ্যাড করার লজিক
if (isset($_POST['add_player'])) {
    $name = mysqli_real_escape_string($conn, $_POST['player_name']);
    $age = (int)$_POST['age'];
    $match = (int)$_POST['total_match'];
    $run = (int)$_POST['total_run'];
    $wicket = (int)$_POST['total_wicket'];
    $team_id = (int)$_POST['running_team_id'];

    $sql = "INSERT INTO players (player_name, age, total_match, total_run, total_wicket, running_team_id) 
            VALUES ('$name', '$age', '$match', '$run', '$wicket', '$team_id')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-emerald-600 text-white p-4 rounded-xl mb-6 font-bold shadow-lg'>Player Added Successfully!</div>";
    }
}

// ৩. প্লেয়ার আপডেট করার লজিক (Inline Edit)
if (isset($_POST['update_player'])) {
    $id = (int)$_POST['player_id'];
    $name = mysqli_real_escape_string($conn, $_POST['player_name']);
    $age = (int)$_POST['age'];
    $match = (int)$_POST['total_match'];
    $run = (int)$_POST['total_run'];
    $wicket = (int)$_POST['total_wicket'];
    $team_id = (int)$_POST['running_team_id'];

    $sql = "UPDATE players SET player_name='$name', age='$age', total_match='$match', 
            total_run='$run', total_wicket='$wicket', running_team_id='$team_id' WHERE id=$id";
    
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-blue-600 text-white p-4 rounded-xl mb-6 font-bold shadow-lg'>Player Data Updated!</div>";
    }
}

// ৪. ডিলিট লজিক
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM players WHERE id=$id");
    echo "<script>window.location.href='manage_players.php';</script>";
    exit();
}

// ৫. ডাটা তুলে আনা (Teams & Players)
$teams_list = mysqli_query($conn, "SELECT id, team_full_name FROM teams");
$players = mysqli_query($conn, "SELECT p.*, t.team_short_name FROM players p 
                                LEFT JOIN teams t ON p.running_team_id = t.id 
                                ORDER BY p.id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Players - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen font-sans">

    <?php 
    if(file_exists('sidebar.php')){
        include 'sidebar.php'; 
    }
    ?>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Manage <span class="text-blue-600">Players</span></h1>
                <p class="text-slate-500 font-medium">Control player statistics, team assignments, and performance data.</p>
            </header>
            
            <?php echo $message; ?>

            <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
                
                <div class="xl:col-span-1">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 sticky top-10">
                        <h2 class="text-lg font-black text-slate-700 mb-6 flex items-center uppercase tracking-widest">
                            <i class="fa fa-user-plus mr-3 text-blue-600"></i> New Player
                        </h2>
                        <form action="" method="POST" class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Player Full Name</label>
                                <input type="text" name="player_name" placeholder="e.g. Shakib Al Hasan" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-slate-700" required>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Age</label>
                                    <input type="number" name="age" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Matches</label>
                                    <input type="number" name="total_match" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Total Runs</label>
                                    <input type="number" name="total_run" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold text-emerald-600">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Total Wickets</label>
                                    <input type="number" name="total_wicket" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold text-red-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Assign Team</label>
                                <select name="running_team_id" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl font-bold text-slate-700 outline-none" required>
                                    <option value="">Select Team</option>
                                    <?php 
                                    mysqli_data_seek($teams_list, 0);
                                    while($t = mysqli_fetch_assoc($teams_list)): ?>
                                        <option value="<?php echo $t['id']; ?>"><?php echo $t['team_full_name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <button type="submit" name="add_player" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-xl shadow-blue-200">
                                Register Player
                            </button>
                        </form>
                    </div>
                </div>

                <div class="xl:col-span-3">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr class="text-[10px] font-black uppercase text-slate-400 tracking-widest">
                                    <th class="p-5">Player Profile</th>
                                    <th class="p-5 text-center">Age</th>
                                    <th class="p-5 text-center">Stats (M/R/W)</th>
                                    <th class="p-5 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php while($row = mysqli_fetch_assoc($players)): ?>
                                <tr class="hover:bg-slate-50/50 transition">
                                    <form action="" method="POST">
                                        <input type="hidden" name="player_id" value="<?php echo $row['id']; ?>">
                                        
                                        <td class="p-5">
                                            <input type="text" name="player_name" value="<?php echo $row['player_name']; ?>" class="font-black text-slate-700 uppercase italic bg-transparent border-b border-transparent focus:border-blue-400 outline-none w-full mb-1">
                                            <select name="running_team_id" class="text-[10px] font-black uppercase text-blue-600 bg-transparent outline-none cursor-pointer">
                                                <?php 
                                                mysqli_data_seek($teams_list, 0);
                                                while($t = mysqli_fetch_assoc($teams_list)): ?>
                                                    <option value="<?php echo $t['id']; ?>" <?php echo ($t['id'] == $row['running_team_id']) ? 'selected' : ''; ?>>
                                                        <?php echo $t['team_full_name']; ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </td>
                                        
                                        <td class="p-5 text-center">
                                            <input type="number" name="age" value="<?php echo $row['age']; ?>" class="w-12 text-center bg-slate-100 rounded-lg p-1 font-bold text-slate-600 outline-none">
                                        </td>
                                        
                                        <td class="p-5 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <input type="number" name="total_match" value="<?php echo $row['total_match']; ?>" class="w-10 text-center bg-white border border-slate-200 rounded p-1 text-xs font-bold" title="Matches">
                                                <input type="number" name="total_run" value="<?php echo $row['total_run']; ?>" class="w-14 text-center bg-emerald-50 border border-emerald-100 rounded p-1 text-xs font-black text-emerald-600" title="Runs">
                                                <input type="number" name="total_wicket" value="<?php echo $row['total_wicket']; ?>" class="w-10 text-center bg-red-50 border border-red-100 rounded p-1 text-xs font-black text-red-500" title="Wickets">
                                            </div>
                                        </td>
                                        
                                        <td class="p-5 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <button type="submit" name="update_player" class="w-9 h-9 flex items-center justify-center bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition shadow-sm">
                                                    <i class="fa fa-save text-sm"></i>
                                                </button>
                                                <a href="?delete_id=<?php echo $row['id']; ?>" class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-400 rounded-xl hover:bg-red-500 hover:text-white transition shadow-sm" onclick="return confirm('Delete this player?')">
                                                    <i class="fa fa-trash text-sm"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </form>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>