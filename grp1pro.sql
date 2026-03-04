-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2024 at 12:43 PM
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
-- Database: `grp1pro`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `pno` int(15) DEFAULT NULL,
  `pw` varchar(255) NOT NULL,
  `cpw` varchar(255) NOT NULL,
  `isAdmin` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `fname`, `lname`, `Email`, `pno`, `pw`, `cpw`, `isAdmin`) VALUES
(1, 'Govindi', 'Tharshika', 'govindi@gmail.com', 763641897, '1210', '1210', 1),
(2, 'Kalhara', 'Chamod', 'kalhara@gmail.com', 763572276, '0323', '0323', 1),
(3, 'Dehemi', 'Basnayaka', 'dehemi@gmail.com', 740213600, '0919', '0919', 1),
(4, 'Hiruna', 'Chandrasena', 'hiruna@gmail.com', 778029641, '1234', '1234', 1),
(5, 'Pinipa', 'Hettiarachchi', 'pinipa@gmail.com', 702302003, '0608', '0608', 1);

-- --------------------------------------------------------

--
-- Table structure for table `appoint`
--

CREATE TABLE `appoint` (
  `aNo` int(10) NOT NULL,
  `Full_Name` text NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Gender` text NOT NULL,
  `Age` int(11) NOT NULL,
  `Phone_number` int(11) NOT NULL,
  `Address` varchar(500) NOT NULL,
  `Yes_No` text NOT NULL,
  `Package` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appoint`
--

INSERT INTO `appoint` (`aNo`, `Full_Name`, `Email`, `Gender`, `Age`, `Phone_number`, `Address`, `Yes_No`, `Package`) VALUES
(1, 'Peter', 'P@gmail.com', 'male', 27, 113456777, 'England', 'Yes', 'Gold'),
(8, 'dfghjk', 'ggygy@gmail.com', 'male', 9, 9876543, 'shgjd,asdgyusd', 'No', 'Gold');

-- --------------------------------------------------------

--
-- Table structure for table `feed`
--

CREATE TABLE `feed` (
  `fNo` int(10) NOT NULL,
  `FeedbackType` text NOT NULL,
  `Message` text NOT NULL,
  `Email` text NOT NULL,
  `Fullname` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feed`
--

INSERT INTO `feed` (`fNo`, `FeedbackType`, `Message`, `Email`, `Fullname`) VALUES
(1, 'on', 'jkhxcusycg  vuxsgyc hgiwaknhgxy', 'govindiedirisinghe@gmail.com', 'gtovggh'),
(2, 'on', 'hsiuhUXS HSOFIJSYGS HY7UJSVF HY78SSFSD  ngsuifjkjf jhusijsv byauhjsvds jaueajvs jahgiusvjs bvgysuisv bduiv', 'govinditharsh@gmail.com', 'dfgjdfghjbvc'),
(3, 'Comment', 'These are the most amazing people that will bring positive change to your life here.', 'r@gmail.com', 'Riya Perera'),
(4, 'Suggestions', 'Optimize wait times', 'deshan@gmail.com', 'Deshan Rathnayake'),
(5, 'Comments', 'Strange to say it but it was a pleasure to be here', 'e@gmail.com', 'Emma Staurt');

-- --------------------------------------------------------

--
-- Table structure for table `lab_technician`
--

CREATE TABLE `lab_technician` (
  `TechnicianID` varchar(15) NOT NULL,
  `TF_Name` varchar(40) NOT NULL,
  `TL_Name` varchar(40) NOT NULL,
  `Address` varchar(200) NOT NULL,
  `Gender` varchar(10) NOT NULL,
  `DOB` date NOT NULL,
  `Password` varchar(15) NOT NULL,
  `Experience` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_technician`
--

INSERT INTO `lab_technician` (`TechnicianID`, `TF_Name`, `TL_Name`, `Address`, `Gender`, `DOB`, `Password`, `Experience`) VALUES
('T0001', 'Kasun', 'Induwara', '154, Singhe Street, Thanamalwila', 'Male', '1996-07-14', '1111', '5 years '),
('T0002', 'Dilum', 'Athapaththu', 'No.119, Mihindu Mawatha, Kurunegala', 'Male', '2000-02-24', '2222', '3 years of experience'),
('T0003', 'Dineth', 'Rashmika', 'Colombo 7, Colombo', 'Male', '2000-02-24', '3333', '3 years of experience'),
('T0004', 'Abisheka', 'Imanthi', '221B, Baker’s street, Colombo', 'Female', '1995-12-24', '4444', '6 years of experience'),
('T0005', 'Lochana', 'Ekanayake', '2/11, Puttlam Road, Mahakeliya, Kurunegala', 'Female', '1992-04-15', '5555', '7 years of experience');

-- --------------------------------------------------------

--
-- Table structure for table `nutritionist`
--

CREATE TABLE `nutritionist` (
  `NutritionistID` varchar(15) NOT NULL,
  `FN` varchar(40) NOT NULL,
  `LN` varchar(40) NOT NULL,
  `Gender` varchar(10) NOT NULL,
  `DOB` date NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(15) NOT NULL,
  `phoneno` varchar(15) NOT NULL,
  `Experience` varchar(100) DEFAULT NULL,
  `Specialization` varchar(50) DEFAULT NULL,
  `Qualification` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nutritionist`
--

INSERT INTO `nutritionist` (`NutritionistID`, `FN`, `LN`, `Gender`, `DOB`, `Email`, `Password`, `phoneno`, `Experience`, `Specialization`, `Qualification`) VALUES
('N0002', 'Sadeep', 'Imeth', 'Male', '1997-03-22', 'sadeep@gmail.com', '****', '0756991121', '13 years of experience', 'Works with athletes', 'Nutritional Therapy Practice Diploma (Middlesex University)'),
('N0003', 'Chamith', 'Osman', 'Male', '1995-08-28', 'chamith@gmail.com', '****', '0766002229', '5 years of experience', 'Nutrition therapy for older adults', 'Postgraduate diploma in Personalised Nutrition');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `appoint`
--
ALTER TABLE `appoint`
  ADD PRIMARY KEY (`aNo`);

--
-- Indexes for table `feed`
--
ALTER TABLE `feed`
  ADD PRIMARY KEY (`fNo`);

--
-- Indexes for table `lab_technician`
--
ALTER TABLE `lab_technician`
  ADD PRIMARY KEY (`TechnicianID`);

--
-- Indexes for table `nutritionist`
--
ALTER TABLE `nutritionist`
  ADD PRIMARY KEY (`NutritionistID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `appoint`
--
ALTER TABLE `appoint`
  MODIFY `aNo` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `feed`
--
ALTER TABLE `feed`
  MODIFY `fNo` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
