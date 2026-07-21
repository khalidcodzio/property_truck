-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 14, 2025 at 06:23 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `birlanu`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_page`
--

CREATE TABLE `about_page` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `banner` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`banner`)),
  `whoWeAre` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`whoWeAre`)),
  `recentAwards` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`recentAwards`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_page`
--

INSERT INTO `about_page` (`id`, `admin_id`, `banner`, `whoWeAre`, `recentAwards`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"status\":\"1\",\"title\":\"Test\",\"description\":\"test\",\"desktopBannerImage\":\"164\",\"mobileBannerImage\":\"163\"}', '{\"status\":\"1\",\"title\":\"WHO WE ARE?\",\"description\":\"<p>BirlaNu, established in 1946, has been a trusted leader in home and building solutions for decades. As a flagship company of the CK Birla Group, an Indian multinational conglomerate with revenues exceeding $3 billion, BirlaNu upholds the group\\u2019s legacy of quality and innovation. We offer a diverse range of products that cater to the evolving needs of builders and homeowners.<\\/p>\\r\\n\\r\\n<p>Our strong R&amp;D capabilities, coupled with state-of-the-art manufacturing facilities, enable us to deliver cutting-edge solutions that are both sustainable and durable. With a global distribution network spanning over 80 countries, we are proud to bring our expertise and exceptional products to customers worldwide. <\\/p>\",\"image1\":\"164\",\"image2\":\"154\"}', '{\"heading\":\"RECENT AWARDS\",\"status\":\"1\",\"awards\":[{\"description\":\"<p>Charminar awarded as INDIA\\u2019S BEST BRAND OF THE YEAR 2023 by IBC<\\/p>\",\"logo\":\"165\"}]}', '2024-10-30 13:13:29', '2024-11-11 12:58:39');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(60) NOT NULL,
  `profile` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `two_step` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `otp_attempt` tinyint(1) DEFAULT NULL,
  `otp_block_date` date DEFAULT NULL,
  `otp_block_time` time DEFAULT NULL,
  `forgot_token` varchar(255) DEFAULT NULL,
  `forgot_token_validity` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `role_id`, `name`, `email`, `password`, `profile`, `address`, `phone_number`, `two_step`, `is_active`, `otp_attempt`, `otp_block_date`, `otp_block_time`, `forgot_token`, `forgot_token_validity`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'HIL', 'admin@birlanu.com', '$2y$10$ZfUSkOsmMYZLw7kRBcNMou6.AB3QImZkt3Y0GTm8xtfneNgDLP0tS', NULL, 'Delhi', '9876543210', 0, 1, NULL, NULL, NULL, NULL, NULL, '2023-10-26 01:45:24', '2025-02-14 05:22:39');

-- --------------------------------------------------------

--
-- Table structure for table `advantages`
--

CREATE TABLE `advantages` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advantages`
--

INSERT INTO `advantages` (`id`, `admin_id`, `title`, `description`, `image`, `isActive`, `created_at`, `updated_at`) VALUES
(1, 1, 'Easy Installation', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been.', 204, 1, '2025-01-31 07:13:31', '2025-02-10 15:30:40'),
(2, 1, 'Superior Durability', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been.', 204, 1, '2025-02-10 13:05:38', '2025-02-10 15:29:41');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `buttonName` varchar(255) DEFAULT NULL,
  `buttonUrl` varchar(255) DEFAULT NULL,
  `isActive` tinyint(4) NOT NULL,
  `bannerImage` int(11) NOT NULL,
  `mobileBannerImage` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `admin_id`, `title`, `description`, `buttonName`, `buttonUrl`, `isActive`, `bannerImage`, `mobileBannerImage`, `created_at`, `updated_at`) VALUES
(9, 1, 'Innovative solutions to build spaces for a', 'better tomorrow', 'Read more', 'https://facebook.com', 1, 226, 227, '2025-02-06 16:32:55', '2025-02-11 18:11:02'),
(10, 1, 'Innovative solutions to build spaces for a', 'better tomorrow', 'Read more', 'https://facebook.com', 1, 226, 227, '2025-02-06 16:35:00', '2025-02-11 18:10:31');

-- --------------------------------------------------------

--
-- Table structure for table `blogCategory`
--

CREATE TABLE `blogCategory` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `shortDescription` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) DEFAULT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogCategory`
--

