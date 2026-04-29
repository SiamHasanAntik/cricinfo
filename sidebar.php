<div class="w-72 bg-slate-900 text-white min-h-screen p-6 hidden lg:block shadow-2xl flex-shrink-0 relative">
    <div class="mb-10 px-2">
        <h2 class="text-2xl font-black text-blue-400 tracking-tighter uppercase italic">
            Cric Control
        </h2>
        <p class="text-[10px] text-slate-500 font-bold tracking-widest uppercase">Admin Dashboard</p>
    </div>

    <nav class="space-y-2 text-sm font-bold">

        <a href="update_header.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage Header
        </a>

        <a href="update_footer.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage Footer
        </a>

                <a href="manage_site.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage Site
        </a>

        
        <a href="manage_teams.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage Teams
        </a>

                <a href="manage_matches.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage matches
        </a>

                <a href="admin_fixture.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            manage_fixtures
        </a>

        <a href="manage_players.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_players.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-user-plus w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_players.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Manage Players
        </a>

        
                <a href="add_news.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Add news
        </a>

                      <a href="add_page.php" class="flex items-center p-3 rounded-xl transition group <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-users w-8 text-lg <?php echo basename($_SERVER['PHP_SELF']) == 'manage_teams.php' ? 'text-white' : 'group-hover:text-blue-400'; ?>"></i> 
            Add New Page
        </a>
                <a href="manage_pages.php" class="flex items-center p-3 rounded-xl transition group <?php echo (basename($_SERVER['PHP_SELF']) == 'manage_tournaments.php' || basename($_SERVER['PHP_SELF']) == 'manage_fixtures.php') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-trophy w-8 text-lg <?php echo (basename($_SERVER['PHP_SELF']) == 'manage_tournaments.php' || basename($_SERVER['PHP_SELF']) == 'manage_fixtures.php') ? 'text-yellow-400' : 'group-hover:text-yellow-400'; ?>"></i> 
            manage_pages
        </a>

        <a href="manage_tournaments.php" class="flex items-center p-3 rounded-xl transition group <?php echo (basename($_SERVER['PHP_SELF']) == 'manage_tournaments.php' || basename($_SERVER['PHP_SELF']) == 'manage_fixtures.php') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
            <i class="fa fa-trophy w-8 text-lg <?php echo (basename($_SERVER['PHP_SELF']) == 'manage_tournaments.php' || basename($_SERVER['PHP_SELF']) == 'manage_fixtures.php') ? 'text-yellow-400' : 'group-hover:text-yellow-400'; ?>"></i> 
            Tournaments
        </a>

        <div class="pt-5 pb-2">
            <hr class="border-slate-800">
        </div>

        <a href="index.php" target="_blank" class="flex items-center p-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl transition group">
            <i class="fa fa-globe w-8 text-lg group-hover:text-emerald-400"></i> 
            View Live Site
        </a>

        <a href="#" class="flex items-center p-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl transition group">
            <i class="fa fa-cog w-8 text-lg group-hover:text-slate-200"></i> 
            Settings
        </a>

    </nav>

    <div class="absolute bottom-8 left-6 right-6">
        <div class="bg-slate-800/50 p-4 rounded-2xl border border-slate-700">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-black text-white shadow-inner">
                    S
                </div>
                <div>
                    <p class="text-xs font-black text-white italic">Siam Hasan Antik</p>
                    <p class="text-[10px] text-slate-500 font-bold">Administrator</p>
                </div>
            </div>
        </div>
    </div>
</div>