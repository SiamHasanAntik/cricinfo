<?php
// ১. Error Reporting (ডেভেলপমেন্ট মোডে এটি খুব কাজের)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ২. Database Configuration
$db_host = "localhost";
$db_user = "root";       
$db_pass = "";           
$db_name = "cricket_db"; 

// ৩. Connection Create
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// ৪. Connection Check
if (!$conn) {
    die("<div style='color:red; font-family:sans-serif; padding:20px; border:1px solid red;'>
            <strong>Database Connection Error:</strong> " . mysqli_connect_error() . "
         </div>");
}

// ৫. Character Set (বাংলা সাপোর্ট এবং ইমোজি ঠিক রাখার জন্য)
mysqli_set_charset($conn, "utf8mb4");

// ৬. Timezone Set
date_default_timezone_set('Asia/Dhaka');

// ৭. অটো-টেবিল ক্রিয়েশন (যদি টেবিল না থাকে তবে অটো তৈরি হবে)
// এটি করলে আপনার হোয়াইট স্ক্রিন আসার সম্ভাবনা কমে যাবে
$table_check = "CREATE TABLE IF NOT EXISTS `teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `team_full_name` varchar(100) NOT NULL,
  `team_short_name` varchar(10) NOT NULL,
  `team_logo` varchar(255) DEFAULT 'default_team.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

mysqli_query($conn, $table_check);

// ৮. আপলোড ফোল্ডার অটো-তৈরি (লোগো আপলোডের জন্য)
$upload_path = "uploads/teams/";
if (!is_dir($upload_path)) {
    mkdir($upload_path, 0777, true);
}

?>