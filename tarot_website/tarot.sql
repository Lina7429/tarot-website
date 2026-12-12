-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 08:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tarot`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat_logs`
--

CREATE TABLE `chat_logs` (
  `chat_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_message` text NOT NULL,
  `bot_response` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat_logs`
--

INSERT INTO `chat_logs` (`chat_id`, `user_id`, `user_message`, `bot_response`, `created_at`) VALUES
(120, 16, 'what is life', '{\n  \"cards\": [\n    {\n      \"name\": \"The Fool\",\n      \"meaning\": \"Life is a fresh start and a continuous leap of faith, inviting you to embark on brand new beginnings with an open and trusting heart.\"\n    },\n    {\n      \"name\": \"The Wheel of Fortune\",\n      \"meaning\": \"Life is a journey of karma and turning cycles where you learn to ride the unpredictable waves of change and destiny.\"\n    },\n    {\n      \"name\": \"Death\",\n      \"meaning\": \"Life requires constant evolution, teaching you that endings are simply the necessary beginnings for letting go of past versions of yourself.\"\n    },\n    {\n      \"name\": \"The Sun\",\n      \"meaning\": \"Life is ultimately about success, vitality, and shining your inner light out into the world so your radiance attracts joy and abundance.\"\n    },\n    {\n      \"name\": \"The World\",\n      \"meaning\": \"Life represents a grand journey of completion and accomplishment, reminding you that what you have been working toward comes to a deeply fulfilling culmination.\"\n    }\n  ]\n}', '2026-12-04 07:35:13'),
(121, 16, 'should i study Vuejs', '{\n  \"cards\": [\n    {\n      \"name\": \"The Magician\",\n      \"meaning\": \"Studying Vue.js will equip you with powerful technical skills and resources, showing that you have everything you need both inwardly and outwardly to master this framework.\"\n    },\n    {\n      \"name\": \"The High Priestess\",\n      \"meaning\": \"Your inner wisdom and intuition are guiding you toward this decision; listen to your gut feeling about whether learning Vue.js aligns with your deeper learning path.\"\n    },\n    {\n      \"name\": \"The Chariot\",\n      \"meaning\": \"Taking on Vue.js requires momentum, assertion, and victory over any initial learning hurdles, ensuring that no technical obstacles will stop you once you commit.\"\n    },\n    {\n      \"name\": \"The Hanged Man\",\n      \"meaning\": \"Consider taking a sacred pause before diving in headfirst to gain perspective on whether Vue.js is the best tool for your current development goals.\"\n    },\n    {\n      \"name\": \"Judgement\",\n      \"meaning\": \"Choosing to study Vue.js is an important alignment with your inner calling and professional purpose, helping you make daily coding choices that shape your career.\"\n    }\n  ]\n}', '2026-12-04 07:35:38'),
(122, 18, 'am i handsome', '{\n  \"cards\": [\n    {\n      \"name\": \"The Magician\",\n      \"meaning\": \"This card reflects your personal power and skill, reminding you that confidence and charisma are your greatest assets when presenting yourself to the world.\"\n    },\n    {\n      \"name\": \"The Empress\",\n      \"meaning\": \"Associated with beauty, fertility, and physical appeal, this card highlights your natural radiance, sensuality, and attractive presence.\"\n    },\n    {\n      \"name\": \"Strength\",\n      \"meaning\": \"True attractiveness stems from inner courage and self-assurance; this card speaks to the magnetic confidence that radiates from within you.\"\n    },\n    {\n      \"name\": \"The Sun\",\n      \"meaning\": \"Representing success, vitality, and youth, this card indicates that your energy shines brightly, drawing positive attention and admiration from others.\"\n    },\n    {\n      \"name\": \"The World\",\n      \"meaning\": \"Symbolizing completion and accomplishment, this card assures you that your overall presence and appeal are fully formed and striking in their own unique way.\"\n    }\n  ]\n}', '2026-12-04 07:36:32'),
(123, 18, 'should i skip class today', '{\n  \"cards\": [\n    {\n      \"name\": \"The Chariot\",\n      \"meaning\": \"This card represents victory, assertion, and momentum. In the context of your decision, it urges you to stay driven and maintain your momentum rather than letting a momentary urge to skip derail your educational goals.\"\n    },\n    {\n      \"name\": \"The Hermit\",\n      \"meaning\": \"Symbolizing soul-searching and solitude, this card suggests you might be feeling the need for a mental break or personal space, but it prompts you to look inward to ensure your desire to skip stems from genuine need rather than avoidance.\"\n    },\n    {\n      \"name\": \"Justice\",\n      \"meaning\": \"Representing fairness and cause and effect, this card reminds you of accountability—every action has a consequence, meaning that skipping class today will directly impact your learning and progress.\"\n    },\n    {\n      \"name\": \"The Hanged Man\",\n      \"meaning\": \"Encouraging a sacred pause and stillness to gain perspective, this card indicates that if you truly need a rest for your mental well-being, taking a deliberate break might offer clarity, provided you accept any resulting consequences.\"\n    },\n    {\n      \"name\": \"Judgement\",\n      \"meaning\": \"Highlighting inner calling and daily choices, this card points out that the small decisions you make right now align you with your ultimate life purpose, asking you to consider whether skipping class supports the future you want to build.\"\n    }\n  ]\n}', '2026-12-04 07:36:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`) VALUES
(16, 'tet', '$2y$10$ffkyTZUIsRSylhEKbDAWh.Q6CeMoaGbeFdxSE33YHw9ukIjSoJIGi'),
(17, 'christober', '$2y$10$UoZUh.g46I6wAe8th7vutut0TMxvTPWl1.9zO3KpS8OrZFYnW3G0u'),
(18, 'handsome', '$2y$10$KRmKgZqSl7gn.SYNZMGF5e2HEiRz6St4ZMJTxuzZWxwZe73DusbSu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chat_logs`
--
ALTER TABLE `chat_logs`
  ADD PRIMARY KEY (`chat_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chat_logs`
--
ALTER TABLE `chat_logs`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_logs`
--
ALTER TABLE `chat_logs`
  ADD CONSTRAINT `chat_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
