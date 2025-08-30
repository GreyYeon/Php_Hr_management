-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 30, 2025 at 11:15 AM
-- Server version: 8.0.36
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `department_tbl`
--

CREATE TABLE `department_tbl` (
  `id` int NOT NULL,
  `deptname` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_tbl`
--

INSERT INTO `department_tbl` (`id`, `deptname`) VALUES
(1, 'HR'),
(2, 'Finance'),
(3, 'IT'),
(4, 'Marketing'),
(5, 'Operations'),
(6, 'Sales'),
(7, 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `employee_tbl`
--

CREATE TABLE `employee_tbl` (
  `id` int NOT NULL,
  `emp_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `deptid` int DEFAULT NULL,
  `position_id` int DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_tbl`
--

INSERT INTO `employee_tbl` (`id`, `emp_name`, `dob`, `deptid`, `position_id`, `phone`, `email`) VALUES
(1, 'John Zoe', '1990-05-12', 3, 5, '912345678', 'john123@example.com'),
(2, 'Jane Smith', '1992-08-21', 1, 1, '0987654321', 'jane@example.com'),
(8, 'Moe Thu Rein', '1991-03-15', 3, 4, '0978123456', 'moethuraing@example.com'),
(9, 'Khai San Dar', '1993-07-22', 1, 2, '0987654321', 'kaisanda@example.com'),
(10, 'Zin Min Htet', '1989-11-05', 2, 3, '0976543210', 'zinminhtet@example.com'),
(11, 'Nhin Thazin', '1990-09-18', 4, 6, '0955123456', 'hninthazin@example.com'),
(12, 'Kyaw Zay Ya', '1992-04-30', 3, 5, '0944123456', 'kyawzayya@example.com'),
(13, 'Win Htun Naing', '1988-12-12', 1, 1, '0933123456', 'winhtunnaing@example.com'),
(14, 'Thanzar Lwin', '1994-02-28', 2, 3, '0922123456', 'thanzahlwin@example.com'),
(15, 'Aye Myat Thu', '1991-06-14', 3, 4, '0911123456', 'ayemyatthu@example.com'),
(16, 'Soe Min Thu', '1987-08-25', 4, 6, '0999123456', 'soeminthu@example.com'),
(17, 'Shwe Yee Ma', '1993-01-07', 1, 2, '0988123456', 'shwenyima@example.com'),
(18, 'Zaw Win Lat', '1990-10-19', 2, 3, '0977123456', 'zawwinlat@example.com'),
(19, 'Nay Min Aung', '1992-05-23', 3, 5, '0966123456', 'nayminaung@example.com'),
(20, 'Pyae Phyo Aung', '1989-07-31', 4, 6, '0955123456', 'pyithphyoaung@example.com'),
(21, 'Thet Hnin Zwe', '1991-09-11', 1, 1, '0944123456', 'thethinzwe@example.com'),
(22, 'Khai Soe Min', '1993-03-26', 2, 3, '0933123456', 'kaisomin@example.com'),
(23, 'Aung Kyaw Oo', '1988-04-17', 3, 4, '0922123456', 'aungkyawu@example.com'),
(24, 'Zin Htet Aung', '1990-12-09', 4, 6, '0911123456', 'zinhtetaung@example.com'),
(25, 'Nay Zar Lwin', '1992-02-14', 1, 2, '0999123456', 'nayzahlwin@example.com'),
(26, 'Thu Raik Sein', '1994-06-28', 2, 3, '0988123456', 'thuraiksein@example.com'),
(27, 'Shwe Yee Soe', '1987-11-15', 3, 5, '0977123456', 'shwenyiso@example.com'),
(28, 'fancy', '2003-02-23', 3, 5, '097113666777', 'fancy@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `leave_tbl`
--

CREATE TABLE `leave_tbl` (
  `id` int NOT NULL,
  `leave_type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `empid` int DEFAULT NULL,
  `startdate` date DEFAULT NULL,
  `enddate` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'pending',
  `reason` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_tbl`
--

INSERT INTO `leave_tbl` (`id`, `leave_type`, `empid`, `startdate`, `enddate`, `status`, `reason`) VALUES
(1, 'Annual Leave', 1, '2025-07-01', '2025-07-05', 'rejected', NULL),
(2, 'Sick Leave', 2, '2025-07-10', '2025-07-12', 'approved', NULL),
(3, 'Maternity Leave', 8, '2025-08-01', '2025-11-01', 'approved', 'Maternity leave for 3 months'),
(4, 'Casual Leave', 12, '2025-08-15', '2025-08-16', 'pending', 'Family event'),
(5, 'Annual Leave', 15, '2025-09-01', '2025-09-10', 'approved', 'Vacation plans'),
(6, 'Sick Leave', 20, '2025-07-20', '2025-07-22', 'approved', 'Flu symptoms'),
(7, 'Paternity Leave', 23, '2025-10-01', '2025-10-15', 'pending', 'Newborn child care'),
(8, 'Casual Leave', 25, '2025-08-05', '2025-08-05', 'rejected', 'Personal work'),
(9, 'Sick Leave', 14, '2025-08-12', '2025-08-14', 'pending', '0');

-- --------------------------------------------------------

--
-- Table structure for table `login_tbl`
--

CREATE TABLE `login_tbl` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_tbl`
--

INSERT INTO `login_tbl` (`id`, `name`, `email`, `password`) VALUES
(1, 'Admin', 'admin@example.com', 'admin123'),
(2, 'John Doe', 'john123@example.com', 'john123'),
(3, 'Jane Smith', 'jane@example.com', 'jane123'),
(4, 'Moe Thu Rein', 'moethuraing@example.com', 'moethuraing123'),
(5, 'Khai San Dar', 'kaisanda@example.com', 'kaisanda123');

-- --------------------------------------------------------

--
-- Table structure for table `overtime`
--

CREATE TABLE `overtime` (
  `id` int NOT NULL,
  `empid` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `hours_worked` decimal(5,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `overtime`
--

INSERT INTO `overtime` (`id`, `empid`, `date`, `start_time`, `end_time`, `hours_worked`) VALUES
(1, 1, '2025-07-01', NULL, NULL, 0.00),
(2, 2, '2025-07-01', NULL, NULL, 0.00),
(4, 8, '2025-08-09', '17:00:00', '19:00:00', 2.00),
(5, 12, '2025-07-20', NULL, NULL, 0.00),
(6, 15, '2025-07-25', '05:00:00', '07:00:00', 2.00),
(7, 18, '2025-07-30', '16:00:00', '21:00:00', 5.00),
(8, 22, '2025-07-31', '17:00:00', '19:00:00', 2.00),
(9, 24, '2025-07-28', '05:00:00', '07:00:00', 2.00),
(10, 27, '2025-07-29', NULL, NULL, 0.00),
(11, 22, '2025-08-07', '17:00:00', '19:00:00', 2.00);

-- --------------------------------------------------------

--
-- Table structure for table `position_tbl`
--

CREATE TABLE `position_tbl` (
  `id` int NOT NULL,
  `position_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `deptid` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `position_tbl`
--

INSERT INTO `position_tbl` (`id`, `position_name`, `salary`, `deptid`) VALUES
(1, 'HR Manager', 75000.00, 1),
(2, 'Recruiter', 40000.00, 1),
(3, 'Accountant', 50000.00, 2),
(4, 'Software Engineer', 80000.00, 3),
(5, 'IT Support', 45000.00, 3),
(6, 'Marketing Manager', 65000.00, 4),
(7, 'Operations Manager', 75000.00, 5),
(8, 'Sales Executive', 60000.00, 6),
(9, 'Senior Developer', 95000.00, 3),
(10, 'Financial Analyst', 55000.00, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `department_tbl`
--
ALTER TABLE `department_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_tbl`
--
ALTER TABLE `employee_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_employee_department` (`deptid`),
  ADD KEY `fk_employee_position` (`position_id`);

--
-- Indexes for table `leave_tbl`
--
ALTER TABLE `leave_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_leave_employee` (`empid`);

--
-- Indexes for table `login_tbl`
--
ALTER TABLE `login_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `overtime`
--
ALTER TABLE `overtime`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_overtime_employee` (`empid`);

--
-- Indexes for table `position_tbl`
--
ALTER TABLE `position_tbl`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_position_department` (`deptid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `department_tbl`
--
ALTER TABLE `department_tbl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employee_tbl`
--
ALTER TABLE `employee_tbl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `leave_tbl`
--
ALTER TABLE `leave_tbl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login_tbl`
--
ALTER TABLE `login_tbl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `overtime`
--
ALTER TABLE `overtime`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `position_tbl`
--
ALTER TABLE `position_tbl`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employee_tbl`
--
ALTER TABLE `employee_tbl`
  ADD CONSTRAINT `fk_employee_department` FOREIGN KEY (`deptid`) REFERENCES `department_tbl` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_employee_position` FOREIGN KEY (`position_id`) REFERENCES `position_tbl` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `leave_tbl`
--
ALTER TABLE `leave_tbl`
  ADD CONSTRAINT `fk_leave_employee` FOREIGN KEY (`empid`) REFERENCES `employee_tbl` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `overtime`
--
ALTER TABLE `overtime`
  ADD CONSTRAINT `fk_overtime_employee` FOREIGN KEY (`empid`) REFERENCES `employee_tbl` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `position_tbl`
--
ALTER TABLE `position_tbl`
  ADD CONSTRAINT `fk_position_department` FOREIGN KEY (`deptid`) REFERENCES `department_tbl` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