INSERT INTO `blogCategory` (`id`, `admin_id`, `title`, `slug`, `shortDescription`, `description`, `thumbnail`, `isActive`, `created_at`, `updated_at`) VALUES
(13, 1, 'Metal', 'metal', NULL, NULL, NULL, 1, '2025-02-08 12:13:10', '2025-02-08 12:13:10'),
(14, 1, 'Cement', 'cement', NULL, NULL, NULL, 1, '2025-02-08 12:13:16', '2025-02-08 12:13:16');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `category` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `shortDescription` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `admin_id`, `category`, `title`, `slug`, `shortDescription`, `description`, `author`, `thumbnail`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 13, 'Integer Maecens Eget Viverra', 'integer-maecens-eget-viverra', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea excepturi eos omnis pariatur deserunt distinctio, necessitatibus architecto. Quisquam ullam sit odit dolore. Atque quibusdam consequatur in eligendi. Totam, assumenda temporibus. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Dolores, quidem nam! A, reprehenderit! Facilis quod adipisci voluptates qui repudiandae dolore, nemo dolorum praesentium debitis cupiditate. Reprehenderit ex eveniet ipsam. Maiores?</p>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<h2>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nesciunt, dignissimos.</h2>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<h4>Lorem ipsum dolor sit amet consectetur, adipisicing elit.</h4>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>\r\n<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi esse tempora eveniet aliquid temporibus, iusto incidunt labore? Ratione soluta consequuntur totam repellendus eveniet quod, explicabo laboriosam, illum dolorum sint sunt. Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita sunt similique fugiat natus tenetur, laborum inventore aut consequuntur pariatur nisi dolor recusandae provident rerum eaque explicabo obcaecati ut ad qui.</p>', NULL, 192, 1, '2025-02-08 12:15:19', '2025-02-10 18:38:16'),
(3, 1, 13, 'Integer Maecens Eget Viverra1', 'integer-maecens-eget-viverra1', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 12:23:49', '2025-02-08 12:23:49'),
(4, 1, 13, 'Integer Maecens Eget Viverra2', 'integer-maecens-eget-viverra2', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:12:54', '2025-02-08 15:12:54'),
(5, 1, 13, 'Integer Maecens Eget Viverra3', 'integer-maecens-eget-viverra3', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:14:30', '2025-02-08 15:14:30'),
(6, 1, 13, 'Integer Maecens Eget Viverra4', 'integer-maecens-eget-viverra4', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:14:52', '2025-02-08 15:14:52'),
(7, 1, 13, 'Integer Maecens Eget Viverra5', 'integer-maecens-eget-viverra5', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:15:18', '2025-02-08 15:15:18'),
(8, 1, 13, 'Integer Maecens Eget Viverra6', 'integer-maecens-eget-viverra6', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:17:32', '2025-02-08 15:17:32'),
(9, 1, 13, 'Integer Maecens Eget Viverra7', 'integer-maecens-eget-viverra7', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 1, '2025-02-08 15:18:01', '2025-02-08 15:18:01'),
(10, 1, 13, 'Integer Maecens Eget Viverra8', 'integer-maecens-eget-viverra8', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 0, '2025-02-08 15:20:48', '2025-02-08 15:35:31'),
(11, 1, 13, 'Integer Maecens Eget Viverra9', 'integer-maecens-eget-viverra9', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 0, '2025-02-08 15:21:16', '2025-02-08 15:33:05'),
(12, 1, 13, 'Integer Maecens Eget Viverra10', 'integer-maecens-eget-viverra10', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.', '<p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestias totam nisi perspiciatis.</p>', NULL, 192, 0, '2025-02-08 15:21:53', '2025-02-08 15:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `admin_id`, `title`, `thumbnail`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 'Client 1', 198, 1, '2025-01-31 06:52:55', '2025-02-10 15:17:40'),
(3, 1, 'Client 2', 198, 1, '2025-01-31 06:52:55', '2025-02-10 15:17:21'),
(4, 1, 'Client 3', 198, 1, '2025-02-10 15:18:01', '2025-02-10 15:18:01'),
(5, 1, 'Client 4', 198, 1, '2025-02-10 15:18:23', '2025-02-10 15:18:23'),
(6, 1, 'Client 5', 198, 1, '2025-02-10 15:19:40', '2025-02-10 15:19:40'),
(7, 1, 'Client 6', 198, 1, '2025-02-10 15:20:00', '2025-02-10 15:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `cms`
--

CREATE TABLE `cms` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `page` varchar(255) NOT NULL,
  `section` varchar(255) NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`content`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cms`
--

INSERT INTO `cms` (`id`, `admin_id`, `page`, `section`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 'contact', 'banner', '{\"status\":\"1\",\"title\":\"Banner\",\"description\":\"Connect with us and be part of a journey focused on innovation and building a sustainable future.\",\"desktopBannerImage\":\"262\",\"mobileBannerImage\":\"163\"}', '2025-01-16 09:57:06', '2025-02-12 14:05:15'),
(2, 1, 'contact', 'contactInformation', '{\"status\":\"1\",\"phone\":\"9876543210\",\"tollFreeNo\":\"1800-1800-1800\",\"email\":\"test@gmail.com\",\"cinNo\":\"121232131\"}', '2025-01-16 13:12:29', '2025-01-17 10:51:59'),
(3, 1, 'contact', 'officeInformation', '{\"corporateOfficeStatus\":\"1\",\"corporateOfficeHeading\":\"Corporate Offices\",\"corporateOfficeAddress\":\"BirlaNu Limited (formerly known as HIL Limited) 6th Floor, 25, Barakhamba Rd, Connaught Place, New Delhi, Delhi 110001\",\"corporateOfficeMapLink\":\"https:\\/\\/maps.google.com\\/\",\"corporateOfficeImage\":\"269\",\"registeredOfficeStatus\":\"1\",\"registeredOfficeHeading\":\"Registered Offices\",\"registeredOfficeAddress\":\"BirlaNu Limited (formerly known as HIL Limited) Office No 1 & 2, Level 7, SLN Terminus, SY No 133, Near Botanical Garden, Gachibowli, Hyderabad - 500032, Telangana, India\",\"registeredOfficeMapLink\":\"http:\\/\\/maps.google.com\\/\",\"registeredOfficeImage\":\"269\"}', '2025-01-17 09:41:53', '2025-02-12 15:08:59'),
(4, 1, 'contact', 'contactFormInformation', '{\"status\":\"1\",\"heading\":\"Write to us\",\"description\":\"Please fill out the form & our representative will contact you within 24hrs.\",\"contactFormImage\":\"287\"}', '2025-01-17 10:46:33', '2025-02-12 15:04:41'),
(5, 1, 'newsroom', 'banner', '{\"status\":\"1\",\"title\":\"Newsroom\",\"description\":\"Discover the latest news and media coverage from BirlaNu. Stay informed about our innovations, achievements, and industry contributions as we continue to make an impact.\",\"desktopBannerImage\":\"164\",\"mobileBannerImage\":\"163\"}', '2025-01-18 07:34:13', '2025-01-18 07:35:16'),
(6, 1, 'home', 'features', '{\"status\":\"1\",\"title1\":\"Over 7 decades of trust\",\"description1\":\"in home & building solutions industry\",\"featureImg1\":\"229\",\"title2\":\"21K+ Retail Touchpoints\",\"description2\":\"a\",\"featureImg2\":\"228\",\"title3\":\"32 State-of-the-art\",\"description3\":\"manufacturing facilities (India, Germany, and Austria)\",\"featureImg3\":\"147\",\"title4\":\"Presence in 80+ countries\",\"description4\":\"a\",\"featureImg4\":\"150\"}', '2025-01-28 10:05:59', '2025-02-12 11:46:10'),
(7, 1, 'home', 'csr', '{\"status\":\"1\",\"heading\":\"Community Engagement\",\"description\":\"BirlaNu\\u2019s CSR initiatives focus on fostering sustainable, need-based, and community-driven programs that uplift women, children, and the environment. By harnessing its global presence and dedicated employee base, BirlaNu strives to make a meaningful impact through efficient and compassionate social development activities.\",\"backgroundImage\":\"232\"}', '2025-01-28 10:10:43', '2025-02-12 11:52:59'),
(8, 1, 'home', 'about', '{\"status\":\"1\",\"heading\":\"What makes us different?\",\"sectionDescription\":\"<p>At BirlaNu, our commitment to quality and innovation fuels everything we do. Embracing a culture of inclusivity and sustainability, we create solutions that shape a better future for all. Our expertise and craftsmanship are the foundation of our lasting impact, setting us apart in the industry<\\/p>\",\"awardImage1\":\"165\",\"awardImage2\":\"230\",\"awardImage3\":\"231\",\"sections\":[{\"name\":\"Innovation\",\"description\":\"<p>With robust R&D facilities in India and Germany, 32 state-of-the-art manufacturing plants across India, Germany, and Austria, and a global distribution network reaching over 80 countries, we ensure our solutions are accessible, high-quality, and future proof. Whether in homes, commercial buildings, or infrastructure projects, our products are designed to bring spaces to life in ways that inspire and endure. Recent Developments 17 Patents Granted 8 PCT Application Granted<\\/p>\",\"sectionImage\":\"255\"},{\"name\":\"Sustainability\",\"description\":\"<p>With robust R&D facilities in India and Germany, 32 state-of-the-art manufacturing plants across India, Germany, and Austria, and a global distribution network reaching over 80 countries, we ensure our solutions are accessible, high-quality, and future proof. Whether in homes, commercial buildings, or infrastructure projects, our products are designed to bring spaces to life in ways that inspire and endure. Recent Developments 17 Patents Granted 8 PCT Application Granted<\\/p>\",\"sectionImage\":\"256\"},{\"name\":\"People@BirlaNu\",\"description\":\"<p>With robust R&D facilities in India and Germany, 32 state-of-the-art manufacturing plants across India, Germany, and Austria, and a global distribution network reaching over 80 countries, we ensure our solutions are accessible, high-quality, and future proof. Whether in homes, commercial buildings, or infrastructure projects, our products are designed to bring spaces to life in ways that inspire and endure. Recent Developments 17 Patents Granted 8 PCT Application Granted<\\/p>\",\"sectionImage\":\"257\"}]}', '2025-01-28 11:01:40', '2025-02-12 18:50:23'),
(9, 1, 'about', 'banner', '{\"status\":\"1\",\"title\":\"About us\",\"description\":null,\"desktopBannerImage\":\"270\",\"mobileBannerImage\":\"272\"}', '2025-01-28 12:03:56', '2025-02-12 14:19:39'),
(10, 1, 'about', 'whoWeAre', '{\"status\":\"1\",\"heading\":\"Who We Are?\",\"description\":\"Founded in 1946, BirlaNu Limited (formerly HIL Limited), the flagship company of the $3 billion CK Birla Group, has been redefining building material solutions for over 76 years. With a commitment to sustainability, innovation, and quality, we craft future-ready products that inspire and transform spaces.\\r\\n\\r\\nOur portfolio spans BirlaNu Pipes & Fittings, BirlaNu Construction Chemicals, and BirlaNu Putty, alongside iconic brands like Charminar and Parador. As a global leader in home and building solutions, BirlaNu integrates purpose and innovation into every offering, ensuring we meet evolving customer needs while shaping a world where spaces are alive with functionality and inspiration.\",\"images\":[{\"image\":\"273\"},{\"image\":\"274\"},{\"image\":\"276\"},{\"image\":\"280\"}]}', '2025-01-29 05:01:55', '2025-02-12 14:53:22'),
(11, 1, 'about', 'value', '{\"status\":\"1\",\"heading\":\"Our Purpose\",\"vision\":{\"heading\":\"Vision\",\"image\":\"209\",\"description\":\"To be a leading, global, innovative, and eco-friendly building and infrastructure solutions company and create sustainable value for our stakeholders.\"},\"mission\":{\"heading\":\"Mission\",\"image\":\"210\",\"description\":\"To deliver a diversified portfolio of eco-friendly products and solutions, fueled by innovation.\\r\\nTo build a strong corporate brand present across all continents.\\r\\nTo digitalize processes, end-to-end, for business excellence.\\r\\nTo be a diverse workplace that is a preferred employer.\\r\\nBirlaNu continuing to meet our highest standards of quality, corporate social responsibility, safety, health and environment.\"},\"value\":{\"heading\":\"Values\",\"image\":\"211\",\"description\":\"Accountability\\r\\nComplete ownership\\r\\nand responsibility\\r\\nof outcomes\\r\\n\\r\\nInnovation\\r\\nEmbed innovation in\\r\\norganizational processes\\r\\nat all levels\\r\\n\\r\\nIntegrity\\r\\nBeing ethical and\\r\\nhonest in our behavior\\r\\n\\r\\nRespect\\r\\nCare and respect for\\r\\nall stakeholders\\r\\n\\r\\nExcellence\\r\\nStrive to achieve highest\\r\\nstandards of performance\\r\\n\\r\\nTeamwork\\r\\nTogether we build\\r\\nthe success of ONE BirlaNu\"}}', '2025-01-29 05:55:58', '2025-02-10 16:49:22'),
(12, 1, 'about', 'companyProfile', '{\"status\":\"1\",\"heading\":\"Company Profile\",\"leadership\":{\"status\":\"1\",\"heading\":\"Leadership messages\",\"name1\":\"Mr. CK Birla\",\"designation1\":\"Chairman\",\"description1\":\"\\\"Business must be conducted with highest standards of excellence, values, respect for the environment and human health. Business is the means to develop a better society and provide care to all. BirlaNu will play its role in the infrastructure and construction sectors as a leader, shaping the future of this industry with practices and products that are eco-friendly and technologically advanced\\\"\",\"image1\":\"193\",\"name2\":\"Mr. Akshat Seth\",\"designation2\":\"MD & CEO\",\"description2\":\"\\u201cWe develop sustainable Building Solutions across a wide spectrum of applications. Our strengths are our loyal customers, committed employees and some wonderful Global Brands. With the acquisition of Parador Germany, we have widened our product basket and global reach. Together, we look at moulding BirlaNu into a leading global Building Material Solutions Brand, adding value to all sectors of our society. Together, We Build.\\u201d\",\"image2\":\"194\"},\"journey\":{\"status\":\"1\",\"heading\":\"Our Journey\",\"list\":[{\"name\":\"2021\",\"image\":\"288\",\"description\":\"dsadasas\"},{\"name\":\"2022\",\"image\":\"288\",\"description\":\"dsadasas\"},{\"name\":\"2023\",\"image\":\"288\",\"description\":\"New 2023\"},{\"name\":\"2024\",\"image\":\"288\",\"description\":\"New 2024\"},{\"name\":\"2025\",\"image\":\"288\",\"description\":\"New 2025\"},{\"name\":\"2026\",\"image\":\"288\",\"description\":\"New 2026\"}]},\"team\":{\"status\":\"1\",\"heading\":\"Team\",\"list\":[{\"name\":\"Mr. CK Birla\",\"designation\":\"Chairman\",\"image\":\"281\"},{\"name\":\"Mr. Akshat Seth\",\"designation\":\"MD & CEO\",\"image\":\"282\"},{\"name\":\"Mr. CK Birla\",\"designation\":\"Chairman\",\"image\":\"285\"},{\"name\":\"Mr. Akshat Seth\",\"designation\":\"MD & CEO\",\"image\":\"286\"},{\"name\":\"Mr. CK Birla\",\"designation\":\"Chairman\",\"image\":\"220\"},{\"name\":\"Mr. Akshat Seth\",\"designation\":\"MD & CEO\",\"image\":\"221\"}]},\"brandStory\":{\"status\":\"1\",\"heading\":\"Brand Story\",\"description\":\"Since 1946, we\\u2019ve been on a journey of continuous evolution, and today, we are proud to announce a new chapter in our legacy: HIL is now BirlaNu.\\r\\nBirlaNu marks the next step inspired by the people we serve and driven by a passion for continuous growth. Rooted in connection, creativity, and sustainability: we empower homeowners, builders, and designers to bring vision to life, crafting innovative buildings and structures that stand the test of time. As the world evolves, we remain committed to shaping spaces where life unfolds and inspiring beautiful, lasting design with our customers at the heart of everything we do. BirlaNu isn\\u2019t just a name. It\\u2019s a reflection of purpose, a promise to be the partner you trust in building the future.\",\"image\":\"213\"}}', '2025-01-29 09:56:05', '2025-02-12 15:09:21'),
(13, 1, 'blog', 'banner', '{\"status\":\"1\",\"title\":\"test\",\"description\":\"test\",\"desktopBannerImage\":\"165\",\"mobileBannerImage\":\"165\",\"commitment\":{\"status\":\"1\",\"heading\":\"Building A Sustainable Future\",\"title\":\"Committed to Lasting Change\",\"button\":\"Know More\",\"buttonLink\":\"https:\\/\\/www.facebook.com\\/\",\"description\":\"BirlaNu believes that sustainability is the key to progress. We are deeply committed to building a better future for all and contribute through a variety of initiatives focused on health and wellness, education, and community development.\",\"image\":\"165\"}}', '2025-02-08 17:28:21', '2025-02-08 17:46:40'),
(14, 1, 'investor', 'banner', '{\"status\":\"1\",\"title\":\"Investor\",\"description\":\"We leverage our legacy, cutting-edge innovations, and sustainable practices to deliver long-term returns for our stakeholders.\",\"desktopBannerImage\":\"304\",\"mobileBannerImage\":\"304\"}', '2025-02-10 16:44:01', '2025-02-13 12:22:35'),
(15, 1, 'investor', 'financialInfo', '{\"status\":\"1\",\"heading\":\"Company Profile\",\"standalone\":{\"status\":\"1\",\"heading\":\"Standalone\",\"title1\":\"3375 Cr\",\"description1\":\"Revenue from operation\",\"image1\":\"315\",\"title2\":\"3375 Cr\",\"description2\":\"Revenue from operation\",\"image2\":\"306\",\"title3\":\"3375 Cr\",\"description3\":\"Revenue from operation\",\"image3\":\"307\",\"title4\":\"3375 Cr\",\"description4\":\"PAT\",\"image4\":\"306\"},\"consolidated\":{\"status\":\"1\",\"heading\":\"Consolidated\",\"title1\":\"337 Cr\",\"description1\":\"PAT\",\"image1\":\"315\",\"title2\":\"337 Cr\",\"description2\":\"PAT\",\"image2\":\"306\",\"title3\":\"337 Cr\",\"description3\":\"PAT\",\"image3\":\"307\",\"title4\":\"337 Cr\",\"description4\":\"PAT\",\"image4\":\"309\"}}', '2025-02-10 17:32:33', '2025-02-13 14:57:07'),
(16, 1, 'investor', 'insights', '{\"status\":\"1\",\"heading\":\"Company Profile\",\"insight\":{\"title1\":\"Financials\",\"link1\":\"https:\\/\\/www.facebook.com\\/\",\"image1\":\"310\",\"title2\":\"Annual Reports\",\"link2\":\"https:\\/\\/www.facebook.com\\/\",\"image2\":\"311\",\"title3\":\"Growth Outlook\",\"link3\":\"https:\\/\\/www.facebook.com\\/\",\"image3\":\"312\"}}', '2025-02-10 18:08:56', '2025-02-13 11:51:14'),
(17, 1, 'investor', 'governance', '{\"status\":\"1\",\"heading\":\"CORPORATE GOVERNANCE & STATUTORY DISCLOSURES\"}', '2025-02-10 18:41:27', '2025-02-13 11:52:22'),
(18, 1, 'life', 'banner', '{\"status\":\"1\",\"title\":\"People@BirlaNu\",\"description\":\"Discover the latest news and media coverage from BirlaNu. Stay informed about our innovations, achievements, and industry contributions as we continue to make an impact.\",\"desktopBannerImage\":\"289\",\"mobileBannerImage\":\"163\"}', '2025-02-11 11:39:42', '2025-02-12 17:43:43'),
(19, 1, 'life', 'foundation', '{\"status\":\"1\",\"heading\":\"Building on a strong foundation\",\"insightTitle1\":\"3000+\",\"insightDescription1\":\"Employees\",\"insightImage1\":\"165\",\"insightTitle2\":\"167\",\"insightDescription2\":\"Towns with Employee Presence\",\"insightImage2\":\"165\",\"insightTitle3\":\"94\",\"insightDescription3\":\"Employees Engagement Score (GPTW 2024)\",\"insightImage3\":null,\"insightTitle4\":\"25\",\"insightDescription4\":\"Best Workplaces in Manufacturing (2024)\",\"insightImage4\":null,\"insightTitle5\":\"3000+\",\"insightDescription5\":\"Rank 12 - India\'s Best Companies to Work For\",\"insightImage5\":null,\"insightTitle6\":\"3000+\",\"insightDescription6\":\"India\'s Best Workplaces for Millennials 2024\",\"insightImage6\":null}', '2025-02-11 11:59:51', '2025-02-12 17:47:43'),
(20, 1, 'life', 'peopleAtBirulaNu', '{\"status\":\"1\",\"heading\":\"People@BirlaNu\",\"title\":\"Building the future by building the capability\",\"culture\":{\"heading\":\"Culture\",\"title\":\"Our culture reflects our commitment to transforming lives through shared values and meaningful initiatives\",\"values\":[\"7\",\"6\",\"5\",\"4\",\"1\",\"2\"],\"image\":\"287\"},\"benefits\":{\"heading\":\"Benefits\",\"title\":\"We care beyond work by prioritizing the well-being of our employees and their families\",\"values\":[\"4\",\"1\",\"2\"],\"image\":\"287\"},\"leadership\":{\"heading\":\"Leadership & Development\",\"title\":\"Maximizing human potential is an ongoing journey, tailored to different dimensions and supported by our signature programs-LEGO, LEAP and LEAD.\",\"values\":[\"5\",\"4\",\"1\"],\"image\":\"287\"},\"diversity\":{\"heading\":\"Diversity & Inclusion\",\"title\":\"We embrace diversity and foster an inclusive workplace where everyone feels valued.\",\"values\":[\"7\",\"6\",\"4\",\"1\",\"2\"],\"image\":\"287\"}}', '2025-02-11 13:07:22', '2025-02-12 20:36:54'),
(21, 1, 'life', 'employees', '{\"status\":\"1\",\"heading\":\"Employee Speak\",\"buttonName\":\"View Opening\",\"buttonLink\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\",\"employees\":[{\"title\":\"Employee 1\",\"video\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\"},{\"title\":\"Employee 2\",\"video\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\"},{\"title\":\"Employee 3\",\"video\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\"},{\"title\":\"Employee 4\",\"video\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\"}]}', '2025-02-11 14:43:35', '2025-02-12 21:27:12'),
(22, 1, 'csr', 'banner', '{\"status\":\"1\",\"title\":\"Community engagement\",\"description\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.\",\"desktopBannerImage\":\"289\",\"mobileBannerImage\":\"289\"}', '2025-02-11 17:32:38', '2025-02-13 10:50:28'),
(23, 1, 'csr', 'about', '{\"status\":\"1\",\"title\":\"What is Lorem Ipsum?\",\"description\":\"<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.\\r\\n<\\/p>\\r\\n<p>It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum\\r\\n<\\/p>\\r\\n<p>The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy.<\\/p>\",\"aboutImage\":\"296\",\"section\":{\"left\":{\"title\":\"26,600+\",\"description\":\"Direct beneficiaries\",\"image\":\"297\"},\"right\":{\"title\":\"\\u20b94 Crore\",\"description\":\"Annual CSR expenditure\",\"image\":\"298\"}},\"lastDescription\":\"<p>Driving sustainable development and empowering communities is an integral aspect of BirlaNu\\u2019s philosophy. Our CSR initiatives focus on various areas such as education, healthcare, and community building to uplift the underserved and create a lasting change.<\\/p>\\r\\n<p>We partner with esteemed organisations such as the Live Love Laugh Foundation (LLL), Child Rights and You (CRY), Child Survival India (CSI), and the LV Prasad Eye Institute. These partnerships amplify our efforts, enabling us to reach more people and build a better world for all.<\\/p>\"}', '2025-02-11 17:43:55', '2025-02-13 10:59:33'),
(24, 1, 'csr', 'health', '{\"status\":\"1\",\"heading\":\"Health and Wellness\",\"sections\":{\"one\":{\"heading\":\"Mobile Medical Unit in Chennai\",\"image\":\"302\",\"description\":\"<p>In collaboration with Child Survival India, our mobile medical unit provides free healthcare services in rural areas. By offering outpatient services, free medication, and health awareness sessions, we are enabling early detection and treatment of medical conditions, improving overall well-being in underserved communities.<\\/p>\",\"number1\":\"1,447\",\"subtitle1\":\"direct beneficiaries\",\"number2\":null,\"subtitle2\":null},\"two\":{\"heading\":\"Live Love Laugh \\u2013 Rural Mental Health Program\",\"image\":\"303\",\"description\":\"<p>Our rural mental health program, in partnership with the Live Love Laugh Foundation, offers psychiatric treatment, rehabilitation, and mental health awareness. This initiative has led to improved mental well-being, self-sufficiency, and financial independence for beneficiaries across six rural locations in India.<\\/p>\",\"number1\":\"4,553\",\"subtitle1\":\"direct beneficiaries\",\"number2\":\"9,106\",\"subtitle2\":\"indirect beneficiaries (caregivers)\"},\"three\":{\"heading\":\"Menstrual Health Initiative in Chennai\",\"image\":\"301\",\"description\":\"<P>Addressing menstrual health and hygiene, this initiative focuses on breaking cultural taboos through education and hygiene kit distribution. Adolescent girls gain awareness about personal hygiene and nutrition, contributing to their overall well-being.<\\/p>\",\"number1\":\"1,002\",\"subtitle1\":\"adolescent girls benefited\",\"number2\":null,\"subtitle2\":null}}}', '2025-02-11 18:00:20', '2025-02-13 11:18:32'),
(25, 1, 'csr', 'community', '{\"status\":\"1\",\"heading\":\"Education and Community Development\",\"sections\":{\"one\":{\"heading\":\"Education Initiatives by Child Rights and You (CRY)\",\"image\":\"313\",\"description\":\"<p>Our partnership with CRY focuses on increasing student retention in schools through education support, digital centres, and sports programs.<\\/p>\",\"number\":\"3,770\",\"subtitle\":\"students benefited\"},\"two\":{\"heading\":\"Eye Care Initiatives by LV Prasad Eye Institute\",\"image\":\"314\",\"description\":\"<p>Our collaboration with the LV Prasad Eye Institute provides eye examinations and surgeries for economically disadvantaged patients.<\\/p>\",\"number\":\"4,349\",\"subtitle\":\"total beneficiaries\"}}}', '2025-02-11 18:42:36', '2025-02-13 12:00:59');

-- --------------------------------------------------------

--
-- Table structure for table `committee`
--

CREATE TABLE `committee` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `department` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `position` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `din` varchar(255) DEFAULT NULL,
  `shortDescription` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` int(11) NOT NULL,
  `displayOrder` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `committee`
--

INSERT INTO `committee` (`id`, `admin_id`, `department`, `name`, `slug`, `position`, `designation`, `din`, `shortDescription`, `description`, `thumbnail`, `isActive`, `displayOrder`, `created_at`, `updated_at`) VALUES
(2, 1, 2, 'CK Birla', 'ck-birla', 'Chairman', 'Non-executive Director', '1', 'CK Birla is the Chairman and Non-Executive Director of the Company. He is the Chairman and Board member of various other CK Birla Group companies. The Group operates in three industry clusters: technology & automotive, home & building solutions, and healthcare & education. He is a keen philanthropist committed to social development in India, the advancement of science and technology, art, and culture. His other directorships include:', '<ul>\r\n	<li>Orient Paper & Industries Limited, Non-executive Chairman</li>\r\n	<li>Orient Cement Limited, Non-executive Chairman</li>\r\n	<li>National Engineering Industries Limited, Non-executive Chairman</li>\r\n	<li>AVTEC Limited, Non-executive Director</li>\r\n	<li>Birla Brothers Private Limited, Non-executive Chairman</li>\r\n	<li>Orient Electric Limited, Non-executive Chairman</li>\r\n	<li>Neosym Industry Limited, Non-executive Chairman</li>\r\n	<li>Birlasoft Limited, Non-executive Director</li>\r\n	<li>Birla Soft Inc. U.S.A, Director</li>\r\n	<li>Birlasoft (U.K.) Ltd., London, Director</li>\r\n	<li>ASSAG, Switzerland, Director</li>\r\n</ul>', 325, 1, 1, '2025-02-13 17:30:37', '2025-02-13 17:53:46'),
(3, 1, 2, 'CK Birla2', 'ck-birla2', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 2, '2025-02-13 17:48:24', '2025-02-13 17:57:01'),
(4, 1, 2, 'CK Birla3', 'ck-birla3', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 3, '2025-02-13 17:54:43', '2025-02-13 17:54:43'),
(5, 1, 2, 'CK Birla4', 'ck-birla4', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 4, '2025-02-13 17:55:17', '2025-02-13 17:55:17'),
(6, 1, 2, 'CK Birla5', 'ck-birla5', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 5, '2025-02-13 17:55:47', '2025-02-13 17:55:47'),
(7, 1, 2, 'CK Birla6', 'ck-birla6', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 6, '2025-02-13 17:56:25', '2025-02-13 17:56:25'),
(8, 1, 2, 'CK Birla7', 'ck-birla7', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 7, '2025-02-13 17:57:35', '2025-02-13 17:57:35'),
(9, 1, 2, 'CK Birla8', 'ck-birla8', 'Chairman', 'Non-executive Director', '00118473', NULL, NULL, 325, 1, 8, '2025-02-13 17:58:10', '2025-02-13 17:58:10'),
(10, 1, 3, 'Sunil Bhumralkar', 'sunil-bhumralkar', 'Chairman', 'Independent Director', '1', NULL, NULL, 325, 1, 1, '2025-02-13 18:10:21', '2025-02-13 18:10:21'),
(11, 1, 3, 'Desh Deepak Khetrapal', 'desh-deepak-khetrapal', 'Non-Independent Director', 'Non-Independent Director', '2', NULL, NULL, 325, 1, 2, '2025-02-13 18:11:47', '2025-02-13 18:11:47'),
(12, 1, 3, 'Dr. Arvind Sahay', 'dr-arvind-sahay', 'Independent Director', 'Independent Director', '3', NULL, NULL, 325, 1, 3, '2025-02-13 18:37:35', '2025-02-13 18:37:35'),
(13, 1, 3, 'Nidhi Killawala', 'nidhi-killawala', 'Independent Director', 'Independent Director', '4', NULL, NULL, 325, 1, 4, '2025-02-13 18:38:12', '2025-02-13 18:38:26'),
(14, 1, 3, 'Janat Shah', 'janat-shah', 'Independent Director', 'Independent Director', '5', NULL, NULL, 325, 1, 5, '2025-02-13 18:38:57', '2025-02-13 18:38:57'),
(15, 1, 4, 'Sunil Bhumralkar1', 'sunil-bhumralkar1', 'Chairman', 'Independent Director', '1', NULL, NULL, 325, 1, 1, '2025-02-13 18:45:24', '2025-02-13 18:45:24'),
(16, 1, 4, 'Desh Deepak Khetrapal2', 'desh-deepak-khetrapal2', 'Non-Independent', 'Director', '2', NULL, NULL, 325, 1, 2, '2025-02-13 18:46:16', '2025-02-13 18:46:16'),
(17, 1, 4, 'Dr. Arvind Sahay3', 'dr-arvind-sahay3', 'Independent Director', 'Independent Director', '3', NULL, NULL, 325, 1, 3, '2025-02-13 18:48:10', '2025-02-13 18:48:10'),
(18, 1, 4, 'Nidhi Killawala4', 'nidhi-killawala4', 'Independent Director', 'Independent Director', '4', NULL, NULL, 325, 1, 4, '2025-02-13 18:48:46', '2025-02-13 18:48:46'),
(19, 1, 4, 'Janat Shah5', 'janat-shah5', 'Independent Director', 'Independent Director', '5', NULL, NULL, 325, 1, 5, '2025-02-13 18:49:21', '2025-02-13 18:49:21'),
(20, 1, 5, 'Sunil Bhumralkar5', 'sunil-bhumralkar5', 'Chairman', 'Independent Director', '1', NULL, NULL, 325, 1, 1, '2025-02-13 18:51:15', '2025-02-13 18:51:15'),
(21, 1, 6, 'Desh Deepak Khetrapal3', 'desh-deepak-khetrapal3', 'Non-Independent', 'Director', '1', NULL, NULL, 325, 1, 1, '2025-02-13 18:52:22', '2025-02-13 18:52:22'),
(22, 1, 7, 'Dr. Arvind Sahay1', 'dr-arvind-sahay1', 'Independent Director', 'Independent Director', '1', NULL, NULL, 325, 1, 1, '2025-02-13 18:52:56', '2025-02-13 18:52:56');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(510) NOT NULL,
  `email` varchar(510) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `enquiryType` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone`, `enquiryType`, `message`, `created_at`, `updated_at`) VALUES
(6, 'Alfaiz', 'alfaiz@gmail.com', '+919876543210', 'sdada', 'dasda', '2025-02-12 03:20:00', '2025-02-12 03:20:00'),
(7, 'Alfaiz', 'alfaiz@gmail.com', '+919876543210', 'sdada', 'dasda', '2025-02-12 03:20:03', '2025-02-12 03:20:03'),
(12, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', 'how can i get data', 'how can i get data', '2025-02-12 12:15:02', '2025-02-12 12:15:02'),
(13, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', '3', 'hi i am here', '2025-02-12 12:57:58', '2025-02-12 12:57:58'),
(14, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', '1', 'ypoo how are you', '2025-02-12 12:59:24', '2025-02-12 12:59:24'),
(15, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', '1', 'nasjkcnsjakbcjkas', '2025-02-12 13:00:28', '2025-02-12 13:00:28'),
(16, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', '2', 'now final check initialize', '2025-02-12 13:07:49', '2025-02-12 13:07:49'),
(17, 'Syed Farman Ali', 'syedfarman8401@gmail.com', '7618574501', '3', 'let move next session', '2025-02-12 13:11:55', '2025-02-12 13:11:55');

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `isActive` int(11) NOT NULL,
  `displayOrder` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `admin_id`, `title`, `slug`, `isActive`, `displayOrder`, `created_at`, `updated_at`) VALUES
(2, 1, 'Board of Directors', 'board-of-directors', 1, 1, '2025-02-03 07:42:09', '2025-02-03 07:42:09'),
(3, 1, 'Audit Committee', 'audit-committee', 1, 2, '2025-02-03 07:42:28', '2025-02-03 07:42:28'),
(4, 1, 'Stakeholders Relationship Committee', 'stakeholders-relationship-committee', 1, 3, '2025-02-13 18:43:40', '2025-02-13 18:43:40'),
(5, 1, 'Nomination & Remuneration Cum Compensation Committee', 'nomination-remuneration-cum-compensation-committee', 1, 3, '2025-02-13 18:46:43', '2025-02-13 18:46:43'),
(6, 1, 'Corporate Social Responsibility Committee', 'corporate-social-responsibility-committee', 1, 4, '2025-02-13 18:46:59', '2025-02-13 18:46:59'),
(7, 1, 'Risk Management Committee', 'risk-management-committee', 1, 5, '2025-02-13 18:47:10', '2025-02-13 18:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `governance`
--

CREATE TABLE `governance` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` int(11) NOT NULL,
  `page` varchar(255) NOT NULL,
  `link` text NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `governance`
--

INSERT INTO `governance` (`id`, `admin_id`, `title`, `category`, `page`, `link`, `isActive`, `created_at`, `updated_at`) VALUES
(8, 1, 'Investors’/Analysts’ Meet', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:09:45', '2025-02-13 12:12:05'),
(9, 1, 'Postal Ballot', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:13:03', '2025-02-13 12:13:03'),
(10, 1, 'Shareholding Pattern', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:13:33', '2025-02-13 12:13:33'),
(11, 1, 'Annual Return', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:14:06', '2025-02-13 12:14:06'),
(12, 1, 'Stock Exchange Disclosures', 9, 'committee', 'Annual Return', 1, '2025-02-13 12:14:33', '2025-02-13 12:14:33'),
(13, 1, 'Subsidiary Financials', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:14:59', '2025-02-13 12:14:59'),
(14, 1, 'Credit Rating', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:15:14', '2025-02-13 12:15:14'),
(15, 1, 'Contact Details of KMPs', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:15:38', '2025-02-13 12:15:38'),
(16, 1, 'Board Meeting', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:16:12', '2025-02-13 12:16:12'),
(17, 1, 'Codes and Policies', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:16:29', '2025-02-13 12:16:29'),
(18, 1, 'Familiarization Program', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:16:52', '2025-02-13 12:16:52'),
(19, 1, 'Annual General Meetings', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:17:08', '2025-02-13 12:17:08'),
(20, 1, 'Terms & Conditions of Appointment of IDs', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:17:26', '2025-02-13 12:17:26'),
(21, 1, 'Secretarial Compliance Reports', 9, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:17:46', '2025-02-13 12:17:46'),
(22, 1, 'Investors/ Analyst Meet', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:31:44', '2025-02-13 12:31:44'),
(23, 1, 'Postel Ballet', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:32:00', '2025-02-13 12:32:00'),
(24, 1, 'Shareholding Pattern', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:32:13', '2025-02-13 12:32:13'),
(25, 1, 'Annual Return', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:32:30', '2025-02-13 12:32:30'),
(26, 1, 'Stock Exchange Disclosures', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:32:45', '2025-02-13 12:32:45'),
(27, 1, 'Subsidiary Financials', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:33:02', '2025-02-13 12:33:02'),
(28, 1, 'Credit Rating', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:33:19', '2025-02-13 12:33:19'),
(29, 1, 'Contact Details of KMPs', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:33:35', '2025-02-13 12:33:35'),
(30, 1, 'Board Meeting', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:34:01', '2025-02-13 12:34:01'),
(31, 1, 'Codes and Policies', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:34:19', '2025-02-13 12:34:19'),
(32, 1, 'Familiarization Program', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:34:43', '2025-02-13 12:34:43'),
(33, 1, 'Annual General Meetings', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:34:58', '2025-02-13 12:34:58'),
(34, 1, 'Terms & Conditions of Appointment of IDs', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:35:22', '2025-02-13 12:35:22'),
(35, 1, 'Secretarial Compliance Report', 8, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:35:36', '2025-02-13 12:35:36'),
(36, 1, 'Investors/ Analyst Meet', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:36:29', '2025-02-13 12:36:29'),
(37, 1, 'Postel Ballet', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:36:43', '2025-02-13 12:36:43'),
(38, 1, 'Shareholding Pattern', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:36:56', '2025-02-13 12:36:56'),
(39, 1, 'Annual Return', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:37:13', '2025-02-13 12:37:13'),
(40, 1, 'Stock Exchange Disclosures', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:37:26', '2025-02-13 12:37:26'),
(41, 1, 'Subsidiary Financials', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:37:38', '2025-02-13 12:37:38'),
(42, 1, 'Credit Rating', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:38:00', '2025-02-13 12:38:00'),
(43, 1, 'Contact Details of KMPs', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:38:18', '2025-02-13 12:38:18'),
(44, 1, 'Board Meeting', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:38:29', '2025-02-13 12:38:29'),
(45, 1, 'Codes and Policies', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:38:46', '2025-02-13 12:38:46'),
(46, 1, 'Familiarization Program', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:39:04', '2025-02-13 12:39:04'),
(47, 1, 'Annual General Meetings', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:39:20', '2025-02-13 12:39:20'),
(48, 1, 'Terms & Conditions of Appointment of IDs', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:40:00', '2025-02-13 12:40:00'),
(49, 1, 'Secretarial Compliance Report', 7, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:40:13', '2025-02-13 12:40:13'),
(50, 1, 'Investors/ Analyst Meet', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:41:22', '2025-02-13 12:41:22'),
(51, 1, 'Postel Ballet', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:41:45', '2025-02-13 12:41:45'),
(52, 1, 'Shareholding Pattern', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:42:55', '2025-02-13 12:44:14'),
(53, 1, 'Annual Return', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:43:55', '2025-02-13 12:43:55'),
(54, 1, 'Stock Exchange Disclosures', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:44:41', '2025-02-13 12:44:41'),
(55, 1, 'Subsidiary Financials', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:45:34', '2025-02-13 12:45:34'),
(56, 1, 'Credit Rating', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:45:49', '2025-02-13 12:45:49'),
(57, 1, 'Contact Details of KMPs', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:46:12', '2025-02-13 12:46:12'),
(58, 1, 'Board Meeting', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:46:36', '2025-02-13 12:46:36'),
(59, 1, 'Codes and Policies', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:46:50', '2025-02-13 12:46:50'),
(60, 1, 'Familiarization Program', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:47:10', '2025-02-13 12:47:10'),
(61, 1, 'Annual General Meetings', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:47:27', '2025-02-13 12:47:27'),
(62, 1, 'Terms & Conditions of Appointment of IDs', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:47:56', '2025-02-13 12:47:56'),
(63, 1, 'Secretarial Compliance Report', 10, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:48:22', '2025-02-13 12:48:22'),
(64, 1, 'Investors/ Analyst Meet', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:49:02', '2025-02-13 12:49:02'),
(65, 1, 'Postel Ballet', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:49:22', '2025-02-13 12:49:22'),
(66, 1, 'Shareholding Pattern', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:49:37', '2025-02-13 12:49:37'),
(67, 1, 'Annual Return', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:49:55', '2025-02-13 12:49:55'),
(68, 1, 'Stock Exchange Disclosures', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:50:17', '2025-02-13 12:50:17'),
(69, 1, 'Subsidiary Financials', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:50:36', '2025-02-13 12:50:36'),
(70, 1, 'Credit Rating', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:50:54', '2025-02-13 12:50:54'),
(71, 1, 'Contact Details of KMPs', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:51:07', '2025-02-13 12:51:07'),
(72, 1, 'Board Meeting', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:51:26', '2025-02-13 12:51:26'),
(73, 1, 'Codes and Policies', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:51:41', '2025-02-13 12:51:41'),
(74, 1, 'Familiarization Program', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:51:53', '2025-02-13 12:51:53'),
(75, 1, 'Annual General Meetings', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:52:10', '2025-02-13 12:52:10'),
(76, 1, 'Terms & Conditions of Appointment of IDs', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:52:26', '2025-02-13 12:52:26'),
(77, 1, 'Secretarial Compliance Report', 11, 'committee', 'https://www.facebook.com/', 1, '2025-02-13 12:52:42', '2025-02-13 12:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `governanceCategory`
--

CREATE TABLE `governanceCategory` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `governanceCategory`
--

INSERT INTO `governanceCategory` (`id`, `admin_id`, `title`, `isActive`, `created_at`, `updated_at`) VALUES
(7, 1, 'Corporate Overview', 1, '2025-02-13 12:06:38', '2025-02-13 12:06:38'),
(8, 1, 'Board of Directors & its Committees', 1, '2025-02-13 12:06:54', '2025-02-13 12:06:54'),
(9, 1, 'Disclosures Under Regulation 46', 1, '2025-02-13 12:07:13', '2025-02-13 12:07:13'),
(10, 1, 'Other Disclosures', 1, '2025-02-13 12:07:37', '2025-02-13 12:07:37'),
(11, 1, 'Investor Contact', 1, '2025-02-13 12:07:50', '2025-02-13 12:07:50');

-- --------------------------------------------------------

--
-- Table structure for table `homepage`
--

CREATE TABLE `homepage` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`features`)),
  `mission` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`mission`)),
  `customerStories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`customerStories`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage`
--

INSERT INTO `homepage` (`id`, `admin_id`, `features`, `mission`, `customerStories`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"status\":\"1\",\"title1\":\"Title 1\",\"description1\":\"manufacturing facilities (India, Germany, and Austria)\",\"featureImg1\":\"147\",\"title2\":\"21K+ Retail Touchpoints\",\"description2\":\"Presence in 80+ countries\",\"featureImg2\":\"150\",\"title3\":\"Over 7 decades of trust\",\"description3\":\"in home & building solutions industry\",\"featureImg3\":\"151\",\"title4\":\"Lorem Ipsum is simply\",\"description4\":\"dummy text of the printing and typesetting industry.\",\"featureImg4\":\"152\"}', '{\"status\":\"1\",\"heading\":\"BUILDING A SUSTAINABLE FUTURE\",\"title\":\"Committed to Lasting Change\",\"description\":\"BirlaNu believes that sustainability is the key to progress. We are deeply committed to building a better future for all and contribute through a variety of initiatives focused on health and wellness, education, and community development.\",\"buttonName\":\"KNOW MORE\",\"buttonUrl\":\"#\",\"backgroundImage\":\"153\"}', '{\"heading\":\"WHAT OUR CUSTOMERS SAY\",\"status\":\"1\",\"stories\":[{\"name\":\"A. Jagan Mohan Reddy\",\"designation\":\"Sneha Farms Pvt. Ltd.\",\"videoUrl\":\"<iframe width=\\\"840\\\" height=\\\"400\\\" src=\\\"https:\\/\\/www.youtube.com\\/embed\\/m05MY8zvYV0\\\" title=\\\"Birla Aerocon Panels |Architect Testimonial  |Prateek Deshmukh- Prashanth Deshmukh Associates | Pune\\\" frameborder=\\\"0\\\" allow=\\\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\\\" referrerpolicy=\\\"strict-origin-when-cross-origin\\\" allowfullscreen><\\/iframe>\",\"customerImage\":\"154\"}]}', '2024-10-24 12:06:33', '2024-10-29 06:04:59');

-- --------------------------------------------------------

--
-- Table structure for table `investorContact`
--

CREATE TABLE `investorContact` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(1020) NOT NULL,
  `section1` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `section2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `section3` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `investorContact`
--

INSERT INTO `investorContact` (`id`, `admin_id`, `title`, `slug`, `section1`, `section2`, `section3`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, '2024-Investor Contact', '2024-investor-contact', '{\"heading\":\"Contact details for shareholders and to register shareholder\'s grievances\",\"investors\":[\"2\",\"3\"],\"status\":\"1\"}', '{\"status\":\"1\",\"left\":{\"description\":\"<p>To access the online<br \\/>\\r\\nDispute Resolution platform,<br \\/>\\r\\nplease click here<\\/p>\"},\"right\":{\"title\":\"Register and Share Transfer Agent Venture Capital and Corporate Investments Private Limited\",\"address\":\"\\\"AURUM\\\", 4th & 5th Floor, Plot No.57, Jayabheri Enclave Phase-2, Gachibowli, Hyderabad - 500032\",\"phone\":\"+91-011-42092100, 8977754654\",\"email\":\"birlanu@hil.in\"}}', '{\"status\":\"1\",\"heading\":\"Contact details for Institutional Investors\",\"investors\":[\"3\"]}', 1, '2025-02-13 16:15:13', '2025-02-13 16:39:38');

-- --------------------------------------------------------

--
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `address` varchar(700) NOT NULL,
  `thumbnail` int(11) DEFAULT NULL,
  `phone1` varchar(255) NOT NULL,
  `phone2` varchar(255) DEFAULT NULL,
  `email1` varchar(255) NOT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `investors`
--

INSERT INTO `investors` (`id`, `admin_id`, `name`, `designation`, `address`, `thumbnail`, `phone1`, `phone2`, `email1`, `email2`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 'Alfaiz', 'CEO', 'Delhi', 324, '9876543210', '9876543211', 'alfaiz@gmail.com', 'alfaiz@codzio.com', 1, '2025-02-05 06:35:39', '2025-02-13 16:51:45'),
(3, 1, 'Faizan', 'Coder', 'Agra', 324, '9876543211', '9876543212', 'testing@gmail.com', 'testing@codzio.com', 1, '2025-02-05 06:35:39', '2025-02-13 16:51:15');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `original_name` text NOT NULL,
  `new_name` text NOT NULL,
  `ext` varchar(255) NOT NULL,
  `path` text NOT NULL,
  `year` int(11) NOT NULL,
  `month` int(11) NOT NULL,
  `date` int(11) NOT NULL,
  `alt` text DEFAULT NULL,
  `size` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `admin_id`, `original_name`, `new_name`, `ext`, `path`, `year`, `month`, `date`, `alt`, `size`, `created_at`, `updated_at`) VALUES
(20, 1, 'auth-bg', 'auth-bg', 'png', 'media/2023/11/21/auth-bg.png', 2023, 11, 21, 'auth-bg', '7854', '2023-11-21 10:46:25', '2023-11-21 10:46:25'),
(147, 1, 'state1', 'state1', 'png', 'media/2024/10/24/state1.png', 2024, 10, 24, 'state1', '3698', '2024-10-24 10:20:16', '2024-10-24 10:20:16'),
(148, 1, 'home-logo-left', 'home-logo-left', 'png', 'media/2024/10/29/home-logo-left.png', 2024, 10, 29, 'home-logo-left', '4674', '2024-10-29 05:50:37', '2024-10-29 05:50:37'),
(150, 1, 'state2', 'state2', 'png', 'media/2024/10/29/state2.png', 2024, 10, 29, 'state2', '3320', '2024-10-29 06:01:25', '2024-10-29 06:01:25'),
(151, 1, 'state3', 'state3', 'png', 'media/2024/10/29/state3.png', 2024, 10, 29, 'state3', '7530', '2024-10-29 06:01:28', '2024-10-29 06:01:28'),
(152, 1, 'state4', 'state4', 'png', 'media/2024/10/29/state4.png', 2024, 10, 29, 'state4', '9513', '2024-10-29 06:01:29', '2024-10-29 06:01:29'),
(153, 1, 'building-sec-img', 'building-sec-img', 'png', 'media/2024/10/29/building-sec-img.png', 2024, 10, 29, 'building-sec-img', '1419098', '2024-10-29 06:03:47', '2024-10-29 06:03:47'),
(154, 1, 'video-profile-img2', 'video-profile-img2', 'png', 'media/2024/10/29/video-profile-img2.png', 2024, 10, 29, 'video-profile-img2', '25674', '2024-10-29 06:04:56', '2024-10-29 06:04:56'),
(163, 1, 'solution6', 'solution6', 'jpg', 'media/2024/10/29/solution6.jpg', 2024, 10, 29, 'solution6', '21416', '2024-10-29 11:33:57', '2024-10-29 11:33:57'),
(164, 1, 'solution1', 'solution1', 'png', 'media/2024/10/29/solution1.png', 2024, 10, 29, 'solution1', '31613', '2024-10-29 11:37:46', '2024-10-29 11:37:46'),
(165, 1, 'award-img1', 'award-img1', 'png', 'media/2024/11/11/award-img1.png', 2024, 11, 11, 'award-img1', '92620', '2024-11-11 12:51:43', '2024-11-11 12:51:43'),
(166, 1, 'Itel-tasks-26-11-2024', 'itel-tasks-26-11-2024', 'pdf', 'media/2025/01/18/itel-tasks-26-11-2024.pdf', 2025, 1, 18, 'Itel-tasks-26-11-2024', '39106', '2025-01-18 05:52:53', '2025-01-18 05:52:53'),
(168, 1, 'HomeProjectImg1', 'homeprojectimg1', 'png', 'media/2025/02/06/homeprojectimg1.png', 2025, 2, 6, 'HomeProjectImg1', '50207', '2025-02-06 13:02:46', '2025-02-06 13:02:46'),
(169, 1, 'HomeProjectImg2', 'homeprojectimg2', 'png', 'media/2025/02/06/homeprojectimg2.png', 2025, 2, 6, 'HomeProjectImg2', '98498', '2025-02-06 13:05:34', '2025-02-06 13:05:34'),
(170, 1, 'HomeProjectImg3', 'homeprojectimg3', 'png', 'media/2025/02/06/homeprojectimg3.png', 2025, 2, 6, 'HomeProjectImg3', '38816', '2025-02-06 13:06:52', '2025-02-06 13:06:52'),
(171, 1, 'award-img2', 'award-img2', 'png', 'media/2025/02/06/award-img2.png', 2025, 2, 6, 'award-img2', '20534', '2025-02-06 15:06:07', '2025-02-06 15:06:07'),
(172, 1, 'award-img3', 'award-img3', 'png', 'media/2025/02/06/award-img3.png', 2025, 2, 6, 'award-img3', '35568', '2025-02-06 15:06:24', '2025-02-06 15:06:24'),
(173, 1, 'web-img', 'web-img', 'png', 'media/2025/02/06/web-img.png', 2025, 2, 6, 'web-img', '55955', '2025-02-06 15:08:19', '2025-02-06 15:08:19'),
(174, 1, 'state1', 'state1', 'png', 'media/2025/02/06/state1.png', 2025, 2, 6, 'state1', '1360', '2025-02-06 15:11:39', '2025-02-06 15:11:39'),
(175, 1, 'state2', 'state2', 'png', 'media/2025/02/06/state2.png', 2025, 2, 6, 'state2', '521', '2025-02-06 15:12:31', '2025-02-06 15:12:31'),
(176, 1, 'solution2', 'solution2', 'png', 'media/2025/02/06/solution2.png', 2025, 2, 6, 'solution2', '15243', '2025-02-06 15:24:27', '2025-02-06 15:24:27'),
(177, 1, 'solution3', 'solution3', 'png', 'media/2025/02/06/solution3.png', 2025, 2, 6, 'solution3', '72799', '2025-02-06 15:26:22', '2025-02-06 15:26:22'),
(178, 1, 'solution4', 'solution4', 'png', 'media/2025/02/06/solution4.png', 2025, 2, 6, 'solution4', '26270', '2025-02-06 15:30:45', '2025-02-06 15:30:45'),
(179, 1, 'solution5', 'solution5', 'png', 'media/2025/02/06/solution5.png', 2025, 2, 6, 'solution5', '5531', '2025-02-06 15:34:13', '2025-02-06 15:34:13'),
(180, 1, 'newsletter-left-img', 'newsletter-left-img', 'png', 'media/2025/02/06/newsletter-left-img.png', 2025, 2, 6, 'newsletter-left-img', '59506', '2025-02-06 15:43:15', '2025-02-06 15:43:15'),
(181, 1, 'newsletter-right-img2', 'newsletter-right-img2', 'png', 'media/2025/02/06/newsletter-right-img2.png', 2025, 2, 6, 'newsletter-right-img2', '11096', '2025-02-06 15:57:09', '2025-02-06 15:57:09'),
(182, 1, 'newsletter-right-img1', 'newsletter-right-img1', 'png', 'media/2025/02/06/newsletter-right-img1.png', 2025, 2, 6, 'newsletter-right-img1', '1605', '2025-02-06 15:58:14', '2025-02-06 15:58:14'),
(183, 1, 'newsletter-right-img3', 'newsletter-right-img3', 'png', 'media/2025/02/06/newsletter-right-img3.png', 2025, 2, 6, 'newsletter-right-img3', '19597', '2025-02-06 16:01:51', '2025-02-06 16:01:51'),
(184, 1, 'home-banner-mobile-img', 'home-banner-mobile-img', 'png', 'media/2025/02/06/home-banner-mobile-img.png', 2025, 2, 6, 'home-banner-mobile-img', '73093', '2025-02-06 16:31:07', '2025-02-06 16:31:07'),
(185, 1, 'home-banner', 'home-banner', 'png', 'media/2025/02/06/home-banner.png', 2025, 2, 6, 'home-banner', '359322', '2025-02-06 17:27:20', '2025-02-06 17:27:20'),
(186, 1, 'about-us-banner', 'about-us-banner', 'png', 'media/2025/02/07/about-us-banner.png', 2025, 2, 7, 'about-us-banner', '651377', '2025-02-07 17:40:10', '2025-02-07 17:40:10'),
(187, 1, 'about-us-mobile-img', 'about-us-mobile-img', 'png', 'media/2025/02/07/about-us-mobile-img.png', 2025, 2, 7, 'about-us-mobile-img', '68915', '2025-02-07 17:40:43', '2025-02-07 17:40:43'),
(188, 1, 'who-we-are-slider3', 'who-we-are-slider3', 'png', 'media/2025/02/07/who-we-are-slider3.png', 2025, 2, 7, 'who-we-are-slider3', '26304', '2025-02-07 18:05:36', '2025-02-07 18:05:36'),
(189, 1, 'who-we-are-slider2', 'who-we-are-slider2', 'png', 'media/2025/02/07/who-we-are-slider2.png', 2025, 2, 7, 'who-we-are-slider2', '158790', '2025-02-07 18:06:49', '2025-02-07 18:06:49'),
(190, 1, 'who-we-are-slider2', 'who-we-are-slider2-1', 'png', 'media/2025/02/07/who-we-are-slider2-1.png', 2025, 2, 7, 'who-we-are-slider2', '158790', '2025-02-07 18:07:15', '2025-02-07 18:07:15'),
(191, 1, 'who-we-are-slider1', 'who-we-are-slider1', 'png', 'media/2025/02/07/who-we-are-slider1.png', 2025, 2, 7, 'who-we-are-slider1', '16821', '2025-02-07 18:07:58', '2025-02-07 18:07:58'),
(192, 1, 'core-img', 'core-img', 'png', 'media/2025/02/08/core-img.png', 2025, 2, 8, 'core-img', '143413', '2025-02-08 12:14:54', '2025-02-08 12:14:54'),
(193, 1, 'company-profile1', 'company-profile1', 'png', 'media/2025/02/08/company-profile1.png', 2025, 2, 8, 'company-profile1', '31049', '2025-02-08 12:59:45', '2025-02-08 12:59:45'),
(194, 1, 'company-profile2', 'company-profile2', 'png', 'media/2025/02/08/company-profile2.png', 2025, 2, 8, 'company-profile2', '39138', '2025-02-08 13:00:12', '2025-02-08 13:00:12'),
(195, 1, 'video-profile-img2', 'video-profile-img2', 'png', 'media/2025/02/10/video-profile-img2.png', 2025, 2, 10, 'video-profile-img2', '6844', '2025-02-10 14:01:20', '2025-02-10 14:01:20'),
(196, 1, 'category-banner', 'category-banner', 'png', 'media/2025/02/10/category-banner.png', 2025, 2, 10, 'category-banner', '352157', '2025-02-10 15:10:12', '2025-02-10 15:10:12'),
(197, 1, 'video-profile-img1', 'video-profile-img1', 'png', 'media/2025/02/10/video-profile-img1.png', 2025, 2, 10, 'video-profile-img1', '7761', '2025-02-10 15:13:18', '2025-02-10 15:13:18'),
(198, 1, 'key-client-img', 'key-client-img', 'png', 'media/2025/02/10/key-client-img.png', 2025, 2, 10, 'key-client-img', '2558', '2025-02-10 15:17:13', '2025-02-10 15:17:13'),
(199, 1, 'offering1', 'offering1', 'png', 'media/2025/02/10/offering1.png', 2025, 2, 10, 'offering1', '42139', '2025-02-10 15:24:02', '2025-02-10 15:24:02'),
(200, 1, 'offering2', 'offering2', 'png', 'media/2025/02/10/offering2.png', 2025, 2, 10, 'offering2', '44276', '2025-02-10 15:25:25', '2025-02-10 15:25:25'),
(202, 1, 'offering3', 'offering3', 'png', 'media/2025/02/10/offering3.png', 2025, 2, 10, 'offering3', '57972', '2025-02-10 15:26:54', '2025-02-10 15:26:54'),
(203, 1, 'offering4', 'offering4', 'png', 'media/2025/02/10/offering4.png', 2025, 2, 10, 'offering4', '33241', '2025-02-10 15:27:45', '2025-02-10 15:27:45'),
(204, 1, 'Group 39', 'group-39', 'png', 'media/2025/02/10/group-39.png', 2025, 2, 10, 'Group 39', '37832', '2025-02-10 15:29:35', '2025-02-10 15:29:35'),
(205, 1, 'human1', 'human1', 'png', 'media/2025/02/10/human1.png', 2025, 2, 10, 'human1', '2238', '2025-02-10 15:29:59', '2025-02-10 15:29:59'),
(206, 1, 'latest1', 'latest1', 'png', 'media/2025/02/10/latest1.png', 2025, 2, 10, 'latest1', '136300', '2025-02-10 15:32:25', '2025-02-10 15:32:25'),
(207, 1, 'latest2', 'latest2', 'png', 'media/2025/02/10/latest2.png', 2025, 2, 10, 'latest2', '109432', '2025-02-10 15:33:05', '2025-02-10 15:33:05'),
(208, 1, 'latest3', 'latest3', 'png', 'media/2025/02/10/latest3.png', 2025, 2, 10, 'latest3', '124980', '2025-02-10 15:33:31', '2025-02-10 15:33:31'),
(209, 1, 'vision-img', 'vision-img', 'png', 'media/2025/02/10/vision-img.png', 2025, 2, 10, 'vision-img', '3955', '2025-02-10 16:46:58', '2025-02-10 16:46:58'),
(210, 1, 'mision-img', 'mision-img', 'png', 'media/2025/02/10/mision-img.png', 2025, 2, 10, 'mision-img', '3602', '2025-02-10 16:48:33', '2025-02-10 16:48:33'),
(211, 1, 'value-img', 'value-img', 'png', 'media/2025/02/10/value-img.png', 2025, 2, 10, 'value-img', '4625', '2025-02-10 16:49:11', '2025-02-10 16:49:11'),
(212, 1, 'sub-category-img', 'sub-category-img', 'png', 'media/2025/02/10/sub-category-img.png', 2025, 2, 10, 'sub-category-img', '10624', '2025-02-10 17:21:48', '2025-02-10 17:21:48'),
(213, 1, 'quality-img', 'quality-img', 'png', 'media/2025/02/10/quality-img.png', 2025, 2, 10, 'quality-img', '3536', '2025-02-10 17:33:08', '2025-02-10 17:33:08'),
(220, 1, 'company-profile1', 'company-profile1-4', 'png', 'media/2025/02/10/company-profile1-4.png', 2025, 2, 10, 'company-profile1', '31049', '2025-02-10 17:45:21', '2025-02-10 17:45:21'),
(221, 1, 'company-profile2', 'company-profile2-2', 'png', 'media/2025/02/10/company-profile2-2.png', 2025, 2, 10, 'company-profile2', '39138', '2025-02-10 17:45:46', '2025-02-10 17:45:46'),
(224, 1, 'our-journey-tab-img', 'our-journey-tab-img-2', 'png', 'media/2025/02/10/our-journey-tab-img-2.png', 2025, 2, 10, 'our-journey-tab-img', '92318', '2025-02-10 18:34:49', '2025-02-10 18:34:49'),
(225, 1, 'btech-cs-7-sem-internet-of-things-kcs712-2023', 'btech-cs-7-sem-internet-of-things-kcs712-2023', 'pdf', 'media/2025/02/11/btech-cs-7-sem-internet-of-things-kcs712-2023.pdf', 2025, 2, 11, 'btech-cs-7-sem-internet-of-things-kcs712-2023', '292139', '2025-02-11 14:05:10', '2025-02-11 14:05:10'),
(226, 1, 'home-banner', 'home-banner', 'png', 'media/2025/02/11/home-banner.png', 2025, 2, 11, 'home-banner', '359322', '2025-02-11 18:09:59', '2025-02-11 18:09:59'),
(227, 1, 'home-banner-mobile-img', 'home-banner-mobile-img', 'png', 'media/2025/02/11/home-banner-mobile-img.png', 2025, 2, 11, 'home-banner-mobile-img', '73093', '2025-02-11 18:10:25', '2025-02-11 18:10:25'),
(228, 1, 'state2', 'state2', 'png', 'media/2025/02/11/state2.png', 2025, 2, 11, 'state2', '521', '2025-02-11 18:33:28', '2025-02-11 18:33:28'),
(229, 1, 'state1', 'state1', 'png', 'media/2025/02/12/state1.png', 2025, 2, 12, 'state1', '1360', '2025-02-12 11:45:53', '2025-02-12 11:45:53'),
(230, 1, 'award-img2', 'award-img2', 'png', 'media/2025/02/12/award-img2.png', 2025, 2, 12, 'award-img2', '20534', '2025-02-12 11:46:52', '2025-02-12 11:46:52'),
(231, 1, 'award-img3', 'award-img3', 'png', 'media/2025/02/12/award-img3.png', 2025, 2, 12, 'award-img3', '35568', '2025-02-12 11:47:14', '2025-02-12 11:47:14'),
(232, 1, 'building-sec-img', 'building-sec-img', 'png', 'media/2025/02/12/building-sec-img.png', 2025, 2, 12, 'building-sec-img', '297200', '2025-02-12 11:52:19', '2025-02-12 11:52:19'),
(233, 1, 'web-img', 'web-img', 'png', 'media/2025/02/12/web-img.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 11:54:44', '2025-02-12 11:54:44'),
(234, 1, 'web-img', 'web-img-1', 'png', 'media/2025/02/12/web-img-1.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 11:55:32', '2025-02-12 11:55:32'),
(235, 1, 'web-img', 'web-img-2', 'png', 'media/2025/02/12/web-img-2.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 11:56:02', '2025-02-12 11:56:02'),
(236, 1, 'solution1', 'solution1', 'png', 'media/2025/02/12/solution1.png', 2025, 2, 12, 'solution1', '4053', '2025-02-12 12:35:23', '2025-02-12 12:35:23'),
(237, 1, 'solution2', 'solution2', 'png', 'media/2025/02/12/solution2.png', 2025, 2, 12, 'solution2', '15243', '2025-02-12 12:35:58', '2025-02-12 12:35:58'),
(238, 1, 'solution4', 'solution4', 'png', 'media/2025/02/12/solution4.png', 2025, 2, 12, 'solution4', '26270', '2025-02-12 12:37:08', '2025-02-12 12:37:08'),
(239, 1, 'solution3', 'solution3', 'png', 'media/2025/02/12/solution3.png', 2025, 2, 12, 'solution3', '72799', '2025-02-12 12:38:28', '2025-02-12 12:38:28'),
(240, 1, 'offering3', 'offering3', 'png', 'media/2025/02/12/offering3.png', 2025, 2, 12, 'offering3', '57972', '2025-02-12 12:41:18', '2025-02-12 12:41:18'),
(241, 1, 'offering4', 'offering4', 'png', 'media/2025/02/12/offering4.png', 2025, 2, 12, 'offering4', '33241', '2025-02-12 12:41:46', '2025-02-12 12:41:46'),
(242, 1, 'newsletter-right-img1-old', 'newsletter-right-img1-old', 'png', 'media/2025/02/12/newsletter-right-img1-old.png', 2025, 2, 12, 'newsletter-right-img1-old', '20158', '2025-02-12 12:43:58', '2025-02-12 12:43:58'),
(243, 1, 'offering1', 'offering1', 'png', 'media/2025/02/12/offering1.png', 2025, 2, 12, 'offering1', '42139', '2025-02-12 12:45:04', '2025-02-12 12:45:04'),
(244, 1, 'cement-sheet2', 'cement-sheet2', 'png', 'media/2025/02/12/cement-sheet2.png', 2025, 2, 12, 'cement-sheet2', '2065', '2025-02-12 12:47:02', '2025-02-12 12:47:02'),
(245, 1, 'leaf2', 'leaf2', 'png', 'media/2025/02/12/leaf2.png', 2025, 2, 12, 'leaf2', '174248', '2025-02-12 12:47:37', '2025-02-12 12:47:37'),
(246, 1, 'wellness5', 'wellness5', 'png', 'media/2025/02/12/wellness5.png', 2025, 2, 12, 'wellness5', '618120', '2025-02-12 12:52:57', '2025-02-12 12:52:57'),
(247, 1, 'newsletter-left-img', 'newsletter-left-img', 'png', 'media/2025/02/12/newsletter-left-img.png', 2025, 2, 12, 'newsletter-left-img', '59506', '2025-02-12 12:56:17', '2025-02-12 12:56:17'),
(248, 1, 'wellness5', 'wellness5-1', 'png', 'media/2025/02/12/wellness5-1.png', 2025, 2, 12, 'wellness5', '618120', '2025-02-12 12:58:55', '2025-02-12 12:58:55'),
(249, 1, 'wellness6', 'wellness6', 'png', 'media/2025/02/12/wellness6.png', 2025, 2, 12, 'wellness6', '499632', '2025-02-12 12:59:45', '2025-02-12 12:59:45'),
(250, 1, 'wellness6', 'wellness6-1', 'png', 'media/2025/02/12/wellness6-1.png', 2025, 2, 12, 'wellness6', '499632', '2025-02-12 13:04:16', '2025-02-12 13:04:16'),
(251, 1, 'HomeProjectImg2', 'homeprojectimg2', 'png', 'media/2025/02/12/homeprojectimg2.png', 2025, 2, 12, 'HomeProjectImg2', '98498', '2025-02-12 13:07:15', '2025-02-12 13:07:15'),
(252, 1, 'HomeProjectImg1', 'homeprojectimg1', 'png', 'media/2025/02/12/homeprojectimg1.png', 2025, 2, 12, 'HomeProjectImg1', '50207', '2025-02-12 13:12:15', '2025-02-12 13:12:15'),
(253, 1, 'HomeProjectImg2', 'homeprojectimg2-1', 'png', 'media/2025/02/12/homeprojectimg2-1.png', 2025, 2, 12, 'HomeProjectImg2', '98498', '2025-02-12 13:13:12', '2025-02-12 13:13:12'),
(254, 1, 'HomeProjectImg3', 'homeprojectimg3', 'png', 'media/2025/02/12/homeprojectimg3.png', 2025, 2, 12, 'HomeProjectImg3', '38816', '2025-02-12 13:14:09', '2025-02-12 13:14:09'),
(255, 1, 'web-img', 'web-img-3', 'png', 'media/2025/02/12/web-img-3.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 13:16:49', '2025-02-12 13:16:49'),
(256, 1, 'web-img', 'web-img-4', 'png', 'media/2025/02/12/web-img-4.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 13:18:12', '2025-02-12 13:18:12'),
(257, 1, 'web-img', 'web-img-5', 'png', 'media/2025/02/12/web-img-5.png', 2025, 2, 12, 'web-img', '55955', '2025-02-12 13:18:44', '2025-02-12 13:18:44'),
(258, 1, 'solution5', 'solution5', 'png', 'media/2025/02/12/solution5.png', 2025, 2, 12, 'solution5', '5531', '2025-02-12 13:22:46', '2025-02-12 13:22:46'),
(259, 1, 'solution5', 'solution5-1', 'png', 'media/2025/02/12/solution5-1.png', 2025, 2, 12, 'solution5', '5531', '2025-02-12 13:56:55', '2025-02-12 13:56:55'),
(260, 1, 'solution5', 'solution5-2', 'png', 'media/2025/02/12/solution5-2.png', 2025, 2, 12, 'solution5', '5531', '2025-02-12 14:00:16', '2025-02-12 14:00:16'),
(261, 1, 'category-banner', 'category-banner', 'png', 'media/2025/02/12/category-banner.png', 2025, 2, 12, 'category-banner', '352157', '2025-02-12 14:01:42', '2025-02-12 14:01:42'),
(262, 1, 'contact-banner', 'contact-banner', 'png', 'media/2025/02/12/contact-banner.png', 2025, 2, 12, 'contact-banner', '1479170', '2025-02-12 14:03:59', '2025-02-12 14:03:59'),
(263, 1, 'solution4', 'solution4-1', 'png', 'media/2025/02/12/solution4-1.png', 2025, 2, 12, 'solution4', '26270', '2025-02-12 14:05:01', '2025-02-12 14:05:01'),
(264, 1, 'dropdown6', 'dropdown6', 'png', 'media/2025/02/12/dropdown6.png', 2025, 2, 12, 'dropdown6', '35453', '2025-02-12 14:06:19', '2025-02-12 14:06:19'),
(265, 1, 'dropdown6', 'dropdown6-1', 'png', 'media/2025/02/12/dropdown6-1.png', 2025, 2, 12, 'dropdown6', '35453', '2025-02-12 14:06:59', '2025-02-12 14:06:59'),
(267, 1, 'solution2', 'solution2-1', 'png', 'media/2025/02/12/solution2-1.png', 2025, 2, 12, 'solution2', '15243', '2025-02-12 14:08:57', '2025-02-12 14:08:57'),
(268, 1, 'category-banner', 'category-banner-1', 'png', 'media/2025/02/12/category-banner-1.png', 2025, 2, 12, 'category-banner', '352157', '2025-02-12 14:09:36', '2025-02-12 14:09:36'),
(269, 1, 'core-img', 'core-img', 'png', 'media/2025/02/12/core-img.png', 2025, 2, 12, 'core-img', '143413', '2025-02-12 14:18:35', '2025-02-12 14:18:35'),
(270, 1, 'about-us-banner', 'about-us-banner', 'png', 'media/2025/02/12/about-us-banner.png', 2025, 2, 12, 'about-us-banner', '651377', '2025-02-12 14:18:43', '2025-02-12 14:18:43'),
(271, 1, 'about-us-mobile-img', 'about-us-mobile-img', 'png', 'media/2025/02/12/about-us-mobile-img.png', 2025, 2, 12, 'about-us-mobile-img', '68915', '2025-02-12 14:19:06', '2025-02-12 14:19:06'),
(272, 1, 'about-us-mobile-img', 'about-us-mobile-img-1', 'png', 'media/2025/02/12/about-us-mobile-img-1.png', 2025, 2, 12, 'about-us-mobile-img', '68915', '2025-02-12 14:19:25', '2025-02-12 14:19:25'),
(273, 1, 'who-we-are-slider3', 'who-we-are-slider3', 'png', 'media/2025/02/12/who-we-are-slider3.png', 2025, 2, 12, 'who-we-are-slider3', '26304', '2025-02-12 14:43:08', '2025-02-12 14:43:08'),
(274, 1, 'who-we-are-slider2', 'who-we-are-slider2', 'png', 'media/2025/02/12/who-we-are-slider2.png', 2025, 2, 12, 'who-we-are-slider2', '158790', '2025-02-12 14:43:49', '2025-02-12 14:43:49'),
(275, 1, 'who-we-are-slider1', 'who-we-are-slider1', 'png', 'media/2025/02/12/who-we-are-slider1.png', 2025, 2, 12, 'who-we-are-slider1', '16821', '2025-02-12 14:44:17', '2025-02-12 14:44:17'),
(276, 1, 'who-we-are-slider1', 'who-we-are-slider1-1', 'png', 'media/2025/02/12/who-we-are-slider1-1.png', 2025, 2, 12, 'who-we-are-slider1', '16821', '2025-02-12 14:46:22', '2025-02-12 14:46:22'),
(277, 1, 'who-we-are-slider1', 'who-we-are-slider1-2', 'png', 'media/2025/02/12/who-we-are-slider1-2.png', 2025, 2, 12, 'who-we-are-slider1', '16821', '2025-02-12 14:48:07', '2025-02-12 14:48:07'),
(278, 1, 'wellness1', 'wellness1', 'png', 'media/2025/02/12/wellness1.png', 2025, 2, 12, 'wellness1', '881802', '2025-02-12 14:49:49', '2025-02-12 14:49:49'),
(279, 1, 'leaf2', 'leaf2-1', 'png', 'media/2025/02/12/leaf2-1.png', 2025, 2, 12, 'leaf2', '174248', '2025-02-12 14:50:40', '2025-02-12 14:50:40'),
(280, 1, 'who-we-are-slider2', 'who-we-are-slider2-1', 'png', 'media/2025/02/12/who-we-are-slider2-1.png', 2025, 2, 12, 'who-we-are-slider2', '158790', '2025-02-12 14:52:37', '2025-02-12 14:52:37'),
(281, 1, 'company-profile1', 'company-profile1', 'png', 'media/2025/02/12/company-profile1.png', 2025, 2, 12, 'company-profile1', '31049', '2025-02-12 14:56:06', '2025-02-12 14:56:06'),
(282, 1, 'company-profile2', 'company-profile2', 'png', 'media/2025/02/12/company-profile2.png', 2025, 2, 12, 'company-profile2', '39138', '2025-02-12 14:57:04', '2025-02-12 14:57:04'),
(283, 1, 'company-profile1', 'company-profile1-1', 'png', 'media/2025/02/12/company-profile1-1.png', 2025, 2, 12, 'company-profile1', '31049', '2025-02-12 14:59:44', '2025-02-12 14:59:44'),
(284, 1, 'company-profile2', 'company-profile2-1', 'png', 'media/2025/02/12/company-profile2-1.png', 2025, 2, 12, 'company-profile2', '39138', '2025-02-12 15:00:33', '2025-02-12 15:00:33'),
(285, 1, 'company-profile1', 'company-profile1-2', 'png', 'media/2025/02/12/company-profile1-2.png', 2025, 2, 12, 'company-profile1', '31049', '2025-02-12 15:01:01', '2025-02-12 15:01:01'),
(286, 1, 'company-profile2', 'company-profile2-2', 'png', 'media/2025/02/12/company-profile2-2.png', 2025, 2, 12, 'company-profile2', '39138', '2025-02-12 15:01:27', '2025-02-12 15:01:27'),
(287, 1, 'education1', 'education1', 'png', 'media/2025/02/12/education1.png', 2025, 2, 12, 'education1', '139489', '2025-02-12 15:02:40', '2025-02-12 15:02:40'),
(288, 1, 'our-journey-tab-img', 'our-journey-tab-img', 'png', 'media/2025/02/12/our-journey-tab-img.png', 2025, 2, 12, 'our-journey-tab-img', '92318', '2025-02-12 15:02:52', '2025-02-12 15:02:52'),
(289, 1, 'csr-banner-img', 'csr-banner-img', 'png', 'media/2025/02/12/csr-banner-img.png', 2025, 2, 12, 'csr-banner-img', '307946', '2025-02-12 17:43:27', '2025-02-12 17:43:27'),
(290, 1, 'noun-badge-7167858', 'noun-badge-7167858', 'png', 'media/2025/02/12/noun-badge-7167858.png', 2025, 2, 12, 'noun-badge-7167858', '3393', '2025-02-12 20:31:49', '2025-02-12 20:31:49'),
(291, 1, 'noun-team-7237751', 'noun-team-7237751', 'png', 'media/2025/02/12/noun-team-7237751.png', 2025, 2, 12, 'noun-team-7237751', '2960', '2025-02-12 20:32:33', '2025-02-12 20:32:33'),
(292, 1, 'noun-experience-7237705', 'noun-experience-7237705', 'png', 'media/2025/02/12/noun-experience-7237705.png', 2025, 2, 12, 'noun-experience-7237705', '3031', '2025-02-12 20:33:24', '2025-02-12 20:33:24'),
(293, 1, 'noun-innovation-7353015', 'noun-innovation-7353015', 'png', 'media/2025/02/12/noun-innovation-7353015.png', 2025, 2, 12, 'noun-innovation-7353015', '2693', '2025-02-12 20:34:06', '2025-02-12 20:34:06'),
(294, 1, 'noun-diamond-7198329', 'noun-diamond-7198329', 'png', 'media/2025/02/12/noun-diamond-7198329.png', 2025, 2, 12, 'noun-diamond-7198329', '2871', '2025-02-12 20:34:45', '2025-02-12 20:34:45'),
(295, 1, 'noun-communication-7430680', 'noun-communication-7430680', 'png', 'media/2025/02/12/noun-communication-7430680.png', 2025, 2, 12, 'noun-communication-7430680', '2482', '2025-02-12 20:35:25', '2025-02-12 20:35:25'),
(296, 1, 'leaf2', 'leaf2', 'png', 'media/2025/02/13/leaf2.png', 2025, 2, 13, 'leaf2', '174248', '2025-02-13 10:56:42', '2025-02-13 10:56:42'),
(297, 1, 'beneficiar1', 'beneficiar1', 'png', 'media/2025/02/13/beneficiar1.png', 2025, 2, 13, 'beneficiar1', '1325', '2025-02-13 10:58:01', '2025-02-13 10:58:01'),
(298, 1, 'beneficiar2', 'beneficiar2', 'png', 'media/2025/02/13/beneficiar2.png', 2025, 2, 13, 'beneficiar2', '2391', '2025-02-13 10:58:29', '2025-02-13 10:58:29'),
(299, 1, 'wellness2', 'wellness2', 'png', 'media/2025/02/13/wellness2.png', 2025, 2, 13, 'wellness2', '600526', '2025-02-13 11:01:21', '2025-02-13 11:01:21'),
(300, 1, 'wellness3', 'wellness3', 'png', 'media/2025/02/13/wellness3.png', 2025, 2, 13, 'wellness3', '751079', '2025-02-13 11:06:07', '2025-02-13 11:06:07'),
(301, 1, 'wellness4', 'wellness4', 'png', 'media/2025/02/13/wellness4.png', 2025, 2, 13, 'wellness4', '730213', '2025-02-13 11:09:11', '2025-02-13 11:09:11'),
(302, 1, 'wellness5', 'wellness5', 'png', 'media/2025/02/13/wellness5.png', 2025, 2, 13, 'wellness5', '618120', '2025-02-13 11:11:59', '2025-02-13 11:11:59'),
(303, 1, 'wellness6', 'wellness6', 'png', 'media/2025/02/13/wellness6.png', 2025, 2, 13, 'wellness6', '499632', '2025-02-13 11:16:35', '2025-02-13 11:16:35'),
(304, 1, 'investor-page-banner', 'investor-page-banner', 'png', 'media/2025/02/13/investor-page-banner.png', 2025, 2, 13, 'investor-page-banner', '396111', '2025-02-13 11:23:36', '2025-02-13 11:23:36'),
(305, 1, 'noun-money-7339566', 'noun-money-7339566', 'png', 'media/2025/02/13/noun-money-7339566.png', 2025, 2, 13, 'noun-money-7339566', '3765', '2025-02-13 11:40:47', '2025-02-13 11:40:47'),
(306, 1, 'noun-market-analysis-6673721', 'noun-market-analysis-6673721', 'png', 'media/2025/02/13/noun-market-analysis-6673721.png', 2025, 2, 13, 'noun-market-analysis-6673721', '3358', '2025-02-13 11:42:30', '2025-02-13 11:42:30'),
(307, 1, 'noun-rupee-5050598', 'noun-rupee-5050598', 'png', 'media/2025/02/13/noun-rupee-5050598.png', 2025, 2, 13, 'noun-rupee-5050598', '2749', '2025-02-13 11:43:22', '2025-02-13 11:43:22'),
(308, 1, 'noun-graph-7268464', 'noun-graph-7268464', 'png', 'media/2025/02/13/noun-graph-7268464.png', 2025, 2, 13, 'noun-graph-7268464', '2124', '2025-02-13 11:44:12', '2025-02-13 11:44:12'),
(309, 1, 'noun-graph-7268464', 'noun-graph-7268464-1', 'png', 'media/2025/02/13/noun-graph-7268464-1.png', 2025, 2, 13, 'noun-graph-7268464', '2124', '2025-02-13 11:44:46', '2025-02-13 11:44:46'),
(310, 1, 'Group 1', 'group-1', 'png', 'media/2025/02/13/group-1.png', 2025, 2, 13, 'Group 1', '371685', '2025-02-13 11:50:07', '2025-02-13 11:50:07'),
(311, 1, 'Image 196', 'image-196', 'png', 'media/2025/02/13/image-196.png', 2025, 2, 13, 'Image 196', '250680', '2025-02-13 11:50:36', '2025-02-13 11:50:36'),
(312, 1, 'Group 2', 'group-2', 'png', 'media/2025/02/13/group-2.png', 2025, 2, 13, 'Group 2', '363923', '2025-02-13 11:50:52', '2025-02-13 11:50:52'),
(313, 1, 'wellness5', 'wellness5-1', 'png', 'media/2025/02/13/wellness5-1.png', 2025, 2, 13, 'wellness5', '618120', '2025-02-13 11:59:56', '2025-02-13 11:59:56'),
(314, 1, 'wellness6', 'wellness6-1', 'png', 'media/2025/02/13/wellness6-1.png', 2025, 2, 13, 'wellness6', '499632', '2025-02-13 12:00:50', '2025-02-13 12:00:50'),
(315, 1, 'noun-money-7339566 - Copy', 'noun-money-7339566-copy', 'png', 'media/2025/02/13/noun-money-7339566-copy.png', 2025, 2, 13, 'noun-money-7339566 - Copy', '5880', '2025-02-13 14:56:44', '2025-02-13 14:56:44'),
(316, 1, 'noun-money-7339566', 'noun-money-7339566-1', 'png', 'media/2025/02/13/noun-money-7339566-1.png', 2025, 2, 13, 'noun-money-7339566', '3765', '2025-02-13 15:05:24', '2025-02-13 15:05:24'),
(317, 1, 'noun-market-analysis-6673721', 'noun-market-analysis-6673721-1', 'png', 'media/2025/02/13/noun-market-analysis-6673721-1.png', 2025, 2, 13, 'noun-market-analysis-6673721', '5971', '2025-02-13 15:05:24', '2025-02-13 15:05:24'),
(318, 1, 'noun-graph-7268464', 'noun-graph-7268464-2', 'png', 'media/2025/02/13/noun-graph-7268464-2.png', 2025, 2, 13, 'noun-graph-7268464', '4746', '2025-02-13 15:05:24', '2025-02-13 15:05:24'),
(319, 1, 'noun-rupee-5050598', 'noun-rupee-5050598-1', 'png', 'media/2025/02/13/noun-rupee-5050598-1.png', 2025, 2, 13, 'noun-rupee-5050598', '5442', '2025-02-13 15:05:24', '2025-02-13 15:05:24'),
(320, 1, 'offering1', 'offering1', 'png', 'media/2025/02/13/offering1.png', 2025, 2, 13, 'offering1', '42139', '2025-02-13 15:43:28', '2025-02-13 15:43:28'),
(321, 1, 'offering2', 'offering2', 'png', 'media/2025/02/13/offering2.png', 2025, 2, 13, 'offering2', '44276', '2025-02-13 15:44:54', '2025-02-13 15:44:54'),
(322, 1, 'offering3', 'offering3', 'png', 'media/2025/02/13/offering3.png', 2025, 2, 13, 'offering3', '57972', '2025-02-13 15:50:23', '2025-02-13 15:50:23'),
(323, 1, 'offering4', 'offering4', 'png', 'media/2025/02/13/offering4.png', 2025, 2, 13, 'offering4', '33241', '2025-02-13 15:51:37', '2025-02-13 15:51:37'),
(324, 1, 'noun-user', 'noun-user', 'png', 'media/2025/02/13/noun-user.png', 2025, 2, 13, 'noun-user', '5214', '2025-02-13 16:51:07', '2025-02-13 16:51:07'),
(325, 1, 'commotte-profile1', 'commotte-profile1', 'png', 'media/2025/02/13/commotte-profile1.png', 2025, 2, 13, 'commotte-profile1', '120684', '2025-02-13 17:28:21', '2025-02-13 17:28:21');

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `slug` text NOT NULL,
  `meetings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `isActive` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meetings`
--

INSERT INTO `meetings` (`id`, `admin_id`, `title`, `slug`, `meetings`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, '2024 Board Meetings', '2024-board-meetings', '[{\"name\":\"Quarter 4 (Jan - March)\",\"pdfs\":[\"2\",\"3\"]},{\"name\":\"Quarter 3 (October - December)\",\"pdfs\":[\"2\",\"4\"]}]', 1, '2025-02-05 04:32:27', '2025-02-05 05:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `assign` enum('header','footer') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menuItem`
--

CREATE TABLE `menuItem` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `link` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) DEFAULT NULL,
  `clickable` tinyint(4) NOT NULL DEFAULT 1,
  `megamenu` tinyint(4) NOT NULL DEFAULT 0,
  `submenu1` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`submenu1`)),
  `submenu2` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`submenu2`)),
  `submenu3` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`submenu3`)),
  `submenu4` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`submenu4`)),
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuItem`
--

INSERT INTO `menuItem` (`id`, `admin_id`, `name`, `link`, `description`, `thumbnail`, `clickable`, `megamenu`, `submenu1`, `submenu2`, `submenu3`, `submenu4`, `isActive`, `created_at`, `updated_at`) VALUES
(1, 1, 'Test', '#', '<p>This is testing</p>', NULL, 1, 0, NULL, NULL, NULL, NULL, 1, '2025-02-13 10:58:28', '2025-02-13 12:24:54'),
(2, 1, 'testing', '#', NULL, NULL, 1, 0, NULL, NULL, NULL, NULL, 1, '2025-02-13 12:23:07', '2025-02-13 12:24:44'),
(3, 1, 'Testing', '#', '<p>Test</p>', NULL, 1, 0, NULL, NULL, NULL, NULL, 0, '2025-02-13 12:27:51', '2025-02-13 13:19:24');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `can_create` tinyint(1) NOT NULL,
  `can_read` tinyint(1) NOT NULL,
  `can_update` tinyint(1) NOT NULL,
  `can_delete` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `name`, `slug`, `can_create`, `can_read`, `can_update`, `can_delete`) VALUES
(1, 'Dashboard', 'dashboard', 0, 1, 0, 0),
(2, 'Media', 'media', 1, 1, 1, 1),
(3, 'Site Settings', 'site_settings', 0, 1, 1, 0),
(4, 'Account Settings', 'account_settings', 0, 1, 1, 0),
(5, 'Users', 'users', 1, 1, 1, 1),
(6, 'Roles and Permissions', 'roles', 1, 1, 1, 1),
(7, 'Banner', 'banner', 1, 1, 1, 1),
(8, 'About Page', 'aboutPage', 1, 1, 1, 1),
(9, 'Advantage', 'advantage', 1, 1, 1, 1),
(10, 'Blog', 'blog', 1, 1, 1, 1),
(11, 'Blog Category', 'blogCategory', 1, 1, 1, 1),
(12, 'Blog Page', 'blogPage', 1, 1, 1, 1),
(13, 'Client', 'client', 1, 1, 1, 1),
(14, 'Committee', 'committee', 1, 1, 1, 1),
(15, 'Contact', 'contact', 1, 1, 1, 1),
(16, 'Department', 'department', 1, 1, 1, 1),
(17, 'Governance', 'governance', 0, 1, 0, 1),
(18, 'Governance Category', 'governanceCategory', 1, 1, 1, 1),
(19, 'Homepage', 'homepage', 1, 1, 1, 0),
(20, 'Investor', 'investor', 1, 1, 1, 1),
(21, 'Investor Contact', 'investorContact', 1, 1, 1, 1),
(22, 'Investor Page', 'investorPage', 1, 1, 1, 1),
(23, 'Life Page', 'lifePage', 1, 1, 1, 1),
(24, 'Meeting', 'meeting', 1, 1, 1, 1),
(25, 'Newsroom', 'newsroom', 1, 1, 1, 1),
(26, 'Newsroom Page', 'newsroomPage', 1, 1, 1, 1),
(27, 'Our Value', 'ourValue', 1, 1, 1, 1),
(28, 'Pdf', 'pdf', 1, 1, 1, 1),
(29, 'Press Release', 'pressRelease', 1, 1, 1, 1),
(30, 'Project', 'project', 1, 1, 1, 1),
(31, 'Resource Library', 'resourceLibrary', 1, 1, 1, 1),
(32, 'Solution', 'solution', 1, 1, 1, 1),
(33, 'Solution Category', 'solutionCategory', 1, 1, 1, 1),
(34, 'Testimonial', 'testimonial', 1, 1, 1, 1),
(35, 'CSR', 'csrPage', 1, 1, 1, 1),
(36, 'Contact', 'contact', 1, 1, 1, 1),
(37, 'Newsletter', 'newsletter', 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `created_at`, `updated_at`) VALUES
(2, 'jnsnjasnd@aknkcnas.com', '2025-02-12 16:37:50', '2025-02-12 16:37:50'),
(3, 'jksandajksnas@njakjcn.jabsj', '2025-02-12 16:44:05', '2025-02-12 16:44:05'),
(4, 'jnjakbask@snfjasndf.cjkabcjksa', '2025-02-12 16:45:43', '2025-02-12 16:45:43'),
(5, 'nsjnajknfas@ssndfjkndf.sjkdfnsdjkf', '2025-02-12 16:46:29', '2025-02-12 16:46:29');

-- --------------------------------------------------------

--
-- Table structure for table `newsroom`
--

CREATE TABLE `newsroom` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `shortDescription` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `homepage` tinyint(4) NOT NULL,
  `pinImage` int(11) DEFAULT NULL,
  `link` varchar(510) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsroom`
--

INSERT INTO `newsroom` (`id`, `admin_id`, `title`, `slug`, `shortDescription`, `description`, `thumbnail`, `isActive`, `homepage`, `pinImage`, `link`, `created_at`, `updated_at`) VALUES
(12, 1, 'Rules and rains ensure BirlaNu\'s rise', 'rules-and-rains-ensure-birlanusrise', 'Rules and rains ensure BirlaNu\'s rise', 'Rules and rains ensure BirlaNu\'s rise', 242, 1, 0, 243, 'https://www.facebook.com', '2025-01-22 06:01:35', '2025-02-12 12:45:24'),
(14, 1, 'BirlaNu achieves last full year\'s net profit in first 6 months', 'birlanu-achieves-last-full-years-net-profit-in-first-6-months', 'This was achieved in the context of what we felt and experienced as a modest demand scenario and a situation where competition has intensified. Hence, pricing pressures remained throughout the year...', NULL, 165, 1, 1, 247, 'https://www.facebook.com', '2025-01-22 06:01:35', '2025-02-12 12:56:33'),
(15, 1, 'BirlaNu launches its first ever TVC campaign – \"Together, we Build\"', 'birlanu-launches-its-first-ever-tvc-campaign-together-we-build', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 240, 1, 0, 241, 'https://www.facebook.com/', '2025-02-06 15:55:40', '2025-02-12 12:42:31'),
(16, 1, 'BirlaNu to ‘whistle’ for Chennai Super Kings', 'birlanu-to-whistle-for-chennai-superkings', 'BirlaNu to ‘whistle’ for Chennai Super Kings', 'BirlaNu to ‘whistle’ for Chennai Super Kings', 244, 1, 0, 245, 'https://facebook.com', '2025-02-06 16:01:57', '2025-02-12 12:47:55'),
(17, 1, 'BirlaNu launches its first ever TVC campaign – \"Together, we Build\"-2', 'birlanu-launches-its-first-ever-tvc-campaign-togetherwebuild-2', 'BirlaNu launches its first ever TVC campaign – \"Together, we Build\"-2', 'BirlaNu launches its first ever TVC campaign – \"Together, we Build\"-2', 238, 1, 0, 239, 'https://facebook.com', '2025-02-06 16:03:04', '2025-02-12 12:38:42'),
(18, 1, 'Rules and rains ensure BirlaNu\'s rise-2', 'rules-and-rains-ensure-birlanusrise-2', 'Rules and rains ensure BirlaNu\'s rise-2', 'Rules and rains ensure BirlaNu\'s rise-2', 236, 1, 0, 237, 'https://facebook.com', '2025-02-06 16:03:45', '2025-02-12 12:36:11'),
(19, 1, 'BirlaNu to ‘whistle’ for Chennai Super Kings-2', 'birlanu-to-whistle-for-chennai-superkings-2', 'BirlaNu to ‘whistle’ for Chennai Super Kings-2', 'BirlaNu to ‘whistle’ for Chennai Super Kings-2', 250, 1, 0, 249, 'https://facebook.com', '2025-02-06 16:04:22', '2025-02-12 13:04:34'),
(20, 1, 'Lorem is simply dummy text of the printing and typesetting industry', 'lorem-is-simply-dummy-text-of-the-printing-and-typesetting-industry', 'GST and Monsoon could help HIL record better fare this season.', 'GST and Monsoon could help HIL record better fare this season.', 220, 1, 0, NULL, 'https://facebook.com', '2025-02-11 15:28:13', '2025-02-11 16:02:13'),
(21, 1, 'BirlaNu achieves last full year\'s net profit in first 6 months1', 'birlanu-achieves-last-full-years-net-profit-in-first-6-months1', 'This was achieved in the context of what we felt and experienced as a modest demand scenario and...', 'This was achieved in the context of what we felt and experienced as a modest demand scenario and...', 221, 1, 0, NULL, 'https://facebook.com', '2025-02-11 15:29:00', '2025-02-11 16:01:48'),
(22, 1, 'BirlaNu launches its first ever TVC campaign – \"Together, we Build\"1', 'birlanu-launches-its-first-ever-tvc-campaign-together-we-build1', 'BirlaNu launches its first ever TVC campaign – “Together, we Build”', 'BirlaNu launches its first ever TVC campaign – “Together, we Build”', 224, 1, 0, NULL, 'https://facebook.com', '2025-02-11 15:31:41', '2025-02-11 16:01:27'),
(23, 1, 'BirlaNu to provide material for smart cities', 'birlanu-to-provide-material-for-smart-cities', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry...', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry...', 213, 1, 0, NULL, 'https://facebook.com', '2025-02-11 15:42:48', '2025-02-11 15:42:48');

-- --------------------------------------------------------

--
-- Table structure for table `ourValues`
--

CREATE TABLE `ourValues` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ourValues`
--

INSERT INTO `ourValues` (`id`, `admin_id`, `title`, `description`, `image`, `isActive`, `created_at`, `updated_at`) VALUES
(1, 1, 'Core Values', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod', 295, 1, '2025-02-11 05:58:47', '2025-02-12 20:35:33'),
(2, 1, 'Open Dialogue', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod', 294, 1, '2025-02-11 05:58:47', '2025-02-12 20:34:55'),
(4, 1, 'Yashotsav', 'Accountability, Innovation, Integrity, Respect, Excellence and Teamwork', 290, 1, '2025-02-12 20:31:54', '2025-02-12 20:31:54'),
(5, 1, 'JOSH Events', 'Accountability, Innovation, Integrity, Respect, Excellence and Teamwork', 291, 1, '2025-02-12 20:32:38', '2025-02-12 20:32:38'),
(6, 1, 'Customer First', 'Accountability, Innovation, Integrity, Respect, Excellence and Teamwork', 292, 1, '2025-02-12 20:33:29', '2025-02-12 20:33:29'),
(7, 1, 'People and Innovation', 'Accountability, Innovation, Integrity, Respect, Excellence and Teamwork', 293, 1, '2025-02-12 20:34:13', '2025-02-12 20:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `pdf`
--

CREATE TABLE `pdf` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `pdf` int(11) NOT NULL,
  `isActive` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pdf`
--

INSERT INTO `pdf` (`id`, `admin_id`, `title`, `pdf`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 'Faizan', 166, 1, '2025-02-04 08:57:12', '2025-02-04 08:57:12'),
(3, 1, 'Alfaiz', 166, 1, '2025-02-04 08:57:41', '2025-02-04 08:57:49'),
(4, 1, 'Asjad', 166, 1, '2025-02-04 08:57:57', '2025-02-04 08:57:57'),
(5, 1, 'Farman', 166, 0, '2025-02-04 08:58:04', '2025-02-04 08:58:10');

-- --------------------------------------------------------

--
-- Table structure for table `pressRelease`
--

CREATE TABLE `pressRelease` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `date` date NOT NULL,
  `shortDescription` text DEFAULT NULL,
  `pdf` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `projectImage` int(11) NOT NULL,
  `displayOnHome` tinyint(4) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `admin_id`, `title`, `projectImage`, `displayOnHome`, `isActive`, `created_at`, `updated_at`) VALUES
(6, 1, 'Indian Institute of Technology, Hyderabad', 254, 1, 1, '2025-02-06 13:03:43', '2025-02-12 13:14:31'),
(7, 1, 'Telangana Secretariat Building, Hyderabad', 253, 1, 1, '2025-02-06 13:05:47', '2025-02-12 13:13:31'),
(8, 1, 'Coimbatore International Airport, Hyderabad', 252, 1, 1, '2025-02-06 13:07:09', '2025-02-12 13:12:29'),
(9, 1, 'Telangana Secretariat Building, Hyderabad', 251, 1, 1, '2025-02-07 12:04:38', '2025-02-12 13:07:37'),
(10, 1, 'City, State', 206, 0, 1, '2025-02-10 15:32:35', '2025-02-10 15:32:35'),
(11, 1, 'City, State', 208, 0, 1, '2025-02-10 15:33:36', '2025-02-10 15:33:36'),
(12, 1, 'City, State', 207, 0, 1, '2025-02-10 15:34:41', '2025-02-10 15:34:41');

-- --------------------------------------------------------

--
-- Table structure for table `resourceLibrary`
--

CREATE TABLE `resourceLibrary` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `pdf` int(11) NOT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resourceLibrary`
--

INSERT INTO `resourceLibrary` (`id`, `admin_id`, `title`, `pdf`, `thumbnail`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 'BirlaNu Charminar flagship brand', 225, 165, 1, '2025-01-22 06:43:44', '2025-02-11 14:05:28'),
(3, 1, 'BirlaNu Corporate Dossie Q1FY25', 225, 164, 1, '2025-01-22 06:50:53', '2025-02-11 14:05:17');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `admin_id`, `role_name`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 1, 'Super Admin', NULL, '2023-12-08 04:32:12', '2023-12-08 04:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `meta_key` varchar(255) NOT NULL,
  `meta_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `admin_id`, `meta_key`, `meta_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin_logo', '148', '2023-11-20 10:31:12', '2024-10-29 05:50:50'),
(2, 1, 'website_logo', '148', '2023-11-20 10:31:12', '2024-10-29 05:50:50'),
(3, 1, 'favicon', '148', '2023-11-20 10:31:12', '2024-10-29 05:50:50'),
(4, 1, 'background_image', '20', '2023-11-20 10:31:12', '2023-11-21 10:46:30'),
(5, 1, 'copyright', '© 2024 HIL.com, Inc. All Rights Reserved.', '2023-11-20 10:31:12', '2024-10-24 05:26:37'),
(6, 1, 'header_scripts', NULL, '2023-11-20 10:44:15', '2024-10-24 05:26:52'),
(7, 1, 'body_scripts', NULL, '2023-11-20 10:44:15', '2023-11-20 10:44:42'),
(8, 1, 'footer_scripts', NULL, '2023-11-20 10:44:15', '2023-11-20 10:44:15'),
(9, 1, 'custom_css', NULL, '2023-11-20 10:44:15', '2023-11-20 10:44:15'),
(10, 1, 'custom_js', NULL, '2023-11-20 10:44:15', '2023-11-20 10:44:15'),
(11, 1, 'website_name', 'HIL', '2023-11-21 09:44:24', '2024-10-24 05:26:37'),
(12, 1, 'facebook_url', NULL, '2023-11-21 09:50:16', '2024-10-24 05:24:58'),
(13, 1, 'linkedin_url', NULL, '2023-11-21 09:50:16', '2024-10-24 05:24:58'),
(14, 1, 'youtube_url', NULL, '2023-11-21 09:50:16', '2024-02-10 19:39:22'),
(15, 1, 'instagram_url', NULL, '2023-11-21 09:50:16', '2024-10-24 05:24:58'),
(16, 1, 'whatsapp_url', NULL, '2023-11-21 09:50:16', '2024-10-24 05:24:58'),
(17, 1, 'twitter_url', NULL, '2023-11-21 09:56:05', '2024-02-10 19:39:22'),
(18, 1, 'email_encryption', 'ssl', '2023-11-21 10:07:31', '2023-11-21 10:07:31'),
(19, 1, 'smtp_host', 'smtp.gmail.com', '2023-11-21 10:07:31', '2023-11-21 10:07:31'),
(20, 1, 'smtp_port', '465', '2023-11-21 10:07:31', '2023-11-21 10:07:31'),
(21, 1, 'smtp_email', 'support@hil.com', '2023-11-21 10:07:31', '2024-10-24 05:25:24'),
(22, 1, 'from_address', 'support@hil.com', '2023-11-21 10:07:31', '2024-10-24 05:25:24'),
(23, 1, 'from_name', 'HIL', '2023-11-21 10:07:31', '2024-10-24 05:25:24'),
(24, 1, 'smtp_username', 'support@hil.com', '2023-11-21 10:07:31', '2024-10-24 05:25:24'),
(25, 1, 'smtp_password', 'qgdw sfdi ymxe kdwn', '2023-11-21 10:07:31', '2024-03-08 16:55:09'),
(26, 1, 'packaging_charges', '5', '2024-06-28 14:20:57', '2024-06-28 14:20:57');

-- --------------------------------------------------------

--
-- Table structure for table `solutions`
--

CREATE TABLE `solutions` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `category` int(11) NOT NULL,
  `subcategory` int(11) DEFAULT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `shortDescription` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `solutions`
--

INSERT INTO `solutions` (`id`, `admin_id`, `category`, `subcategory`, `title`, `slug`, `shortDescription`, `description`, `thumbnail`, `isActive`, `created_at`, `updated_at`) VALUES
(5, 1, 9, NULL, 'My First Category', 'my-first-category', 'My First Category', 'My First Category', 154, 0, '2024-10-29 10:32:23', '2024-10-29 11:48:02'),
(6, 1, 9, NULL, 'Test', 'testing', 'test', 'test', 154, 0, '2024-10-29 10:43:51', '2024-10-29 11:48:00'),
(7, 1, 8, NULL, 'This is walking solution', 'this-is-walking-solution', 'This is walking solution', 'This is walking solution', 164, 1, '2024-10-29 11:40:15', '2024-10-29 11:47:52'),
(11, 1, 13, 6, 'Lorem ipsum doler sit amet is simply dummy text1', 'lorem-ipsum-doler-sit-amet-is-simply-dummy-text1', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been...', 212, 1, '2025-02-10 17:21:54', '2025-02-10 17:44:27'),
(12, 1, 13, 6, 'Lorem ipsum doler sit amet is simply dummy text', 'lorem-ipsum-doler-sit-amet-is-simply-dummy-text', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been...', 212, 1, '2025-02-10 17:43:27', '2025-02-10 17:43:27');

-- --------------------------------------------------------

--
-- Table structure for table `solution_category`
--

CREATE TABLE `solution_category` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `title` varchar(510) NOT NULL,
  `slug` varchar(510) NOT NULL,
  `shortDescription` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `homepage` tinyint(4) NOT NULL,
  `bannerImage` int(11) NOT NULL,
  `promise` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`promise`)),
  `advantage` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`advantage`)),
  `projects` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`projects`)),
  `testimonials` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`testimonials`)),
  `clients` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`clients`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `solution_category`
--

INSERT INTO `solution_category` (`id`, `admin_id`, `title`, `slug`, `shortDescription`, `description`, `thumbnail`, `isActive`, `homepage`, `bannerImage`, `promise`, `advantage`, `projects`, `testimonials`, `clients`, `created_at`, `updated_at`) VALUES
(8, 1, 'Construction Chemical', 'construction-chemical', 'With a range of advanced products, BirlaNu Cons', 'With a range of advanced products, BirlaNu Cons', 163, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2024-10-29 11:34:06', '2024-10-29 11:34:06'),
(9, 1, 'Roofing Solutions', 'roofing-solutions', 'Charminar, the market leader, offers innovative and eco-friendly roofing and cladding..', 'Charminar, the market leader, offers innovative and eco-friendly roofing and cladding..', 267, 1, 1, 268, '{\"status\":\"1\",\"heading\":\"BirlaNu Promise\",\"description\":\"BirlaNu Promise\",\"video\":\"BirlaNu Promise\"}', '{\"status\":\"1\",\"heading\":\"Advantage\",\"advantages\":[\"1\"]}', '{\"status\":\"1\",\"heading\":\"Projects\",\"projects\":[\"7\"]}', '{\"status\":\"1\",\"heading\":\"Testimonials\",\"testimonials\":[\"2\"]}', '{\"status\":\"1\",\"heading\":\"Clients\",\"clients\":[\"3\"]}', '2024-10-29 11:37:53', '2025-02-12 14:09:48'),
(10, 1, 'Walling Solution', 'walling-solution', 'Birla Aerocon provides you with reliable...', 'Here is the information about the BirlaNu walling solution which provide in various services.', 164, 1, 1, 164, '{\"status\":\"1\",\"heading\":\"BirlaNu Promise\",\"description\":\"BirlaNu Description\",\"video\":\"BirlaNu Video\"}', '{\"status\":\"1\",\"heading\":\"Advantage\",\"advantages\":[\"1\"]}', '{\"status\":\"1\",\"heading\":\"Project Heading\",\"projects\":[\"8\"]}', '{\"status\":\"1\",\"heading\":\"Testimonials\",\"testimonials\":[\"2\"]}', '{\"status\":\"1\",\"heading\":\"Clients\",\"clients\":[\"2\",\"3\"]}', '2025-01-31 08:36:23', '2025-02-06 15:22:51'),
(11, 1, 'Flooring', 'flooring', 'Parador is one of the leading global brands known for its high-quality floors. As a German manufacturer of Laminate...', 'Parador is one of the leading global brands known for its high-quality floors. As a German manufacturer of Laminate...', 264, 1, 1, 265, '{\"status\":\"1\",\"heading\":\"BirlaNu Promise\",\"description\":\"BirlaNu Description\",\"video\":\"BirlaNu Video\"}', '{\"status\":\"1\",\"heading\":\"Advantage\",\"advantages\":[\"1\"]}', '{\"status\":\"1\",\"heading\":\"Project Heading\",\"projects\":[\"6\"]}', '{\"status\":\"1\",\"heading\":\"Testimonials\",\"testimonials\":[\"2\"]}', '{\"status\":\"1\",\"heading\":\"Clients\",\"clients\":[\"2\",\"3\"]}', '2025-02-06 15:29:16', '2025-02-12 14:08:08'),
(12, 1, 'Pippes & Fittings', 'pippes-fittings', 'BirlaNu Pipes and Fittings features a versatile range of high-quality...', 'BirlaNu Pipes and Fittings features a versatile range of high-quality...', 263, 1, 1, 178, '{\"status\":\"1\",\"heading\":\"BirlaNu Promise\",\"description\":\"BirlaNu Description\",\"video\":\"BirlaNu Video\"}', '{\"status\":\"1\",\"heading\":\"Advantage\",\"advantages\":[\"1\"]}', '{\"status\":\"1\",\"heading\":\"Project Heading\",\"projects\":[\"8\"]}', '{\"status\":\"1\",\"heading\":\"Testimonials\",\"testimonials\":[\"2\"]}', '{\"status\":\"1\",\"heading\":\"Clients\",\"clients\":[\"2\",\"3\"]}', '2025-02-06 15:32:35', '2025-02-12 14:05:16'),
(13, 1, 'Wall Solution / Putty', 'wall-solution-putty', 'BirlaNu Putty is a popular solution that enhances...', 'BirlaNu Putty is a popular solution that enhances...', 260, 1, 1, 261, '{\"status\":\"1\",\"heading\":\"BirlaNu Promise\",\"description\":\"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it\",\"video\":\"https:\\/\\/www.youtube.com\\/embed\\/hjB8K3x03HI\"}', '{\"status\":\"1\",\"heading\":\"Advantage\",\"advantages\":[\"2\",\"1\"]}', '{\"status\":\"1\",\"heading\":\"Latest Projects\",\"projects\":[\"12\",\"11\",\"10\"]}', '{\"status\":\"1\",\"heading\":\"Testimonials\",\"testimonials\":[\"4\",\"3\",\"2\"]}', '{\"status\":\"1\",\"heading\":\"Clients\",\"clients\":[\"7\",\"6\",\"5\",\"4\",\"2\",\"3\"]}', '2025-02-06 15:35:46', '2025-02-12 14:03:46');

-- --------------------------------------------------------

--
-- Table structure for table `solution_subcategory`
--

CREATE TABLE `solution_subcategory` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `slug` text NOT NULL,
  `shortDescription` text NOT NULL,
  `description` text NOT NULL,
  `thumbnailImage` int(11) NOT NULL,
  `bannerImage` int(11) NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `solution_subcategory`
--

INSERT INTO `solution_subcategory` (`id`, `admin_id`, `category_id`, `title`, `slug`, `shortDescription`, `description`, `thumbnailImage`, `bannerImage`, `isActive`, `created_at`, `updated_at`) VALUES
(5, 1, 12, 'CPVC Pipes and Fittings', 'cpvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 320, 320, 1, '2025-02-02 06:38:04', '2025-02-13 15:43:51'),
(6, 1, 13, 'CPVC Pipes & Fittings', 'cpvc-pipes-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', 199, 199, 1, '2025-02-10 15:24:28', '2025-02-10 17:36:58'),
(7, 1, 13, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 200, 200, 1, '2025-02-10 15:25:45', '2025-02-10 15:25:45'),
(8, 1, 13, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...</', 202, 202, 1, '2025-02-10 15:27:10', '2025-02-10 15:27:10'),
(9, 1, 13, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 203, 203, 1, '2025-02-10 15:28:09', '2025-02-13 15:28:54'),
(10, 1, 12, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 321, 321, 1, '2025-02-13 15:49:28', '2025-02-13 15:49:28'),
(11, 1, 12, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 322, 322, 1, '2025-02-13 15:50:34', '2025-02-13 15:50:34'),
(12, 1, 12, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 323, 323, 1, '2025-02-13 15:51:59', '2025-02-13 15:51:59'),
(13, 1, 11, 'CPVC Pipes and Fittings', 'cpvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 320, 320, 1, '2025-02-13 15:53:58', '2025-02-13 15:53:58'),
(14, 1, 11, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 321, 321, 1, '2025-02-13 15:54:57', '2025-02-13 15:54:57'),
(15, 1, 11, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 322, 322, 1, '2025-02-13 15:56:07', '2025-02-13 15:56:07'),
(16, 1, 11, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 323, 323, 1, '2025-02-13 15:56:53', '2025-02-13 15:56:53'),
(17, 1, 10, 'CPVC Pipes and Fittings', 'cpvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 320, 320, 1, '2025-02-13 15:57:47', '2025-02-13 15:57:47'),
(18, 1, 10, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 321, 321, 1, '2025-02-13 15:58:26', '2025-02-13 15:58:26'),
(19, 1, 10, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 322, 322, 1, '2025-02-13 15:59:17', '2025-02-13 15:59:17'),
(20, 1, 10, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 323, 323, 1, '2025-02-13 15:59:58', '2025-02-13 15:59:58'),
(21, 1, 9, 'CPVC Pipes and Fittings', 'cpvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 320, 320, 1, '2025-02-13 16:00:49', '2025-02-13 16:00:49'),
(22, 1, 9, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 321, 321, 1, '2025-02-13 16:01:32', '2025-02-13 16:01:32'),
(23, 1, 9, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 322, 322, 1, '2025-02-13 16:02:47', '2025-02-13 16:02:47'),
(24, 1, 9, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 323, 323, 1, '2025-02-13 16:04:41', '2025-02-13 16:04:41'),
(25, 1, 8, 'CPVC Pipes and Fittings', 'cpvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 320, 320, 1, '2025-02-13 16:05:33', '2025-02-13 16:05:33'),
(26, 1, 8, 'UPVC Pipes and Fittings', 'upvc-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 321, 321, 1, '2025-02-13 16:06:14', '2025-02-13 16:06:14'),
(27, 1, 8, 'Column Pipes Systems', 'column-pipes-systems', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 322, 322, 1, '2025-02-13 16:07:27', '2025-02-13 16:07:27'),
(28, 1, 8, 'SWR Pipes and Fittings', 'swr-pipes-and-fittings', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 'Lorem Ipsum is simply dummy text of the printing, typesetting industry. Lorem Ipsum has been...', 323, 323, 1, '2025-02-13 16:08:10', '2025-02-13 16:08:10');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `image` int(11) NOT NULL,
  `iframe` text NOT NULL,
  `isActive` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `admin_id`, `name`, `designation`, `image`, `iframe`, `isActive`, `created_at`, `updated_at`) VALUES
(2, 1, 'A. Jagan Mohan Reddy', 'Sneha Farms Pvt. Ltd.', 195, 'https://www.youtube.com/embed/hjB8K3x03HI', 1, '2025-02-10 08:32:05', '2025-02-10 14:02:05'),
(3, 1, 'Prateek Deshmukh', 'Sneha Farms Pvt. Ltd.', 195, 'https://www.youtube.com/embed/hjB8K3x03HI', 1, '2025-02-10 14:02:42', '2025-02-10 14:02:42'),
(4, 1, 'Prateek Deshmukh', 'Sneha Farms Pvt. Ltd.', 197, 'https://www.youtube.com/embed/hjB8K3x03HI', 1, '2025-02-10 15:13:26', '2025-02-10 15:13:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_page`
--
ALTER TABLE `about_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone_number` (`phone_number`),
  ADD KEY `role` (`role_id`);

--
-- Indexes for table `advantages`
--
ALTER TABLE `advantages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogCategory`
--
ALTER TABLE `blogCategory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms`
--
ALTER TABLE `cms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committee`
--
ALTER TABLE `committee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `governance`
--
ALTER TABLE `governance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `governanceCategory`
--
ALTER TABLE `governanceCategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage`
--
ALTER TABLE `homepage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `investorContact`
--
ALTER TABLE `investorContact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menuItem`
--
ALTER TABLE `menuItem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `newsroom`
--
ALTER TABLE `newsroom`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `ourValues`
--
ALTER TABLE `ourValues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pdf`
--
ALTER TABLE `pdf`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pressRelease`
--
ALTER TABLE `pressRelease`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resourceLibrary`
--
ALTER TABLE `resourceLibrary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`),
  ADD KEY `adminId` (`admin_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solutions`
--
ALTER TABLE `solutions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `solution_category`
--
ALTER TABLE `solution_category`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `solution_subcategory`
--
ALTER TABLE `solution_subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_page`
--
ALTER TABLE `about_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `advantages`
--
ALTER TABLE `advantages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `blogCategory`
--
ALTER TABLE `blogCategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cms`
--
ALTER TABLE `cms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `committee`
--
ALTER TABLE `committee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `governance`
--
ALTER TABLE `governance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `governanceCategory`
--
ALTER TABLE `governanceCategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `homepage`
--
ALTER TABLE `homepage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `investorContact`
--
ALTER TABLE `investorContact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=326;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menuItem`
--
ALTER TABLE `menuItem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `newsroom`
--
ALTER TABLE `newsroom`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `ourValues`
--
ALTER TABLE `ourValues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pdf`
--
ALTER TABLE `pdf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pressRelease`
--
ALTER TABLE `pressRelease`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `resourceLibrary`
--
ALTER TABLE `resourceLibrary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `solutions`
--
ALTER TABLE `solutions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `solution_category`
--
ALTER TABLE `solution_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `solution_subcategory`
--
ALTER TABLE `solution_subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `adminId` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
