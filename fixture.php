<?php 
include 'config.php'; 
if(file_exists('header.php')){
    include 'header.php';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match Schedule</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .neon-text { color: #ccff00; }
        .neon-bg { background-color: #ccff00; }

        .team-name {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media (prefers-color-scheme: light) {
            .dynamic-bg { background-color: #ffffff; color: #1a1a1a; }
            .card-bg { background-color: #f8fafc; border-color: #e2e8f0; }
            .main-text { color: #1a1a1a; }
        }
    </style>
</head>

<body class="bg-inherit text-inherit p-4 md:p-10 min-h-screen">

    <div class="max-w-2xl mx-auto">

        <!-- 🔥 FIXED HEADER (LIKE TOURNAMENT STYLE BG) -->
        <div class="mb-10 text-center md:text-left">

            <!-- MATCH -->
            <div class="inline-block bg-slate-900 dark:bg-white px-6 py-2 mb-2 skew-x-[-10deg] shadow-lg">
                <h1 class="text-4xl md:text-6xl font-black italic uppercase tracking-tighter leading-none text-white dark:text-black skew-x-[10deg]">
                    MATCH
                </h1>
            </div>

            <!-- SCHEDULE -->
            <div class="inline-block bg-slate-900 dark:bg-white px-6 py-2 skew-x-[-10deg] shadow-lg">
                <h1 class="text-4xl md:text-6xl font-black italic uppercase tracking-tighter neon-text leading-none skew-x-[10deg]">
                    SCHEDULE
                </h1>
            </div>

        </div>
        <!-- 🔥 END FIX -->

        <?php if (!isset($_GET['tid'])): ?>
            <h3 class="text-slate-500 font-bold uppercase text-[10px] mb-4 tracking-widest text-center md:text-left italic">Select Tournament</h3>
            <div class="grid grid-cols-1 gap-4">
                <?php
                $tournaments = mysqli_query($conn, "SELECT * FROM tournaments ORDER BY id DESC");
                while($t = mysqli_fetch_assoc($tournaments)):
                ?>
                <a href="?tid=<?= $t['id'] ?>" class="block group">
                    <div class="bg-white dark:bg-[#1a1a1a] border border-slate-200 dark:border-slate-800 p-6 rounded-2xl flex justify-between items-center group-hover:border-neon-text transition-all duration-300">
                        <span class="text-lg md:text-2xl font-black italic uppercase text-slate-800 dark:text-white group-hover:neon-text transition"><?= $t['tournament_name'] ?></span>
                        <i class="fa-solid fa-chevron-right text-slate-400 dark:text-slate-600 group-hover:neon-text group-hover:translate-x-2 transition-all"></i>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>

        <?php else: 
            $tid = (int)$_GET['tid'];
            $t_query = mysqli_query($conn, "SELECT tournament_name FROM tournaments WHERE id = $tid");
            $t_data = mysqli_fetch_assoc($t_query);
        ?>
            <div class="mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="bg-slate-900 dark:bg-white text-white dark:text-black py-2 px-6 skew-x-[-10deg] shadow-lg">
                    <h2 class="text-xl md:text-2xl font-black uppercase italic skew-x-[10deg]"><?= $t_data['tournament_name'] ?></h2>
                </div>
                <a href="?" class="text-xs uppercase font-bold text-slate-500 hover:text-neon-text transition border-b border-slate-200 dark:border-slate-800 pb-1">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Back to List
                </a>
            </div>

            <div class="space-y-12">
                <?php
                $matches = mysqli_query($conn, "SELECT * FROM fixtures WHERE tournament_id=$tid ORDER BY match_date ASC");
                if(mysqli_num_rows($matches) > 0):
                    while($m = mysqli_fetch_assoc($matches)):
                ?>
                <div class="relative group">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-slate-900 dark:bg-white text-white dark:text-black px-4 py-1 text-[11px] font-black italic z-30 shadow-md">
                        <?= date('H.i', strtotime($m['match_time'])) ?>
                    </div>

                    <div class="flex items-center gap-1 md:gap-2">
                        <div class="flex-1 neon-bg text-black p-3 md:p-5 font-black text-center uppercase italic text-sm md:text-xl shadow-lg">
                            <span class="team-name"><?= $m['team1'] ?></span>
                        </div>

                        <div class="relative bg-slate-900 dark:bg-black border-2 border-white dark:border-white w-10 h-10 md:w-14 md:h-14 flex items-center justify-center font-black italic text-xs md:text-base z-20 shrink-0 mx-1 md:mx-2 rotate-[15deg] text-white">
                            <span class="-rotate-[15deg]">VS</span>
                        </div>

                        <div class="flex-1 neon-bg text-black p-3 md:p-5 font-black text-center uppercase italic text-sm md:text-xl shadow-lg">
                            <span class="team-name"><?= $m['team2'] ?></span>
                        </div>
                    </div>

                    <div class="bg-slate-50 dark:bg-[#111] border-x border-b border-slate-200 dark:border-slate-800 mx-4 p-3 text-center rounded-b-xl group-hover:border-slate-400 dark:group-hover:border-slate-600 transition">
                        <p class="text-[10px] md:text-xs uppercase font-bold tracking-[0.2em] text-slate-500 dark:text-slate-400">
                            <?= date('l, d F', strtotime($m['match_date'])) ?> 
                            <span class="mx-2 text-slate-300 dark:text-slate-700">|</span> 
                            <span class="neon-text"><?= $m['venue'] ?></span>
                        </p>
                    </div>
                </div>
                <?php endwhile; 
                else: ?>
                    <div class="bg-slate-50 dark:bg-[#111] rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 p-20 text-center">
                        <i class="fa-solid fa-calendar-xmark text-4xl text-slate-300 dark:text-slate-700 mb-4"></i>
                        <p class="text-slate-400 dark:text-slate-600 italic font-bold uppercase tracking-widest">No matches scheduled yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-20">
        <?php if(file_exists('footer.php')){ include 'footer.php'; } ?>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>