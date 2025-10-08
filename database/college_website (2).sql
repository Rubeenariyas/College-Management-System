-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2024 at 03:56 PM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `college_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(5, 'Al- AMEEN COLLEGE OF MEDICAL SCIENCES ', 'Al- AMEEN COLLEGE OF MEDICAL SCIENCES WAS ESTABLISHED IN 2002 WITH A VISION TO BECOME A GLOBALLY RENOWNED INSTITUTION OF EXCELLENCE AND EXPERTISE IN THE FIELD OF ALLIED HEALTH EDUCATION.\r\n\r\nOUR DEGREE PROGRAMME IN BSC MEDICAL LABORATORY TECHNOLOGY AFFLIATED WITH KERALA UNIVERSITY OF HEALTH SCIENCES, THRISSUR. IT IS A VITAL PART OF THE HEALTH CARE SYSTEM LEARN TO PERFORM DIAGNOSTIC TESTS, ANALYSE MEDICAL SAMPLES AND CONTRIBUTE TO ACCURATE DISEASE DIAGNOSISÂ ANDÂ TREATMENT', '2024-12-01 16:04:45', '2024-12-06 07:54:49');

-- --------------------------------------------------------

--
-- Table structure for table `courses_offered`
--

CREATE TABLE `courses_offered` (
  `id` int(11) NOT NULL,
  `course_name` varchar(8000) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `eligibility` varchar(8000) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `courses_offered`
--

INSERT INTO `courses_offered` (`id`, `course_name`, `duration`, `eligibility`, `image`, `created_at`) VALUES
(1, 'In the campus, students receive a stimulating, challenging and supportive academic experience alongside fulfilling and enjoyable social life.  In B.Sc MLT program, Students will learn the principles underlying the various analytical methods and investigatory procedures used in laboratory medicine, and obtain practical training to consolidate theoretical instruction. In addition, we provide instruction on research methodologies and entrust them to carry out a research project during their final year.  Medical laboratory science is a field that offers many opportunities in variety of specialties. Working closely with health care team, MLTs use their skills in helping disease diagnosis, treatment, and prognosis there by holding a vital role in health care system.', '3 year', 'Candidates, who passed higher secondary examination of the board of higher secondary education, kerala or equivalent examinations recognized by Kerala University of Health Sciences, with 50% marks in Physics,Chemistry,Biology put together and 50% marks in English,are eligible for the course.', 'mlt.jpg', '2024-12-03 10:05:52');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `department` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `name`, `position`, `image`, `department`, `created_at`) VALUES
(4, 'Prof.Rasmi T R                                                                                                      ', 'Principal & HOD                                                                                                   ', 'WhatsApp Image 2024-12-01 at 10.16.07_53e276a2.jpg', 'Microbiology', '2024-12-05 14:57:52'),
(5, 'Sona P H', 'Assistant Professor', 'Sona P H.jpg', 'Microbiology', '2024-12-05 14:58:21'),
(6, 'Ann Mariya Mathew                                                                          ', 'Assistant Professor                                                                             ', 'WhatsApp Image 2024-12-01 at 10.16.03_297e84bd.jpg', 'Microbiology', '2024-12-05 14:58:58'),
(7, 'Dr.Vinod Xavier Franklin', 'Professor', 'WhatsApp Image 2024-12-01 at 10.16.04_83f90cf0.jpg', 'Microbiology', '2024-12-05 14:59:34'),
(8, 'Anseena Paul   ', 'Assistant Professor', 'WhatsApp Image 2024-12-01 at 10.16.04_4255ecd3.jpg', 'Microbiology', '2024-12-05 15:00:06'),
(9, 'Kavitha Thilak                                                                           ', 'Professor & HOD                                                                      ', 'WhatsApp Image 2024-12-01 at 10.16.05_692d4712.jpg', 'PATHOLOGY', '2024-12-05 15:00:42'),
(10, 'Ajeena Abeesh', 'Senior Lecturer ', 'WhatsApp Image 2024-12-01 at 10.16.05_acaea333.jpg', 'PATHOLOGY', '2024-12-05 15:01:09'),
(11, 'Remya Mohan                                                                                     ', 'Assistant Professor                                                                                 ', 'WhatsApp Image 2024-12-01 at 10.16.05_1098937f.jpg', 'PATHOLOGY', '2024-12-05 15:03:33'),
(12, 'Vija Das', 'Vice Principal                                    ', 'WhatsApp Image 2024-12-01 at 10.16.06_90cbb12d.jpg', 'PATHOLOGY', '2024-12-05 15:04:03'),
(13, 'Sushitha E S                                                                   ', 'Professor & HOD                                                          ', 'WhatsApp Image 2024-12-01 at 10.16.06_2af352d9.jpg', 'BIOCHEMISTRY', '2024-12-05 15:04:38'),
(14, 'Jisha A M', 'Associate Professor  ', 'WhatsApp Image 2024-12-01 at 10.16.09_df4b0309.jpg', 'BIOCHEMISTRY', '2024-12-05 15:05:23'),
(15, 'Remya Thomas                                                              ', 'Assistant Professor                                                       ', 'WhatsApp Image 2024-12-01 at 10.16.07_73f4169d.jpg', 'BIOCHEMISTRY', '2024-12-05 15:06:15'),
(16, 'Mohamed Raees K', 'Lecturer', 'WhatsApp Image 2024-12-01 at 10.16.10_6aec81b5.jpg', 'BIOCHEMISTRY', '2024-12-05 15:06:40'),
(17, ' Dr.MANIRATHNAM', 'Associate Professor Anatomy                                                                                                 ', 'WhatsApp Image 2024-12-01 at 10.16.07_2c9cbbbf.jpg', 'ANATOMY & PHYSIOLOGY', '2024-12-05 15:07:28'),
(18, ' Denny Devassy', 'Professor ', 'WhatsApp Image 2024-12-01 at 10.16.09_372dc2d5.jpg', 'ANATOMY & PHYSIOLOGY', '2024-12-05 15:08:23'),
(24, ' Mrs.Divya Jomon', ' Librarian', 'WhatsApp Image 2024-12-01 at 10.16.08_391a88bc.jpg', 'Administration', '2024-12-05 15:44:38'),
(25, ' Safna T L', ' Lab Technician', 'WhatsApp Image 2024-12-01 at 10.16.08_16cdf749.jpg', 'Administration', '2024-12-05 15:45:09'),
(26, 'Thasmimol I', 'Lab Technician', 'WhatsApp Image 2024-12-01 at 10.16.09_ce160dcf.jpg', 'Administration', '2024-12-05 15:45:40'),
(27, 'Athira C K', 'Lab Technician', 'WhatsApp Image 2024-12-01 at 10.16.08_ceb85d18.jpg', 'Administration', '2024-12-05 15:46:10');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structure`
--

