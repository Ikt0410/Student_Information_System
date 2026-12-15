-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2024 at 11:13 AM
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
-- Database: `dip_institute`
--

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `name` varchar(255) DEFAULT NULL,
  `num` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`name`, `num`) VALUES
('Department of Robotics', 1),
('Department of Software Engineering', 2),
('Department of Web development', 3);

-- --------------------------------------------------------

--
-- Table structure for table `diploma`
--

CREATE TABLE `diploma` (
  `id` varchar(10) NOT NULL,
  `desription` varchar(255) DEFAULT NULL,
  `dep_num` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diploma`
--

INSERT INTO `diploma` (`id`, `desription`, `dep_num`) VALUES
('001A', 'Diploma in Applied robotics', 1),
('001B', 'Diploma in Object-Oriented Programming', 2),
('001C', 'Diploma in Web development', 3),
('002B', 'Diploma in Software engineering', 2);

-- --------------------------------------------------------

--
-- Table structure for table `exam`
--

CREATE TABLE `exam` (
  `id` varchar(10) NOT NULL,
  `results` varchar(10) DEFAULT NULL,
  `past_performance` varchar(10) DEFAULT NULL,
  `stud_id` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam`
--

INSERT INTO `exam` (`id`, `results`, `past_performance`, `stud_id`) VALUES
('CS1', 'A', 'B+', '001'),
('CS2', 'C', 'A-', '001'),
('UC1', NULL, 'A', '001'),
('US1', 'B-', 'A+', '001'),
('US2', 'A', 'A', '001'),
('CS1', 'A', 'B-', '002'),
('CS2', 'B+', 'A', '002'),
('UC1', 'B', 'A', '002'),
('US1', 'A-', 'A+', '002'),
('US2', NULL, 'C+', '002'),
('CS1', NULL, 'C+', '003'),
('CS2', NULL, 'A', '003'),
('UC1', NULL, 'A', '003'),
('US1', 'A+', 'B', '003'),
('US2', NULL, 'B+', '003'),
('CS1', 'B-', 'C+', '004'),
('CS2', 'A', 'A', '004'),
('UC1', NULL, 'A+', '004'),
('US1', 'A', 'B+', '004'),
('US2', NULL, 'B-', '004');

-- --------------------------------------------------------

--
-- Table structure for table `lecturer`
--

CREATE TABLE `lecturer` (
  `id` varchar(10) NOT NULL,
  `dep_num` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mod_code` varchar(5) DEFAULT NULL,
  `coodinator_id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecturer`
--

INSERT INTO `lecturer` (`id`, `dep_num`, `name`, `mod_code`, `coodinator_id`) VALUES
('CS278', NULL, 'Mrs.Maya', '11B', '1D'),
('CS345', NULL, 'Mr.Kamal', NULL, ''),
('CS721', NULL, 'Mr.Hasindu', '24A', '1D'),
('CS789', NULL, 'Miss.Amandi', NULL, ''),
('CS890', NULL, 'Mrs.Amali', '32C', ''),
('UC459', NULL, 'Mr.Nimal', NULL, ''),
('US436', NULL, 'Miss.Ama', '9C', ''),
('US560', NULL, 'Miss.Meena', NULL, ''),
('US788', NULL, 'Mr.Amal', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `code` varchar(5) NOT NULL,
  `credit_value` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `dip_ID` varchar(10) DEFAULT NULL,
  `coordinator_id` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`code`, `credit_value`, `title`, `dip_ID`, `coordinator_id`) VALUES
('11B', 2, 'OOP concepts', '001B', 'CS278'),
('12B', 2, 'Computer architecture', '002B', '1A'),
('13A', 2, 'Design & application of ATV', '001A', ''),
('16B', 2, 'Business information systems', '002B', '1E'),
('20C', 2, 'Using graphics & animation', '001C', '56T'),
('22B', 3, 'Application of OOP concepts with JAVA', '001B', ''),
('24A', 1, 'Overview of Cozmo & Dash Dot robotics platform', '001A', 'CS721'),
('24B', 1, 'Fundamentals in programming', '002B', ''),
('32C', 3, 'Adobe for web development', '001C', 'CS890'),
('35A', 3, 'Kinematics, dynamics & control of robotic systems', '001A', ''),
('9C', 2, 'Web designing HTML & CSS', '001C', 'US436');

-- --------------------------------------------------------

--
-- Table structure for table `module_coordinator`
--

CREATE TABLE `module_coordinator` (
  `id` varchar(10) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `mod_code` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module_coordinator`
--

INSERT INTO `module_coordinator` (`id`, `name`, `mod_code`) VALUES
('1A', 'Mr.Dumith', '12B'),
('1D', 'Mrs.Amaya', '24B'),
('1E', 'Mr.Sunil', '16B'),
('56T', 'Mr.Amal', '20C'),
('CS278', 'Mrs.Maya', '11B'),
('CS721', 'Mr.Hasindu', '24A'),
('CS890', 'Mrs.Amali', '32C'),
('US436', 'Miss.Ama', '9C');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` varchar(10) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `lec_id` varchar(10) DEFAULT NULL,
  `dip_id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `first_name`, `last_name`, `lec_id`, `dip_id`) VALUES
('001', 'Amal', 'Rathnayaka', NULL, NULL),
('002', 'Amali', 'Maheesha', NULL, NULL),
('003', 'Nimal', 'Gunasinghe', NULL, NULL),
('004', 'Sunil', 'Wijerarthne', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_address`
--

CREATE TABLE `student_address` (
  `stud_id` varchar(10) NOT NULL,
  `address_Line` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_address`
--

INSERT INTO `student_address` (`stud_id`, `address_Line`) VALUES
('001', '32/54 Borupana road '),
('002', 'Kamburugoda Galle'),
('003', 'Thismalpura Gadaladeniya'),
('004', 'Kaduvela Gampaha');

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `login_name` varchar(255) NOT NULL,
  `login_username` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `login_password` varchar(255) NOT NULL,
  `confirm_password` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`login_name`, `login_username`, `user_email`, `login_password`, `confirm_password`, `user_type`) VALUES
('AA', 'abc', 'A@gmail.com', '123456', '123456', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`num`);

--
-- Indexes for table `diploma`
--
ALTER TABLE `diploma`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dep_num` (`dep_num`);

--
-- Indexes for table `exam`
--
ALTER TABLE `exam`
  ADD PRIMARY KEY (`stud_id`,`id`);

--
-- Indexes for table `lecturer`
--
ALTER TABLE `lecturer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dep_num` (`dep_num`),
  ADD KEY `mod_code` (`mod_code`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`code`),
  ADD KEY `dip_ID` (`dip_ID`);

--
-- Indexes for table `module_coordinator`
--
ALTER TABLE `module_coordinator`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mod_code` (`mod_code`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lec_id` (`lec_id`),
  ADD KEY `dip_id` (`dip_id`);

--
-- Indexes for table `student_address`
--
ALTER TABLE `student_address`
  ADD PRIMARY KEY (`stud_id`,`address_Line`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`login_name`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diploma`
--
ALTER TABLE `diploma`
  ADD CONSTRAINT `diploma_ibfk_1` FOREIGN KEY (`dep_num`) REFERENCES `department` (`num`);

--
-- Constraints for table `exam`
--
ALTER TABLE `exam`
  ADD CONSTRAINT `exam_ibfk_1` FOREIGN KEY (`stud_id`) REFERENCES `student` (`id`);

--
-- Constraints for table `lecturer`
--
ALTER TABLE `lecturer`
  ADD CONSTRAINT `lecturer_ibfk_1` FOREIGN KEY (`dep_num`) REFERENCES `department` (`num`),
  ADD CONSTRAINT `lecturer_ibfk_2` FOREIGN KEY (`mod_code`) REFERENCES `module` (`code`),
  ADD CONSTRAINT `lecturer_ibfk_3` FOREIGN KEY (`coodinator_id`) REFERENCES `module_coordinator` (`id`);

--
-- Constraints for table `module`
--
ALTER TABLE `module`
  ADD CONSTRAINT `module_ibfk_1` FOREIGN KEY (`dip_ID`) REFERENCES `diploma` (`id`);

--
-- Constraints for table `module_coordinator`
--
ALTER TABLE `module_coordinator`
  ADD CONSTRAINT `module_coordinator_ibfk_1` FOREIGN KEY (`mod_code`) REFERENCES `module` (`code`);

--
-- Constraints for table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `student_ibfk_1` FOREIGN KEY (`lec_id`) REFERENCES `lecturer` (`id`),
  ADD CONSTRAINT `student_ibfk_2` FOREIGN KEY (`dip_id`) REFERENCES `diploma` (`id`);

--
-- Constraints for table `student_address`
--
ALTER TABLE `student_address`
  ADD CONSTRAINT `student_address_ibfk_1` FOREIGN KEY (`stud_id`) REFERENCES `student` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
