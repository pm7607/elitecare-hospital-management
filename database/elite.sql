-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2026 at 09:04 AM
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
-- Database: `elite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aemail` varchar(255) NOT NULL,
  `apassword` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aemail`, `apassword`) VALUES
('admin@elite.com', 'admin123456');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appoid` int(11) NOT NULL,
  `pid` int(10) DEFAULT NULL,
  `docid` int(11) DEFAULT NULL,
  `scheduleid` int(11) DEFAULT NULL,
  `apponum` int(3) DEFAULT NULL,
  `appodate` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `symptom` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appoid`, `pid`, `docid`, `scheduleid`, `apponum`, `appodate`, `status`, `symptom`) VALUES
(1, 1, 1, NULL, 101, '2026-08-15', 'Confirmed', 'Mild fever and cold'),
(2, 2, 1, NULL, 102, '2026-08-16', 'Pending', 'General check-up'),
(3, 3, 1, NULL, 103, '2026-08-17', 'Confirmed', 'Headache since 2 days'),
(5, 5, 2, NULL, 202, '2026-08-18', 'Cancelled', 'Skin allergy and itching'),
(6, 6, 2, NULL, 203, '2026-08-19', 'Confirmed', 'Joint pain'),
(7, 7, 3, NULL, 301, '2026-08-16', 'Confirmed', 'Cough and sore throat'),
(8, 8, 3, NULL, 302, '2026-08-20', 'Pending', 'Routine check-up'),
(9, 9, 3, NULL, 303, '2026-08-21', 'Confirmed', 'Back pain'),
(10, 10, 4, NULL, 401, '2026-08-17', 'Confirmed', 'Dizziness and fatigue'),
(11, 11, 4, NULL, 402, '2026-08-18', 'Pending', 'High blood pressure check'),
(12, 12, 4, NULL, 403, '2026-08-22', 'Confirmed', 'Cold and body ache'),
(13, 13, 5, NULL, 501, '2026-08-15', 'Confirmed', 'Mild fever'),
(14, 14, 5, NULL, 502, '2026-08-19', 'Pending', 'Toothache reference'),
(15, 15, 5, NULL, 503, '2026-08-23', 'Confirmed', 'Eye irritation'),
(16, 16, 7, NULL, 701, '2026-08-16', 'Confirmed', 'Headache'),
(17, 17, 7, NULL, 702, '2026-08-20', 'Pending', 'Knee pain'),
(18, 18, 7, NULL, 703, '2026-08-24', 'Confirmed', 'Throat infection'),
(19, 19, 8, NULL, 801, '2026-08-17', 'Confirmed', 'Digestive issues'),
(20, 20, 8, NULL, 802, '2026-08-21', 'Pending', 'Insomnia consultation'),
(21, 21, 8, NULL, 803, '2026-08-25', 'Confirmed', 'Skin rash'),
(22, 22, 9, NULL, 901, '2026-08-18', 'Confirmed', 'Ear pain'),
(23, 23, 9, NULL, 902, '2026-08-22', 'Pending', 'Acidity and gas'),
(24, 24, 9, NULL, 903, '2026-08-26', 'Confirmed', 'General weakness'),
(25, 25, 10, NULL, 1001, '2026-08-19', 'Confirmed', 'Migraine attack'),
(26, 26, 10, NULL, 1002, '2026-08-23', 'Pending', 'Anxiety issues'),
(27, 27, 10, NULL, 1003, '2026-08-27', 'Confirmed', 'Sleep disorder'),
(28, 28, 11, NULL, 1101, '2026-08-15', 'Confirmed', 'Physical therapy follow-up'),
(29, 29, 11, NULL, 1102, '2026-08-20', 'Pending', 'Sinus congestion'),
(30, 30, 11, NULL, 1103, '2026-08-24', 'Confirmed', 'Muscle pull'),
(31, 31, 12, NULL, 1201, '2026-08-16', 'Confirmed', 'Dental check-up'),
(32, 32, 12, NULL, 1202, '2026-08-21', 'Pending', 'Gum bleeding'),
(33, 33, 12, NULL, 1203, '2026-08-25', 'Confirmed', 'Tooth sensitivity'),
(34, 34, 13, NULL, 1301, '2026-08-17', 'Confirmed', 'Viral fever'),
(35, 35, 13, NULL, 1302, '2026-08-22', 'Pending', 'Severe cold'),
(36, 36, 13, NULL, 1303, '2026-08-26', 'Confirmed', 'Cough'),
(37, 37, 14, NULL, 1401, '2026-08-18', 'Confirmed', 'Chest discomfort'),
(38, 38, 14, NULL, 1402, '2026-08-23', 'Pending', 'Heart palpitations'),
(39, 39, 14, NULL, 1403, '2026-08-27', 'Confirmed', 'Blood pressure monitoring'),
(40, 40, 15, NULL, 1501, '2026-08-15', 'Confirmed', 'Gastric trouble'),
(41, 41, 15, NULL, 1502, '2026-08-19', 'Pending', 'Acidity'),
(42, 42, 15, NULL, 1503, '2026-08-28', 'Confirmed', 'Abdominal pain'),
(43, 43, 16, NULL, 1601, '2026-08-16', 'Confirmed', 'Eye check-up'),
(44, 44, 16, NULL, 1602, '2026-08-20', 'Pending', 'Blurry vision'),
(45, 45, 16, NULL, 1603, '2026-08-29', 'Confirmed', 'Eye strain'),
(46, 46, 17, NULL, 1701, '2026-08-17', 'Confirmed', 'Kidney stone pain'),
(47, 47, 17, NULL, 1702, '2026-08-21', 'Pending', 'Urinary infection'),
(48, 48, 17, NULL, 1703, '2026-08-30', 'Confirmed', 'Lower back pain'),
(49, 49, 18, NULL, 1801, '2026-08-18', 'Confirmed', 'Diabetes check-up'),
(50, 50, 18, NULL, 1802, '2026-08-22', 'Pending', 'Blood sugar monitoring'),
(51, 51, 18, NULL, 1803, '2026-08-31', 'Confirmed', 'Diet consultation'),
(52, 52, 19, NULL, 1901, '2026-08-19', 'Confirmed', 'Pediatric check-up'),
(53, 53, 19, NULL, 1902, '2026-08-24', 'Pending', 'Vaccination query'),
(54, 54, 19, NULL, 1903, '2026-09-01', 'Confirmed', 'Cold and cough'),
(55, 55, 20, NULL, 2001, '2026-08-15', 'Confirmed', 'Cancer screening'),
(56, 56, 20, NULL, 2002, '2026-08-25', 'Pending', 'Oncology follow-up'),
(57, 57, 20, NULL, 2003, '2026-09-02', 'Confirmed', 'General consultation'),
(58, 58, 21, NULL, 2101, '2026-08-16', 'Confirmed', 'Mental health evaluation'),
(59, 59, 21, NULL, 2102, '2026-08-26', 'Pending', 'Stress management'),
(60, 60, 21, NULL, 2103, '2026-09-03', 'Confirmed', 'Counseling session'),
(61, 61, 22, NULL, 2201, '2026-08-17', 'Confirmed', 'Specialist consultation'),
(62, 62, 22, NULL, 2202, '2026-08-27', 'Pending', 'Second opinion'),
(63, 63, 22, NULL, 2203, '2026-09-04', 'Confirmed', 'Report review'),
(64, 64, 23, NULL, 2301, '2026-08-18', 'Confirmed', 'Pulmonary check'),
(65, 65, 23, NULL, 2302, '2026-08-28', 'Pending', 'Breathing difficulty'),
(66, 66, 23, NULL, 2303, '2026-09-05', 'Confirmed', 'Asthma review'),
(67, 67, 24, NULL, 2401, '2026-08-19', 'Confirmed', 'Skin check'),
(68, 68, 24, NULL, 2402, '2026-08-29', 'Pending', 'Acne treatment'),
(69, 69, 24, NULL, 2403, '2026-09-06', 'Confirmed', 'Hair fall consultation'),
(70, 70, 25, NULL, 2501, '2026-08-15', 'Confirmed', 'Urology check-up'),
(71, 71, 25, NULL, 2502, '2026-08-30', 'Pending', 'Kidney check'),
(72, 72, 25, NULL, 2503, '2026-09-07', 'Confirmed', 'Bladder issue'),
(73, 73, 26, NULL, 2601, '2026-08-16', 'Confirmed', 'ENT check-up'),
(74, 74, 26, NULL, 2602, '2026-08-20', 'Pending', 'Throat pain'),
(75, 75, 26, NULL, 2603, '2026-09-08', 'Confirmed', 'Nasal blockage'),
(76, 76, 27, NULL, 2701, '2026-08-17', 'Confirmed', 'Orthopedic consultation'),
(77, 77, 27, NULL, 2702, '2026-08-21', 'Pending', 'Fracture follow-up'),
(78, 78, 27, NULL, 2703, '2026-09-09', 'Confirmed', 'Joint stiffness'),
(79, 79, 28, NULL, 2801, '2026-08-18', 'Confirmed', 'Radiology scan review'),
(80, 80, 28, NULL, 2802, '2026-08-22', 'Pending', 'X-ray discussion'),
(81, 81, 28, NULL, 2803, '2026-09-10', 'Confirmed', 'MRI report check'),
(82, 82, 29, NULL, 2901, '2026-08-19', 'Confirmed', 'General physician visit'),
(83, 83, 29, NULL, 2902, '2026-08-23', 'Pending', 'Viral infection'),
(84, 84, 29, NULL, 2903, '2026-09-11', 'Confirmed', 'Weakness'),
(85, 85, 30, NULL, 3001, '2026-08-15', 'Confirmed', 'Health check-up'),
(86, 86, 30, NULL, 3002, '2026-09-03', 'Cancelled', 'Full body screening'),
(87, 87, 30, NULL, 3003, '2026-09-12', 'Confirmed', 'Blood test review'),
(88, 88, 31, NULL, 3101, '2026-08-16', 'Confirmed', 'Orthopedic check'),
(89, 89, 31, NULL, 3102, '2026-08-25', 'Confirmed', 'Back pain evaluation'),
(90, 90, 31, NULL, 3103, '2026-09-13', 'Confirmed', 'Spine consultation'),
(91, 35, 28, NULL, 1, '2026-08-16', 'Cancelled', NULL),
(92, 7, 31, NULL, 430, '2026-08-29', 'Pending', 'hello'),
(95, 23, 5, NULL, 1, '2026-08-11', 'Confirmed', NULL),
(111, 4, 5, 1, 2, '2026-08-11', 'Confirmed', NULL),
(114, 35, 12, 1, 3, '2027-09-14', 'Pending', ''),
(117, 35, 12, 4, 1, '2026-08-12', 'Confirmed', NULL),
(118, 35, 22, NULL, 611, '2027-09-14', 'Pending', 'genral consaltation'),
(119, 35, 10, 20, 1, '2026-08-20', 'Confirmed', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `docid` int(11) NOT NULL,
  `docemail` varchar(255) DEFAULT NULL,
  `docname` varchar(255) DEFAULT NULL,
  `docpassword` varchar(255) DEFAULT NULL,
  `docnic` varchar(12) DEFAULT NULL,
  `doctel` varchar(15) DEFAULT NULL,
  `specialties` int(2) DEFAULT NULL,
  `docaddress` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`docid`, `docemail`, `docname`, `docpassword`, `docnic`, `doctel`, `specialties`, `docaddress`) VALUES
(1, 'manthan@example.com', 'Manthan Asodiya', 'manthan@1234', '789178917891', '9876543210', 5, 'Andheri, 120 Golden Park, Mumbai'),
(2, 'khushi@example.com', 'Khushi Amrutiya', '$2y$10$pA4cxrlM4ZZOO/.SNfr3BeFKuB.W1tJ1PvJO6ZrtFKpl27a/oCnYG', '741574157415', '9876501001', 12, 'Bandra West, Mumbai'),
(3, 'amitsharma@example.com', 'Amit Sharma', 'amit@123', '323456789012', '9876543212', 3, 'Navrangpura, Ahmedabad'),
(4, 'priyapatel@example.com', 'Priya Patel', 'priya@123', '423456789012', '9876543213', 18, 'Adajan, Surat'),
(5, 'rajverma@example.com', 'Raj Verma', 'raj@123', '523456789012', '9876543214', 7, 'Alkapuri, Vadodara'),
(7, 'vikramsingh@example.com', 'Vikram Singh', 'vikram@123', '723456789012', '9876543216', 1, 'Connaught Place, Delhi'),
(8, 'ananyaroy@example.com', 'Ananya Roy', 'ananya@123', '823456789012', '9876543217', 15, 'Park Street, Kolkata'),
(9, 'pratik@example.com', 'Pratik Mehta', 'pratik@1234', '456245624562', '9876501002', 9, 'Satellite, Ahmedabad'),
(10, 'poojajoshi@example.com', 'Pooja Joshi', 'pooja@123', '113456789012', '9876543219', 4, 'Thane West, Mumbai'),
(11, 'manishkumar@example.com', 'Manish Kumar', 'manish@123', '213456789012', '9876543220', 20, 'Ashram Road, Ahmedabad'),
(12, 'tanishpatel@example.com', 'Tanish Patel', 'tanish@123', '313456789012', '9876543221', 11, 'Kasturi Pride, Rajkot'),
(13, 'karanmalhotra@example.com', 'Karan Malhotra', 'karan@123', '413456789012', '9876543222', 16, 'Saket, Delhi'),
(14, 'divya@example.com', 'Divya patel', 'divya@123', '513456789012', '9876543223', 2, 'Koramangala, Bangalore'),
(15, 'rahulverma@example.com', 'Rahul Verma', 'rahul@123', '613456789012', '9876543224', 19, 'Viman Nagar, Pune'),
(16, 'meeranair@example.com', 'Meera Nair', 'meera@123', '713456789012', '9876543225', 8, 'Jayanagar, Bangalore'),
(17, 'sureshpatel@example.com', 'Suresh Patel', 'suresh@123', '813456789012', '9876543226', 13, 'Vastrapur, Ahmedabad'),
(18, 'nishashah@example.com', 'Nisha Shah', 'nisha@123', '913456789012', '9876543227', 23, 'Maninagar, Ahmedabad'),
(19, 'kunaljoshi@example.com', 'Kunal Joshi', 'kunal@123', '124456789012', '9876543228', 6, 'Borivali West, Mumbai'),
(20, 'swatideshmukh@example.com', 'Swati Deshmukh', 'swati@123', '224456789012', '9876543229', 17, 'Dadar West, Mumbai'),
(21, 'arjunkapoor@example.com', 'Arjun Kapoor', 'arjun@123', '324456789012', '9876543230', 10, 'Andheri West, Mumbai'),
(22, 'diya@example.com', 'Diya Panara', 'diya@1234', '321532153215', '9876501001', 21, 'Salt Lake, Kolkata'),
(23, 'sanjaymishra@example.com', 'Sanjay Mishra', 'sanjay@123', '524456789012', '9876543232', 14, 'Hazratganj, Lucknow'),
(24, 'vishwa@example.com', 'Vishwa Jagani', 'vishwa@1234', '963596359635', '9876501003', 3, 'T. Nagar, Chennai'),
(25, 'ashokkumar@example.com', 'Ashok Kumar', 'ashok@123', '724456789012', '9876543234', 12, 'Civil Lines, Jaipur'),
(26, 'geetasharma@example.com', 'Geeta Sharma', 'geeta@123', '824456789012', '9876543235', 9, 'Malviya Nagar, Jaipur'),
(27, 'ajaychauhan@example.com', 'Ajay Chauhan', 'ajay@123', '924456789012', '9876543236', 5, 'Gomti Nagar, Lucknow'),
(28, 'sunitarao@example.com', 'Sunita Rao', 'sunita@123', '135456789012', '9876543237', 18, 'Banjara Hills, Hyderabad'),
(29, 'manojtiwari@example.com', 'Manoj Tiwari', 'manoj@123', '235456789012', '9876543238', 1, 'Sector 18, Noida'),
(30, 'pujaagrawal@example.com', 'Puja Agrawal', 'puja@123', '335456789012', '9876543239', 22, 'MG Road, Pune'),
(31, 'yogi@example.com', 'Yogesh Rawat', 'yogi@123', '111122221111', '9876501004', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'unread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `timestamp`, `status`) VALUES
(1, 2, 5, 'Hello, doctor! When is my next appointment?', '2026-08-10 09:00:00', 'read'),
(2, 5, 2, 'Hello! Your appointment is scheduled for tomorrow at 10 AM.', '2026-08-10 09:05:00', 'read'),
(3, 3, 8, 'Can I reschedule my checkup to next week?', '2026-08-10 10:15:00', 'unread'),
(4, 8, 3, 'Yes, please choose an available date from the schedule.', '2026-08-10 10:20:00', 'read'),
(5, 1, 4, 'Good morning, please take your medications on time.', '2026-08-10 11:00:00', 'read'),
(6, 4, 1, 'Thank you, doctor. I am following the prescription.', '2026-08-10 11:10:00', 'unread'),
(7, 35, 9, 'Is the lab report ready?', '2026-08-10 12:00:00', 'unread'),
(8, 9, 35, 'Yes, the report is normal. You can collect it.', '2026-08-10 12:30:00', 'read'),
(9, 6, 10, 'Should I come fasting for the blood test?', '2026-08-10 01:00:00', 'unread'),
(10, 10, 6, 'Yes, please come with 8 hours of fasting.', '2026-08-10 01:15:00', 'read'),
(11, 35, 9, 'Doctor, I am feeling better now.', '2026-08-10 02:00:00', 'read'),
(12, 9, 35, 'Glad to hear that! Continue the medicine for 2 more days.', '2026-08-10 02:10:00', 'read'),
(13, 9, 31, 'Can I take this syrup before meals?', '2026-08-10 03:00:00', 'read'),
(14, 31, 5, 'No, please take it only after meals.', '2026-08-10 03:05:00', 'read'),
(15, 18, 3, 'My report is uploaded, please check.', '2026-08-10 04:00:00', 'unread'),
(16, 3, 18, 'Checked. Everything looks fine.', '2026-08-10 04:15:00', 'read'),
(17, 9, 27, 'Is the clinic open on Sunday?', '2026-08-10 05:00:00', 'unread'),
(18, 27, 9, 'Yes, morning shift only from 9 AM to 1 PM.', '2026-08-10 05:10:00', 'read'),
(19, 12, 1, 'Thank you for the consultation.', '2026-08-10 06:00:00', 'read'),
(20, 1, 12, 'You are welcome! Take care.', '2026-08-10 06:05:00', 'read'),
(21, 25, 8, 'I missed my morning dose, what should I do?', '2026-08-10 07:00:00', 'unread'),
(22, 8, 25, 'Take it now if it is not too late for the next dose.', '2026-08-10 07:10:00', 'read'),
(23, 19, 30, 'Can I do exercise during this treatment?', '2026-08-10 08:00:00', 'unread'),
(24, 30, 19, 'Light walking is okay, avoid heavy workouts.', '2026-08-10 08:15:00', 'read'),
(25, 4, 15, 'Got the prescription. Thanks!', '2026-08-10 09:00:00', 'read'),
(26, 12, 35, 'hlo', '2026-09-08 19:22:36', 'unread'),
(27, 12, 35, 'reminder, do not eat food. only liquid', '2026-09-08 19:23:22', 'unread'),
(28, 12, 35, 'stay healthy', '2026-09-08 19:23:31', 'unread'),
(29, 1, 21, 'Hello, I wanted to ask about my appointment.', '2026-08-11 09:00:00', 'unread'),
(30, 21, 1, 'Hello doctor, can you please confirm my appointment time?', '2026-08-11 09:05:00', 'read'),
(31, 1, 21, 'Your appointment is confirmed for 10:30 AM tomorrow.', '2026-08-11 09:10:00', 'read'),
(32, 3, 45, 'Doctor, I have uploaded my latest report.', '2026-08-11 10:00:00', 'unread'),
(33, 45, 3, 'Thank you. I will review your report shortly.', '2026-08-11 10:05:00', 'read'),
(34, 3, 45, 'Your report looks fine. Please continue with the prescribed treatment.', '2026-08-11 10:15:00', 'read'),
(35, 5, 12, 'Can I change my appointment to Friday?', '2026-08-11 11:00:00', 'unread'),
(36, 12, 5, 'Yes, Friday afternoon is available.', '2026-08-11 11:05:00', 'read'),
(37, 5, 12, 'Okay, please book the Friday afternoon slot.', '2026-08-11 11:10:00', 'read'),
(38, 8, 67, 'Doctor, when will my test results be available?', '2026-08-11 12:00:00', 'unread'),
(39, 67, 8, 'The results should be available by tomorrow.', '2026-08-11 12:10:00', 'read'),
(40, 10, 34, 'Please remember to bring your previous medical reports.', '2026-08-11 13:00:00', 'read'),
(41, 34, 10, 'Sure doctor, I will bring all my reports.', '2026-08-11 13:10:00', 'unread'),
(42, 14, 76, 'I need to know if my follow-up appointment is confirmed.', '2026-08-11 14:00:00', 'unread'),
(43, 76, 14, 'Yes, your follow-up appointment has been confirmed.', '2026-08-11 14:05:00', 'read'),
(44, 18, 9, 'Doctor, I have a question about my prescription.', '2026-08-11 15:00:00', 'unread'),
(45, 9, 18, 'Sure, please tell me what you would like to know.', '2026-08-11 15:05:00', 'read'),
(46, 18, 9, 'I wanted to confirm the instructions on the prescription.', '2026-08-11 15:10:00', 'unread'),
(47, 22, 51, 'Your appointment has been moved to the next available slot.', '2026-08-11 16:00:00', 'read'),
(48, 51, 22, 'Thank you for informing me, doctor.', '2026-08-11 16:05:00', 'read'),
(49, 25, 83, 'Please arrive 15 minutes before your appointment.', '2026-08-11 17:00:00', 'unread'),
(50, 83, 25, 'Okay, I will arrive early.', '2026-08-11 17:05:00', 'read'),
(51, 27, 16, 'Doctor, I have completed my test.', '2026-08-12 09:00:00', 'unread'),
(52, 16, 27, 'Great. Please upload the report when you receive it.', '2026-08-12 09:10:00', 'read'),
(53, 2, 38, 'Your consultation is scheduled for Monday.', '2026-08-12 10:00:00', 'read'),
(54, 38, 2, 'Thank you doctor. I will be there.', '2026-08-12 10:05:00', 'unread'),
(55, 6, 72, 'Please contact the clinic if you need to reschedule.', '2026-08-12 11:00:00', 'read'),
(56, 72, 6, 'Okay, thank you for the information.', '2026-08-12 11:05:00', 'read'),
(57, 11, 29, 'Doctor, can I book another consultation?', '2026-08-12 12:00:00', 'unread'),
(58, 29, 11, 'Yes, you can book another available appointment.', '2026-08-12 12:10:00', 'read'),
(59, 15, 60, 'Your previous report has been reviewed.', '2026-08-12 13:00:00', 'read'),
(60, 60, 15, 'Thank you doctor. Is everything normal?', '2026-08-12 13:05:00', 'unread'),
(61, 15, 60, 'Yes, everything looks normal.', '2026-08-12 13:10:00', 'read'),
(62, 20, 91, 'Please keep your appointment documents ready.', '2026-08-12 14:00:00', 'unread'),
(63, 91, 20, 'Sure, I will keep them ready.', '2026-08-12 14:05:00', 'read'),
(64, 24, 44, 'Your appointment reminder has been sent.', '2026-08-12 15:00:00', 'read'),
(65, 44, 24, 'Thanks for the reminder.', '2026-08-12 15:05:00', 'unread'),
(66, 30, 57, 'Please upload your latest lab report.', '2026-08-12 16:00:00', 'unread'),
(67, 57, 30, 'I have uploaded it now.', '2026-08-12 16:10:00', 'read'),
(68, 30, 57, 'Received. I will check it.', '2026-08-12 16:15:00', 'read'),
(69, 4, 19, 'Your consultation has been completed successfully.', '2026-08-12 17:00:00', 'read'),
(70, 19, 4, 'Thank you doctor for your guidance.', '2026-08-12 17:05:00', 'read');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `pid` int(11) NOT NULL,
  `pemail` varchar(255) DEFAULT NULL,
  `pname` varchar(255) DEFAULT NULL,
  `ppassword` varchar(255) DEFAULT NULL,
  `paddress` varchar(255) DEFAULT NULL,
  `pnic` varchar(15) DEFAULT NULL,
  `pdob` date DEFAULT NULL,
  `ptel` varchar(15) DEFAULT NULL,
  `poccupation` varchar(100) DEFAULT NULL,
  `pmaritalstatus` varchar(20) DEFAULT NULL,
  `pmedicalhistory` text DEFAULT NULL,
  `pbloodgroup` varchar(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`pid`, `pemail`, `pname`, `ppassword`, `paddress`, `pnic`, `pdob`, `ptel`, `poccupation`, `pmaritalstatus`, `pmedicalhistory`, `pbloodgroup`) VALUES
(1, 'aarav@example.com', 'Aarav Mehta', 'pass1234', 'Ahmedabad', '111100000001', '2001-05-12', '9876500001', 'Student', 'Single', 'None', 'O+'),
(2, 'vihaan@example.com', 'Vihaan Shah', 'pass1234', 'Surat', '111100000002', '2005-08-20', '9876500002', 'Engineer', 'Married', 'None', 'A+'),
(3, 'adhira@example.com', 'Adhira Joshi', 'pass1234', 'Vadodara', '111100000003', '2010-02-15', '9876500003', 'Student', 'Divorced', 'None', 'B+'),
(4, 'kabir@example.com', 'Kabir Patel', 'pass1234', 'Rajkot', '111100000004', '2015-11-30', '9876500004', 'Student', 'Widowed', 'None', 'AB+'),
(5, 'ananya@example.com', 'Ananya Trivedi', 'pass1234', 'Gandhinagar', '111100000005', '2020-07-22', '9876500005', 'Child', 'Single', 'None', 'O-'),
(6, 'advait@example.com', 'Advait Bhatt', 'pass1234', 'Bhavnagar', '111100000006', '2003-09-09', '9876500006', 'Developer', 'Married', 'None', 'A-'),
(7, 'diya@example.com', 'Diya Thakkar', 'pass1234', 'Jamnagar', '111100000007', '2008-01-25', '9876500007', 'Student', 'Divorced', 'None', 'B-'),
(8, 'reyansh@example.com', 'Reyansh Darji', 'pass1234', 'Anand', '111100000008', '2012-04-14', '9876500008', 'Student', 'Widowed', 'None', 'AB-'),
(9, 'sara@example.com', 'Sara Mistry', 'pass1234', 'Navsari', '111100000009', '2018-06-18', '9876500009', 'Child', 'Single', 'None', 'O+'),
(10, 'krish@example.com', 'Krish Pandya', 'pass1234', 'Junagadh', '111100000010', '2023-12-01', '9876500010', 'Infant', 'Married', 'None', 'A+'),
(11, 'meera@example.com', 'Meera Solanki', 'pass1234', 'Patan', '111100000011', '2000-10-10', '9876500011', 'Designer', 'Divorced', 'None', 'B+'),
(12, 'rudra@example.com', 'Rudra Vaghela', 'pass1234', 'Morbi', '111100000012', '2006-03-22', '9876500012', 'Analyst', 'Widowed', 'None', 'O+'),
(13, 'isha@example.com', 'Isha Rathod', 'pass1234', 'Mehsana', '111100000013', '2011-09-05', '9876500013', 'Student', 'Single', 'None', 'AB+'),
(14, 'dev@example.com', 'Dev Makwana', 'pass1234', 'Valsad', '111100000014', '2016-12-19', '9876500014', 'Student', 'Married', 'None', 'A-'),
(15, 'riya@example.com', 'Riya Panchal', 'pass1234', 'Kutch', '111100000015', '2021-05-08', '9876500015', 'Child', 'Divorced', 'None', 'B-'),
(16, 'yash@example.com', 'Yash Gohil', 'pass1234', 'Ahmedabad', '111100000016', '2002-08-27', '9876500016', 'Teacher', 'Widowed', 'None', 'O+'),
(17, 'tanvi@example.com', 'Tanvi Parmar', 'pass1234', 'Surat', '111100000017', '2007-02-14', '9876500017', 'Architect', 'Single', 'None', 'A+'),
(18, 'sahil@example.com', 'Sahil Rana', 'pass1234', 'Vadodara', '111100000018', '2013-11-02', '9876500018', 'Student', 'Married', 'None', 'B+'),
(19, 'pooja@example.com', 'Pooja Barot', 'pass1234', 'Rajkot', '111100000019', '2019-04-20', '9876500019', 'Child', 'Divorced', 'None', 'AB+'),
(20, 'jay@example.com', 'Jay Bhatt', 'pass1234', 'Gandhinagar', '111100000020', '2024-01-15', '9876500020', 'Infant', 'Widowed', 'None', 'O-'),
(21, 'avni@example.com', 'Avni Bhatt', 'pass1234', 'Bhavnagar', '111100000021', '2001-06-11', '9876500021', 'Student', 'Single', 'None', 'A+'),
(22, 'karan@example.com', 'Karan Jadeja', 'pass1234', 'Jamnagar', '111100000022', '2004-09-19', '9876500022', 'Engineer', 'Married', 'None', 'B+'),
(23, 'nisha@example.com', 'Nisha Darji', 'pass1234', 'Anand', '111100000023', '2008-03-14', '9876500023', 'Student', 'Divorced', 'None', 'O+'),
(24, 'manan@example.com', 'Manan Mistry', 'pass1234', 'Navsari', '111100000024', '2012-07-25', '9876500024', 'Student', 'Widowed', 'None', 'AB-'),
(25, 'khyati@example.com', 'Khyati Soni', 'pass1234', 'Junagadh', '111100000025', '2016-10-03', '9876500025', 'Child', 'Single', 'None', 'A-'),
(26, 'dhruv@example.com', 'Dhruv Pandya', 'pass1234', 'Patan', '111100000026', '2002-02-18', '9876500026', 'Developer', 'Married', 'None', 'B-'),
(27, 'shreya@example.com', 'Shreya Modi', 'pass1234', 'Morbi', '111100000027', '2007-05-30', '9876500027', 'Student', 'Divorced', 'None', 'O+'),
(28, 'harsh@example.com', 'Harsh Vyas', 'pass1234', 'Mehsana', '111100000028', '2011-08-12', '9876500028', 'Student', 'Widowed', 'None', 'A+'),
(29, 'kinjal@example.com', 'Kinjal Raval', 'pass1234', 'Valsad', '111100000029', '2015-12-04', '9876500029', 'Student', 'Single', 'None', 'B+'),
(30, 'bhavin@example.com', 'Bhavin Thakkar', 'pass1234', 'Kutch', '111100000030', '2020-04-21', '9876500030', 'Child', 'Married', 'None', 'AB+'),
(31, 'payal@example.com', 'Payal Brahmbhatt', 'pass1234', 'Ahmedabad', '111100000031', '2000-01-16', '9876500031', 'Designer', 'Divorced', 'None', 'O+'),
(32, 'chintan@example.com', 'Chintan Doshi', 'pass1234', 'Surat', '111100000032', '2005-06-28', '9876500032', 'Analyst', 'Widowed', 'None', 'A-'),
(33, 'jalpa@example.com', 'Jalpa Khatri', 'pass1234', 'Vadodara', '111100000033', '2009-10-09', '9876500033', 'Student', 'Single', 'None', 'B+'),
(34, 'ketan@example.com', 'Ketan Bavisi', 'pass1234', 'Rajkot', '111100000034', '2013-03-17', '9876500034', 'Student', 'Married', 'None', 'O-'),
(35, 'khushi@example.com', 'Khushi Amrutiya', 'pass1234', 'Rajkot', '111100000035', '2007-07-03', '9876501005', 'student', 'Single', 'None', 'B+'),
(36, 'nimesh@example.com', 'Nimesh Ambani', 'pass1234', 'Bhavnagar', '111100000036', '2001-11-05', '9876500036', 'Teacher', 'Widowed', 'None', 'A+'),
(37, 'purvi@example.com', 'Purvi Shah', 'pass1234', 'Jamnagar', '111100000037', '2006-04-11', '9876500037', 'Architect', 'Single', 'None', 'B-'),
(38, 'rohit@example.com', 'Rohit Patel', 'pass1234', 'Anand', '111100000038', '2011-01-29', '9876500038', 'Student', 'Married', 'None', 'O+'),
(39, 'swati@example.com', 'Swati Desai', 'pass1234', 'Navsari', '111100000039', '2015-05-18', '9876500039', 'Student', 'Divorced', 'None', 'A+'),
(40, 'umesh@example.com', 'Umesh Joshi', 'pass1234', 'Junagadh', '111100000040', '2020-09-12', '9876500040', 'Child', 'Widowed', 'None', 'B+'),
(41, 'varsha@example.com', 'Varsha Mehta', 'pass1234', 'Patan', '111100000041', '2001-03-12', '9876500041', 'Student', 'Single', 'None', 'O+'),
(42, 'ashish@example.com', 'Ashish Trivedi', 'pass1234', 'Morbi', '111100000042', '2004-07-19', '9876500042', 'Engineer', 'Married', 'None', 'A+'),
(43, 'bhumi@example.com', 'Bhumi Parekh', 'pass1234', 'Mehsana', '111100000043', '2008-11-25', '9876500043', 'Student', 'Divorced', 'None', 'B+'),
(44, 'chirag@example.com', 'Chirag Amin', 'pass1234', 'Valsad', '111100000044', '2012-05-04', '9876500044', 'Student', 'Widowed', 'None', 'AB+'),
(45, 'dimple@example.com', 'Dimple Solanki', 'pass1234', 'Kutch', '111100000045', '2017-09-15', '9876500045', 'Child', 'Single', 'None', 'O-'),
(46, 'faizan@example.com', 'Faizan Pathan', 'pass1234', 'Ahmedabad', '111100000046', '2002-01-20', '9876500046', 'Developer', 'Married', 'None', 'A-'),
(47, 'geetaa@example.com', 'Geetaa Rathod', 'pass1234', 'Surat', '111100000047', '2006-06-08', '9876500047', 'Student', 'Divorced', 'None', 'B-'),
(48, 'hemant@example.com', 'Hemant Prajapati', 'pass1234', 'Vadodara', '111100000048', '2010-10-30', '9876500048', 'Student', 'Widowed', 'None', 'AB-'),
(49, 'hetal@example.com', 'Hetal Vaghela', 'pass1234', 'Rajkot', '111100000049', '2015-02-14', '9876500049', 'Student', 'Single', 'None', 'O+'),
(50, 'jignesh@example.com', 'Jignesh Makwana', 'pass1234', 'Gandhinagar', '111100000050', '2020-08-01', '9876500050', 'Child', 'Married', 'None', 'A+'),
(51, 'kajal@example.com', 'Kajal Panchal', 'pass1234', 'Bhavnagar', '111100000051', '2000-04-18', '9876500051', 'Designer', 'Divorced', 'None', 'B+'),
(52, 'lalit@example.com', 'Lalit Gohil', 'pass1234', 'Jamnagar', '111100000052', '2005-12-05', '9876500052', 'Analyst', 'Widowed', 'None', 'O+'),
(53, 'mona@example.com', 'Mona Parmar', 'pass1234', 'Anand', '111100000053', '2009-03-22', '9876500053', 'Student', 'Single', 'None', 'AB+'),
(54, 'mukesh@example.com', 'Mukesh Rana', 'pass1234', 'Navsari', '111100000054', '2014-07-11', '9876500054', 'Student', 'Married', 'None', 'A-'),
(55, 'natasha@example.com', 'Natasha Barot', 'pass1234', 'Junagadh', '111100000055', '2019-11-28', '9876500055', 'Child', 'Divorced', 'None', 'B-'),
(56, 'pankaj@example.com', 'Pankaj Bhatt', 'pass1234', 'Patan', '111100000056', '2001-08-14', '9876500056', 'Teacher', 'Widowed', 'None', 'O+'),
(57, 'rekha@example.com', 'Rekha Jadeja', 'pass1234', 'Morbi', '111100000057', '2007-01-09', '9876500057', 'Architect', 'Single', 'None', 'A+'),
(58, 'sanjay@example.com', 'Sanjay Darji', 'pass1234', 'Mehsana', '111100000058', '2013-05-27', '9876500058', 'Student', 'Married', 'None', 'B+'),
(59, 'sheetal@example.com', 'Sheetal Mistry', 'pass1234', 'Valsad', '111100000059', '2018-10-02', '9876500059', 'Child', 'Divorced', 'None', 'AB+'),
(60, 'sunil@example.com', 'Sunil Soni', 'pass1234', 'Kutch', '111100000060', '2023-03-19', '9876500060', 'Infant', 'Widowed', 'None', 'O-'),
(61, 'toral@example.com', 'Toral Pandya', 'pass1234', 'Ahmedabad', '111100000061', '2002-04-11', '9876500061', 'Student', 'Single', 'None', 'A-'),
(62, 'vimal@example.com', 'Vimal Modi', 'pass1234', 'Surat', '111100000062', '2005-09-15', '9876500062', 'Engineer', 'Married', 'None', 'B-'),
(63, 'alka@example.com', 'Alka Vyas', 'pass1234', 'Vadodara', '111100000063', '2009-02-28', '9876500063', 'Student', 'Divorced', 'None', 'O+'),
(64, 'bharat@example.com', 'Bharat Raval', 'pass1234', 'Rajkot', '111100000064', '2014-06-14', '9876500064', 'Student', 'Widowed', 'None', 'AB+'),
(65, 'chetna@example.com', 'Chetna Thakkar', 'pass1234', 'Gandhinagar', '111100000065', '2018-11-03', '9876500065', 'Child', 'Single', 'None', 'A+'),
(66, 'deepak@example.com', 'Deepak Brahmbhatt', 'pass1234', 'Bhavnagar', '111100000066', '2001-07-20', '9876500066', 'Developer', 'Married', 'None', 'B+'),
(67, 'falguni@example.com', 'Falguni Doshi', 'pass1234', 'Jamnagar', '111100000067', '2006-12-08', '9876500067', 'Student', 'Divorced', 'None', 'O-'),
(68, 'gautam@example.com', 'Gautam Khatri', 'pass1234', 'Anand', '111100000068', '2010-03-17', '9876500068', 'Student', 'Widowed', 'None', 'A+'),
(69, 'hansa@example.com', 'Hansa Bavisi', 'pass1234', 'Navsari', '111100000069', '2015-08-25', '9876500069', 'Student', 'Single', 'None', 'B-'),
(70, 'kishan@example.com', 'Kishan Zaveri', 'pass1234', 'Junagadh', '111100000070', '2020-01-10', '9876500070', 'Child', 'Married', 'None', 'AB+'),
(71, 'kokila@example.com', 'Kokila Ambani', 'pass1234', 'Patan', '111100000071', '2000-05-22', '9876500071', 'Designer', 'Divorced', 'None', 'O+'),
(72, 'manish@example.com', 'Manish Shah', 'pass1234', 'Morbi', '111100000072', '2004-10-14', '9876500072', 'Analyst', 'Widowed', 'None', 'A-'),
(73, 'nayana@example.com', 'Nayana Patel', 'pass1234', 'Mehsana', '111100000073', '2008-02-09', '9876500073', 'Student', 'Single', 'None', 'B+'),
(74, 'khilan@example.com', 'Khilan Desai', 'pass1234', 'Valsad', '111100000074', '2007-07-16', '9876500074', 'Student', 'Married', 'None', 'AB-'),
(75, 'rasila@example.com', 'Rasila Joshi', 'pass1234', 'Kutch', '111100000075', '2017-11-20', '9876500075', 'Child', 'Divorced', 'None', 'O+'),
(76, 'pareshm@example.com', 'Paresh Mehta', 'pass1234', 'Ahmedabad', '111100000076', '2002-03-04', '9876500076', 'Teacher', 'Widowed', 'None', 'A+'),
(77, 'rupali@example.com', 'Rupali Trivedi', 'pass1234', 'Surat', '111100000077', '2006-08-11', '9876500077', 'Architect', 'Single', 'None', 'B+'),
(78, 'satish@example.com', 'Satish Parekh', 'pass1234', 'Vadodara', '111100000078', '2011-01-27', '9876500078', 'Student', 'Married', 'None', 'O-'),
(79, 'taha@example.com', 'Taha Makada', 'pass1234', 'Rajkot', '852985298529', '1996-06-05', '9876500079', 'job', 'Divorced', 'None', 'AB+'),
(80, 'vinod@example.com', 'Vinod Solanki', 'pass1234', 'Gandhinagar', '111100000080', '2019-10-18', '9876500080', 'Child', 'Widowed', 'None', 'A+'),
(81, 'bela@example.com', 'Bela Pathan', 'pass1234', 'Bhavnagar', '111100000081', '2002-05-14', '9876500081', 'Student', 'Single', 'None', 'O+'),
(82, 'daksh@example.com', 'Daksh Janjrukia', 'pass1234', 'Jamnagar', '852385238523', '1998-08-30', '9876501006', 'Engineer', 'Married', 'None', 'A+'),
(83, 'geeta@example.com', 'Geeta Prajapati', 'pass1234', 'Anand', '111100000083', '2009-01-10', '9876500083', 'Student', 'Divorced', 'None', 'B+'),
(84, 'harpit@example.com', 'Harpit Patel', 'pass1234', 'Navsari', '852785278527', '2008-05-01', '9876501007', 'Student', 'Single', 'None', 'AB+'),
(85, 'jayesh@example.com', 'Jayesh Makwana', 'pass1234', 'Junagadh', '111100000085', '2017-11-05', '9876500085', 'Child', 'Single', 'None', 'O-'),
(86, 'kiran@example.com', 'Kiran Panchal', 'pass1234', 'Patan', '111100000086', '2001-03-29', '9876500086', 'Developer', 'Married', 'None', 'A-'),
(87, 'lina@example.com', 'Lina Gohil', 'pass1234', 'Morbi', '111100000087', '2006-08-12', '9876500087', 'Student', 'Divorced', 'None', 'B-'),
(88, 'mayank@example.com', 'Mayank Parmar', 'pass1234', 'Mehsana', '111100000088', '2011-12-01', '9876500088', 'Student', 'Widowed', 'None', 'AB-'),
(89, 'pratik@example.com', 'Pratik Mehta', 'pass1234', 'Valsad', '852685268526', '2005-01-01', '9876501008', 'Student', 'Single', 'None', 'O+'),
(90, 'piyush@example.com', 'Piyush Patel', 'pass1234', 'Kutch', '852485248524', '1998-03-03', '9876501009', 'job', 'Married', '-', 'Ab+'),
(94, 'demo.patient@example.com', 'Pratik Mehta', 'pass1234', 'Rajkot', '119988227364', '2005-10-11', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE `prescription` (
  `presid` int(11) NOT NULL,
  `appoid` int(11) DEFAULT NULL,
  `pid` int(11) DEFAULT NULL,
  `docid` int(11) DEFAULT NULL,
  `medication_details` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `visit_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription`
--

INSERT INTO `prescription` (`presid`, `appoid`, `pid`, `docid`, `medication_details`, `diagnosis`, `visit_date`) VALUES
(1, 1, 1, 1, 'Paracetamol 650mg - 1 tablet thrice a day for 5 days', 'Viral Fever', '2026-06-01'),
(2, 2, 1, 2, 'Cetirizine 10mg - 1 tablet at bedtime for 3 days', 'Allergic Rhinitis', '2026-06-02'),
(3, 3, 2, 3, 'Amoxicillin 500mg - 1 capsule twice a day for 7 days', 'Throat Infection', '2026-06-03'),
(4, 4, 2, 4, 'Pantoprazole 40mg - 1 tablet before breakfast for 10 days', 'Acid Reflux', '2026-06-04'),
(5, 5, 3, 5, 'Ibuprofen 400mg - As needed for pain', 'Joint Pain', '2026-06-05'),
(6, 6, 3, 6, 'Metformin 500mg - 1 tablet daily after dinner', 'Type 2 Diabetes', '2026-06-06'),
(7, 7, 4, 7, 'Amlodipine 5mg - 1 tablet in the morning', 'Hypertension', '2026-06-07'),
(8, 8, 4, 8, 'Atorvastatin 10mg - 1 tablet at night', 'High Cholesterol', '2026-06-08'),
(9, 9, 5, 9, 'Azithromycin 500mg - 1 tablet daily for 3 days', 'Bronchitis', '2026-06-09'),
(10, 10, 5, 10, 'Montelukast 10mg - 1 tablet at night', 'Asthma', '2026-06-10'),
(11, 11, 6, 11, 'Diclofenac Gel - Apply locally twice a day', 'Muscle Sprain', '2026-06-11'),
(12, 12, 6, 12, 'Pantoprazole 40mg - 1 tablet daily', 'Gastritis', '2026-06-12'),
(13, 13, 7, 13, 'Vitamin D3 Sachet - Once a week for 8 weeks', 'Vitamin D Deficiency', '2026-06-13'),
(14, 14, 7, 14, 'Calcium Carbonate - 1 tablet daily', 'Calcium Deficiency', '2026-06-14'),
(15, 15, 8, 15, 'ORS Solution - Drink as required', 'Dehydration', '2026-06-15'),
(16, 16, 8, 16, 'Loperamide 2mg - 1 tablet after loose motion', 'Gastroenteritis', '2026-06-16'),
(17, 17, 9, 17, 'Ciprofloxacin 500mg - 1 tablet twice a day for 5 days', 'Urinary Tract Infection', '2026-06-17'),
(18, 18, 9, 18, 'Ranitidine 150mg - 1 tablet twice a day', 'Acidity', '2026-06-18'),
(19, 19, 10, 19, 'Levocetirizine 5mg - 1 tablet at night', 'Cold & Cough', '2026-06-19'),
(20, 20, 10, 20, 'Paracetamol 500mg - 1 tablet SOS', 'Mild Fever', '2026-06-20'),
(21, 21, 11, 21, 'Aceclofenac - 1 tablet twice a day', 'Back Pain', '2026-06-21'),
(22, 22, 11, 22, 'Methylprednisolone 4mg - As directed', 'Allergy', '2026-06-22'),
(23, 23, 12, 23, 'B-Complex Capsules - 1 daily after lunch', 'General Weakness', '2026-06-23'),
(24, 24, 12, 24, 'Iron Supplement - 1 tablet daily', 'Anemia', '2026-06-24'),
(25, 25, 13, 25, 'Clotrimazole Cream - Apply topically twice a day', 'Fungal Infection', '2026-06-25'),
(26, 26, 13, 26, 'Fluconazole 150mg - Single dose', 'Skin Infection', '2026-06-26'),
(27, 27, 14, 27, 'Doxycycline 100mg - 1 capsule twice a day', 'Acne', '2026-06-27'),
(28, 28, 14, 28, 'Salicylic Acid Face Wash - Use twice daily', 'Skin Pores', '2026-06-28'),
(29, 29, 15, 29, 'Ecosprin 75mg - 1 tablet daily', 'Cardiovascular Care', '2026-06-29'),
(30, 30, 15, 30, 'Rosuvastatin 10mg - 1 tablet at night', 'High Cholesterol', '2026-06-30'),
(31, 31, 16, 31, 'Domperidone 10mg - 1 tablet before meals', 'Nausea', '2026-07-01'),
(32, 32, 16, 1, 'Ondansetron 4mg - 1 tablet SOS', 'Vomiting', '2026-07-02'),
(33, 33, 17, 2, 'Glimepiride 1mg - 1 tablet before breakfast', 'Diabetes Mellitus', '2026-07-03'),
(34, 34, 17, 3, 'Vildagliptin 50mg - 1 tablet twice a day', 'Blood Sugar Control', '2026-07-04'),
(35, 35, 18, 4, 'Telmisartan 40mg - 1 tablet daily', 'High Blood Pressure', '2026-07-05'),
(36, 36, 18, 5, 'Hydrochlorothiazide 12.5mg - 1 tablet daily', 'Edema / Hypertension', '2026-07-06'),
(37, 37, 19, 6, 'Aceclofenac + Paracetamol - 1 tablet twice a day', 'Body Ache', '2026-07-07'),
(38, 38, 19, 7, 'Trypsin Chymotrypsin - 1 tablet thrice a day', 'Swelling', '2026-07-08'),
(39, 39, 20, 8, 'Mupirocin Ointment - Apply on wound 3 times a day', 'Wound Infection', '2026-07-09'),
(40, 40, 20, 9, 'Tetanus Toxoid Injection - 0.5ml IM single dose', 'Injury Protection', '2026-07-10'),
(41, 41, 21, 10, 'Paracetamol 650mg - As needed', 'Fever', '2026-07-11'),
(42, 42, 22, 11, 'Cetirizine 10mg - 1 daily', 'Allergy', '2026-07-12'),
(43, 43, 23, 12, 'Amoxicillin 500mg - Twice a day', 'Infection', '2026-07-13'),
(44, 44, 24, 13, 'Pantoprazole 40mg - Daily', 'Acidity', '2026-07-14'),
(45, 45, 25, 14, 'Ibuprofen 400mg - SOS', 'Pain', '2026-07-15'),
(46, 46, 26, 15, 'Metformin 500mg - Daily', 'Diabetes', '2026-07-16'),
(47, 47, 27, 16, 'Amlodipine 5mg - Daily', 'Blood Pressure', '2026-07-17'),
(48, 48, 28, 17, 'Atorvastatin 10mg - Night', 'Cholesterol', '2026-07-18'),
(49, 49, 29, 18, 'Azithromycin 500mg - 3 days course', 'Cough', '2026-07-19'),
(50, 50, 30, 19, 'Montelukast 10mg - Night', 'Asthma', '2026-07-20'),
(51, 51, 31, 20, 'Diclofenac Gel - Local application', 'Pain Relief', '2026-07-21'),
(52, 52, 32, 21, 'Pantoprazole 40mg - Morning', 'Gastritis', '2026-07-22'),
(53, 53, 33, 22, 'Vitamin D3 - Weekly', 'Weakness', '2026-07-23'),
(54, 54, 34, 23, 'Calcium - Daily', 'Bone Health', '2026-07-24'),
(55, 55, 35, 24, 'ORS - As required', 'Dehydration', '2026-07-25'),
(56, 56, 36, 25, 'Loperamide - SOS', 'Loose Motion', '2026-07-26'),
(57, 57, 37, 26, 'Ciprofloxacin 500mg - Twice a day', 'UTI', '2026-07-27'),
(58, 58, 38, 27, 'Ranitidine 150mg - Twice a day', 'Acidity', '2026-07-28'),
(59, 59, 39, 28, 'Levocetirizine - Night', 'Cold', '2026-07-29'),
(60, 60, 40, 29, 'Paracetamol - SOS', 'Fever', '2026-07-30'),
(61, 61, 41, 30, 'Aceclofenac - Twice a day', 'Back Pain', '2026-07-31'),
(62, 62, 42, 31, 'Methylprednisolone - As directed', 'Allergy', '2026-08-01'),
(63, 63, 43, 1, 'B-Complex - Daily', 'Weakness', '2026-08-02'),
(64, 64, 44, 2, 'Iron Tablet - Daily', 'Anemia', '2026-08-03'),
(65, 65, 45, 3, 'Clotrimazole Cream - Topical', 'Fungal', '2026-08-04'),
(66, 66, 46, 4, 'Fluconazole 150mg - Single dose', 'Infection', '2026-08-05'),
(67, 67, 47, 5, 'Doxycycline 100mg - Twice a day', 'Acne', '2026-08-06'),
(68, 68, 48, 6, 'Face Wash - Twice daily', 'Skin Care', '2026-08-07'),
(69, 69, 49, 7, 'Ecosprin 75mg - Daily', 'Cardio', '2026-08-08'),
(70, 70, 50, 8, 'Rosuvastatin 10mg - Night', 'Cholesterol', '2026-08-09'),
(71, 71, 51, 9, 'Domperidone - Before meals', 'Nausea', '2026-08-10'),
(72, 72, 52, 10, 'Ondansetron 4mg - SOS', 'Vomiting', '2026-08-11'),
(73, 73, 53, 11, 'Glimepiride 1mg - Breakfast', 'Diabetes', '2026-08-12'),
(74, 74, 54, 12, 'Vildagliptin 50mg - Twice', 'Diabetes', '2026-08-13'),
(75, 75, 55, 13, 'Telmisartan 40mg - Daily', 'Blood Pressure', '2026-08-14'),
(76, 76, 56, 14, 'Hydrochlorothiazide - Daily', 'BP', '2026-08-15'),
(77, 77, 57, 15, 'Aceclofenac + Paracetamol - Twice', 'Body Pain', '2026-08-16'),
(78, 78, 58, 16, 'Trypsin Chymotrypsin - Thrice', 'Swelling', '2026-08-17'),
(79, 79, 59, 17, 'Mupirocin - Topical', 'Wound', '2026-08-18'),
(80, 80, 60, 18, 'Tetanus Injection - Single dose', 'Injury', '2026-08-19'),
(81, 81, 61, 19, 'Paracetamol - SOS', 'Fever', '2026-08-20'),
(82, 82, 62, 20, 'Cetirizine - Daily', 'Allergy', '2026-08-21'),
(83, 83, 63, 21, 'Amoxicillin - Twice', 'Infection', '2026-08-22'),
(84, 84, 64, 22, 'Pantoprazole - Daily', 'Acidity', '2026-08-23'),
(85, 85, 65, 23, 'Ibuprofen - SOS', 'Pain', '2026-08-24'),
(86, 86, 66, 24, 'Metformin - Daily', 'Diabetes', '2026-08-25'),
(87, 87, 67, 25, 'Amlodipine - Daily', 'BP', '2026-08-26'),
(88, 88, 68, 26, 'Atorvastatin - Night', 'Cholesterol', '2026-08-27'),
(89, 89, 69, 27, 'Azithromycin - 3 days', 'Cough', '2026-08-28'),
(90, 90, 70, 28, 'Montelukast - Night', 'Asthma', '2026-08-29'),
(91, NULL, 35, 12, 'cover in that teeth so do not eat food up to 3 days only liquid', 'cavity', '2026-09-08');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `scheduleid` int(11) NOT NULL,
  `docid` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `scheduledate` date DEFAULT NULL,
  `scheduletime` time DEFAULT NULL,
  `nop` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`scheduleid`, `docid`, `title`, `scheduledate`, `scheduletime`, `nop`) VALUES
(1, '5', 'General Consultation', '2026-08-11', '09:00:00', 17),
(2, '5', 'Follow-up Checkup', '2026-08-11', '11:30:00', 12),
(3, '12', 'Cardiology Consultation', '2026-08-12', '10:00:00', 16),
(4, '12', 'ECG Review', '2026-08-12', '02:00:00', 11),
(5, '18', 'Pediatric Checkup', '2026-08-13', '09:30:00', 20),
(6, '18', 'Vaccination Drive', '2026-08-13', '03:00:00', 25),
(7, '22', 'Orthopedic Consultation', '2026-08-14', '10:30:00', 11),
(8, '22', 'Joint Pain Assessment', '2026-08-14', '04:00:00', 10),
(9, '3', 'Dermatology Skin Care', '2026-08-15', '09:00:00', 13),
(10, '3', 'Acne & Allergy Treatment', '2026-08-15', '01:30:00', 11),
(11, '28', 'Dental Checkup', '2026-08-16', '10:00:00', 15),
(12, '28', 'Root Canal Consultation', '2026-08-16', '02:30:00', 7),
(13, '7', 'Neurology Consultation', '2026-08-17', '11:00:00', 10),
(14, '7', 'Migraine Follow-up', '2026-08-17', '03:30:00', 10),
(15, '19', 'Ophthalmology Eye Check', '2026-08-18', '09:30:00', 20),
(16, '19', 'Vision Testing', '2026-08-18', '02:00:00', 15),
(17, '31', 'ENT Specialist Checkup', '2026-08-19', '10:00:00', 12),
(18, '31', 'Hearing Test Review', '2026-08-19', '04:00:00', 10),
(19, '10', 'General Surgery Consultation', '2026-08-20', '09:00:00', 10),
(20, '10', 'Pre-Op Evaluation', '2026-08-20', '01:00:00', 8);

-- --------------------------------------------------------

--
-- Table structure for table `specialties`
--

CREATE TABLE `specialties` (
  `id` int(2) NOT NULL,
  `sname` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `specialties`
--

INSERT INTO `specialties` (`id`, `sname`) VALUES
(0, 'Others'),
(1, 'General Physician'),
(2, 'Cardiologist'),
(3, 'Dermatologist'),
(4, 'Neurologist'),
(5, 'Orthopedic Surgeon'),
(6, 'Pediatrician'),
(7, 'Gynecologist'),
(8, 'Ophthalmologist'),
(9, 'ENT Specialist'),
(10, 'Psychiatrist'),
(11, 'Dentist'),
(12, 'Urologist'),
(13, 'Nephrologist'),
(14, 'Pulmonologist'),
(15, 'Gastroenterologist'),
(16, 'Endocrinologist'),
(17, 'Oncologist'),
(18, 'Radiologist'),
(19, 'Anesthesiologist'),
(20, 'Physiotherapist'),
(21, 'Specialist Consultation'),
(22, 'Health Check-up');

-- --------------------------------------------------------

--
-- Table structure for table `webuser`
--

CREATE TABLE `webuser` (
  `email` varchar(255) NOT NULL,
  `usertype` char(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `webuser`
--

INSERT INTO `webuser` (`email`, `usertype`) VALUES
('admin@elite.com', 'a'),
('khushi@example.com', 'p'),
('demo.patient@example.com', 'p');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aemail`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appoid`),
  ADD KEY `pid` (`pid`),
  ADD KEY `docid` (`docid`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`docid`),
  ADD UNIQUE KEY `docemail` (`docemail`),
  ADD KEY `specialties` (`specialties`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`pid`),
  ADD UNIQUE KEY `pemail` (`pemail`);

--
-- Indexes for table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`presid`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`scheduleid`),
  ADD KEY `docid` (`docid`);

--
-- Indexes for table `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `webuser`
--
ALTER TABLE `webuser`
  ADD PRIMARY KEY (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appoid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `docid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `presid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `scheduleid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
