-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 07:56 AM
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
-- Database: `crms`
--

-- --------------------------------------------------------

--
-- Table structure for table `daily_news`
--

CREATE TABLE `daily_news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` enum('Crime Alert','Missing Person','General Notice','Wanted Criminal','Safety Tip','Station Update') NOT NULL DEFAULT 'General Notice',
  `image` varchar(255) DEFAULT NULL,
  `posted_by_id` int(11) NOT NULL,
  `posted_by_role` enum('admin','police') NOT NULL,
  `posted_by_name` varchar(100) NOT NULL,
  `station_name` varchar(150) DEFAULT NULL,
  `is_urgent` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(80) NOT NULL DEFAULT 'General',
  `posted_by` int(11) NOT NULL,
  `posted_by_role` enum('admin','police') NOT NULL,
  `posted_by_name` varchar(100) NOT NULL,
  `station_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `publish_date` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `image`, `category`, `posted_by`, `posted_by_role`, `posted_by_name`, `station_id`, `is_active`, `publish_date`, `created_at`, `updated_at`) VALUES
(7, 'Protect Yourself from Online Banking and Cyber Fraud', 'Cybercrime is increasing with the growing use of online banking, digital payments and social media. Citizens are advised to stay alert and protect their personal and financial information.', '1796496381_01_Cyber_Crime_Awareness.png', 'Cyber Crime Awareness', 1, 'admin', 'Admin', NULL, 1, '2026-12-05 19:32:58', '2026-12-06 00:02:58', '2026-12-06 00:16:21'),
(8, 'Public Safety Awareness and Crime Prevention Campaign', 'Public safety is everyone\'s responsibility. Citizens should remain aware of their surroundings and take necessary precautions to prevent criminal activities.', '1796496150_02_Public_Safety_Awareness.png', 'Public Safety', 1, 'admin', 'Admin', NULL, 1, '2026-12-05 19:33:26', '2026-12-06 00:03:26', '2026-12-06 00:12:30'),
(9, 'Follow Traffic Rules and Protect Your Life', 'Road safety plays an important role in preventing accidents and protecting human lives. Every vehicle user must follow traffic regulations and drive responsibly.', '1796496131_03_Traffic_Rules_Road_Safety.png', 'Traffic Alert', 1, 'admin', 'Admin', NULL, 1, '2026-12-05 19:33:46', '2026-12-06 00:03:46', '2026-12-06 00:12:11'),
(10, 'Stay Alert Against Social Media Scams and Online Fraud', 'Social media platforms are increasingly being misused by scammers to cheat innocent people. Fake profiles, fraudulent job offers, investment scams and suspicious links can result in financial loss.', '1796496263_04_Social_Media_Scam_Awareness.png', 'Cyber Crime Awareness', 1, 'admin', 'Admin', NULL, 1, '2026-12-05 19:34:04', '2026-12-06 00:04:04', '2026-12-06 00:14:23'),
(11, 'Report Crime and Help Build a Safer Community', 'Reporting crime is an important step towards maintaining law and order in society. Citizens are encouraged to report criminal incidents and suspicious activities to the appropriate authorities.', '1796496243_05_Report_Crime_Safer_Community.png', 'Police Announcement', 1, 'admin', 'Admin', NULL, 1, '2026-12-05 19:34:22', '2026-12-06 00:04:22', '2026-12-06 00:14:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `FullName` varchar(200) NOT NULL,
  `AdminEmail` varchar(200) NOT NULL,
  `UserName` varchar(200) NOT NULL,
  `Password` varchar(200) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `FullName`, `AdminEmail`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin', '5c428d8875d2948607f3e3fe134d71b4', '2026-03-06 14:28:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chargesheet`
--

