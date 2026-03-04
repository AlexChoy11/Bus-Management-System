-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 07, 2026 at 07:52 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` varchar(5) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `join_date` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_num` varchar(15) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `password`, `join_date`, `email`, `phone_num`) VALUES
('AD001', 'Jane', '123', '2025-12-01', 'jane@gmail.com', '123456'),
('AD002', 'Chris', '123', '2026-01-01', 'chris@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `bus`
--

DROP TABLE IF EXISTS `bus`;
CREATE TABLE IF NOT EXISTS `bus` (
  `bus_id` varchar(10) NOT NULL,
  `status` varchar(20) NOT NULL,
  `driver_id` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `maintenance_date` date DEFAULT NULL,
  PRIMARY KEY (`bus_id`),
  KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bus`
--

INSERT INTO `bus` (`bus_id`, `status`, `driver_id`, `maintenance_date`) VALUES
('BUS-001', 'Good', NULL, NULL),
('BUS-002', 'Good', 'DR002', NULL),
('BUS-003', 'Good', 'DR001', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bus_schedule`
--

DROP TABLE IF EXISTS `bus_schedule`;
CREATE TABLE IF NOT EXISTS `bus_schedule` (
  `schedule_id` int NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `bus_id` varchar(10) NOT NULL,
  `initial_station` varchar(100) NOT NULL,
  `terminal_station` varchar(100) NOT NULL,
  PRIMARY KEY (`schedule_id`),
  KEY `bus_id` (`bus_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bus_schedule`
--

INSERT INTO `bus_schedule` (`schedule_id`, `date`, `time`, `bus_id`, `initial_station`, `terminal_station`) VALUES
(2, '2025-12-31', '23:19:49', 'BUS-003', 'LRT', 'APU'),
(3, '2026-01-01', '00:53:43', 'BUS-003', 'LRT', 'APU'),
(5, '2026-01-01', '00:50:43', 'BUS-002', 'APU', 'LRT'),
(6, '2026-01-01', '00:40:43', 'BUS-001', 'APU', 'Fortune'),
(7, '2026-01-20', '15:31:00', 'BUS-002', 'Fortune', 'APU'),
(8, '2026-01-16', '14:15:00', 'BUS-001', 'APU', 'LRT'),
(9, '2026-01-15', '15:40:00', 'BUS-002', 'Fortune', 'APU'),
(10, '2026-01-07', '05:01:00', 'BUS-001', 'LRT', 'APU'),
(11, '2026-01-07', '13:59:00', 'BUS-003', 'APU', 'LRT'),
(12, '2026-01-03', '14:02:00', 'BUS-003', 'APU', 'LRT'),
(13, '2026-01-03', '02:10:00', 'BUS-003', 'APU', 'Fortune'),
(14, '2026-01-04', '03:46:00', 'BUS-003', 'APU', 'LRT'),
(15, '2026-01-07', '02:40:00', 'BUS-003', 'APU', 'LRT');

-- --------------------------------------------------------

--
-- Table structure for table `driver`
--

DROP TABLE IF EXISTS `driver`;
CREATE TABLE IF NOT EXISTS `driver` (
  `driver_id` varchar(5) NOT NULL,
  `driver_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `join_date` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_num` varchar(15) NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`driver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`driver_id`, `driver_name`, `password`, `join_date`, `email`, `phone_num`, `status`) VALUES
('DR001', 'Speed', '123', '2021-12-01', 'speed@gmail.com', '123456', 'active'),
('DR002', 'Jamal', '123', '2025-12-01', 'jamal@gmail.com', '123456', 'inactive');

-- --------------------------------------------------------

--
-- Table structure for table `leave_apply`
--

DROP TABLE IF EXISTS `leave_apply`;
CREATE TABLE IF NOT EXISTS `leave_apply` (
  `apply_id` int NOT NULL AUTO_INCREMENT,
  `apply_date` date NOT NULL,
  `driver_id` varchar(5) NOT NULL,
  `leave_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`apply_id`),
  KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `leave_apply`
--

INSERT INTO `leave_apply` (`apply_id`, `apply_date`, `driver_id`, `leave_type`, `description`, `status`) VALUES
(13, '2026-01-21', 'DR001', 'sick', 'test', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_apply`
--

DROP TABLE IF EXISTS `maintenance_apply`;
CREATE TABLE IF NOT EXISTS `maintenance_apply` (
  `apply_id` int NOT NULL AUTO_INCREMENT,
  `apply_date` date NOT NULL,
  `driver_id` varchar(5) NOT NULL,
  `maintenance_type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`apply_id`),
  KEY `driver_id` (`driver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `maintenance_apply`
--

INSERT INTO `maintenance_apply` (`apply_id`, `apply_date`, `driver_id`, `maintenance_type`, `description`, `status`) VALUES
(1, '2026-01-15', 'DR001', 'tire', 'test', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `road`
--

DROP TABLE IF EXISTS `road`;
CREATE TABLE IF NOT EXISTS `road` (
  `road_id` int NOT NULL AUTO_INCREMENT,
  `road_name` varchar(100) NOT NULL,
  `road_length` decimal(6,2) NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`road_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `road`
--

INSERT INTO `road` (`road_id`, `road_name`, `road_length`, `status`) VALUES
(1, 'Jalan Wangi', 1.24, 'Open'),
(2, 'Jalan Melati', 1.55, 'Open'),
(3, 'Jalan Mawar', 2.37, 'Open'),
(4, 'Jalan Kenanga', 1.83, 'Open'),
(5, 'Jalan Dahlia', 1.30, 'Open'),
(6, 'Jalan Teratai', 3.10, 'Open'),
(7, 'Jalan Anggerik', 2.10, 'Open'),
(8, 'Jalan Cempaka', 0.83, 'Open'),
(9, 'Jalan Seroja', 1.77, 'Closed');

-- --------------------------------------------------------

--
-- Table structure for table `route`
--

DROP TABLE IF EXISTS `route`;
CREATE TABLE IF NOT EXISTS `route` (
  `route_id` int NOT NULL AUTO_INCREMENT,
  `status` varchar(10) NOT NULL,
  `route_name` varchar(2) NOT NULL,
  `initial_station` varchar(100) NOT NULL,
  `terminal_station` varchar(100) NOT NULL,
  PRIMARY KEY (`route_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `route`
--

INSERT INTO `route` (`route_id`, `status`, `route_name`, `initial_station`, `terminal_station`) VALUES
(30, 'Inactive', 'A', 'APU', 'LRT'),
(31, 'Inactive', 'B', 'APU', 'LRT'),
(33, 'Active', 'B', 'APU', 'Fortune'),
(34, 'Inactive', 'C', 'APU', 'LRT'),
(36, 'Inactive', 'D', 'APU', 'LRT'),
(38, 'Inactive', 'C', 'APU', 'Fortune'),
(39, 'Inactive', 'E', 'APU', 'LRT'),
(40, 'Inactive', 'D', 'APU', 'Fortune'),
(41, 'Active', 'A', 'Fortune', 'APU'),
(42, 'Active', 'A', 'LRT', 'APU'),
(43, 'Active', 'F', 'APU', 'LRT'),
(44, 'Inactive', 'D', 'APU', 'Fortune');

-- --------------------------------------------------------

--
-- Table structure for table `route-road`
--

DROP TABLE IF EXISTS `route-road`;
CREATE TABLE IF NOT EXISTS `route-road` (
  `road_id` int NOT NULL,
  `road_order` int NOT NULL,
  `route_id` int NOT NULL,
  KEY `road_id` (`road_id`),
  KEY `route_id` (`route_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `route-road`
--

INSERT INTO `route-road` (`road_id`, `road_order`, `route_id`) VALUES
(1, 1, 30),
(5, 2, 30),
(6, 3, 30),
(1, 1, 31),
(4, 2, 31),
(8, 3, 31),
(5, 4, 31),
(2, 5, 31),
(1, 1, 33),
(2, 2, 33),
(6, 3, 33),
(9, 4, 33),
(1, 1, 34),
(4, 2, 34),
(7, 3, 34),
(9, 4, 34),
(5, 5, 34),
(2, 6, 34),
(3, 1, 36),
(4, 2, 36),
(5, 3, 36),
(6, 4, 36),
(3, 1, 38),
(4, 2, 38),
(5, 3, 38),
(9, 4, 38),
(1, 1, 39),
(4, 2, 39),
(8, 3, 39),
(6, 4, 39),
(1, 1, 40),
(2, 2, 40),
(6, 3, 40),
(5, 4, 40),
(4, 5, 40),
(8, 6, 40),
(9, 7, 40),
(9, 1, 41),
(5, 2, 41),
(1, 3, 41),
(2, 1, 42),
(5, 2, 42),
(9, 3, 42),
(7, 4, 42),
(3, 5, 42),
(1, 1, 43),
(2, 2, 43),
(3, 1, 44),
(7, 2, 44);

-- --------------------------------------------------------

--
-- Table structure for table `seat-student`
--

DROP TABLE IF EXISTS `seat-student`;
CREATE TABLE IF NOT EXISTS `seat-student` (
  `student_id` varchar(5) NOT NULL,
  `seat_id` int NOT NULL,
  `schedule_id` int NOT NULL,
  `status` varchar(15) NOT NULL,
  KEY `student_id` (`student_id`),
  KEY `schedule_id` (`schedule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `seat-student`
--

INSERT INTO `seat-student` (`student_id`, `seat_id`, `schedule_id`, `status`) VALUES
('ST001', 1, 6, 'Attend'),
('ST002', 2, 2, 'Attend'),
('ST002', 5, 5, 'Attend');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `student_id` varchar(5) NOT NULL,
  `student_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_num` varchar(15) NOT NULL,
  PRIMARY KEY (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `student_name`, `password`, `email`, `phone_num`) VALUES
('ST001', 'Jake Doe', '123', 'jake@gmail.com', '123456'),
('ST002', 'Angel', '123', 'angel@gmail.com', '123456');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bus`
--
ALTER TABLE `bus`
  ADD CONSTRAINT `bus_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`driver_id`) ON UPDATE CASCADE;

--
-- Constraints for table `bus_schedule`
--
ALTER TABLE `bus_schedule`
  ADD CONSTRAINT `bus_schedule_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `bus` (`bus_id`) ON UPDATE CASCADE;

--
-- Constraints for table `leave_apply`
--
ALTER TABLE `leave_apply`
  ADD CONSTRAINT `leave_apply_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`driver_id`) ON UPDATE CASCADE;

--
-- Constraints for table `maintenance_apply`
--
ALTER TABLE `maintenance_apply`
  ADD CONSTRAINT `maintenance_apply_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `driver` (`driver_id`) ON UPDATE CASCADE;

--
-- Constraints for table `route-road`
--
ALTER TABLE `route-road`
  ADD CONSTRAINT `route-road_ibfk_1` FOREIGN KEY (`road_id`) REFERENCES `road` (`road_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `route-road_ibfk_2` FOREIGN KEY (`route_id`) REFERENCES `route` (`route_id`) ON DELETE CASCADE;

--
-- Constraints for table `seat-student`
--
ALTER TABLE `seat-student`
  ADD CONSTRAINT `seat-student_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `seat-student_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `bus_schedule` (`schedule_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
