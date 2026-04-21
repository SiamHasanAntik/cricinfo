<?php
// ১. ডাটাবেস কানেকশন ও এরর রিপোর্টিং
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db_host = "localhost";
$db_user = "root";       
$db_pass = "";           
$db_name = "cricket_db"; 

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) { die("Connection Failed: " . mysqli_connect_error()); }

// ২. ডাটাবেস টেবিল চেক ও অটো-ক্রিয়েশন
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `tournaments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tournament_name` varchar(100) NOT NULL,
  `season` varchar(20) DEFAULT '2026',
  `status` enum('upcoming','ongoing','completed') DEFAULT 'upcoming',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `tournament_teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tournament_id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$message = "";

// ৩. টুর্নামেন্ট অ্যাড করার লজিক
if (isset($_POST['add_tournament'])) {
    $t_name = mysqli_real_escape_string($conn, $_POST['tournament_name']);
    $season = mysqli_real_escape_string($conn, $_POST['season']);
    $selected_teams = $_POST['teams'] ?? []; 

    $sql = "INSERT INTO tournaments (tournament_name, season, status) VALUES ('$t_name', '$season', 'upcoming')";
    if (mysqli_query($conn, $sql)) {
        $t_id = mysqli_insert_id($conn); 
        foreach ($selected_teams as $team_id) {
            $team_id = (int)$team_id;
            mysqli_query($conn, "INSERT INTO tournament_teams (tournament_id, team_id) VALUES ($t_id, $team_id)");
        }
        $message = "<div class='bg-emerald-600 text-white p-3 rounded-xl mb-6 shadow-lg font-bold'>Tournament created successfully!</div>";
    }
}

// ৪. ডিলিট লজিক
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM tournaments WHERE id=$id");
    mysqli_query($conn, "DELETE FROM tournament_teams WHERE tournament_id=$id");
    echo "<script>window.location.href='manage_tournaments.php';</script>";
    exit();
}

// ৫. ডাটা রিড করা
$teams_res = mysqli_query($conn, "SELECT id, team_full_name, team_short_name FROM teams");
$tournaments = mysqli_query($conn, "SELECT * FROM tournaments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tournaments - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 flex min-h-screen font-sans">

    <?php 
    if(file_exists('sidebar.php')){
        include 'sidebar.php'; 
    } else {
        echo '<div class="w-72 bg-slate-900 text-white p-6 hidden lg:block italic">Sidebar file missing!</div>';
    }
    ?>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <div class="max-w-6xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Tournaments <span class="text-blue-600">& Series</span></h1>
                <p class="text-slate-500 font-medium">Create and manage your cricket leagues and world cups.</p>
            </header>
            
            <?php echo $message; ?>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
                
                <div class="xl:col-span-1">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 sticky top-10">
                        <h2 class="text-lg font-black text-slate-700 mb-6 flex items-center uppercase tracking-widest">
                            <i class="fa fa-plus-circle mr-3 text-blue-600"></i> New Tournament
                        </h2>
                        <form action="" method="POST" class="space-y-5">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Tournament Name</label>
                                <input type="text" name="tournament_name" placeholder="e.g. IPL 2026" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-slate-700" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Season / Year</label>
                                <input type="text" name="season" value="2026" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold" required>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-3">Participating Teams</label>
                                <div class="max-h-60 overflow-y-auto space-y-2 pr-2 custom-scrollbar">
                                    <?php if($teams_res && mysqli_num_rows($teams_res) > 0): 
                                        while($t = mysqli_fetch_assoc($teams_res)): ?>
                                        <label class="flex items-center p-3 bg-slate-50 rounded-xl border border-slate-100 hover:border-blue-300 cursor-pointer transition">
                                            <input type="checkbox" name="teams[]" value="<?php echo $t['id']; ?>" class="w-5 h-5 rounded border-slate-300 text-blue-600">
                                            <span class="ml-3 text-sm font-bold text-slate-600"><?php echo htmlspecialchars($t['team_full_name']); ?></span>
                                        </label>
                                    <?php endwhile; 
                                    else: ?>
                                        <p class="text-xs text-red-500 italic">No teams found! Add teams first.</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button type="submit" name="add_tournament" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-xl shadow-blue-200">
                                Start Tournament
                            </button>
                        </form>
                    </div>
                </div>

                <div class="xl:col-span-2 space-y-6">
                    <?php if ($tournaments && mysqli_num_rows($tournaments) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($tournaments)): 
                            $tid = $row['id'];
                            $count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM tournament_teams WHERE tournament_id=$tid");
                            $count_data = mysqli_fetch_assoc($count_res);
                            $current_status = isset($row['status']) ? $row['status'] : 'upcoming';
                        ?>
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:shadow-md transition group">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-[0.2em] mb-1 block"><?php echo htmlspecialchars($row['season']); ?> SEASON</span>
                                    <h3 class="text-2xl font-black text-slate-800 italic uppercase"><?php echo htmlspecialchars($row['tournament_name']); ?></h3>
                                    <div class="mt-4 flex items-center space-x-4">
                                        <span class="text-xs font-bold bg-slate-100 text-slate-600 px-3 py-1 rounded-full flex items-center">
                                            <i class="fa fa-users mr-2"></i> <?php echo $count_data['total']; ?> Teams
                                        </span>
                                        <span class="text-[10px] font-black bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full uppercase">
                                            <?php echo htmlspecialchars($current_status); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="manage_fixtures.php?t_id=<?php echo $tid; ?>" class="bg-slate-800 text-white p-3 rounded-xl hover:bg-black transition flex items-center justify-center w-12 h-12 shadow-lg">
                                        <i class="fa fa-calendar-alt text-lg"></i>
                                    </a>
                                    <a href="?delete_id=<?php echo $tid; ?>" onclick="return confirm('Delete tournament?')" class="bg-red-50 text-red-400 p-3 rounded-xl hover:bg-red-500 hover:text-white transition flex items-center justify-center w-12 h-12">
                                        <i class="fa fa-trash text-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-slate-200 text-slate-400 font-bold italic">
                            No tournaments found. Create your first one!
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</body>
</html>