CREATE TABLE `tbl_chargesheet` (
  `id` int(11) NOT NULL,
  `FIRID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `PoliceID` int(11) NOT NULL,
  `FIRNumber` varchar(50) NOT NULL DEFAULT '',
  `OfficerName` varchar(150) NOT NULL DEFAULT '',
  `AccusedName` varchar(200) DEFAULT NULL,
  `LegalSections` varchar(255) NOT NULL DEFAULT '',
  `EvidenceSummary` text DEFAULT NULL,
  `WitnessDetails` text DEFAULT NULL,
  `ChargeSheet` text NOT NULL,
  `ChargeSheetNumber` varchar(80) NOT NULL DEFAULT '',
  `SubmissionDate` date DEFAULT NULL,
  `CourtName` varchar(200) DEFAULT NULL,
  `ChargeSheetPDF` varchar(255) DEFAULT NULL,
  `SubmissionStatus` varchar(50) NOT NULL DEFAULT 'Submitted',
  `ChargeSheetDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chargesheet`
--

INSERT INTO `tbl_chargesheet` (`id`, `FIRID`, `UserID`, `PoliceID`, `FIRNumber`, `OfficerName`, `AccusedName`, `LegalSections`, `EvidenceSummary`, `WitnessDetails`, `ChargeSheet`, `ChargeSheetNumber`, `SubmissionDate`, `CourtName`, `ChargeSheetPDF`, `SubmissionStatus`, `ChargeSheetDate`) VALUES
(7, 22, 17, 10, 'FIR-2026-022', 'SAGAR D P', 'SAGAR D P', 'BNS provisions relating to theft – applicable section to be verified by the investigating officer.', 'During the investigation, CCTV footage from the incident location was reviewed. Statements from available witnesses were recorded. The complainant provided details of the stolen mobile phone. Relevant evidence and investigation findings were collected and documented for further legal proceedings.', 'Witness 1 – Suresh Kumar (Shop Owner). Statement recorded regarding the reported incident. (Fictional sample)', 'Legal Sections: BNS provisions relating to theft – applicable section to be verified by the investigating officer.\nAccused: SAGAR D P\nEvidence Summary: During the investigation, CCTV footage from the incident location was reviewed. Statements from available witnesses were recorded. The complainant provided details of the stolen mobile phone. Relevant evidence and investigation findings were collected and documented for further legal proceedings.\nWitness Details: Witness 1 – Suresh Kumar (Shop Owner). Statement recorded regarding the reported incident. (Fictional sample)\nCourt: Jurisdictional Judicial Magistrate Court, Shivamogga (verify exact court name)', 'CS-2026-001', '2026-12-07', 'Jurisdictional Judicial Magistrate Court, Shivamogga (verify exact court name)', NULL, 'Pending', '2026-12-07 08:41:54');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `id` int(11) NOT NULL,
  `FullName` varchar(200) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Subject` varchar(300) NOT NULL,
  `Message` text NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`id`, `FullName`, `Email`, `Subject`, `Message`, `CreatedAt`) VALUES
