

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `game_id`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 'jogo muito bom mesmo', '2025-11-30 19:37:25', '2025-11-30 19:37:25'),
(2, 1, 5, 'bom', '2025-11-30 19:39:41', '2025-11-30 19:39:41'),
(3, 1, 5, 'bom mesmo', '2025-11-30 19:39:47', '2025-11-30 19:39:47');

-- --------------------------------------------------------

--
-- Table structure for table `developers`
--

CREATE TABLE `developers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `developers`
--

INSERT INTO `developers` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'SEGA', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(2, 'Sonic Team', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(3, 'Now Production', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(5, 'id Software', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(6, 'Nerve Software', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(7, 'Infinity', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(8, 'Rage Software', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(9, 'Logicware', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(10, 'Sculptured Software', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(11, 'Williams Entertainment', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(12, 'David A. Palmer Productions', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(13, 'Bandai Namco Entertainment', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(14, 'NAMCO', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(15, 'Atari', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(16, 'HAL Laboratory', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(17, 'Dempa Shinbunsha', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(18, 'Sonic Powered', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(19, 'Sonic Powered Co.', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(20, 'Sonic Powered Co', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(21, 'Dempa', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(22, 'Designer Software', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(23, 'Namco Networks America', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(25, 'Midway Games', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(26, 'Lion Entertainment', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(27, 'Tectoy', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(28, 'Lobotomy Software', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(29, 'clickBOOM Entertainment', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(30, 'Nintendo', '2025-11-30 17:32:19', '2025-11-30 17:32:19'),
(31, 'Game Freak', '2025-11-30 17:32:28', '2025-11-30 17:32:28'),
(32, 'Valve Software', '2025-11-30 17:32:38', '2025-11-30 17:32:38'),
(33, 'Gearbox Software', '2025-11-30 17:32:38', '2025-11-30 17:32:38'),
(34, 'Konami Digital Entertainment', '2025-11-30 17:32:46', '2025-11-30 17:32:46'),
(35, 'SCE Cambridge Studio', '2025-11-30 17:32:46', '2025-11-30 17:32:46'),
(36, 'Guerrilla Cambridge', '2025-11-30 17:32:46', '2025-11-30 17:32:46'),
(37, 'Capcom', '2025-11-30 17:33:05', '2025-11-30 17:33:05'),
(38, 'Sony Interactive Entertainment America', '2025-11-30 17:33:05', '2025-11-30 17:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `rawg_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `release_date` date DEFAULT NULL,
  `cover_url` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `rawg_id`, `title`, `release_date`, `cover_url`, `description`, `active`, `created_at`, `updated_at`) VALUES