CREATE TABLE `fee_structure` (
  `id` int(11) NOT NULL,
  `particulars` varchar(255) NOT NULL,
  `first_year` int(11) NOT NULL,
  `second_year` int(11) NOT NULL,
  `third_year` int(11) NOT NULL,
  `fourth_year` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fee_structure`
--

INSERT INTO `fee_structure` (`id`, `particulars`, `first_year`, `second_year`, `third_year`, `fourth_year`, `created_at`) VALUES
(1, 'TUITION FEE', 93000, 93000, 93000, 93000, '2024-12-03 04:43:16'),
(2, 'SPECIAL FEE', 17000, 14500, 14500, 14500, '2024-12-03 04:43:50'),
(3, 'CAUTION   DEPOSIT FOR COLLEGE', 5000, 0, 0, 0, '2024-12-03 04:45:22'),
(4, 'TOTAL', 115000, 107500, 107500, 107500, '2024-12-03 04:45:59'),
(5, 'HOSTEL FEE', 66000, 66000, 66000, 66000, '2024-12-03 04:46:26'),
(6, 'CAUTION   DEPOSIT FOR HOSTEL', 10000, 0, 0, 0, '2024-12-03 04:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image`, `created_at`) VALUES
(18, 'WhatsApp Image 2024-12-02 at 18.34.26_6aa6a44c.jpg', '2024-12-02 14:03:39'),
(30, 'WhatsApp Image 2024-12-02 at 18.35.40_2abb0148.jpg', '2024-12-06 06:17:05'),
(31, 'WhatsApp Image 2024-12-02 at 18.35.40_af3266d0.jpg', '2024-12-06 06:17:39'),
(32, 'WhatsApp Image 2024-12-02 at 18.35.39_875349ac.jpg', '2024-12-06 08:14:54'),
(33, 'WhatsApp Image 2024-12-02 at 18.34.26_6aa6a44c.jpg', '2024-12-06 08:15:06'),
(35, 'WhatsApp Image 2024-12-02 at 18.35.37_a45e31bf.jpg', '2024-12-26 04:56:14'),
(36, 'WhatsApp Image 2024-12-02 at 18.35.40_af3266d0.jpg', '2024-12-26 04:56:24'),
(37, 'WhatsApp Image 2024-12-02 at 18.35.40_833d7ec1.jpg', '2024-12-26 04:56:35');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `program` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `phone`, `program`, `message`, `created_at`) VALUES
(1, 'dfgbhnm', 'dcfvgbn@j.com', '45456788', 'aided', 'sdfcgvbn', '2024-12-03 15:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `management_trust`
--

CREATE TABLE `management_trust` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `management_trust`
--

INSERT INTO `management_trust` (`id`, `name`, `position`, `phone`, `email`, `image`, `created_at`) VALUES
(1, 'Jb. Anwar Hashim', 'Chairman', '+91 9846066644', 'anwar1946@gmail.com', 'OIP.jpg', '2024-12-02 22:44:23'),
(2, 'Jb. K M Shamsudheen', 'Vice chairman', '+91 9447458679', 'shamsuddin63km@gmail.com', 'Jb.-K-M-Shamsudheen (1).jpg', '2024-12-02 22:53:51'),
(3, 'Dr. Junaid Rahman', 'Manager & Secretary', '+91 9447797331', 'junaidrahmandr@gmail.com', 'Al-Ameen_Junaid_Rahman.jpg', '2024-12-02 22:54:55'),
(4, 'Jb.Faisal Khader.T', 'Treasurer', '+91 9847045075', 'info@halokerala.com', 'Al-Ameen_Faisal (1).jpg', '2024-12-02 22:55:38'),
(5, 'Jb. Shafeek K. H', 'Joint Secretary', 'Joint Secretary', '', 'Jb.-Shafeek-K.-H.jpg', '2024-12-02 22:57:24');

-- --------------------------------------------------------

--
-- Table structure for table `principle_page`
--

CREATE TABLE `principle_page` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `principle_page`
--

INSERT INTO `principle_page` (`id`, `heading`, `description`, `image`, `created_at`) VALUES
(22, 'RASMI T R', ' I am delighted to introduce this platform as a vital resource for our students, faculty, and prospective members of our community.\r\nAl Ameen college of medical sciences was established in the year of 2002 situated in  Aluva, with an intention to train medical laboratory professionals. Medical laboratory professionals are the backbone of patient diagnosis and treatment. Their expertise ensures accurate testing, which is essential for effective patient care. From routine blood tests to complex genetic analyses, laboratory results provide essential information that guides clinical decisions.\r\nOur mission at Allied Health College is to provide exceptional education and training that prepares our students for successful careers in the healthcare field. This website is designed to reflect our commitment to excellence and innovation, offering a comprehensive overview of our programs, resources, and the vibrant community we cultivate.\r\nBSc MLT program in Al Ameen college of Medical Sciences is affiliated to Kerala University of Health Sciences ,giving equal importance for theory and practical sessions giving emphasis on clinical posting, provided in various NABL accredited Clinical Laboratories\r\nHere, you will find detailed information about our diverse programs, dedicated faculty, and various student services. We aim to foster an environment of support and collaboration, ensuring that every student has the tools they need to thrive.\r\nI encourage you to explore the site, stay informed about upcoming events, and engage with the wealth of information available. \r\nThank you for being a part of the Al Ameen family. Together, we are shaping the future of healthcare.\r\nWarmest regards,\r\nRASMI T R\r\nPrincipal\r\n', 'principle.jpg', '2024-12-02 08:34:29');

-- --------------------------------------------------------

--
-- Table structure for table `pta`
--

CREATE TABLE `pta` (
  `id` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `event` text NOT NULL,
  `members` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pta`
--

INSERT INTO `pta` (`id`, `heading`, `event`, `members`, `created_at`) VALUES
(1, 'PTA EXECUTIVE COMMITTEE â€“ 2023', '', 'Chief Patron : Mr. Sreejith M. Nair\r\nPTA President :  Mr. Arumughan\r\nPTA Vice-president :  Mr. Vijayakrishnan\r\nPTA Secretary :  Mrs. Deepthi. KR\r\nPTA Joint â€“ Secretary :  Mrs. Reshma Krishnan M\r\nPTA Treasurer :  Mr. Jayakumar. N', '2024-12-03 10:36:22');

-- --------------------------------------------------------

--
-- Table structure for table `scope_paramedical`
--

CREATE TABLE `scope_paramedical` (
  `id` int(11) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `scope_paramedical`
--

INSERT INTO `scope_paramedical` (`id`, `type`, `description`, `created_at`) VALUES
(1, 'Scope', 'To produce laboratory oriented, technically competent graduates with an in-depth knowledge in the major disciplines in laboratory medicine in order to fill the niches in medical support services, in ground-breaking frontier medical research, and in progressive scientific education.', '2024-12-02 04:10:19'),
(2, 'Courses', 'B.Sc MLT program, Students will learn the principles underlying the various analytical methods and investigatory procedures used in laboratory medicine, and obtain practical training to consolidate theoretical instruction. In addition, we provide instruction on research methodologies and entrust them to carry out a research project during their final year.', '2024-12-02 04:32:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`) VALUES
('ru', 'as'),
('ru', 'ruu'),
('ru', 'ee'),
('alameen@gmail.com', 'alameen');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses_offered`
--
ALTER TABLE `courses_offered`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_structure`
--
ALTER TABLE `fee_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `management_trust`
--
ALTER TABLE `management_trust`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principle_page`
--
ALTER TABLE `principle_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pta`
--
ALTER TABLE `pta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scope_paramedical`
--
ALTER TABLE `scope_paramedical`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `courses_offered`
--
ALTER TABLE `courses_offered`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
--
-- AUTO_INCREMENT for table `fee_structure`
--
ALTER TABLE `fee_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `management_trust`
--
ALTER TABLE `management_trust`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `principle_page`
--
ALTER TABLE `principle_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT for table `pta`
--
ALTER TABLE `pta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `scope_paramedical`
--
ALTER TABLE `scope_paramedical`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
