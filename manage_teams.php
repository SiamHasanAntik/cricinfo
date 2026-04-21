<?php
// ১. ডাটাবেস কানেকশন
include 'config.php'; // আপনার কানেকশন ফাইলটি ইনক্লুড করা ভালো

$message = "";

// ২. নতুন টিম অ্যাড করার লজিক
if (isset($_POST['add_team'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $short_name = mysqli_real_escape_string($conn, $_POST['short_name']);
    
    $logo_name = "default_team.png"; // ডিফল্ট নাম
    
    if (!empty($_FILES['team_logo']['name'])) {
        // পাথ আপডেট করা হয়েছে (সবার সাথে মিল রাখার জন্য শুধু uploads/ ব্যবহার করুন)
        $target_dir = "uploads/"; 
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        // ফাইলের নাম থেকে স্পেস সরিয়ে ইউনিক নাম দেওয়া হচ্ছে
        $file_ext = pathinfo($_FILES["team_logo"]["name"], PATHINFO_EXTENSION);
        $logo_name = $short_name . "_" . time() . "." . $file_ext; 
        $target_file = $target_dir . $logo_name;

        if (move_uploaded_file($_FILES["team_logo"]["tmp_name"], $target_file)) {
            // আপলোড সফল
        } else {
            $logo_name = "default_team.png";
        }
    }

    $sql = "INSERT INTO teams (team_full_name, team_short_name, team_logo) VALUES ('$full_name', '$short_name', '$logo_name')";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='bg-emerald-600 text-white p-4 rounded-xl mb-6 font-bold shadow-lg animate-bounce'>Team Added Successfully!</div>";
    }
}

// ৩. ডিলিট লজিক
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    // ডিলিট করার আগে ছবি ডিলিট করা (অপশনাল কিন্তু ভালো প্র্যাকটিস)
    $res = mysqli_query($conn, "SELECT team_logo FROM teams WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if($row['team_logo'] != 'default_team.png' && file_exists("uploads/".$row['team_logo'])){
        unlink("uploads/".$row['team_logo']);
    }
    
    mysqli_query($conn, "DELETE FROM teams WHERE id=$id");
    header("Location: manage_teams.php");
    exit();
}

// ৪. ডাটা রিড করা
$teams = mysqli_query($conn, "SELECT * FROM teams ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Teams - Admin</title>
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
        <div class="max-w-6xl mx-auto">
            <header class="mb-10">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Manage <span class="text-blue-600">Teams</span></h1>
                <p class="text-slate-500 font-medium">Add, update, or remove cricket teams from your database.</p>
            </header>
            
            <?php echo $message; ?>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
                
                <div class="xl:col-span-1">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 sticky top-10">
                        <h2 class="text-lg font-black text-slate-700 mb-6 flex items-center uppercase tracking-widest">
                            <i class="fa fa-plus-circle mr-3 text-blue-600"></i> New Team
                        </h2>
                        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Team Full Name</label>
                                <input type="text" name="full_name" placeholder="e.g. Bangladesh" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-slate-700" required>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Short Code</label>
                                <input type="text" name="short_name" placeholder="e.g. BAN" class="w-full bg-slate-50 border-slate-200 border p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-bold text-slate-700" required>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Team Logo (PNG/JPG/WEBP)</label>
                                <input type="file" name="team_logo" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                            </div>

                            <button type="submit" name="add_team" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-xl shadow-blue-200">
                                Save Team
                            </button>
                        </form>
                    </div>
                </div>

                <div class="xl:col-span-2">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="p-5 font-black text-slate-400 text-[10px] uppercase tracking-widest">Team Identity</th>
                                    <th class="p-5 font-black text-slate-400 text-[10px] uppercase tracking-widest text-center">Code</th>
                                    <th class="p-5 font-black text-slate-400 text-[10px] uppercase tracking-widest text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php if($teams && mysqli_num_rows($teams) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($teams)): ?>
                                    <tr class="hover:bg-slate-50/50 transition group">
                                        <td class="p-5 flex items-center space-x-4">
                                            <div class="w-12 h-12 bg-white border border-slate-100 rounded-2xl shadow-sm p-1.5 flex items-center justify-center overflow-hidden">
                                                <img src="uploads/<?php echo $row['team_logo']; ?>" 
                                                     class="max-h-full max-w-full object-contain" 
                                                     onerror="this.src='https://via.placeholder.com/100?text=Logo'">
                                            </div>
                                            <span class="font-black text-slate-700 italic uppercase"><?php echo htmlspecialchars($row['team_full_name']); ?></span>
                                        </td>
                                        <td class="p-5 text-center">
                                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 rounded-lg font-black text-xs"><?php echo htmlspecialchars($row['team_short_name']); ?></span>
                                        </td>
                                        <td class="p-5 text-center">
                                            <a href="?delete_id=<?php echo $row['id']; ?>" class="inline-flex items-center justify-center w-10 h-10 bg-red-50 text-red-400 rounded-xl hover:bg-red-500 hover:text-white transition shadow-sm" onclick="return confirm('Delete this team?')">
                                                <i class="fa fa-trash text-sm"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="p-20 text-center text-slate-400 font-bold italic">
                                            No teams registered yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>