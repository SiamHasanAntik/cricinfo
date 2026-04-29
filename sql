-- ১. সাইট সেটিংস টেবিল (লোগো এবং কালার কন্ট্রোল)
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(100) DEFAULT 'Cric Control',
  `site_logo` varchar(255) DEFAULT 'logo.png',
  `header_color` varchar(20) DEFAULT '#03a9f4',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ডিফল্ট সেটিংস ইনসার্ট
INSERT INTO `site_settings` (`site_name`, `header_color`) VALUES ('Cric Control Admin', '#03a9f4');

-- ২. হেডার মেনু অপশন (ডাইনামিক মেনু বার)
CREATE TABLE IF NOT EXISTS `header_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL,
  `link` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- মেনু ডাটা ইনসার্ট
INSERT INTO `header_options` (`title`, `link`, `sort_order`) VALUES 
('Live Scores', 'live-scores.php', 1),
('IPL 2026', 'series/ipl-2026.php', 2),
('Series', 'series.php', 3),
('Teams', 'teams.php', 4),
('News', 'news.php', 5),
('Stats', 'stats.php', 8);

-- ৩. টিম টেবিল
CREATE TABLE IF NOT EXISTS `teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `team_full_name` varchar(100) NOT NULL,
  `team_short_name` varchar(10) NOT NULL,
  `team_logo` varchar(255) DEFAULT 'default_team.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ৪. প্লেয়ার টেবিল
CREATE TABLE IF NOT EXISTS `players` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `player_name` varchar(100) NOT NULL,
  `age` int(3) NOT NULL,
  `total_match` int(11) DEFAULT 0,
  `total_run` int(11) DEFAULT 0,
  `total_wicket` int(11) DEFAULT 0,
  `running_team_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ৫. টুর্নামেন্ট টেবিল
CREATE TABLE IF NOT EXISTS `tournaments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tournament_name` varchar(100) NOT NULL,
  `season` varchar(20) DEFAULT '2026',
  `status` enum('upcoming', 'ongoing', 'completed') DEFAULT 'upcoming',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ৬. টুর্নামেন্ট টিম (টুর্নামেন্টে কোন টিম খেলবে - Mapping Table)
CREATE TABLE IF NOT EXISTS `tournament_teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tournament_id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ৭. ফিক্সচার/ম্যাচ টেবিল
CREATE TABLE IF NOT EXISTS `fixtures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tournament_id` int(11) NOT NULL,
  `team1_id` int(11) NOT NULL,
  `team2_id` int(11) NOT NULL,
  `match_date` datetime NOT NULL,
  `venue` varchar(150) NOT NULL,
  `match_type` varchar(50) DEFAULT 'Group Match',
  `status` enum('scheduled', 'live', 'completed', 'cancelled') DEFAULT 'scheduled',
  `winner_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `live_matches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `match_title` varchar(100) DEFAULT NULL,
  `venue` varchar(100) DEFAULT NULL,
  `team1_id` int(11) NOT NULL,
  `team2_id` int(11) NOT NULL,
  `team1_score` varchar(20) DEFAULT '0/0',
  `team2_score` varchar(20) DEFAULT '0/0',
  `overs` varchar(20) DEFAULT '0',
  `target` varchar(10) DEFAULT NULL,
  `match_status` varchar(255) DEFAULT NULL,
  `is_live` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS match_scorecard (
    id INT AUTO_INCREMENT PRIMARY KEY,
    match_id INT NOT NULL,
    player_name VARCHAR(255) NOT NULL,
    team_id INT NOT NULL,
    runs INT DEFAULT 0,
    balls INT DEFAULT 0,
    fours INT DEFAULT 0,
    sixes INT DEFAULT 0,
    wickets INT DEFAULT 0,
    overs_bowled DECIMAL(3,1) DEFAULT 0.0,
    is_out TINYINT(1) DEFAULT 0,
    out_type VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (match_id) REFERENCES live_matches(id) ON DELETE CASCADE
);

