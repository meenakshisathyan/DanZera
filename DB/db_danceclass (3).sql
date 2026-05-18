-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 14, 2025 at 02:51 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_danceclass`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(60) NOT NULL,
  `admin_email` varchar(60) NOT NULL,
  `admin_password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(7, 'Admin', 'admin@gmail.com', 'Admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_application`
--

CREATE TABLE `tbl_application` (
  `application_id` int(11) NOT NULL,
  `application_title` varchar(150) NOT NULL,
  `application_content` varchar(500) NOT NULL,
  `application_file` varchar(250) NOT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_application`
--

INSERT INTO `tbl_application` (`application_id`, `application_title`, `application_content`, `application_file`, `student_id`) VALUES
(3, 'Request for Financial Assistance – Dance Training', 'I am writing to request financial assistance for my dance training at your esteemed institution. Due to financial constraints in my family, I am unable to fully pay for the classes.\r\n\r\nI am passionate about dance and committed to learning and improvi', 'dance vedio.mp4', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chat`
--

CREATE TABLE `tbl_chat` (
  `chat_id` int(11) NOT NULL,
  `chat_content` varchar(500) NOT NULL,
  `chat_datetime` varchar(50) NOT NULL,
  `chat_file` text NOT NULL,
  `from_uid` int(11) NOT NULL,
  `to_uid` int(11) NOT NULL,
  `from_tid` int(11) NOT NULL,
  `to_tid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chat`
--

INSERT INTO `tbl_chat` (`chat_id`, `chat_content`, `chat_datetime`, `chat_file`, `from_uid`, `to_uid`, `from_tid`, `to_tid`) VALUES
(1, '.....', '2025-10-30 12:07:08', '', 5, 0, 0, 2),
(2, '', '2025-10-30 12:11:28', '1761806488_module_table_top.png', 5, 0, 0, 2),
(3, 'Hey', '2025-10-30 12:13:30', '', 0, 5, 0, 0),
(4, 'Hey', '2025-10-30 12:13:39', '', 0, 5, 2, 0),
(5, 'hgguy', '2025-11-12 13:59:53', '', 5, 0, 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(90) NOT NULL,
  `complaint_content` varchar(200) NOT NULL,
  `complaint_reply` varchar(200) NOT NULL,
  `complaint_status` int(90) NOT NULL DEFAULT 0,
  `student_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `complaint_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_reply`, `complaint_status`, `student_id`, `staff_id`, `complaint_date`) VALUES
(8, 'Concerns Regarding Class Management and Facility Maintenance', 'The dance school  has been consistently disorganized, with frequent class cancellations and delays that are not communicated in advance. The facilities are poorly maintained\r\n', 'Thanks for letting us know about the issues. We’re really sorry for the inconvenience caused. We’ll review the schedule and check the facilities to make sure classes run smoothly and everything works', 1, 5, 0, '2025-10-10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_danceform`
--

CREATE TABLE `tbl_danceform` (
  `danceform_id` int(11) NOT NULL,
  `danceform_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_danceform`
--

INSERT INTO `tbl_danceform` (`danceform_id`, `danceform_name`) VALUES
(5, 'Classical'),
(6, 'Western');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dancesubform`
--

CREATE TABLE `tbl_dancesubform` (
  `dancesubform_id` int(11) NOT NULL,
  `dancesubform_name` varchar(90) NOT NULL,
  `dancesubform_amount` varchar(90) NOT NULL,
  `dancesubform_syllabus` varchar(1000) NOT NULL,
  `dancesubform_photo` varchar(200) NOT NULL,
  `danceform_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_dancesubform`
--

INSERT INTO `tbl_dancesubform` (`dancesubform_id`, `dancesubform_name`, `dancesubform_amount`, `dancesubform_syllabus`, `dancesubform_photo`, `danceform_id`) VALUES
(2, 'tyfg', '6676', 'fgh', 'Screenshot (1).png', 3),
(4, 'meenakshi', '7654', 'vcbvghd', 'Screenshot (2).png', 4),
(12, 'Ballet', '', '', '', 0),
(14, 'Bharatanatyam', '1000', 'The Bharatanatyam syllabus typically begins with foundational training in basic steps (adavus), hand gestures (mudras), and body postures, progressing to more complex sequences and rhythms. Students learn theory covering the history, significance, and expressions (abhinaya) integral to Bharatanatyam, including stories from Hindu mythology. The syllabus advances to intricate dance pieces like Alarippu, Jatiswaram, Varnam, Padams, and Tillana, emphasizing coordination, rhythm, facial expressions, and storytelling. Alongside physical practice, emphasis is placed on understanding tala (rhythm), raga (melody), and the emotional aspects of the dance, preparing students for solo and group performances. The curriculum culminates in mastering the art form’s spiritual and aesthetic dimensions, promoting discipline, grace, and cultural appreciation.', 'bharatanatyam2.jpg', 5),
(15, 'kathak', '1200', 'The basic Kathak syllabus (Prarambhik level) introduces students to the fundamentals of the dance form. It includes basic footwork (Tatkaar) in Teentaal, simple compositions like Tukras, Todas, and Tihais, along with introductory Amad, Salami, and basic chakkars (spins). Students learn hand movements (Hastaks) and perform a simple Vandana (invocatory dance). The theoretical part covers the origin and meaning of Kathak, the difference between Nritta, Nritya, and Natya, and a brief overview of Kathak Gharanas (Lucknow, Jaipur, Banaras). Basic rhythmic concepts such as Taal, Laya, Theka, and Matras are introduced, along with knowledge of musical instruments like tabla and harmonium.', 'kathak.jpg', 5),
(17, 'Mohiniyattam ', '1200', 'The Mohiniyattam syllabus typically begins with foundational training in basic steps (adavus), hand gestures (mudras), and graceful body movements, progressing to more elaborate sequences and flowing patterns. Students learn theory covering the history, significance, and expressions (abhinaya) integral to Mohiniyattam, including devotional themes and stories from Hindu mythology. The syllabus advances to structured dance pieces like Cholkettu, Jatiswaram, Varnam, Padams, and Tillana, emphasizing fluidity, rhythm, facial expressions, and storytelling. Alongside physical practice, emphasis is placed on understanding tala (rhythm), raga (melody), and sahitya (lyrics), preparing students for solo and group performances. The curriculum culminates in mastering the art form’s spiritual and aesthetic dimensions, promoting discipline, grace, and cultural appreciation.', 'Mohiniyattam.jpg', 5),
(21, 'Hip hop', '900', '', '', 0),
(22, 'Hip hop', '900', 'The Hip-Hop syllabus typically begins with foundational training in basic moves such as grooves, isolations, footwork, and coordination, progressing to more complex rhythms and freestyle techniques. Students learn theory covering the history, cultural roots, and evolution of Hip-Hop, including its connection to street culture, music, and self-expression. The syllabus advances to structured elements like popping, locking, breaking, house, and freestyle choreography, emphasizing rhythm, creativity, individuality, and performance. Alongside physical practice, emphasis is placed on understanding musicality, beats, and improvisation, preparing students for solo and group showcases. The curriculum culminates in mastering Hip-Hop’s cultural and artistic dimensions, promoting discipline, confidence, creativity, and appreciation for the global movement of Hip-Hop dance.', 'Hip Hop.jpg', 6),
(23, 'Ballet', '1600', 'The Ballet syllabus typically begins with foundational training in basic positions, pliés, tendus, and barre exercises, progressing to more complex combinations and graceful movements. Students learn theory covering the history, significance, and aesthetics of Ballet, including classical repertoire and famous choreographers. The syllabus advances to structured dance pieces like adagio, allegro, pirouettes, petit and grand allegro, and pointe work, emphasizing posture, alignment, coordination, and expression. Alongside physical practice, emphasis is placed on understanding rhythm, musicality, and the emotional nuances of performance, preparing students for solo and group presentations. The curriculum culminates in mastering Ballet’s technical, artistic, and expressive dimensions, promoting discipline, poise, grace, and cultural appreciation.', 'ballet2.jpg', 6),
(24, 'Contemporary', '1300', 'The Contemporary dance syllabus typically begins with foundational training in basic floor work, stretches, body isolations, and movement techniques, progressing to more complex sequences and expressive phrases. Students learn theory covering the history, significance, and evolution of Contemporary dance, including influences from ballet, modern, and jazz. The syllabus advances to structured pieces focusing on improvisation, choreography, dynamics, and partnering, emphasizing fluidity, control, emotion, and storytelling. Alongside physical practice, emphasis is placed on understanding musicality, rhythm, and personal expression, preparing students for solo and group performances. The curriculum culminates in mastering the art form’s creative, technical, and emotional dimensions, promoting discipline, versatility, artistry, and appreciation for Contemporary dance.', 'Contemporary.jpg', 6);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(10, 'Ernakulam'),
(11, 'Idukki'),
(12, 'kottayam'),
(13, 'Alappuzha');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(300) NOT NULL,
  `student_id` int(11) NOT NULL,
  `feedback_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `student_id`, `feedback_date`) VALUES
(5, 'The dance school is well-organized and provides a positive environment for learning. The teachers are dedicated and supportive, helping students improve their skills and confidence. Overall, it’s a great place to grow as a dancer.', 5, '2025-10-10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

CREATE TABLE `tbl_payment` (
  `payment_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_status` int(11) NOT NULL DEFAULT 0,
  `request_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_payment`
--

INSERT INTO `tbl_payment` (`payment_id`, `payment_date`, `payment_status`, `request_id`) VALUES
(1, '2025-07-25', 0, 2),
(2, '2025-08-25', 0, 2),
(3, '2025-09-29', 0, 4),
(4, '2025-10-01', 0, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(60) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(6, 'Muvattupuzha', 10),
(9, 'Thodupuzha', 11),
(10, 'Mavelikkara', 13),
(11, 'piravom', 10),
(12, 'thripunithura', 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_value` int(11) NOT NULL,
  `rating_content` varchar(50) NOT NULL,
  `rating_datetime` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_recordedclass`
--

CREATE TABLE `tbl_recordedclass` (
  `recordedclass_id` int(11) NOT NULL,
  `recordedclass_title` varchar(50) NOT NULL,
  `recordedclass_description` varchar(200) NOT NULL,
  `recordedclass_file` varchar(250) NOT NULL,
  `staff_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_recordedclass`
--

INSERT INTO `tbl_recordedclass` (`recordedclass_id`, `recordedclass_title`, `recordedclass_description`, `recordedclass_file`, `staff_id`) VALUES
(2, 'dance', 'aassdd', 'dance gif.gif', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

CREATE TABLE `tbl_request` (
  `request_id` int(11) NOT NULL,
  `request_date` date NOT NULL,
  `request_status` int(11) NOT NULL DEFAULT 0,
  `request_amount` varchar(90) NOT NULL,
  `student_id` int(11) NOT NULL,
  `request_totalamount` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_request`
--

INSERT INTO `tbl_request` (`request_id`, `request_date`, `request_status`, `request_amount`, `student_id`, `request_totalamount`) VALUES
(1, '2025-09-24', 2, '660', 5, '2200'),
(2, '2025-09-25', 2, '360', 5, '1200'),
(3, '2025-09-26', 2, '', 5, ''),
(4, '2025-09-26', 2, '', 5, ''),
(5, '2025-10-01', 2, '', 5, ''),
(6, '2025-10-03', 2, '', 5, ''),
(7, '2025-10-03', 2, '', 5, ''),
(8, '2025-10-08', 3, '', 5, ''),
(9, '2025-10-08', 2, '', 5, ''),
(10, '2025-10-08', 2, '', 7, ''),
(11, '2025-10-11', 2, '', 5, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_requestitem`
--

CREATE TABLE `tbl_requestitem` (
  `requestitem_id` int(11) NOT NULL,
  `requestitem_status` int(11) NOT NULL DEFAULT 1,
  `request_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `dancesubform_id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_requestitem`
--

INSERT INTO `tbl_requestitem` (`requestitem_id`, `requestitem_status`, `request_id`, `staff_id`, `dancesubform_id`, `slot_id`) VALUES
(17, 1, 11, 2, 14, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slot`
--

CREATE TABLE `tbl_slot` (
  `slot_id` int(11) NOT NULL,
  `slot_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_slot`
--

INSERT INTO `tbl_slot` (`slot_id`, `slot_name`) VALUES
(7, '08:30 AM - 10:00 AM'),
(10, '06:00 PM - 07:00 PM'),
(11, '07:00 AM - 08:00 AM'),
(12, '10:00 AM - 11:30 AM'),
(13, '04:00 PM - 05:00 PM'),
(14, '05:00 PM - 07:00PM');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_staff`
--

CREATE TABLE `tbl_staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(90) NOT NULL,
  `staff_email` varchar(90) NOT NULL,
  `staff_contact` varchar(110) NOT NULL,
  `staff_address` varchar(200) NOT NULL,
  `staff_password` varchar(90) NOT NULL,
  `place_id` int(11) NOT NULL,
  `staff_photo` varchar(100) NOT NULL,
  `staff_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_staff`
--

INSERT INTO `tbl_staff` (`staff_id`, `staff_name`, `staff_email`, `staff_contact`, `staff_address`, `staff_password`, `place_id`, `staff_photo`, `staff_status`) VALUES
(2, 'Aparna Mohan', 'aparnamohan@gmail.com', '8547005853', 'Muvattupuzha', 'aparna@123', 6, 'Frame.png', 1),
(4, 'Gowri s', 'gowris@gmail.com', '9454323556', 'thodupuzha', 'gowri@123', 9, 'gowri.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stafftime`
--

CREATE TABLE `tbl_stafftime` (
  `stafftime_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `dancesubform_id` int(11) NOT NULL,
  `slot_count` int(11) NOT NULL,
  `slot_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stafftime`
--

INSERT INTO `tbl_stafftime` (`stafftime_id`, `staff_id`, `slot_id`, `dancesubform_id`, `slot_count`, `slot_date`) VALUES
(3, 2, 8, 9, 15, '0000-00-00'),
(4, 3, 7, 11, 10, '0000-00-00'),
(5, 3, 7, 10, 14, '0000-00-00'),
(6, 2, 7, 10, 20, '0000-00-00'),
(7, 2, 9, 14, 10, '0000-00-00'),
(13, 2, 10, 14, 20, '2025-10-16'),
(15, 2, 11, 15, 15, '2025-10-10'),
(16, 2, 12, 17, 20, '2025-10-11'),
(17, 2, 10, 17, 20, '2025-10-11'),
(18, 2, 13, 24, 15, '2025-10-13'),
(19, 2, 14, 23, 25, '2025-10-29'),
(20, 2, 11, 22, 25, '2025-10-24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `student_id` int(11) NOT NULL,
  `student_name` varchar(60) NOT NULL,
  `student_email` varchar(90) NOT NULL,
  `student_address` varchar(200) NOT NULL,
  `student_contact` varchar(110) NOT NULL,
  `student_password` varchar(60) NOT NULL,
  `student_photo` varchar(200) NOT NULL,
  `place_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `student_type` int(11) NOT NULL DEFAULT 0,
  `student_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`student_id`, `student_name`, `student_email`, `student_address`, `student_contact`, `student_password`, `student_photo`, `place_id`, `type_id`, `student_type`, `student_status`) VALUES
(5, 'Meenakshi S', 'ms@gmail.com', 'Valakom', '7012155414', 'ms@123', 'meenakshi.jpeg', 6, 6, 1, 1),
(8, 'Malavika Biju', 'malavika@gmail.com', 'piravom', '8891962868', 'malavika@123', 'malavika.jpeg', 11, 7, 0, 1),
(9, 'Sreelekshmi BR', 'sreelekshmi12@gmail.com', 'thripunithura', '6238616700', 'sreelekshmi@123', 'sreelekshmi.jpeg', 12, 7, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_type`
--

CREATE TABLE `tbl_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_type`
--

INSERT INTO `tbl_type` (`type_id`, `type_name`) VALUES
(6, 'Online'),
(7, 'Offline');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_application`
--
ALTER TABLE `tbl_application`
  ADD PRIMARY KEY (`application_id`);

--
-- Indexes for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_danceform`
--
ALTER TABLE `tbl_danceform`
  ADD PRIMARY KEY (`danceform_id`);

--
-- Indexes for table `tbl_dancesubform`
--
ALTER TABLE `tbl_dancesubform`
  ADD PRIMARY KEY (`dancesubform_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_recordedclass`
--
ALTER TABLE `tbl_recordedclass`
  ADD PRIMARY KEY (`recordedclass_id`);

--
-- Indexes for table `tbl_request`
--
ALTER TABLE `tbl_request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `tbl_requestitem`
--
ALTER TABLE `tbl_requestitem`
  ADD PRIMARY KEY (`requestitem_id`);

--
-- Indexes for table `tbl_slot`
--
ALTER TABLE `tbl_slot`
  ADD PRIMARY KEY (`slot_id`);

--
-- Indexes for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `tbl_stafftime`
--
ALTER TABLE `tbl_stafftime`
  ADD PRIMARY KEY (`stafftime_id`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `tbl_type`
--
ALTER TABLE `tbl_type`
  ADD PRIMARY KEY (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_application`
--
ALTER TABLE `tbl_application`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_danceform`
--
ALTER TABLE `tbl_danceform`
  MODIFY `danceform_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_dancesubform`
--
ALTER TABLE `tbl_dancesubform`
  MODIFY `dancesubform_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_recordedclass`
--
ALTER TABLE `tbl_recordedclass`
  MODIFY `recordedclass_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_request`
--
ALTER TABLE `tbl_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_requestitem`
--
ALTER TABLE `tbl_requestitem`
  MODIFY `requestitem_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_slot`
--
ALTER TABLE `tbl_slot`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_stafftime`
--
ALTER TABLE `tbl_stafftime`
  MODIFY `stafftime_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_type`
--
ALTER TABLE `tbl_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
