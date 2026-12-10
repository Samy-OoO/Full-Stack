-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 12:31 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250101`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `ModuleCount` int(11) NOT NULL,
  `Link` varchar(255) DEFAULT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `ImagePath`, `ImageAlt`, `DurationWeeks`, `ModuleCount`, `Link`, `LevelID`) VALUES
(1, 'Web Development Basics', 'Learn how HTML, CSS, and JavaScript work together to build modern websites.', 'images/web-dev.webp', 'Laptop screen showing HTML and CSS code in an editor', 6, 8, 'https://developer.mozilla.org/en-US/docs/Learn', 1),
(2, 'Study Skills and Time Management', 'Build habits that help you plan assignments, avoid last-minute stress, and retain what you learn.', 'images/study-skills.webp', 'Open notebook and planner on a desk', 4, 5, 'https://www.coursera.org/learn/learning-how-to-learn', 1),
(3, 'Data Structures and Algorithms', 'Understand arrays, trees, and graphs, and learn how to analyse the efficiency of your code.', 'images/algorithms.webp', 'Diagram of a tree data structure', 10, 10, 'https://www.khanacademy.org/computing/computer-science/algorithms', 2),
(4, 'Server-Side Development with PHP', 'Store data in arrays, loop over it, and build pages that change with every request.', 'images/php.webp', 'Abstract illustration of code lines on a dark panel', 8, 8, 'https://www.php.net/manual/en/', 2),
(5, 'Advanced JavaScript', 'Go deeper with closures, asynchronous code, modules, and working with APIs.', 'images/javascript.webp', 'Abstract illustration of nested curly braces', 8, 9, 'https://developer.mozilla.org/en-US/docs/Web/JavaScript', 3),
(6, 'Software Architecture and Design Patterns', 'Learn how to structure larger applications so they stay easy to change and test.', 'images/architecture.webp', 'Abstract illustration of connected boxes forming a system diagram', 10, 10, 'https://refactoring.guru/design-patterns', 3);

-- --------------------------------------------------------

--
-- Table structure for table `CourseFeature`
--

CREATE TABLE `CourseFeature` (
  `FeatureID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `FeatureText` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseFeature`
--

INSERT INTO `CourseFeature` (`FeatureID`, `CourseID`, `FeatureText`) VALUES
(1, 1, 'Includes a final project'),
(2, 1, 'Beginner-friendly exercises'),
(3, 2, 'Printable planners'),
(4, 3, 'Weekly problem sets'),
(5, 4, 'Hands-on workshops'),
(6, 4, 'Deploy to the college server'),
(7, 5, 'API project'),
(8, 6, 'Case studies');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_details`
-- (See below for the actual view)
--
CREATE TABLE `course_details` (
`CourseID` int(11)
,`Title` varchar(150)
,`Description` text
,`ImagePath` varchar(255)
,`ImageAlt` varchar(255)
,`LevelName` varchar(50)
,`DurationWeeks` int(11)
,`ModuleCount` int(11)
,`Link` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Name` varchar(150) NOT NULL,
  `Url` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ResourceType` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `CourseID`, `Name`, `Url`, `Description`, `ResourceType`) VALUES
(1, 1, 'MDN Web Docs', 'https://developer.mozilla.org/', 'The reference for web technologies.', 'Reference'),
(2, 1, 'freeCodeCamp', 'https://www.freecodecamp.org/', 'Free interactive coding lessons.', 'Interactive'),
(3, 1, 'CSS-Tricks Flexbox Guide', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 'A visual cheat sheet for Flexbox.', 'Cheat sheet'),
(4, 2, 'Pomodoro Technique Guide', 'https://www.todoist.com/productivity-methods/pomodoro-technique', 'Work in short focused blocks with breaks.', 'Article'),
(5, 3, 'VisuAlgo', 'https://visualgo.net/', 'Animated visualisations of data structures and algorithms.', 'Interactive'),
(6, 3, 'Big-O Cheat Sheet', 'https://www.bigocheatsheet.com/', 'Time and space complexity at a glance.', 'Cheat sheet'),
(7, 4, 'PHP: The Right Way', 'https://phptherightway.com/', 'Modern PHP best practices in one place.', 'Guide'),
(8, 4, 'W3Schools PHP Tutorial', 'https://www.w3schools.com/php/', 'Short PHP lessons with a try-it editor.', 'Interactive'),
(9, 5, 'JavaScript.info', 'https://javascript.info/', 'A detailed modern JavaScript tutorial.', 'Guide');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `CourseFeature`
--
ALTER TABLE `CourseFeature`
  ADD PRIMARY KEY (`FeatureID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `CourseFeature`
--
ALTER TABLE `CourseFeature`
  MODIFY `FeatureID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `Level`
--
ALTER TABLE `Level`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

-- --------------------------------------------------------

--
-- Structure for view `course_details`
--
DROP TABLE IF EXISTS `course_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250101`@`localhost` SQL SECURITY DEFINER VIEW `course_details`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`Title` AS `Title`, `c`.`Description` AS `Description`, `c`.`ImagePath` AS `ImagePath`, `c`.`ImageAlt` AS `ImageAlt`, `l`.`LevelName` AS `LevelName`, `c`.`DurationWeeks` AS `DurationWeeks`, `c`.`ModuleCount` AS `ModuleCount`, `c`.`Link` AS `Link` FROM (`Course` `c` join `Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `CourseFeature`
--
ALTER TABLE `CourseFeature`
  ADD CONSTRAINT `CourseFeature_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE CASCADE;

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