ALTER TABLE match_scorecard 
ADD COLUMN IF NOT EXISTS bowling_overs VARCHAR(10) DEFAULT '0.0',
ADD COLUMN IF NOT EXISTS bowling_runs INT DEFAULT 0;

ALTER TABLE live_matches 
ADD COLUMN team1_overs VARCHAR(10) DEFAULT '0',
ADD COLUMN team2_overs VARCHAR(10) DEFAULT '0';

CREATE TABLE footer_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    quote_text TEXT,
    quote_author VARCHAR(255),
    key_series TEXT,
    quick_links TEXT,
    social_links TEXT,
    apps_links TEXT,
    espn_sites TEXT,
    copyright_text VARCHAR(255)
);

-- প্রাথমিক কিছু ডাটা ইনসার্ট করুন
INSERT INTO footer_settings (quote_text, quote_author, key_series, quick_links, social_links, apps_links, espn_sites, copyright_text) 
VALUES (
    'I felt like as a batting coach, I was on the mast and the boat was sinking',
    'Gujarat Titans coach Matthew Hayden',
    'IPL 2026, WPL 2026, Men\'s T20 World Cup',
    'T20 Timeout, Match Day, ICC Rankings',
    'Instagram, WhatsApp, Twitter, Facebook',
    'Android App, iOS App',
    'The Cricket Monthly, ESPN',
    '© 2026 ESPN Sports Media Ltd. All rights reserved'
);

-- যদি আগের টেবিল না থাকে তবে এটি কাজ করবে, থাকলে নিচের কলামগুলো চেক করে নিবেন
CREATE TABLE IF NOT EXISTS footer_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    quote_text TEXT,
    quote_author VARCHAR(255),
    key_series TEXT,
    quick_links TEXT,
    social_links TEXT,
    apps_links TEXT,
    espn_sites TEXT,
    copyright_text VARCHAR(255),
    -- নিউজ সেকশন এর জন্য নতুন কলাম
    news_title TEXT,
    news_desc TEXT,
    news_image TEXT,
    featured_tag VARCHAR(50)
);

-- প্রাথমিক ডাটা (যদি আগে ইনসার্ট না করে থাকেন)
INSERT INTO footer_settings (id, quote_text, quote_author, key_series, quick_links, news_title, news_desc, news_image, featured_tag) 
VALUES (1, 'I felt like as a batting coach...', 'Matthew Hayden', 'IPL 2026, WPL 2026', 'World Cup, Schedule, Rankings', 'Shakib Al Hasan sets a new record', 'The veteran all-rounder proved his worth again...', 'https://via.placeholder.com/800x450', 'Featured')
ON DUPLICATE KEY UPDATE id=1;

CREATE TABLE IF NOT EXISTS news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    image TEXT,
    tag VARCHAR(50) DEFAULT 'Featured',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE match_scorecard ADD COLUMN IF NOT EXISTS bowling_maidens INT DEFAULT 0;

ALTER TABLE match_scorecard ADD COLUMN player_role ENUM('batsman', 'bowler') DEFAULT 'batsman';

SELECT player_name, match_id, COUNT(id) as total_entries 
FROM match_scorecard 
WHERE match_id = 3 
GROUP BY player_name 
HAVING total_entries > 1;

DELETE FROM match_scorecard 
WHERE player_role = 'batsman' 
AND runs = 0 
AND balls = 0 
AND is_out = 0;

DELETE FROM match_scorecard 
WHERE player_role = 'bowler' 
AND bowling_overs = 0 
AND bowling_runs = 0;

ALTER TABLE match_scorecard 
ADD COLUMN bowling_maidens int(11) DEFAULT 0 AFTER bowling_overs;

-- যারা ০ রান করেছে এবং আউট হয়নি (ভুল এন্ট্রি) তাদের মুছুন
DELETE FROM match_scorecard 
WHERE player_role = 'batsman' AND runs = 0 AND balls = 0 AND is_out = 0;

