-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 19, 2026 at 03:50 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medical_clinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$8KmUZMDR3EAOIu5M3pw8KePD3U8M/huYSb4YFan/s/reo4hGr5J6u');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `doctor_id` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `status` enum('Pending','Confirmed','Completed') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `call_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'idle',
  `confirmed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `phone`, `email`, `doctor_id`, `date`, `time`, `status`, `created_at`, `call_status`, `confirmed_at`) VALUES
(1, 'NAMAN SONI', '8103099408', 'soninaman015@gmail.com', 1, '2026-06-25', '14:11:00', 'Confirmed', '2026-06-18 17:39:03', 'idle', '2026-06-18 17:39:19');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialty` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience` int DEFAULT NULL,
  `fees` int DEFAULT NULL,
  `timing` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialty`, `experience`, `fees`, `timing`, `phone`, `image`, `created_at`) VALUES
(1, 'Dr. Sarah Johnson', 'Cardiologist', 15, 500, 'Mon - Fri (10 AM - 4 PM)', '1234567890', 'doctor 1.jpg', '2026-03-22 12:54:59'),
(2, 'Dr. Michael Chen', 'Neurologist', 12, 600, 'Mon - Sat(10 AM - 5 PM)', '9103449987', 'doctor 2.jpg', '2026-03-22 12:54:59'),
(3, 'Dr. Emily Davis', 'Pediatrician', 8, 700, 'Mon - Fri(12 AM - 6 PM)', '7654567876', 'doctor 3.jpg', '2026-03-22 12:54:59');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctor_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `doctor_id`, `name`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 'NAMAN SONI', 4, 'GOOD WORK', '2026-03-25 21:31:16'),
(2, 2, 'NAMAN SONI', 4, 'GOOD SERVICES', '2026-04-01 15:39:19'),
(3, 2, 'NAMAN', 3, 'GOOD JOB', '2026-04-01 15:40:02');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `icon`, `created_at`) VALUES
(2, 'Cardiology', 'Comprehensive heart care including ECG, stress tests, echocardiography, and cardiac consultations.', 'fas fa-heart', '2026-03-25 06:18:31'),
(3, 'Pediatrics', 'Expert care for infants, children, and adolescents including vaccinations and growth monitoring.', 'fas fa-child', '2026-03-25 06:18:31'),
(4, 'Dental Care', 'Full dental services from cleanings, fillings, to orthodontics and oral surgery.', 'fas fa-tooth', '2026-03-25 06:18:31'),
(5, 'Respiratory', 'Treatment for asthma, COPD, allergies, and pulmonary function testing.', 'fas fa-lungs', '2026-03-25 06:18:31'),
(6, 'Neurology', 'Neurological consultations, EEG, EMG, and treatment for migraines and epilepsy.', 'fas fa-brain', '2026-03-25 06:18:31'),
(8, 'Orthopedics', 'Bone, joint, fracture and spine treatment', 'fas fa-bone', '2026-04-01 10:16:51'),
(9, 'Gynecology', 'Women\'s health, pregnancy and reproductive care', 'fas fa-female', '2026-04-01 10:16:51'),
(10, 'Dermatology', 'Skin, hair and nail treatment', 'fas fa-allergies', '2026-04-01 10:16:51'),
(11, 'ENT', 'Treatment for ear, nose and throat issues', 'fas fa-head-side-cough', '2026-04-01 10:16:51'),
(12, 'Ophthalmology', 'Eye care, vision testing and surgery', 'fas fa-eye', '2026-04-01 10:16:51'),
(13, 'Psychiatry', 'Mental health and stress management', 'fas fa-user-md', '2026-04-01 10:16:51'),
(14, 'Emergency Care', '24/7 emergency medical services', 'fas fa-ambulance', '2026-04-01 10:16:51');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int NOT NULL,
  `site_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `address`, `phone`) VALUES
(1, 'MediCare', 'Your Address', '1234567890');

-- --------------------------------------------------------

--
-- Table structure for table `site_info`
--

DROP TABLE IF EXISTS `site_info`;
CREATE TABLE IF NOT EXISTS `site_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clinic_hours` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_info`
--

INSERT INTO `site_info` (`id`, `address`, `phone`, `email`, `clinic_hours`) VALUES
(1, '123 Health Street, Medical District, City ST 12345', '(555) 123-4567, (555) 123-4568', 'info@medicareclinic.com', 'Mon-Fri: 8:00 AM - 6:00 PM, Sat: 9:00 AM - 5:00 PM, Sun: 10:00 AM - 3:00 PM');

-- --------------------------------------------------------

--
-- Table structure for table `video_calls`
--

DROP TABLE IF EXISTS `video_calls`;
CREATE TABLE IF NOT EXISTS `video_calls` (
  `id` int NOT NULL AUTO_INCREMENT,
  `doctor_id` int NOT NULL,
  `patient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `room_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('ringing','accepted','rejected','ended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ringing',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `video_calls`
--

INSERT INTO `video_calls` (`id`, `doctor_id`, `patient_name`, `patient_phone`, `room_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'NAMAN SONI', '8103099408', 'MediCare_Room_5f9a7e1dcfe72b2a', 'ended', '2026-06-19 03:33:23', '2026-06-19 03:34:11'),
(2, 1, 'NAMAN SONI', '8103099408', 'MediCare_Room_86a3090fca50cd40', 'ended', '2026-06-19 03:34:58', '2026-06-19 03:35:34'),
(3, 1, 'NAMAN SONI', '8103099408', 'MediCare_Room_5b328384eadb75b2', 'ended', '2026-06-19 03:38:23', '2026-06-19 03:40:12'),
(4, 1, 'NAMAN SONI', '8103099408', 'MediCare_Room_f9e579542d800131', 'ended', '2026-06-19 03:41:41', '2026-06-19 03:42:03'),
(5, 1, 'NAMAN SONI', '8103099408', 'MediCare_Room_c326d6fd5791230b', 'ended', '2026-06-19 03:42:44', '2026-06-19 03:43:42');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
