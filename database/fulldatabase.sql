-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 09:59 PM
-- Server version: 12.0.2-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test6`
--

-- --------------------------------------------------------

--
-- Table structure for table `appeal`
--

CREATE TABLE `appeal` (
  `AppealID` int(11) NOT NULL,
  `PlagiarismID` int(11) DEFAULT NULL,
  `CommitteeID` int(11) NOT NULL,
  `AppealStatus` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appeal`
--

INSERT INTO `appeal` (`AppealID`, `PlagiarismID`, `CommitteeID`, `AppealStatus`) VALUES
(1, 1, 1, 0),
(2, 2, 1, 1),
(3, 4, 1, 0),
(4, 6, 3, 1),
(5, 9, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `ORCID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL,
  `Name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `author`
--

INSERT INTO `author` (`ORCID`, `MemberID`, `Name`) VALUES
(1, 1, 'Alice Smith'),
(2, 2, 'Bob Jones'),
(3, 3, 'Charlie Kim'),
(4, 4, 'Diana Stone'),
(5, 5, 'Evan Hall'),
(6, 6, 'Fiona Grey'),
(7, 7, 'George Young'),
(8, 8, 'Helen West'),
(9, 9, 'Ian Lowe'),
(10, 10, 'Julia Park'),
(11, 11, 'Kevin Ray'),
(12, 12, 'Laura Shaw'),
(13, 13, 'Martin Cruz'),
(14, 14, 'Nina Frost'),
(15, 15, 'Oscar Hill'),
(16, 16, 'Paula Zane'),
(17, 17, 'Quinn Dale'),
(18, 18, 'Rita Moon'),
(19, 19, 'Sam Tyson'),
(20, 20, 'Tina Star'),
(21, 21, 'Uma Kent'),
(22, 22, 'Victor Lee'),
(23, 23, 'Wanda Scott'),
(24, 24, 'Xavier Nash'),
(25, 25, 'Yara Bloom'),
(26, 26, 'Zack Murray'),
(27, 27, 'Aaron Heath'),
(28, 28, 'Bella Storm'),
(29, 29, 'Cody Lane'),
(30, 30, 'Dana Hope');

-- --------------------------------------------------------

--
-- Table structure for table `charity`
--

CREATE TABLE `charity` (
  `CharityID` int(11) NOT NULL,
  `CharityName` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charity`
--

INSERT INTO `charity` (`CharityID`, `CharityName`) VALUES
(1, 'Red Cross'),
(2, 'UNICEF'),
(3, 'World Health Fund');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `CommentID` int(11) NOT NULL,
  `TextID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL,
  `DateTimePosted` datetime DEFAULT NULL,
  `Content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`CommentID`, `TextID`, `MemberID`, `DateTimePosted`, `Content`) VALUES
(1, 1, 2, '2025-11-28 11:23:27', 'Clear figures and tables.'),
(2, 2, 3, '2025-11-28 11:23:27', 'Some sections feel rushed.'),
(3, 3, 4, '2025-11-28 11:23:27', 'Interesting local comparison.'),
(4, 4, 5, '2025-11-28 11:23:27', 'Nice use of diagrams.'),
(5, 5, 6, '2025-11-28 11:23:27', 'Method section needs detail.'),
(6, 6, 7, '2025-11-28 11:23:27', 'Very readable report.'),
(7, 7, 8, '2025-11-28 11:23:27', 'Good historical context.'),
(8, 8, 9, '2025-11-28 11:23:27', 'Preservation issues well noted.'),
(9, 9, 10, '2025-11-28 11:23:27', 'Helpful charts for readers.'),
(10, 10, 11, '2025-11-28 11:23:27', 'Sampling plan is convincing.'),
(11, 11, 12, '2025-11-28 11:23:27', 'Would like more examples.'),
(12, 12, 13, '2025-11-28 11:23:27', 'Survey questions are clear.'),
(13, 13, 14, '2025-11-28 11:23:27', 'Strong interpretation of trends.'),
(14, 14, 15, '2025-11-28 11:23:27', 'Port statistics well presented.'),
(15, 15, 16, '2025-11-28 11:23:27', 'Soil tests could be expanded.'),
(16, 16, 17, '2025-11-28 11:23:27', 'Interviews are nicely summarized.'),
(17, 17, 18, '2025-11-28 11:23:27', 'Maps are very helpful.'),
(18, 18, 19, '2025-11-28 11:23:27', 'Good overview of conservation.'),
(19, 19, 20, '2025-11-28 11:23:27', 'Tourism section is balanced.'),
(20, 20, 21, '2025-11-28 11:23:27', 'School data clearly arranged.'),
(21, 21, 22, '2025-11-28 11:23:27', 'Trail descriptions are useful.'),
(22, 22, 23, '2025-11-28 11:23:27', 'Waiting time charts are clear.'),
(23, 23, 24, '2025-11-28 11:23:27', 'Market prices well tracked.'),
(24, 24, 25, '2025-11-28 11:23:27', 'Air readings easy to follow.'),
(25, 25, 26, '2025-11-28 11:23:27', 'Migration stories are engaging.'),
(26, 26, 27, '2025-11-28 11:23:27', 'Water sampling methods explained.'),
(27, 27, 28, '2025-11-28 11:23:27', 'Historic photos add value.'),
(28, 28, 29, '2025-11-28 11:23:27', 'Safety notes are practical.'),
(29, 29, 30, '2025-11-28 11:23:27', 'Library usage nicely broken down.'),
(30, 30, 1, '2025-11-28 11:23:27', 'Good summary of seismic data.');

-- --------------------------------------------------------

--
-- Table structure for table `committee`
--

CREATE TABLE `committee` (
  `CommitteeID` int(11) NOT NULL,
  `CommitteeTitle` varchar(255) DEFAULT NULL,
  `CommitteeDescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `committee`
--

INSERT INTO `committee` (`CommitteeID`, `CommitteeTitle`, `CommitteeDescription`) VALUES
(1, 'Ethics Committee', 'Handles ethics cases'),
(2, 'Review Committee', 'Evaluates submitted texts'),
(3, 'Science Board', 'Oversees scientific work'),
(4, 'Technology Board', 'Assesses technical material'),
(5, 'Publication Board', 'Manages final approval');

-- --------------------------------------------------------

--
-- Table structure for table `committeemember`
--

CREATE TABLE `committeemember` (
  `MemberID` int(11) NOT NULL,
  `CommitteeID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `committeemember`
--

INSERT INTO `committeemember` (`MemberID`, `CommitteeID`) VALUES
(1, 1),
(2, 1),
(3, 1),
(13, 1),
(18, 1),
(4, 2),
(5, 2),
(14, 2),
(19, 2),
(6, 3),
(7, 3),
(8, 3),
(15, 3),
(20, 3),
(9, 4),
(10, 4),
(16, 4),
(11, 5),
(12, 5),
(17, 5);

-- --------------------------------------------------------

--
-- Table structure for table `discussion`
--

CREATE TABLE `discussion` (
  `DiscussionID` int(11) NOT NULL,
  `TextID` int(11) NOT NULL,
  `CommitteeID` int(11) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `discussion`
--

INSERT INTO `discussion` (`DiscussionID`, `TextID`, `CommitteeID`, `Description`) VALUES
(1, 1, 1, 'Discussion on report quality'),
(2, 2, 2, 'Review of structure and style'),
(3, 3, 3, 'Consideration of methods used'),
(4, 4, 4, 'Technical comments on measurements'),
(5, 5, 1, 'Ethical issues in data collection'),
(6, 6, 2, 'Feedback on literature section'),
(7, 7, 3, 'Historical sources evaluation'),
(8, 8, 4, 'Preservation technique debate'),
(9, 9, 5, 'Readability for general audience'),
(10, 10, 1, 'Clarification of sampling plan'),
(11, 11, 2, 'Reviewer notes on clarity'),
(12, 12, 3, 'Discussion of survey design'),
(13, 13, 4, 'Economic indicators review'),
(14, 14, 5, 'Harbour data interpretation'),
(15, 15, 1, 'Fieldwork safety concerns'),
(16, 16, 2, 'Interview approach discussion'),
(17, 17, 3, 'Mapping accuracy questions'),
(18, 18, 4, 'Conservation proposal feedback'),
(19, 19, 5, 'Tourism impact interpretation'),
(20, 20, 1, 'Attendance data reliability');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `DonationID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL,
  `TextID` int(11) NOT NULL,
  `DonationDate` datetime DEFAULT NULL,
  `TotalAmount` decimal(10,2) DEFAULT NULL,
  `CharityPercentage` decimal(5,2) DEFAULT NULL,
  `CharityID` int(11) DEFAULT NULL,
  `CFPPercentage` decimal(5,2) DEFAULT NULL,
  `AuthorPercentage` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`DonationID`, `MemberID`, `TextID`, `DonationDate`, `TotalAmount`, `CharityPercentage`, `CharityID`, `CFPPercentage`, `AuthorPercentage`) VALUES
(1, 1, 1, '2025-11-28 11:23:27', 25.00, 10.00, 1, 45.00, 45.00),
(2, 2, 2, '2025-11-28 11:23:27', 50.00, 15.00, 2, 35.00, 50.00),
(3, 3, 3, '2025-11-28 11:23:27', 40.00, 20.00, 3, 30.00, 50.00),
(4, 4, 4, '2025-11-28 11:23:27', 10.00, 5.00, 1, 45.00, 50.00),
(5, 5, 5, '2025-11-28 11:23:27', 60.00, 10.00, 2, 40.00, 50.00),
(6, 6, 6, '2025-11-28 11:23:27', 12.00, 5.00, 3, 45.00, 50.00),
(7, 7, 7, '2025-11-28 11:23:27', 14.00, 10.00, 1, 40.00, 50.00),
(8, 8, 8, '2025-11-28 11:23:27', 33.00, 20.00, 2, 30.00, 50.00),
(9, 9, 9, '2025-11-28 11:23:27', 28.00, 5.00, 3, 45.00, 50.00),
(10, 10, 10, '2025-11-28 11:23:27', 18.00, 10.00, 1, 40.00, 50.00),
(11, 11, 11, '2025-11-28 11:23:27', 22.00, 15.00, 2, 35.00, 50.00),
(12, 12, 12, '2025-11-28 11:23:27', 17.00, 20.00, 3, 30.00, 50.00),
(13, 13, 13, '2025-11-28 11:23:27', 45.00, 10.00, 1, 40.00, 50.00),
(14, 14, 14, '2025-11-28 11:23:27', 55.00, 5.00, 2, 45.00, 50.00),
(15, 15, 15, '2025-11-28 11:23:27', 20.00, 10.00, 3, 40.00, 50.00),
(16, 16, 16, '2025-11-28 11:23:27', 34.00, 15.00, 1, 35.00, 50.00),
(17, 17, 17, '2025-11-28 11:23:27', 12.00, 20.00, 2, 30.00, 50.00),
(18, 18, 18, '2025-11-28 11:23:27', 19.00, 10.00, 3, 40.00, 50.00),
(19, 19, 19, '2025-11-28 11:23:27', 21.00, 5.00, 1, 45.00, 50.00),
(20, 20, 20, '2025-11-28 11:23:27', 23.00, 10.00, 2, 40.00, 50.00),
(21, 21, 21, '2025-11-28 11:23:27', 49.00, 20.00, 3, 30.00, 50.00),
(22, 22, 22, '2025-11-28 11:23:27', 27.00, 15.00, 1, 35.00, 50.00),
(23, 23, 23, '2025-11-28 11:23:27', 13.00, 5.00, 2, 45.00, 50.00),
(24, 24, 24, '2025-11-28 11:23:27', 66.00, 10.00, 3, 40.00, 50.00),
(25, 25, 25, '2025-11-28 11:23:27', 44.00, 20.00, 1, 30.00, 50.00);

-- --------------------------------------------------------

--
-- Table structure for table `downloads`
--

CREATE TABLE `downloads` (
  `DownloadID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL,
  `TextID` int(11) NOT NULL,
  `DateDownloaded` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `downloads`
--

INSERT INTO `downloads` (`DownloadID`, `MemberID`, `TextID`, `DateDownloaded`) VALUES
(1, 1, 1, '2025-11-28 11:23:27'),
(2, 2, 2, '2025-11-28 11:23:27'),
(3, 3, 3, '2025-11-28 11:23:27'),
(4, 4, 4, '2025-11-28 11:23:27'),
(5, 5, 5, '2025-11-28 11:23:27'),
(6, 6, 6, '2025-11-28 11:23:27'),
(7, 7, 7, '2025-11-28 11:23:27'),
(8, 8, 8, '2025-11-28 11:23:27'),
(9, 9, 9, '2025-11-28 11:23:27'),
(10, 10, 10, '2025-11-28 11:23:27'),
(11, 11, 11, '2025-11-28 11:23:27'),
(12, 12, 12, '2025-11-28 11:23:27'),
(13, 13, 13, '2025-11-28 11:23:27'),
(14, 14, 14, '2025-11-28 11:23:27'),
(15, 15, 15, '2025-11-28 11:23:27'),
(16, 16, 16, '2025-11-28 11:23:27'),
(17, 17, 17, '2025-11-28 11:23:27'),
(18, 18, 18, '2025-11-28 11:23:27'),
(19, 19, 19, '2025-11-28 11:23:27'),
(20, 20, 20, '2025-11-28 11:23:27'),
(21, 21, 21, '2025-11-28 11:23:27'),
(22, 22, 22, '2025-11-28 11:23:27'),
(23, 23, 23, '2025-11-28 11:23:27'),
(24, 24, 24, '2025-11-28 11:23:27'),
(25, 25, 25, '2025-11-28 11:23:27'),
(26, 26, 26, '2025-11-28 11:23:27'),
(27, 27, 27, '2025-11-28 11:23:27'),
(28, 28, 28, '2025-11-28 11:23:27'),
(29, 29, 29, '2025-11-28 11:23:27'),
(30, 30, 30, '2025-11-28 11:23:27'),
(31, 1, 5, '2025-11-28 11:23:27'),
(32, 2, 7, '2025-11-28 11:23:27'),
(33, 3, 9, '2025-11-28 11:23:27'),
(34, 4, 11, '2025-11-28 11:23:27'),
(35, 5, 14, '2025-11-28 11:23:27'),
(36, 6, 16, '2025-11-28 11:23:27'),
(37, 7, 18, '2025-11-28 11:23:27'),
(38, 8, 20, '2025-11-28 11:23:27'),
(39, 9, 22, '2025-11-28 11:23:27'),
(40, 10, 24, '2025-11-28 11:23:27'),
(41, 11, 26, '2025-11-28 11:23:27'),
(42, 12, 28, '2025-11-28 11:23:27'),
(43, 13, 30, '2025-11-28 11:23:27'),
(44, 14, 32, '2025-11-28 11:23:27'),
(45, 15, 34, '2025-11-28 11:23:27'),
(46, 16, 36, '2025-11-28 11:23:27'),
(47, 17, 38, '2025-11-28 11:23:27'),
(48, 18, 40, '2025-11-28 11:23:27'),
(49, 19, 33, '2025-11-28 11:23:27'),
(50, 20, 31, '2025-11-28 11:23:27'),
(51, 21, 29, '2025-11-28 11:23:27'),
(52, 22, 27, '2025-11-28 11:23:27'),
(53, 23, 25, '2025-11-28 11:23:27'),
(54, 24, 23, '2025-11-28 11:23:27'),
(55, 25, 21, '2025-11-28 11:23:27'),
(56, 26, 19, '2025-11-28 11:23:27'),
(57, 27, 17, '2025-11-28 11:23:27'),
(58, 28, 15, '2025-11-28 11:23:27'),
(59, 29, 13, '2025-11-28 11:23:27'),
(60, 30, 11, '2025-11-28 11:23:27'),
(61, 1, 8, '2025-11-28 11:23:27'),
(62, 2, 12, '2025-11-28 11:23:27'),
(63, 3, 16, '2025-11-28 11:23:27'),
(64, 4, 20, '2025-11-28 11:23:27'),
(65, 5, 24, '2025-11-28 11:23:27'),
(66, 6, 28, '2025-11-28 11:23:27'),
(67, 7, 32, '2025-11-28 11:23:27'),
(68, 8, 36, '2025-11-28 11:23:27'),
(69, 9, 40, '2025-11-28 11:23:27'),
(70, 10, 39, '2025-11-28 11:23:27'),
(71, 11, 37, '2025-11-28 11:23:27'),
(72, 12, 35, '2025-11-28 11:23:27'),
(73, 13, 33, '2025-11-28 11:23:27'),
(74, 14, 31, '2025-11-28 11:23:27'),
(75, 15, 29, '2025-11-28 11:23:27'),
(76, 16, 27, '2025-11-28 11:23:27'),
(77, 17, 25, '2025-11-28 11:23:27'),
(78, 18, 23, '2025-11-28 11:23:27'),
(79, 19, 21, '2025-11-28 11:23:27'),
(80, 20, 19, '2025-11-28 11:23:27'),
(81, 21, 17, '2025-11-28 11:23:27'),
(82, 22, 15, '2025-11-28 11:23:27'),
(83, 23, 13, '2025-11-28 11:23:27'),
(84, 24, 11, '2025-11-28 11:23:27'),
(85, 25, 9, '2025-11-28 11:23:27'),
(86, 26, 7, '2025-11-28 11:23:27'),
(87, 27, 5, '2025-11-28 11:23:27'),
(88, 28, 3, '2025-11-28 11:23:27'),
(89, 29, 2, '2025-11-28 11:23:27'),
(90, 30, 1, '2025-11-28 11:23:27');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `MemberID` int(11) NOT NULL,
  `ReferenceMemberID` int(11) DEFAULT NULL,
  `MatrixID` varchar(255) DEFAULT NULL,
  `MatrixRenewalDate` date DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Name` varchar(255) DEFAULT NULL,
  `Organization` varchar(255) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `PrimaryEmail` varchar(255) DEFAULT NULL,
  `RecoveryEmail` varchar(255) DEFAULT NULL,
  `Username` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`MemberID`, `ReferenceMemberID`, `MatrixID`, `MatrixRenewalDate`, `Password`, `Name`, `Organization`, `Address`, `PrimaryEmail`, `RecoveryEmail`, `Username`) VALUES
(1, NULL, 'MX001', '2025-01-01', 'pass1', 'Alice Smith', 'Uni A', 'Addr 1', 'alice@uni.edu', 'alice.rec@uni.edu', 'alice'),
(2, 1, 'MX002', '2025-02-01', 'pass2', 'Bob Jones', 'Uni B', 'Addr 2', 'bob@uni.edu', 'bob.rec@uni.edu', 'bobby'),
(3, 1, 'MX003', '2025-01-15', 'pass3', 'Charlie Kim', 'Org C', 'Addr 3', 'charlie@org.com', 'charlie.rec@org.com', 'charlie'),
(4, 1, 'MX004', '2025-03-05', 'pass4', 'Diana Stone', 'Uni D', 'Addr 4', 'diana@uni.edu', 'diana.rec@uni.edu', 'diana'),
(5, 2, 'MX005', '2025-04-10', 'pass5', 'Evan Hall', 'Org E', 'Addr 5', 'evan@org.com', 'evan.rec@org.com', 'evan'),
(6, 3, 'MX006', '2025-03-11', 'pass6', 'Fiona Grey', 'Uni F', 'Addr 6', 'fiona@uni.edu', 'fiona.rec@uni.edu', 'fiona'),
(7, 4, 'MX007', '2025-02-22', 'pass7', 'George Young', 'Corp G', 'Addr 7', 'george@corp.com', 'george.rec@corp.com', 'george'),
(8, 5, 'MX008', '2025-01-07', 'pass8', 'Helen West', 'Uni H', 'Addr 8', 'helen@uni.edu', 'helen.rec@uni.edu', 'helen'),
(9, 1, 'MX009', '2025-05-02', 'pass9', 'Ian Lowe', 'Org I', 'Addr 9', 'ian@org.com', 'ian.rec@org.com', 'ian'),
(10, 2, 'MX010', '2025-03-27', 'pass10', 'Julia Park', 'Uni J', 'Addr 10', 'julia@uni.edu', 'julia.rec@uni.edu', 'julia'),
(11, 3, 'MX011', '2025-02-12', 'pass11', 'Kevin Ray', 'Org K', 'Addr 11', 'kevin@org.com', 'kevin.rec@org.com', 'kevin'),
(12, 4, 'MX012', '2025-01-19', 'pass12', 'Laura Shaw', 'Uni L', 'Addr 12', 'laura@uni.edu', 'laura.rec@uni.edu', 'laura'),
(13, 5, 'MX013', '2025-04-01', 'pass13', 'Martin Cruz', 'Corp M', 'Addr 13', 'martin@corp.com', 'martin.rec@corp.com', 'martin'),
(14, 6, 'MX014', '2025-03-03', 'pass14', 'Nina Frost', 'Org N', 'Addr 14', 'nina@org.com', 'nina.rec@org.com', 'nina'),
(15, 7, 'MX015', '2025-02-14', 'pass15', 'Oscar Hill', 'Uni O', 'Addr 15', 'oscar@uni.edu', 'oscar.rec@uni.edu', 'oscar'),
(16, 8, 'MX016', '2025-05-17', 'pass16', 'Paula Zane', 'Org P', 'Addr 16', 'paula@org.com', 'paula.rec@org.com', 'paula'),
(17, 1, 'MX017', '2025-04-30', 'pass17', 'Quinn Dale', 'Corp Q', 'Addr 17', 'quinn@corp.com', 'quinn.rec@corp.com', 'quinn'),
(18, 2, 'MX018', '2025-02-26', 'pass18', 'Rita Moon', 'Uni R', 'Addr 18', 'rita@uni.edu', 'rita.rec@uni.edu', 'rita'),
(19, 3, 'MX019', '2025-01-08', 'pass19', 'Sam Tyson', 'Org S', 'Addr 19', 'sam@org.com', 'sam.rec@org.com', 'sam'),
(20, 4, 'MX020', '2025-05-05', 'pass20', 'Tina Star', 'Uni T', 'Addr 20', 'tina@uni.edu', 'tina.rec@uni.edu', 'tina'),
(21, 5, 'MX021', '2025-04-11', 'pass21', 'Uma Kent', 'Org U', 'Addr 21', 'uma@org.com', 'uma.rec@org.com', 'uma'),
(22, 6, 'MX022', '2025-02-01', 'pass22', 'Victor Lee', 'Corp V', 'Addr 22', 'victor@corp.com', 'victor.rec@corp.com', 'victor'),
(23, 7, 'MX023', '2025-03-09', 'pass23', 'Wanda Scott', 'Uni W', 'Addr 23', 'wanda@uni.edu', 'wanda.rec@uni.edu', 'wanda'),
(24, 8, 'MX024', '2025-01-29', 'pass24', 'Xavier Nash', 'Org X', 'Addr 24', 'xavier@org.com', 'xavier.rec@org.com', 'xavier'),
(25, 9, 'MX025', '2025-02-18', 'pass25', 'Yara Bloom', 'Corp Y', 'Addr 25', 'yara@corp.com', 'yara.rec@corp.com', 'yara'),
(26, 10, 'MX026', '2025-04-22', 'pass26', 'Zack Murray', 'Uni Z', 'Addr 26', 'zack@uni.edu', 'zack.rec@uni.edu', 'zack'),
(27, 11, 'MX027', '2025-03-11', 'pass27', 'Aaron Heath', 'Org A2', 'Addr 27', 'aaron@org.com', 'aaron.rec@org.com', 'aaron'),
(28, 12, 'MX028', '2025-01-03', 'pass28', 'Bella Storm', 'Corp B2', 'Addr 28', 'bella@corp.com', 'bella.rec@corp.com', 'bella'),
(29, 13, 'MX029', '2025-02-24', 'pass29', 'Cody Lane', 'Uni C2', 'Addr 29', 'cody@uni.edu', 'cody.rec@uni.edu', 'cody'),
(30, 14, 'MX030', '2025-04-08', 'pass30', 'Dana Hope', 'Org D2', 'Addr 30', 'dana@org.com', 'dana.rec@corp.com', 'dana');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `MessageID` int(11) NOT NULL,
  `SenderID` int(11) NOT NULL,
  `ReceiverID` int(11) NOT NULL,
  `Subject` varchar(255) DEFAULT NULL,
  `Body` text NOT NULL,
  `DateSent` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `moderators`
--

CREATE TABLE `moderators` (
  `ModeratorID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moderators`
--

INSERT INTO `moderators` (`ModeratorID`, `MemberID`) VALUES
(1, 1),
(2, 4),
(3, 7),
(4, 10),
(5, 13);

-- --------------------------------------------------------

--
-- Table structure for table `plagiarism`
--

CREATE TABLE `plagiarism` (
  `PlagiarismID` int(11) NOT NULL,
  `TextID` int(11) DEFAULT NULL,
  `CommitteeID` int(11) NOT NULL,
  `PlagiarismStatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plagiarism`
--

INSERT INTO `plagiarism` (`PlagiarismID`, `TextID`, `CommitteeID`, `PlagiarismStatus`) VALUES
(1, 1, 1, 'Under Review'),
(2, 5, 1, 'Under Review'),
(3, 8, 1, 'Cleared'),
(4, 11, 1, 'Under Review'),
(5, 14, 1, 'Cleared'),
(6, 20, 3, 'Under Review'),
(7, 21, 3, 'Cleared'),
(8, 24, 5, 'Under Review'),
(9, 28, 4, 'Cleared'),
(10, 30, 2, 'Under Review');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `ReviewID` int(11) NOT NULL,
  `TextID` int(11) DEFAULT NULL,
  `MemberID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`ReviewID`, `TextID`, `MemberID`) VALUES
(1, 1, 4),
(2, 2, 5),
(3, 3, 6),
(4, 4, 7),
(5, 5, 8),
(6, 6, 9),
(7, 7, 10),
(8, 8, 11),
(9, 9, 12),
(10, 10, 13),
(11, 11, 14),
(12, 12, 15),
(13, 13, 16),
(14, 14, 17),
(15, 15, 18),
(16, 16, 19),
(17, 17, 20),
(18, 18, 21),
(19, 19, 22),
(20, 20, 23);

-- --------------------------------------------------------

--
-- Table structure for table `statistics`
--

CREATE TABLE `statistics` (
  `StatID` int(11) NOT NULL,
  `Growth` text DEFAULT NULL,
  `Access` text DEFAULT NULL,
  `AccessByCountries` text DEFAULT NULL,
  `AccessByAuthors` text DEFAULT NULL,
  `MostDownloadedAuthors` text DEFAULT NULL,
  `MostDownloadedTitles` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statistics`
--

INSERT INTO `statistics` (`StatID`, `Growth`, `Access`, `AccessByCountries`, `AccessByAuthors`, `MostDownloadedAuthors`, `MostDownloadedTitles`) VALUES
(1, 'Growth Data', 'Access Data', 'Country Stats', 'Author Stats', 'Top Authors', 'Coastal Erosion Survey');

-- --------------------------------------------------------

--
-- Table structure for table `text`
--

CREATE TABLE `text` (
  `TextID` int(11) NOT NULL,
  `ORCID` int(11) NOT NULL,
  `Title` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `NbDownloads` int(11) DEFAULT 0,
  `ReviewStatus` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `text`
--

INSERT INTO `text` (`TextID`, `ORCID`, `Title`, `Description`, `NbDownloads`, `ReviewStatus`) VALUES
(1, 1, 'Coastal Erosion Survey', 'Field study of shoreline changes.', 12, 1),
(2, 2, 'River Sediment Analysis', 'Laboratory report on riverbed samples.', 8, 1),
(3, 3, 'Urban Heat Island Study', 'Temperature patterns in city districts.', 5, 0),
(4, 4, 'Bridge Load Assessment', 'Structural behaviour under heavy traffic.', 4, 1),
(5, 5, 'Nutritional Habits of Students', 'Survey of diet in university students.', 14, 0),
(6, 6, 'Forest Biodiversity Report', 'Species count in a protected area.', 6, 1),
(7, 7, 'Ancient Trade Route Mapping', 'Historical routes across a continent.', 3, 1),
(8, 8, 'Medieval Manuscript Catalog', 'Description of preserved manuscripts.', 2, 0),
(9, 9, 'Public Transport Usage Study', 'Commuter behaviour and ticket data.', 7, 1),
(10, 10, 'Groundwater Quality Review', 'Chemical analysis of well samples.', 9, 1),
(11, 11, 'Cooperative Farming Practices', 'Case studies from rural regions.', 5, 1),
(12, 12, 'Civic Engagement Survey', 'Questionnaire on local participation.', 1, 0),
(13, 13, 'Economic Recovery Trends', 'Indicators after a regional crisis.', 8, 1),
(14, 14, 'Harbour Traffic Record', 'Statistics on ship movements.', 10, 1),
(15, 15, 'Soil Fertility Comparison', 'Field tests on agricultural plots.', 4, 0),
(16, 16, 'Coastal Fishing Practices', 'Interviews with local fishers.', 5, 1),
(17, 17, 'Volcanic Ash Distribution', 'Mapping fallout after an eruption.', 3, 1),
(18, 18, 'Wetland Conservation Plan', 'Management proposals and zoning.', 2, 0),
(19, 19, 'Tourism Impact Report', 'Effects of tourism on small towns.', 6, 1),
(20, 20, 'School Attendance Patterns', 'Absence records and reasons.', 4, 1),
(21, 21, 'Mountain Trail Survey', 'Condition and usage of hiking paths.', 8, 1),
(22, 22, 'Hospital Waiting Time Study', 'Observation of admission delays.', 6, 0),
(23, 23, 'Local Market Price Index', 'Monitoring staple food prices.', 5, 1),
(24, 24, 'Air Quality Monitoring Log', 'Daily readings from city sensors.', 11, 1),
(25, 25, 'Rural Migration Notes', 'Interviews with relocating families.', 1, 0),
(26, 26, 'Lakeshore Water Sampling', 'Nutrient levels in lake sites.', 9, 1),
(27, 27, 'Historic Building Survey', 'Condition reports for old houses.', 3, 0),
(28, 28, 'Road Safety Inspection', 'Crash records and signage checks.', 7, 1),
(29, 29, 'Library Usage Statistics', 'Borrowing frequency by section.', 4, 1),
(30, 30, 'Seismic Risk Overview', 'Summary of regional earthquake data.', 2, 0),
(31, 30, 'Harbour Dredging Report', 'Sediment removal and disposal notes.', 6, 1),
(32, 22, 'Crop Yield Records', 'Seasonal yields by plot.', 5, 0),
(33, 18, 'Floodplain Mapping', 'Zones with repeated flooding.', 3, 1),
(34, 9, 'Census Enumeration Notes', 'Field notes from population count.', 4, 1),
(35, 4, 'Industrial Waste Audit', 'Inspection of discharge logs.', 8, 1),
(36, 7, 'Cultural Festival Review', 'Descriptions of local traditions.', 2, 0),
(37, 13, 'Railway Timetable Study', 'Punctuality and delays by line.', 6, 1),
(38, 15, 'Hospital Ward Capacity Log', 'Bed usage across departments.', 7, 1),
(39, 19, 'Community Garden Register', 'Plots, participants, and harvests.', 4, 1),
(40, 25, 'Regional Weather Chronicle', 'Daily summaries from local stations.', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `vote`
--

CREATE TABLE `vote` (
  `VoteID` int(11) NOT NULL,
  `DiscussionID` int(11) NOT NULL,
  `MemberID` int(11) NOT NULL,
  `VoteDecision` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vote`
--

INSERT INTO `vote` (`VoteID`, `DiscussionID`, `MemberID`, `VoteDecision`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 0),
(3, 1, 3, 1),
(4, 2, 4, 1),
(5, 2, 5, 1),
(6, 2, 6, 0),
(7, 3, 7, 1),
(8, 3, 8, 1),
(9, 3, 9, 1),
(10, 4, 10, 0),
(11, 4, 11, 1),
(12, 4, 12, 1),
(13, 5, 13, 1),
(14, 5, 14, 0),
(15, 5, 15, 1),
(16, 6, 16, 1),
(17, 6, 17, 1),
(18, 6, 18, 0),
(19, 7, 19, 1),
(20, 7, 20, 0),
(21, 7, 21, 1),
(22, 8, 22, 1),
(23, 8, 23, 1),
(24, 8, 24, 0),
(25, 9, 25, 0),
(26, 9, 26, 1),
(27, 9, 27, 1),
(28, 10, 28, 1),
(29, 10, 29, 0),
(30, 10, 30, 1),
(31, 11, 1, 1),
(32, 11, 3, 0),
(33, 11, 5, 1),
(34, 12, 7, 1),
(35, 12, 8, 1),
(36, 12, 10, 0),
(37, 13, 12, 1),
(38, 13, 14, 1),
(39, 13, 16, 0),
(40, 14, 18, 1),
(41, 14, 19, 0),
(42, 14, 20, 1),
(43, 15, 21, 1),
(44, 15, 22, 1),
(45, 15, 23, 0),
(46, 16, 24, 1),
(47, 16, 25, 0),
(48, 16, 26, 1),
(49, 17, 27, 1),
(50, 17, 28, 1),
(51, 17, 29, 0),
(52, 18, 30, 1),
(53, 18, 1, 0),
(54, 18, 2, 1),
(55, 19, 3, 1),
(56, 19, 4, 0),
(57, 19, 5, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appeal`
--
ALTER TABLE `appeal`
  ADD PRIMARY KEY (`AppealID`),
  ADD UNIQUE KEY `PlagiarismID` (`PlagiarismID`),
  ADD KEY `CommitteeID` (`CommitteeID`);

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`ORCID`),
  ADD KEY `MemberID` (`MemberID`);

--
-- Indexes for table `charity`
--
ALTER TABLE `charity`
  ADD PRIMARY KEY (`CharityID`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`CommentID`),
  ADD KEY `TextID` (`TextID`),
  ADD KEY `MemberID` (`MemberID`);

--
-- Indexes for table `committee`
--
ALTER TABLE `committee`
  ADD PRIMARY KEY (`CommitteeID`);

--
-- Indexes for table `committeemember`
--
ALTER TABLE `committeemember`
  ADD PRIMARY KEY (`MemberID`,`CommitteeID`),
  ADD KEY `CommitteeID` (`CommitteeID`);

--
-- Indexes for table `discussion`
--
ALTER TABLE `discussion`
  ADD PRIMARY KEY (`DiscussionID`),
  ADD KEY `TextID` (`TextID`),
  ADD KEY `CommitteeID` (`CommitteeID`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`DonationID`),
  ADD KEY `MemberID` (`MemberID`),
  ADD KEY `TextID` (`TextID`),
  ADD KEY `CharityID` (`CharityID`);

--
-- Indexes for table `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`DownloadID`),
  ADD KEY `MemberID` (`MemberID`),
  ADD KEY `TextID` (`TextID`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`MemberID`),
  ADD UNIQUE KEY `MatrixID` (`MatrixID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD KEY `ReferenceMemberID` (`ReferenceMemberID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`MessageID`),
  ADD KEY `SenderID` (`SenderID`),
  ADD KEY `ReceiverID` (`ReceiverID`);

--
-- Indexes for table `moderators`
--
ALTER TABLE `moderators`
  ADD PRIMARY KEY (`ModeratorID`),
  ADD KEY `MemberID` (`MemberID`);

--
-- Indexes for table `plagiarism`
--
ALTER TABLE `plagiarism`
  ADD PRIMARY KEY (`PlagiarismID`),
  ADD UNIQUE KEY `TextID` (`TextID`),
  ADD KEY `CommitteeID` (`CommitteeID`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`ReviewID`),
  ADD UNIQUE KEY `TextID` (`TextID`),
  ADD KEY `MemberID` (`MemberID`);

--
-- Indexes for table `statistics`
--
ALTER TABLE `statistics`
  ADD PRIMARY KEY (`StatID`);

--
-- Indexes for table `text`
--
ALTER TABLE `text`
  ADD PRIMARY KEY (`TextID`),
  ADD KEY `ORCID` (`ORCID`);

--
-- Indexes for table `vote`
--
ALTER TABLE `vote`
  ADD PRIMARY KEY (`VoteID`),
  ADD KEY `DiscussionID` (`DiscussionID`),
  ADD KEY `MemberID` (`MemberID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appeal`
--
ALTER TABLE `appeal`
  MODIFY `AppealID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `ORCID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `charity`
--
ALTER TABLE `charity`
  MODIFY `CharityID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `CommentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `committee`
--
ALTER TABLE `committee`
  MODIFY `CommitteeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `discussion`
--
ALTER TABLE `discussion`
  MODIFY `DiscussionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `DonationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `DownloadID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `MemberID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `MessageID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `moderators`
--
ALTER TABLE `moderators`
  MODIFY `ModeratorID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `plagiarism`
--
ALTER TABLE `plagiarism`
  MODIFY `PlagiarismID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `statistics`
--
ALTER TABLE `statistics`
  MODIFY `StatID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `text`
--
ALTER TABLE `text`
  MODIFY `TextID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `vote`
--
ALTER TABLE `vote`
  MODIFY `VoteID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appeal`
--
ALTER TABLE `appeal`
  ADD CONSTRAINT `appeal_ibfk_1` FOREIGN KEY (`PlagiarismID`) REFERENCES `plagiarism` (`PlagiarismID`),
  ADD CONSTRAINT `appeal_ibfk_2` FOREIGN KEY (`CommitteeID`) REFERENCES `committee` (`CommitteeID`);

--
-- Constraints for table `author`
--
ALTER TABLE `author`
  ADD CONSTRAINT `author_ibfk_1` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`);

--
-- Constraints for table `committeemember`
--
ALTER TABLE `committeemember`
  ADD CONSTRAINT `committeemember_ibfk_1` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`),
  ADD CONSTRAINT `committeemember_ibfk_2` FOREIGN KEY (`CommitteeID`) REFERENCES `committee` (`CommitteeID`);

--
-- Constraints for table `discussion`
--
ALTER TABLE `discussion`
  ADD CONSTRAINT `discussion_ibfk_1` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`),
  ADD CONSTRAINT `discussion_ibfk_2` FOREIGN KEY (`CommitteeID`) REFERENCES `committee` (`CommitteeID`);

--
-- Constraints for table `donation`
--
ALTER TABLE `donation`
  ADD CONSTRAINT `donation_ibfk_1` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`),
  ADD CONSTRAINT `donation_ibfk_2` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`),
  ADD CONSTRAINT `donation_ibfk_3` FOREIGN KEY (`CharityID`) REFERENCES `charity` (`CharityID`);

--
-- Constraints for table `downloads`
--
ALTER TABLE `downloads`
  ADD CONSTRAINT `downloads_ibfk_1` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`),
  ADD CONSTRAINT `downloads_ibfk_2` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`);

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `member_ibfk_1` FOREIGN KEY (`ReferenceMemberID`) REFERENCES `member` (`MemberID`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`SenderID`) REFERENCES `member` (`MemberID`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`ReceiverID`) REFERENCES `member` (`MemberID`) ON DELETE CASCADE;

--
-- Constraints for table `moderators`
--
ALTER TABLE `moderators`
  ADD CONSTRAINT `moderators_ibfk_1` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`);

--
-- Constraints for table `plagiarism`
--
ALTER TABLE `plagiarism`
  ADD CONSTRAINT `plagiarism_ibfk_1` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`),
  ADD CONSTRAINT `plagiarism_ibfk_2` FOREIGN KEY (`CommitteeID`) REFERENCES `committee` (`CommitteeID`);

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`TextID`) REFERENCES `text` (`TextID`),
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`);

--
-- Constraints for table `text`
--
ALTER TABLE `text`
  ADD CONSTRAINT `text_ibfk_1` FOREIGN KEY (`ORCID`) REFERENCES `author` (`ORCID`);

--
-- Constraints for table `vote`
--
ALTER TABLE `vote`
  ADD CONSTRAINT `vote_ibfk_1` FOREIGN KEY (`DiscussionID`) REFERENCES `discussion` (`DiscussionID`),
  ADD CONSTRAINT `vote_ibfk_2` FOREIGN KEY (`MemberID`) REFERENCES `member` (`MemberID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