(1, 'Demo Citizen', 'citizen.demo@example.com', 'FIR Status Inquiry', 'Checking how to track my submitted FIR online.', '2026-12-05 09:07:33'),
(2, 'Sample Visitor', 'visitor.demo@example.com', 'Portal Feedback', 'The online portal is helpful and easy to navigate.', '2026-12-05 09:11:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_crimecategory`
--

CREATE TABLE `tbl_crimecategory` (
  `id` int(11) NOT NULL,
  `CrimeCategory` varchar(200) NOT NULL,
  `Description` text DEFAULT NULL,
  `Status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=Inactive,1=Active',
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_crimecategory`
--

INSERT INTO `tbl_crimecategory` (`id`, `CrimeCategory`, `Description`, `Status`, `CreationDate`) VALUES
(7, 'Robbery', 'Taking property using force or threats', 1, '2026-12-05 17:51:22'),
(8, 'Murder', 'Unlawful killing of a person', 1, '2026-12-05 17:51:47'),
(9, 'Cyber Crime', 'Online fraud, hacking and digital scams', 1, '2026-12-05 17:51:58'),
(10, 'Kidnapping', 'Unlawful taking or confinement of a person', 1, '2026-12-05 17:58:21'),
(11, 'Theft', 'Stealing someone else\'s property', 1, '2026-12-05 17:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_criminal`
--

CREATE TABLE `tbl_criminal` (
  `id` int(11) NOT NULL,
  `CriminalName` varchar(200) NOT NULL,
  `CriminalPhoto` varchar(200) DEFAULT NULL,
  `Gender` varchar(20) DEFAULT NULL,
  `CriminalAddress` text NOT NULL,
  `CrimeCategoryID` int(11) NOT NULL,
  `FIRNumber` varchar(50) NOT NULL DEFAULT '',
  `PoliceStationID` int(11) NOT NULL,
  `PoliceID` int(11) NOT NULL,
  `CaseStatus` varchar(50) NOT NULL DEFAULT 'Under Investigation',
  `DateOfCrime` date NOT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_fir`
--

CREATE TABLE `tbl_fir` (
  `id` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `PoliceStationID` int(11) NOT NULL,
  `CrimeCategoryID` int(11) NOT NULL,
  `FIRSubject` varchar(300) NOT NULL,
  `FIRDetail` text NOT NULL,
  `FIRDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `FIRStatus` varchar(50) NOT NULL DEFAULT 'Pending' COMMENT 'Pending,Inprogress,Solved',
  `PoliceRemark` text DEFAULT NULL,
  `PoliceID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_fir`
--

INSERT INTO `tbl_fir` (`id`, `UserID`, `PoliceStationID`, `CrimeCategoryID`, `FIRSubject`, `FIRDetail`, `FIRDate`, `FIRStatus`, `PoliceRemark`, `PoliceID`) VALUES
(21, 17, 5, 9, 'Online Banking Fraud Through Fake Payment Link', 'I would like to report an online banking fraud incident. On 05 December 2026, at approximately 11:30 AM, I received a suspicious message containing a payment link. After clicking the link, an unauthorized transaction of Rs. 15,000 was made from my bank account.\r\n\r\nI suspect that unknown individuals used a fraudulent website to obtain my financial information. I request the police department to investigate this incident, identify the persons responsible and take appropriate legal action.\r\n\r\nTransaction Reference: DEMO-TXN-2026-001\r\nApproximate Financial Loss: Rs. 15,000\r\nIncident Location: Shivamogga, Karnataka.', '2026-12-06 05:47:16', 'Inprogress', 'ok', 10),
(22, 17, 5, 11, 'Mobile Phone Theft at Public Place', 'I would like to report that my mobile phone was stolen on 04 December 2026 at approximately 6:30 PM near a public shopping area in Shivamogga.\r\n\r\nI noticed that my mobile phone was missing when I was returning home. I searched the surrounding area but could not find it.\r\n\r\nMobile Model: Samsung Galaxy M-series (demo)\r\nEstimated Value: Rs. 15,000\r\nIncident Location: Shivamogga, Karnataka.\r\n\r\nI request the police to investigate the incident and help recover my missing mobile phone.', '2026-12-06 05:48:08', 'Solved', 'ok check it', 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_police`
--

CREATE TABLE `tbl_police` (
  `id` int(11) NOT NULL,
  `PoliceStationID` int(11) NOT NULL,
  `PoliceID` varchar(100) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `MobileNumber` varchar(15) NOT NULL,
  `Address` text NOT NULL,
  `Password` varchar(200) NOT NULL,
  `PasswordEnc` varchar(255) DEFAULT NULL,
  `Status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=Inactive,1=Active',
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_police`
--

INSERT INTO `tbl_police` (`id`, `PoliceStationID`, `PoliceID`, `Name`, `Email`, `MobileNumber`, `Address`, `Password`, `PasswordEnc`, `Status`, `CreationDate`) VALUES
(10, 5, 'POL-SMG-001', 'SAGAR DP', 'sagardp.smg001@gmail.com', '9100000001', 'Doddapete, Shivamogga, Karnataka', '6606961066fda09ce47efa66489da962', 'trl/FDSX9X1A2yF0Gebcr/0X98kG/9MmIO6I44LF7kI=', 1, '2026-12-05 14:06:02'),
(11, 6, 'POL-SMG-002', 'PAVAN G C', 'pavangc.smg@gmail.com', '9100000002', 'Kote, Shivamogga, Karnataka', '581889f22dbbe69438ca003d3bb16973', '89psd9M/XWIBg5SL5Ysny398v23zNRWDbe+dGjkfYGg=', 1, '2026-12-05 14:07:35'),
(12, 7, 'POL-SMG-003', 'SUDERSHAN', 'sudershan.smg003@gmail.com', '9100000003', 'Tunganagara, Shivamogga, Karnataka', '176ee774e2f3e5159533de2c02b75fbd', 'ZHVSZ4P7gYZ6BULCrq40BaMQyv+n814vMVsI73dx0iI=', 1, '2026-12-05 14:08:59'),
(13, 8, 'POL-SMG-004', 'RAJESH', 'rajesh.smg004@gmail.com', '9100000004', 'Vinobanagara, Shivamogga, Karnataka', '798c2bbb8acf348f33fd285fca5d6b3b', 'NTtAbpS74ib/9Vb5rjkjRbs16tzcFYHbMWFDIxS/f9o=', 1, '2026-12-05 17:00:24'),
(14, 9, 'POL-SMG-005', 'PRAKASH M', 'prakashm.smg005@gmail.com', '9100000005', 'Jayanagara, Shivamogga, Karnataka', 'e61034ab35df87bbf0c0515a8cad2705', 'AdzcN1v7NN26oS5BKh7QA3HrLPIhDAa0I+puwE6ZDzI=', 1, '2026-12-05 17:02:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_policestation`
--

CREATE TABLE `tbl_policestation` (
  `id` int(11) NOT NULL,
  `PoliceStationName` varchar(200) NOT NULL,
  `PoliceStationCode` varchar(100) NOT NULL,
  `District` varchar(120) NOT NULL DEFAULT '',
  `CityTaluk` varchar(120) NOT NULL DEFAULT '',
  `Address` text DEFAULT NULL,
  `ContactNumber` varchar(20) NOT NULL DEFAULT '',
  `Email` varchar(200) DEFAULT NULL,
  `InspectorName` varchar(150) NOT NULL DEFAULT '',
  `Status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=Inactive,1=Active',
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_policestation`
--

INSERT INTO `tbl_policestation` (`id`, `PoliceStationName`, `PoliceStationCode`, `District`, `CityTaluk`, `Address`, `ContactNumber`, `Email`, `InspectorName`, `Status`, `CreationDate`) VALUES
(5, 'Doddapete Police Station', 'PS-SMG-001', 'Shivamogga', 'Shivamogga', 'Bangalore–Honnavar Road, opposite Shimoga Institute of Medical Sciences, Shivamogga – 577205', '08182-261414', 'doddapeteshi@ksp.gov.in', 'Demo Inspector - Doddapete', 1, '2026-12-05 13:21:56'),
(6, 'Kote Police Station', 'PS-SMG-002', 'Shivamogga', 'Shivamogga', 'Old Post Office Road, Kote, Shivamogga, Karnataka - 577202', '08182-261415', 'koteshi@ksp.gov.in', 'Demo Inspector - Kote', 1, '2026-12-05 13:22:48'),
(7, 'Tunganagara Police Station', 'PS-SMG-003', 'Shivamogga', 'Shivamogga', 'Tunganagara, Tippu Nagar, Mandali Village, Shivamogga, Karnataka - 577205', '08182-261423', 'tunganagarashi@ksp.gov.in', 'Demo Inspector - Tunganagara', 1, '2026-12-05 13:23:39'),
(8, 'Vinobanagara Police Station', 'PS-SMG-004', 'Shivamogga', 'Shivamogga', 'Police Chowki, 100 Feet Road, Adarsh Layout, Vinobanagara, Shivamogga, Karnataka - 577204', '08182-261424', 'vinobanagarashi@ksp.gov.in', 'Demo Inspector - Vinobanagara', 1, '2026-12-05 13:24:36'),
(9, 'Jayanagara Police Station', 'PS-SMG-005', 'Shivamogga', 'Shivamogga', 'Beside RTO Office, Jayanagara, Shivamogga, Karnataka - 577201', '08182-261416', 'jayanagarashi@ksp.gov.in', 'Demo Inspector - Jayanagara', 1, '2026-12-05 13:25:49');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `FullName` varchar(200) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `MobileNumber` varchar(15) NOT NULL,
  `Password` varchar(200) NOT NULL,
  `Status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=Inactive,1=Active',
  `RegistrationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `FullName`, `Email`, `MobileNumber`, `Password`, `Status`, `RegistrationDate`) VALUES
(17, 'MindHackers', 'citizen1@example.com', '9000000017', '$2y$10$dGM3ApUKe7pDJkAHrOcuOuJGJQMDJCUwWC6ne/MOjuNg0lq7WbGPi', 1, '2026-12-05 10:17:59'),
(18, 'Demo Citizen', 'citizen2@example.com', '9000000018', '$2y$10$sCEV82xajGrMU.0DieG5cucnGX/P0U.fLDFUPIq6AUqTVVDAh0tWW', 1, '2026-12-05 12:18:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daily_news`
--
ALTER TABLE `daily_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_news_active` (`is_active`),
  ADD KEY `idx_news_created` (`created_at`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_chargesheet`
--
ALTER TABLE `tbl_chargesheet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_crimecategory`
--
ALTER TABLE `tbl_crimecategory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_crime_category` (`CrimeCategory`);

--
-- Indexes for table `tbl_criminal`
--
ALTER TABLE `tbl_criminal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_fir`
--
ALTER TABLE `tbl_fir`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_police`
--
ALTER TABLE `tbl_police`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_policestation`
--
ALTER TABLE `tbl_policestation`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_station_code` (`PoliceStationCode`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_news`
--
ALTER TABLE `daily_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_chargesheet`
--
ALTER TABLE `tbl_chargesheet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_crimecategory`
--
ALTER TABLE `tbl_crimecategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_criminal`
--
ALTER TABLE `tbl_criminal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_fir`
--
ALTER TABLE `tbl_fir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_police`
--
ALTER TABLE `tbl_police`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_policestation`
--
ALTER TABLE `tbl_policestation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