(1, 343595, 'Sonic Adventure', '1998-12-23', 'https://media.rawg.io/media/games/566/566b771293b3e8aee0c071a02e81d925.jpg', 'Join Sonic and friends as they embark on their first truly epic quest to stop Dr, Eggman’s most villainous scheme in the hit Dreamcast title Sonic Adventure™ now available on Xbox®LIVE Arcade.  An ancient evil lurking within the Master Emerald has been unleashed from its slumber by the devious Dr. Eggman and is on the verge of becoming the ultimate monster using the 7 Chaos Emeralds. Only Sonic and his friends are heroic enough to put a stop to Dr. Eggman and his evil minions. Hit the ground running in this classic epic adventure in a race against time to save the world!  There are no refunds for this item. For more information, see www.xbox.com/live/accounts.', 1, '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(2, 52884, 'Doom', '1993-12-10', 'https://media.rawg.io/media/games/47b/47b50d880be8453bf9cda6e5c007bc26.jpg', 'Doom (typeset as DOOM in official documents) is a 1993 science fiction horror-themed first-person shooter (FPS) video game by id Software. It is considered one of the most significant and influential titles in video game history, for having helped to pioneer the now-ubiquitous first-person shooter. The original game was divided into three nine-level episodes and was distributed via shareware and mail order. The Ultimate Doom, an updated release of the original game featuring a fourth episode, was released in 1995 and sold at retail.\r\n\r\nIn Doom, players assume the role of an unnamed space marine, who became popularly known as \"Doomguy\", fighting his way through hordes of invading demons from Hell. With one-third of the game (nine levels) distributed as shareware, Doom was played by an estimated 15–20 million people within two years of its release, popularizing both the business model of online distribution and the mode of gameplay, and spawning a gaming subculture. In addition to popularizing the first-person shooter genre, it pioneered immersive 3D graphics, networked multiplayer gaming, and support for customized additions and modifications via packaged files in a data archive known as \"WADs\". As a sign of its effect on the industry, first-person shooter games from the genre\'s boom in the 1990s, helped in no small part by the game\'s release, became known simply as \"Doom clones\". Its graphic violence, as well as satanic imagery, made Doom the subject of considerable controversy.\r\n\r\nThe Doom franchise was later continued with the follow-up Doom II: Hell on Earth (1994) and numerous expansion packs, including Master Levels for Doom II (1995), and Final Doom (1996). Originally released for MS-DOS, the games have been ported to numerous other platforms. Once the game\'s source code was released in 1997, it spawned even more adaptations, as fans further ported the code to countless devices. The series started to lose mainstream appeal as the technology of the Doom game engine was surpassed in the mid-1990s, although fans have continued making Wads, speedruns, and modifications to the original. The franchise again received popular attention in 2004 with the release of Doom 3, a retelling of the original game using id Tech 4, with an associated 2005 Doom motion picture. Another release, simply titled Doom and powered by id Tech 6, was released in 2016 and focused on returning to the fast-paced action of the first two games.', 0, '2025-11-30 17:31:32', '2025-11-30 19:33:00'),
(3, 24881, 'Pac-Man', '1980-05-22', 'https://media.rawg.io/media/games/ef3/ef3d2c3fe94361a3a3ef2dab06daa144.jpg', 'You control everyone\'s favorite iconic Pac-Man as you navigate through\r\nmazes, eating Power Dots while simultaneously avoiding the devious\r\nGhosts. Warp from one edge of the maze to the other using the Warp\r\nTunnels, or eat a Power Pellet to turn the tables and make the Ghosts\r\nvulnerable! In order to clear the stage, you\'ll need to eat all the\r\nPac-Dots! See just how far you can get through the stages before losing\r\nall your lives! Fruits, such as cherries and strawberries, will give you\r\nextra points to help you reach the highest score!\r\nThis classic game is part of the Virtual Console service, which brings you great games created for consoles such as NES™, Super NES™ and Game Boy™ Advance. We hope you\'ll enjoy the new features (including off-TV play) that have been added to this title. See more Virtual Console games for Wii U.', 1, '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(4, 54491, 'Quake', '1996-06-22', 'https://media.rawg.io/media/games/3a8/3a82d7f5c90ab082fe475e28d58bee8b.jpg', '###The roots\r\nOne of the classic representatives of the first-person shooter genre. Designed and released in 1996 by the authors of the groundbreaking game Doom - iD Software. This is the first game to start the still ongoing series. Unlike its famous predecessor, the game uses an engine capable of rendering full-fledged 3D: the game supports an earlier version of 3D acceleration through OpenGL. After moving to a new engine, the game needed a new control scheme: the movement is now possible in all three directions, including the vertical axis. This feature added to the game an additional difficulty: player have to expect the enemy attack from any direction. The game also has a full-fledged multiplayer, the previous version of which the Doom players liked.\r\n\r\n###Key features\r\nIn a single player campaign, the player takes control of the main character named Ranger, who went to the portal in order to stop the unknown enemies, code-named Quake. The plot of the adventure consists of 32 separate levels. Six more maps are available in multiplayer for the battles between the players for deathmatch mayhem. Two mission packs were released for the game, which adds new enemies, new levels, new maps, new weapons and a new experience for players to the original game. Both packs were greatly received by both players and critics.', 1, '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(5, 54528, 'Super Mario 64', '1996-06-23', 'https://media.rawg.io/media/games/1d5/1d565b99cad46c44b534d9803e27bd49.jpg', 'Mario is super in a whole new way! Combining the finest 3-D graphics ever developed for a video game and an explosive sound track, Super Mario 64 becomes a new standard for video games. It\'s packed with bruising battles, daunting obstacle courses and underwater adventures. Retrieve the Power Stars from their hidden locations and confront your arch nemesis - Bowser, King of the Koopas!', 1, '2025-11-30 17:32:19', '2025-11-30 17:32:19'),
(6, 23762, 'Pokémon Red, Blue, Yellow', '1996-02-27', 'https://media.rawg.io/media/games/356/3566c06f8e5d3b45f4163dec1d9968a2.jpg', 'With classic graphics and music, Pokémon Red and Pokémon\r\nBlue Version stay true to the originals released nearly 20 years\r\nago. You\'ll feel like you\'re playing them just as they were, but now you\r\ncan trade and battle Pokémon using local wireless on the Nintendo 3DS\r\nfamily of systems! Revisit these timeless games, or play them for the\r\nfirst time!\r\n\r\nExperience the original journey that started the Pokémon phenomenon\r\nnearly 20 years ago, but now on the Nintendo 3DS family of systems as a\r\ndigital download! Relive the feeling of catching your very first Pokémon\r\nfrom the original 150, complete with monochromatic pixel art and 4-bit\r\nbackground music. You’ll take on the role of a Pokémon Trainer and\r\ntravel across the land searching for amazing creatures called Pokémon.\r\nCatch, battle, and trade as you face Gym Leaders and try to stop Team\r\nRocket! If you want to catch the original 150 Pokémon, you’ll need to\r\ntrade wirelessly with your friends.', 1, '2025-11-30 17:32:28', '2025-11-30 17:32:28'),
(7, 18080, 'Half-Life', '1998-11-19', 'https://media.rawg.io/media/games/6c5/6c55e22185876626881b76c11922b073.jpg', 'Half-Life is the original game in the series. Being a revolutionary at the time, we follow the story of Gordon Freeman - a silent scientist at the facility called Black Mesa. Arriving late at work and hastily doing his routine he runs into the experiment field. However, the experiment goes completely wrong and opens a portal to a completely different dimension called Xen. The laboratory is destroyed as well as the facility itself, as unknown creatures like Vortigaunts are now everywhere in the facility. Gordon must battle his way to the surface and find a way to close the portal.\r\n\r\nOne of the main features of Half-Life was story-telling through scripted sequences within the actual gameplay. Without having cutscenes, the game was able to tell the full story of the game by showing scripted deaths, dialogues, character appearance while the gameplay was moving one. By not ripping off the player from the process, the game feels much more smooth as it continues. Despite his science nature, Gordon is masterfully using his weapons and destroys any enemy at his path with rifles, grenades, shotguns and much more.', 1, '2025-11-30 17:32:38', '2025-11-30 17:32:38'),
(8, 52522, 'Frogger (1981)', '1981-01-01', 'https://media.rawg.io/media/games/6f8/6f8fb1e98393f72b47f1f909d5b649d4.jpg', 'Frogger (フロッガー (Furoggā)) is a 1981 arcade game developed by Konami. It was licensed for North American distribution by Sega-Gremlin and worldwide by Sega itself. It is regarded as a classic from the golden age of video arcade games, noted for its novel gameplay and theme. The object of the game is to direct frogs to their homes one by one by crossing a busy road and navigating a river full of hazards.\r\nFrogger was positively received and followed by several clones and sequels. By 2005, Frogger in its various home video game incarnations had sold 20 million copies worldwide, including 5 million in the United States. The game found its way into many areas of popular culture, such as television and music, as well as sparked healthy competition in the video game world.', 1, '2025-11-30 17:32:45', '2025-11-30 17:32:45'),
(10, 53938, 'Mega Man (1987)', '1987-12-17', 'https://media.rawg.io/media/games/f78/f7809ab885f7464845681e5931aabeb8.jpg', 'Mega Man, known as Rockman (ロックマン, Rokkuman) in Japan, is a 1987 action-platform video game developed and published by Capcom for the Nintendo Entertainment System (NES). It was directed by Akira Kitamura, with Nobuyuki Matsushima as lead programmer, and is the first game of the Mega Man franchise and the original video game series. Mega Man was produced by a small team specifically for the home console market, a first for Capcom, who previously focused on arcade titles.\r\nThe game begins the struggle of the humanoid robot and player-character Mega Man against the mad scientist Dr. Wily and the six Robot Masters under his control. Mega Man\'s nonlinear gameplay lets the player choose the order in which to complete its initial six stages. Each culminates in a \"Robot Master\" boss battle that awards the player-character a unique weapon.\r\nCritics praised Mega Man for its overall design, though the game was not a commercial success. Mega Man established many of the gameplay, story, and graphical conventions that define the ensuing sequels, subseries, and spin-offs. The game has since been included in game compilations and rereleased on mobile phones, console emulation services. It received a full 3D remake titled Mega Man Powered Up in 2006.', 1, '2025-11-30 17:33:05', '2025-11-30 17:33:05');

-- --------------------------------------------------------

--
-- Table structure for table `game_developer`
--

CREATE TABLE `game_developer` (
  `game_id` int(11) DEFAULT NULL,
  `developer_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_developer`
--

INSERT INTO `game_developer` (`game_id`, `developer_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 5),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(3, 13),
(3, 14),
(3, 15),
(3, 16),
(3, 17),
(3, 18),
(3, 19),
(3, 20),
(3, 21),
(3, 22),
(3, 23),
(4, 5),
(4, 25),
(4, 26),
(4, 27),
(4, 28),
(4, 29),
(5, 30),
(6, 31),
(7, 32),
(7, 33),
(8, 34),
(8, 35),
(8, 36),
(10, 37),
(10, 38);

-- --------------------------------------------------------

--
-- Table structure for table `game_genre`
--

CREATE TABLE `game_genre` (
  `game_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_genre`
--

INSERT INTO `game_genre` (`game_id`, `genre_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(2, 1),
(2, 7),
(3, 4),
(3, 8),
(3, 9),
(4, 1),
(4, 7),
(5, 5),
(6, 1),
(6, 2),
(6, 3),
(7, 1),
(7, 7),
(8, 1),
(8, 8),
(10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `game_platform`
--

CREATE TABLE `game_platform` (
  `game_id` int(11) DEFAULT NULL,
  `platform_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_platform`
--

INSERT INTO `game_platform` (`game_id`, `platform_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 6),
(2, 9),
(2, 10),
(2, 13),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 18),
(2, 19),
(2, 20),
(3, 2),
(3, 3),
(3, 4),
(3, 6),
(3, 10),
(3, 13),
(3, 14),
(3, 21),
(3, 22),
(3, 23),
(3, 24),
(3, 25),
(3, 27),
(3, 31),
(3, 32),
(3, 33),
(3, 34),
(3, 36),
(3, 37),
(3, 39),
(3, 41),
(3, 42),
(4, 2),
(4, 4),
(4, 9),
(4, 10),
(4, 13),
(4, 17),
(4, 21),
(4, 36),
(4, 46),
(4, 47),
(4, 50),
(4, 54),
(4, 55),
(5, 50),
(6, 24),
(6, 34),
(7, 2),
(7, 5),
(7, 9),
(7, 36),
(7, 63),
(8, 2),
(8, 6),
(8, 10),
(8, 13),
(8, 15),
(8, 16),
(8, 21),
(8, 22),
(8, 23),
(8, 24),
(8, 25),
(8, 27),
(8, 37),
(8, 41),
(8, 46),
(8, 66),
(10, 6),
(10, 15),
(10, 32),
(10, 33),
(10, 34),
(10, 37),
(10, 42);

-- --------------------------------------------------------

--
-- Table structure for table `game_publisher`
--

CREATE TABLE `game_publisher` (
  `game_id` int(11) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_publisher`
--

INSERT INTO `game_publisher` (`game_id`, `publisher_id`) VALUES
(1, 1),
(2, 1),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(3, 6),
(3, 13),
(3, 14),
(3, 16),
(3, 17),
(3, 18),
(3, 19),
(3, 20),
(3, 21),
(3, 22),
(3, 23),
(3, 24),
(3, 25),
(3, 26),
(3, 27),
(3, 28),
(3, 29),
(3, 30),
(3, 31),
(3, 32),
(3, 33),
(3, 34),
(3, 35),
(3, 36),
(4, 1),
(4, 7),
(4, 8),
(4, 19),
(4, 38),
(4, 41),
(4, 42),
(4, 43),
(4, 45),
(4, 46),
(4, 47),
(5, 14),
(6, 14),
(6, 50),
(7, 3),
(7, 52),
(8, 1),
(8, 54),
(8, 55),
(10, 56);

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Action', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(2, 'Adventure', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(3, 'RPG', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(4, 'Family', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(5, 'Platformer', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(7, 'Shooter', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(8, 'Arcade', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(9, 'Casual', '2025-11-30 17:31:50', '2025-11-30 17:31:50');

-- --------------------------------------------------------

--
-- Table structure for table `platforms`
--

CREATE TABLE `platforms` (
  `id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platforms`
--

INSERT INTO `platforms` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'PlayStation 3', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(2, 'PC', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(3, 'Xbox 360', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(4, 'Xbox One', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(5, 'Dreamcast', '2025-11-30 17:31:14', '2025-11-30 17:31:14'),
(6, 'Android', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(9, 'Linux', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(10, 'Nintendo Switch', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(13, 'PlayStation 4', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(14, 'Game Boy Advance', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(15, 'PlayStation', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(16, 'SNES', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(17, 'SEGA Saturn', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(18, '3DO', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(19, 'Jaguar', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(20, 'SEGA 32X', '2025-11-30 17:31:32', '2025-11-30 17:31:32'),
(21, 'Commodore / Amiga', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(22, 'Game Boy Color', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(23, 'Atari 5200', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(24, 'Game Boy', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(25, 'Atari 8-bit', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(27, 'Atari 2600', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(31, 'Neo Geo', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(32, 'Wii', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(33, 'Wii U', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(34, 'Nintendo 3DS', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(36, 'macOS', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(37, 'iOS', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(39, 'Game Gear', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(41, 'Apple II', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(42, 'NES', '2025-11-30 17:31:50', '2025-11-30 17:31:50'),
(46, 'Classic Macintosh', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(47, 'Xbox', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(50, 'Nintendo 64', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(54, 'Xbox Series S/X', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(55, 'PlayStation 5', '2025-11-30 17:31:58', '2025-11-30 17:31:58'),
(63, 'PlayStation 2', '2025-11-30 17:32:38', '2025-11-30 17:32:38'),
(66, 'Genesis', '2025-11-30 17:32:45', '2025-11-30 17:32:45');

-- --------------------------------------------------------

--
-- Table structure for table `publishers`
--

CREATE TABLE `publishers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publishers`
--

INSERT INTO `publishers` (`id`, `name`) VALUES
(5, 'Activision Blizzard'),
(6, 'Atari'),
(25, 'Atarisoft'),
(13, 'Bandai Namco Entertainment'),
(4, 'Bethesda Softworks'),
(29, 'Bug-Byte'),
(56, 'Capcom'),
(32, 'Commodore'),
(33, 'Datasoft'),
(30, 'Dempa'),
(50, 'Game Freak'),
(55, 'Gremlin'),
(8, 'GT Interactive'),
(7, 'GT Interactive Software'),
(45, 'GT Interactive Software Europe'),
(20, 'HAMSTER'),
(26, 'HAMSTER Corporariton'),
(54, 'Hasbro Interactive'),
(38, 'id Software'),
(9, 'Imagineer'),
(41, 'MacSoft'),
(47, 'MacSoft Games'),
(34, 'MediaKite'),
(35, 'MediaKite Distribution'),
(24, 'Micomsoft'),
(19, 'Midway'),
(43, 'Midway Home Entertainment'),
(28, 'Midway Manufacturing'),
(17, 'Namco'),
(21, 'Namco Hometek'),
(36, 'Namco Networks America'),
(31, 'Namcot'),
(14, 'Nintendo'),
(10, 'Ocean Software'),
(23, 'Philips'),
(46, 'PXL Computers'),
(1, 'SEGA'),
(27, 'Sharp'),
(52, 'Sierra Entertainment'),
(16, 'SNK'),
(42, 'Tec Toy'),
(22, 'Tengen'),
(18, 'U.S. Gold'),
(3, 'Valve'),
(11, 'Williams Entertainment'),
(12, 'WMS Industries');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `score` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `game_id`, `score`, `created_at`, `updated_at`) VALUES
(1, 1, 10, 4, '2025-11-30 19:37:11', '2025-11-30 19:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `access_level` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `access_level`, `created_at`, `updated_at`) VALUES
(1, 'Gabriel', 'admin@admin.com', 'admin', 'admin', '2025-11-30 17:30:15', '2025-11-30 19:45:11'),
(2, 'Gabriel', 'gabrielfernandes140608@gmail.com', '202cb962ac59075b964b07152d234b70', 'admin', '2025-11-30 19:33:59', '2025-11-30 19:33:59'),
(3, 'Gabriel', 'gab@site.com', '202cb962ac59075b964b07152d234b70', 'user', '2025-11-30 19:47:38', '2025-11-30 19:47:38'),
(4, 'Mesa de Direita', 'admin@elderly.support', '202cb962ac59075b964b07152d234b70', 'user', '2025-11-30 19:55:11', '2025-11-30 19:55:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `developers`
--
ALTER TABLE `developers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rawg_id` (`rawg_id`);

--
-- Indexes for table `game_developer`
--
ALTER TABLE `game_developer`
  ADD UNIQUE KEY `unique_game_developer` (`game_id`,`developer_id`),
  ADD KEY `developer_id` (`developer_id`);

--
-- Indexes for table `game_genre`
--
ALTER TABLE `game_genre`
  ADD PRIMARY KEY (`game_id`,`genre_id`),
  ADD UNIQUE KEY `unique_game_genre` (`game_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `game_platform`
--
ALTER TABLE `game_platform`
  ADD UNIQUE KEY `unique_game_platform` (`game_id`,`platform_id`),
  ADD KEY `platform_id` (`platform_id`);

--
-- Indexes for table `game_publisher`
--
ALTER TABLE `game_publisher`
  ADD UNIQUE KEY `unique_game_publisher` (`game_id`,`publisher_id`),
  ADD KEY `publisher_id` (`publisher_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `platforms`
--
ALTER TABLE `platforms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `publishers`
--
ALTER TABLE `publishers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_game` (`user_id`,`game_id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `developers`
--
ALTER TABLE `developers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `platforms`
--
ALTER TABLE `platforms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `publishers`
--
ALTER TABLE `publishers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_developer`
--
ALTER TABLE `game_developer`
  ADD CONSTRAINT `game_developer_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_developer_ibfk_2` FOREIGN KEY (`developer_id`) REFERENCES `developers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_genre`
--
ALTER TABLE `game_genre`
  ADD CONSTRAINT `game_genre_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_genre_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_platform`
--
ALTER TABLE `game_platform`
  ADD CONSTRAINT `game_platform_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_platform_ibfk_2` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_publisher`
--
ALTER TABLE `game_publisher`
  ADD CONSTRAINT `game_publisher_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `game_publisher_ibfk_2` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;
COMMIT;