-- যারা এক ওভারও বল করেনি তাদের বোলিং লিস্ট থেকে মুছুন
DELETE FROM match_scorecard 
WHERE player_role = 'bowler' AND bowling_overs = '0.0' AND bowling_runs = 0;

SELECT player_name, team_id, player_role FROM match_scorecard WHERE player_name = 'BABAR';

-- ১. চেক করো বাবর কোন টিমের আন্ডারে আছে
SELECT id, player_name, team_id, player_role FROM match_scorecard WHERE player_name = 'BABAR';

-- ২. যদি দেখ বাবরকে ভুল করে বাংলাদেশ টিমে (ID: 1) দেওয়া হয়েছে, তবে তাকে পাকিস্তানে (ID: 2) পাঠাও
UPDATE match_scorecard SET team_id = 2 WHERE player_name = 'BABAR' AND match_id = 3;

-- ৩. ফালতু বা জঙ্ক ডাটা (যাদের রান বা বল ০) মুছে ফেলো যাতে ডুপ্লিকেট না দেখায়
DELETE FROM match_scorecard WHERE runs = 0 AND balls = 0 AND bowling_overs = '0.0' AND wickets = 0;

-- ১. live_matches টেবিলে match_type কলাম যোগ করা (যদি আগে না থাকে)
-- এটি দিয়ে আপনি 'live' বা 'upcoming' ভ্যালু সেট করবেন
ALTER TABLE `live_matches` 
ADD COLUMN `match_type` ENUM('live', 'upcoming') DEFAULT 'live' AFTER `match_title`;

-- ২. আগের ইনডেক্স করা ডাটাগুলোকে ডিফল্টভাবে 'live' হিসেবে আপডেট করা
UPDATE `live_matches` SET `match_type` = 'live' WHERE `match_type` IS NULL;

-- ৩. একটি স্যাম্পল ইনসার্ট কুয়েরি (ভবিষ্যতে ব্যবহারের জন্য)
-- INSERT INTO live_matches (match_title, match_type, venue, team1_id, team2_id) 
-- VALUES ('IPL 2026', 'upcoming', 'Dhaka', 1, 2);

-- ১. match_type কলামটি আপডেট করা যাতে এটি 'end' ভ্যালু গ্রহণ করতে পারে
ALTER TABLE `live_matches` 
MODIFY COLUMN `match_type` ENUM('live', 'upcoming', 'end') DEFAULT 'upcoming';

-- ২. আগের ইনডেক্স করা ডাটা যদি ফাঁকা থাকে তবে সেগুলোকে 'live' করে দেওয়া (সেফটির জন্য)
UPDATE `live_matches` SET `match_type` = 'live' WHERE `match_type` = '' OR `match_type` IS NULL;

ALTER TABLE site_settings ADD edition_text VARCHAR(255) DEFAULT 'Edition BD';

ALTER TABLE site_settings ADD edition_text VARCHAR(255) DEFAULT 'Edition BD' AFTER header_color;

CREATE TABLE IF NOT EXISTS header_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    link VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0
);




-- ১. চেক করো বাবর কোন টিমের আন্ডারে আছে
SELECT id, player_name, team_id, player_role FROM match_scorecard WHERE player_name = 'BABAR';

-- ২. যদি দেখ বাবরকে ভুল করে বাংলাদেশ টিমে (ID: 1) দেওয়া হয়েছে, তবে তাকে পাকিস্তানে (ID: 2) পাঠাও
UPDATE match_scorecard SET team_id = 2 WHERE player_name = 'BABAR' AND match_id = 3;

-- ৩. ফালতু বা জঙ্ক ডাটা (যাদের রান বা বল ০) মুছে ফেলো যাতে ডুপ্লিকেট না দেখায়
DELETE FROM match_scorecard WHERE runs = 0 AND balls = 0 AND bowling_overs = '0.0' AND wickets = 0;

CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_title VARCHAR(255) NOT NULL,
    page_slug VARCHAR(255) NOT NULL,
    page_content LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS footer_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL, -- Key Series, Quick Links, etc.
    title VARCHAR(255) NOT NULL,
    link VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0
);