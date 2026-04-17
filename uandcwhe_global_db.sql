-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 16, 2026 at 04:31 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uandcwhe_global_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trip_id` int(11) NOT NULL,
  `seat_number` varchar(10) NOT NULL,
  `booking_reference` varchar(20) NOT NULL,
  `booking_date` datetime NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `status` enum('confirmed','cancelled','completed') DEFAULT 'confirmed',
  `notes` text DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `trip_id`, `seat_number`, `booking_reference`, `booking_date`, `payment_status`, `payment_method`, `amount_paid`, `status`, `notes`, `createdAt`, `updatedAt`, `deletedAt`) VALUES
(1, 5, 1, 'A1', 'UCW14EC98CC', '2025-07-18 14:59:26', 'paid', 'cash', 15000.00, 'confirmed', NULL, '2025-07-18 14:59:26', '2025-07-18 15:36:03', NULL),
(2, 7, 2, 'A1', 'UCW327E6831', '2025-07-31 13:44:07', 'pending', 'card', 35000.00, 'confirmed', NULL, '2025-07-31 13:44:07', '2025-07-31 13:44:07', NULL),
(3, 9, 2, 'A2', 'UCWBAD624B8', '2025-09-26 16:13:33', 'paid', 'cash', 35000.00, 'confirmed', NULL, '2025-09-26 16:13:33', '2025-10-29 13:31:36', NULL),
(4, 10, 2, 'A3', 'UCWB96F1DF9', '2025-10-29 13:50:14', 'pending', 'cash', 35000.00, 'confirmed', NULL, '2025-10-29 13:50:14', '2025-10-29 13:50:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` int(11) NOT NULL,
  `plate_number` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `image_path` varchar(100) DEFAULT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('active','maintenance','retired') DEFAULT 'active',
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `plate_number`, `brand`, `model`, `image_path`, `capacity`, `status`, `createdAt`, `updatedAt`, `deletedAt`) VALUES
(1, 'FST-118-YK', 'Toyota', 'High Roof', '../assets/buses/bus_6889cd062ce8d.png', 18, 'active', '2025-07-18 14:30:12', '2025-07-30 07:43:02', NULL),
(2, 'FST-117-YK', 'Toyota', 'Hiace', '../assets/buses/bus_6889cd530a1b6.png', 18, 'maintenance', '2025-07-18 14:30:12', '2025-12-16 12:58:18', NULL),
(3, 'KRD-342-YK', 'Toyota', 'Bullet', '../assets/buses/bus_6889cdb812c95.jpg', 18, 'active', '2025-07-18 14:30:12', '2025-07-30 07:46:00', NULL),
(4, 'MUS-467-YK', 'Toyota', 'High Roof', '../assets/buses/bus_6889ce2fa5de9.png', 18, 'active', '2025-07-18 14:30:12', '2025-07-30 07:47:59', NULL),
(5, 'MUS-314-YH', 'Toyota', 'Sienna', '../assets/buses/bus_6889ce72b4298.jpg', 12, 'active', '2025-07-18 14:30:12', '2025-07-30 07:49:06', NULL),
(6, 'EPE-396-YH', 'Toyota', 'Sienna', '../assets/buses/bus_6889cea77b8cf.jpg', 12, 'active', '2025-07-18 14:30:12', '2025-07-30 07:49:59', NULL),
(7, 'JJJ-126-YK', 'Toyota', 'HUMMER', '../assets/buses/bus_6889cf2bca023.jpg', 18, 'active', '2025-07-18 14:30:12', '2025-07-30 07:52:11', NULL),
(8, 'AAA-912-YH', 'Mercedes-Benz', 'CARGO BUS', '../assets/buses/bus_6889d0239c199.png', 22, 'active', '2025-07-18 14:30:12', '2025-07-30 07:56:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_payments`
--

CREATE TABLE `dispatch_payments` (
  `id` int(11) NOT NULL,
  `dispatch_request_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_reference` varchar(255) NOT NULL,
  `gateway_response` text DEFAULT NULL,
  `status` enum('pending','successful','failed','cancelled','refunded') DEFAULT 'pending',
  `processed_at` datetime DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_requests`
--

CREATE TABLE `dispatch_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rider_id` int(11) DEFAULT NULL,
  `dispatch_reference` varchar(20) NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `item_description` text DEFAULT NULL,
  `item_weight` decimal(5,2) DEFAULT NULL,
  `item_value` decimal(10,2) DEFAULT NULL,
  `pickup_address` text NOT NULL,
  `pickup_contact_name` varchar(255) NOT NULL,
  `pickup_contact_phone` varchar(255) NOT NULL,
  `pickup_lat` decimal(10,7) DEFAULT NULL,
  `pickup_lng` decimal(10,7) DEFAULT NULL,
  `delivery_address` text NOT NULL,
  `delivery_contact_name` varchar(255) NOT NULL,
  `delivery_contact_phone` varchar(255) NOT NULL,
  `delivery_lat` decimal(10,7) DEFAULT NULL,
  `delivery_lng` decimal(10,7) DEFAULT NULL,
  `preferred_pickup_time` datetime DEFAULT NULL,
  `preferred_delivery_time` datetime DEFAULT NULL,
  `actual_pickup_time` datetime DEFAULT NULL,
  `actual_delivery_time` datetime DEFAULT NULL,
  `distance_km` decimal(8,2) DEFAULT NULL,
  `estimated_duration_minutes` int(11) DEFAULT NULL,
  `base_fare` decimal(10,2) NOT NULL,
  `additional_charges` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','assigned','picked_up','in_transit','delivered','cancelled','rejected') DEFAULT 'pending',
  `priority` enum('normal','urgent','express') DEFAULT 'normal',
  `special_instructions` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL,
  `rating_by_customer` int(1) DEFAULT NULL,
  `rating_by_rider` int(1) DEFAULT NULL,
  `customer_feedback` text DEFAULT NULL,
  `rider_feedback` text DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_riders`
--

CREATE TABLE `dispatch_riders` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `license_number` varchar(255) DEFAULT NULL,
  `vehicle_type` enum('bicycle','motorcycle','car','van') NOT NULL,
  `vehicle_plate` varchar(255) DEFAULT NULL,
  `status` enum('available','busy','offline','suspended') DEFAULT 'available',
  `rating` decimal(3,2) DEFAULT 0.00,
  `total_deliveries` int(11) DEFAULT 0,
  `current_location_lat` decimal(10,7) DEFAULT NULL,
  `current_location_lng` decimal(10,7) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `joined_date` datetime NOT NULL,
  `last_active` datetime DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispatch_status_history`
--

CREATE TABLE `dispatch_status_history` (
  `id` int(11) NOT NULL,
  `dispatch_request_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by_user_id` int(11) DEFAULT NULL,
  `changed_by_rider_id` int(11) DEFAULT NULL,
  `location_lat` decimal(10,7) DEFAULT NULL,
  `location_lng` decimal(10,7) DEFAULT NULL,
  `createdAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `license_number` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL,
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `license_number`, `phone`, `is_active`, `createdAt`, `updatedAt`, `deletedAt`) VALUES
(1, 'Adebayo Johnson', 'DL001234567', '+2348012345678', 1, '2025-07-18 14:30:12', '2025-07-18 14:30:12', NULL),
(2, 'Chukwuma Okafor', 'DL001234568', '+2348012345679', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(3, 'Fatima Abdullahi', 'DL001234569', '+2348012345680', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(4, 'Emmanuel Bassey', 'DL001234570', '+2348012345681', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(5, 'Kemi Adeyemi', 'DL001234571', '+2348012345682', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(6, 'Ibrahim Musa', 'DL001234572', '+2348012345683', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(7, 'Grace Okoro', 'DL001234573', '+2348012345684', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL),
(8, 'Tunde Afolabi', 'DL001234574', '+2348012345685', 1, '2025-07-18 14:30:13', '2025-07-18 14:30:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `guest_sessions`
--

CREATE TABLE `guest_sessions` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `request_data` text NOT NULL,
  `estimated_cost` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_categories`
--

CREATE TABLE `item_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `base_rate_per_km` decimal(8,2) NOT NULL,
  `minimum_charge` decimal(8,2) NOT NULL,
  `weight_limit_kg` decimal(8,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `icon` varchar(255) DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `item_categories`
--

INSERT INTO `item_categories` (`id`, `name`, `description`, `base_rate_per_km`, `minimum_charge`, `weight_limit_kg`, `is_active`, `icon`, `createdAt`, `updatedAt`) VALUES
(1, 'Documents', 'Important papers, contracts, certificates', 15.00, 100.00, 1.00, 1, 'file-text', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(2, 'Electronics', 'Phones, laptops, gadgets', 25.00, 200.00, 5.00, 1, 'smartphone', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(3, 'Food & Beverages', 'Meals, drinks, groceries', 20.00, 150.00, 10.00, 1, 'utensils', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(4, 'Clothing', 'Garments, shoes, accessories', 18.00, 120.00, 8.00, 1, 'shirt', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(5, 'Medicine', 'Prescription drugs, medical supplies', 30.00, 250.00, 3.00, 1, 'plus-circle', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(6, 'Flowers & Gifts', 'Special occasions, surprises', 22.00, 180.00, 5.00, 1, 'gift', '2025-07-26 18:55:58', '2025-07-26 18:55:58'),
(7, 'General Items', 'Other miscellaneous items', 20.00, 150.00, 15.00, 1, 'package', '2025-07-26 18:55:58', '2025-07-26 18:55:58');

-- --------------------------------------------------------

--
-- Table structure for table `journal_entries`
--

CREATE TABLE `journal_entries` (
  `id` int(11) NOT NULL,
  `journal_no` varchar(30) NOT NULL,
  `journal_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `source_module` varchar(50) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `status` enum('Pending','Approved','Posted','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `timezone` varchar(255) DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `code`, `timezone`, `createdAt`, `updatedAt`) VALUES
(1, 'Lagos', 'IKR', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-28 08:14:39'),
(2, 'Abuja', 'ABV', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(3, 'Port Harcourt', 'PHC', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(4, 'Kano', 'KAN', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(5, 'UYO', 'UYO', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-30 15:51:44'),
(6, 'Benin City', 'BEN', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(7, 'Enugu', 'ENU', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(8, 'Kaduna', 'KAD', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(9, 'Jos', 'JOS', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(10, 'Warri', 'WRI', 'Africa/Lagos', '2025-07-18 14:30:12', '2025-07-18 14:30:12'),
(11, 'Owerri', 'OWR', 'Africa/Lagos', '2025-07-30 11:48:56', '2025-07-30 15:21:27'),
(21, 'Abakaliki', 'AB', 'Africa/Lagos', '2025-07-30 15:48:18', '2025-07-30 15:48:18'),
(22, 'Ikom', 'IKM', 'Africa/Lagos', '2025-07-30 15:49:20', '2025-07-30 15:49:20'),
(23, 'Ugep', 'UG', 'Africa/Lagos', '2025-07-30 15:49:56', '2025-07-30 15:49:56'),
(24, 'Umuahia', 'UMU', 'Africa/Lagos', '2025-07-30 15:50:57', '2025-07-30 15:50:57'),
(25, 'Calabar', 'CAL', 'Africa/Lagos', '2025-07-30 15:52:09', '2025-07-30 15:52:09'),
(26, 'DELTA', 'DLT', 'Africa/Lagos', '2025-07-30 15:52:52', '2025-07-30 15:52:52'),
(27, 'Nnewi', 'NWI', 'Africa/Lagos', '2025-07-30 15:53:19', '2025-07-30 15:53:19'),
(28, 'Ekwulobia', 'EKW', 'Africa/Lagos', '2025-07-30 15:53:52', '2025-07-30 15:53:52'),
(29, 'Aba', 'ABA', 'Africa/Lagos', '2025-07-30 15:59:35', '2025-07-30 15:59:35');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed_amount') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `minimum_order` decimal(10,2) DEFAULT 0.00,
  `maximum_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `description`, `discount_type`, `discount_value`, `minimum_order`, `maximum_discount`, `usage_limit`, `used_count`, `valid_from`, `valid_until`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME10', 'Welcome discount - 10% off first order', 'percentage', 10.00, 500.00, 1000.00, NULL, 0, '2025-07-26 19:03:20', '2026-07-26 19:03:20', 1, '2025-07-26 19:03:20', '2025-07-26 19:03:20'),
(2, 'SAVE500', 'Save ₦500 on orders above ₦2000', 'fixed_amount', 500.00, 2000.00, NULL, NULL, 0, '2025-07-26 19:03:20', '2026-01-26 19:03:20', 1, '2025-07-26 19:03:20', '2025-07-26 19:03:20'),
(3, 'FLASH20', 'Flash sale - 20% off limited time', 'percentage', 20.00, 1000.00, 2000.00, 100, 0, '2025-07-26 19:03:20', '2025-08-26 19:03:20', 1, '2025-07-26 19:03:20', '2025-07-26 19:03:20'),
(4, 'STUDENT15', 'Student discount - 15% off', 'percentage', 15.00, 300.00, 1500.00, NULL, 0, '2025-07-26 19:03:20', '2026-07-26 19:03:20', 1, '2025-07-26 19:03:20', '2025-07-26 19:03:20');

-- --------------------------------------------------------

--
-- Table structure for table `refresh_tokens`
--

CREATE TABLE `refresh_tokens` (
  `token` varchar(255) NOT NULL,
  `userId` int(11) NOT NULL,
  `expiresAt` datetime NOT NULL,
  `revoked` tinyint(1) DEFAULT 0,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `revoked_tokens`
--

CREATE TABLE `revoked_tokens` (
  `id` int(11) NOT NULL,
  `token` varchar(512) NOT NULL,
  `expires_at` datetime NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` text DEFAULT NULL,
  `data_type` enum('string','number','boolean','json') DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Accountant','Operations','Mechanic','Dispatcher','Manager') DEFAULT 'Operations',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions-old`
--

CREATE TABLE `transactions-old` (
  `id` int(11) NOT NULL,
  `transaction_type` varchar(50) NOT NULL,
  `transaction_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `related_bus_id` int(11) DEFAULT NULL,
  `related_driver_id` int(11) DEFAULT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `journal_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('Pending Accounting','Approved','Posted','Cancelled') DEFAULT 'Pending Accounting',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `is_visible_to_accounting_only` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `departure_location_id` int(11) NOT NULL,
  `arrival_location_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `estimated_arrival` datetime NOT NULL,
  `fare` decimal(10,2) NOT NULL,
  `status` enum('scheduled','ongoing','completed','cancelled') DEFAULT 'scheduled',
  `image_path` varchar(100) DEFAULT NULL,
  `createdAt` datetime NOT NULL,
  `updatedAt` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `bus_id`, `driver_id`, `departure_location_id`, `arrival_location_id`, `departure_time`, `estimated_arrival`, `fare`, `status`, `image_path`, `createdAt`, `updatedAt`) VALUES
(1, 1, 1, 1, 27, '2025-07-30 16:00:00', '2025-07-30 22:00:00', 25000.00, 'ongoing', '../assets/buses/bus_6889cd062ce8d.png', '2025-07-18 14:30:13', '2025-07-18 14:30:13'),
(2, 2, 1, 1, 11, '2026-02-20 15:00:00', '2026-02-20 23:04:00', 35000.00, 'ongoing', '../assets/buses/bus_6889cd530a1b6.png', '2025-07-18 14:30:13', '2025-07-18 14:30:13'),
(3, 3, 3, 1, 11, '2025-07-31 16:00:00', '2025-07-31 21:00:00', 35000.00, 'ongoing', '../assets/buses/bus_6889cdb812c95.jpg', '2025-07-18 14:30:13', '2025-07-18 14:30:13'),
(4, 4, 4, 1, 3, '2025-08-01 06:00:00', '2025-08-01 18:00:00', 35000.00, 'scheduled', '../assets/buses/bus_6889ce2fa5de9.png', '2025-07-18 14:30:13', '2025-07-18 14:30:13'),
(5, 5, 8, 1, 29, '2025-07-31 15:30:00', '2025-07-31 20:30:00', 30000.00, 'ongoing', '../assets/buses/bus_6889ce72b4298.jpg', '2025-07-18 14:30:13', '2025-07-18 14:30:13'),
(6, 7, 6, 1, 11, '2025-09-25 00:00:00', '2025-09-25 16:00:00', 35000.00, 'ongoing', '../assets/buses/bus_6889cf2bca023.jpg', '2025-07-31 11:07:56', '2025-07-31 11:07:56'),
(7, 4, 2, 1, 29, '2025-10-31 11:39:00', '2025-10-31 19:39:00', 35000.00, 'scheduled', NULL, '2025-10-31 06:40:49', '2025-10-31 06:40:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `is_active_transport` tinyint(1) NOT NULL DEFAULT 1,
  `is_active_logistics` tinyint(1) NOT NULL DEFAULT 1,
  `role` enum('customer','admin','super_admin') DEFAULT 'customer',
  `preferred_payment_method` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `password` varchar(60) NOT NULL,
  `verification_token` varchar(255) DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `verification_token_expires` datetime DEFAULT NULL COMMENT 'Expiration time for verification token (24 hours after registration)',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `is_admin` enum('1','0') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `birth_date`, `is_active_transport`, `is_active_logistics`, `role`, `preferred_payment_method`, `email_verified_at`, `password`, `verification_token`, `remember_token`, `verification_token_expires`, `created_at`, `updated_at`, `is_admin`) VALUES
(4, 'Oluwole Toyin', 'opetoks@yahoo.co.uk', NULL, NULL, NULL, 1, 1, 'customer', NULL, NULL, '$2b$12$VxquPJSwUnUeODNny2RFTOnUu6yT6LVhzr3IpZSPY.J4o5aY8/rHK', '9a308b9b-55dd-4877-9174-0d9fa7aa3ea1', NULL, '2025-07-09 10:54:53', '2025-07-08 10:54:53', '2025-07-08 10:54:53', '0'),
(5, 'Opeyemi Akinluyi', 'opeyemi.akinluyi@thearenamarket.com', '07032270305', NULL, NULL, 1, 1, 'customer', NULL, NULL, '$2y$10$7hHE3m2MwMfkrI6UODQUceoPiqmKt57Ltr.HcuFlg21JbmTzJLRZm', NULL, NULL, NULL, '2025-07-18 13:54:30', '2025-07-18 13:54:30', '1'),
(6, 'Admin User', 'admin@ucwheels.com', NULL, NULL, NULL, 1, 1, 'admin', NULL, NULL, '$2b$12$VxquPJSwUnUeODNny2RFTOnUu6yT6LVhzr3IpZSPY.J4o5aY8/rHK', NULL, NULL, NULL, '2025-07-26 18:55:58', '2025-07-26 18:55:58', '0'),
(7, 'Adeola Tokunbo', 'opetoks@gmail.com', '07017870050', NULL, NULL, 1, 1, 'customer', NULL, NULL, '$2y$10$ao7BnpT51GGHTqucR6ITzu2bI/LkqENE6AEdvTCUtITnKgCuJuQle', NULL, NULL, NULL, '2025-07-31 11:30:37', '2025-07-31 11:30:37', '0'),
(8, 'DAISI OGUNMOKUN', 'daisiogunmokun@gmail.com', '08023196004', NULL, NULL, 1, 1, 'customer', NULL, NULL, '$2y$10$3VtlpZsf.4rw8WN4la9jp.fRQes0TcDPB9VlD9GKVDr5vVqWuLJRq', NULL, NULL, NULL, '2025-08-24 07:43:05', '2025-08-24 07:43:05', '0'),
(9, 'Olusesi Ahmed', 'olusesia@gmail.com', '08074574512', NULL, NULL, 1, 1, 'admin', NULL, NULL, '$2y$10$jT7HqH2rp4p.zFagU8HnOOOCpbQlXEXaSRJCBJLkuQjOPuKxoT8M2', NULL, NULL, NULL, '2025-09-25 08:10:57', '2025-09-25 08:10:57', '1'),
(10, 'Ukaegbu Okechukwu', 'ukaegbuokechukwu123@gmail.com', '08167411494', NULL, NULL, 1, 1, 'customer', NULL, NULL, '$2y$10$7hHE3m2MwMfkrI6UODQUceoPiqmKt57Ltr.HcuFlg21JbmTzJLRZm', NULL, NULL, NULL, '2025-10-26 18:19:51', '2025-10-26 18:19:51', '0'),
(11, 'Victory Onyesi', 'victory@uandcwheels.com', '08057905302', NULL, NULL, 1, 1, 'admin', NULL, NULL, '$2y$10$7hHE3m2MwMfkrI6UODQUceoPiqmKt57Ltr.HcuFlg21JbmTzJLRZm', NULL, NULL, NULL, '2025-10-26 18:19:51', '2025-10-26 18:19:51', '1'),
(12, 'ajibola abdulateef', 'abdulateef.ajibola@uandcwheels.com', '08093822137', NULL, NULL, 1, 1, 'admin', NULL, NULL, '$2y$10$7hHE3m2MwMfkrI6UODQUceoPiqmKt57Ltr.HcuFlg21JbmTzJLRZm', NULL, NULL, NULL, '2025-10-26 18:19:51', '2025-10-26 18:19:51', '1'),
(13, 'Peter Uwhubetine', 'peter.uwhubetine@thearenamarket.com', '08023327578', NULL, NULL, 1, 1, 'admin', NULL, NULL, '$2y$10$7hHE3m2MwMfkrI6UODQUceoPiqmKt57Ltr.HcuFlg21JbmTzJLRZm', NULL, NULL, NULL, '2025-10-26 18:19:51', '2025-10-26 18:19:51', '1');

-- --------------------------------------------------------

--
-- Table structure for table `user_promo_usage`
--

CREATE TABLE `user_promo_usage` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `promo_code_id` int(11) NOT NULL,
  `dispatch_request_id` int(11) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL,
  `used_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_reference` (`booking_reference`),
  ADD UNIQUE KEY `bookings_booking_reference` (`booking_reference`),
  ADD KEY `bookings_user_id` (`user_id`),
  ADD KEY `bookings_trip_id` (`trip_id`),
  ADD KEY `bookings_payment_status` (`payment_status`),
  ADD KEY `bookings_status` (`status`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plate_number` (`plate_number`);

--
-- Indexes for table `dispatch_payments`
--
ALTER TABLE `dispatch_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `dispatch_request_id` (`dispatch_request_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `dispatch_requests`
--
ALTER TABLE `dispatch_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dispatch_reference` (`dispatch_reference`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `rider_id` (`rider_id`),
  ADD KEY `status` (`status`),
  ADD KEY `payment_status` (`payment_status`),
  ADD KEY `priority` (`priority`),
  ADD KEY `preferred_pickup_time` (`preferred_pickup_time`);

--
-- Indexes for table `dispatch_riders`
--
ALTER TABLE `dispatch_riders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `status` (`status`),
  ADD KEY `vehicle_type` (`vehicle_type`);

--
-- Indexes for table `dispatch_status_history`
--
ALTER TABLE `dispatch_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dispatch_request_id` (`dispatch_request_id`),
  ADD KEY `status` (`status`),
  ADD KEY `changed_by_user_id` (`changed_by_user_id`),
  ADD KEY `changed_by_rider_id` (`changed_by_rider_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `license_number` (`license_number`);

--
-- Indexes for table `guest_sessions`
--
ALTER TABLE `guest_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`);

--
-- Indexes for table `item_categories`
--
ALTER TABLE `item_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `journal_no` (`journal_no`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`),
  ADD UNIQUE KEY `password_reset_tokens_email` (`email`),
  ADD KEY `password_reset_tokens_token` (`token`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD PRIMARY KEY (`token`),
  ADD KEY `userId` (`userId`);

--
-- Indexes for table `revoked_tokens`
--
ALTER TABLE `revoked_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `transactions-old`
--
ALTER TABLE `transactions-old`
  ADD PRIMARY KEY (`id`),
  ADD KEY `journal_id` (`journal_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `departure_location_id` (`departure_location_id`),
  ADD KEY `arrival_location_id` (`arrival_location_id`),
  ADD KEY `trips_bus_id` (`bus_id`),
  ADD KEY `trips_driver_id` (`driver_id`),
  ADD KEY `trips_departure_time` (`departure_time`),
  ADD KEY `trips_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_promo_usage`
--
ALTER TABLE `user_promo_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `promo_code_id` (`promo_code_id`),
  ADD KEY `dispatch_request_id` (`dispatch_request_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `dispatch_payments`
--
ALTER TABLE `dispatch_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dispatch_requests`
--
ALTER TABLE `dispatch_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dispatch_riders`
--
ALTER TABLE `dispatch_riders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dispatch_status_history`
--
ALTER TABLE `dispatch_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `guest_sessions`
--
ALTER TABLE `guest_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_categories`
--
ALTER TABLE `item_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `journal_entries`
--
ALTER TABLE `journal_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `revoked_tokens`
--
ALTER TABLE `revoked_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions-old`
--
ALTER TABLE `transactions-old`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user_promo_usage`
--
ALTER TABLE `user_promo_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`);

--
-- Constraints for table `dispatch_payments`
--
ALTER TABLE `dispatch_payments`
  ADD CONSTRAINT `dispatch_payments_request_fk` FOREIGN KEY (`dispatch_request_id`) REFERENCES `dispatch_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dispatch_requests`
--
ALTER TABLE `dispatch_requests`
  ADD CONSTRAINT `dispatch_requests_rider_fk` FOREIGN KEY (`rider_id`) REFERENCES `dispatch_riders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dispatch_requests_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dispatch_status_history`
--
ALTER TABLE `dispatch_status_history`
  ADD CONSTRAINT `dispatch_status_history_request_fk` FOREIGN KEY (`dispatch_request_id`) REFERENCES `dispatch_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dispatch_status_history_rider_fk` FOREIGN KEY (`changed_by_rider_id`) REFERENCES `dispatch_riders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dispatch_status_history_user_fk` FOREIGN KEY (`changed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `journal_entries`
--
ALTER TABLE `journal_entries`
  ADD CONSTRAINT `journal_entries_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `journal_entries_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD CONSTRAINT `refresh_tokens_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `users` (`id`);

--
-- Constraints for table `revoked_tokens`
--
ALTER TABLE `revoked_tokens`
  ADD CONSTRAINT `revoked_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transactions-old`
--
ALTER TABLE `transactions-old`
  ADD CONSTRAINT `transactions-old_ibfk_1` FOREIGN KEY (`journal_id`) REFERENCES `journal_entries` (`id`),
  ADD CONSTRAINT `transactions-old_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions-old_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `trips_ibfk_2` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `trips_ibfk_3` FOREIGN KEY (`departure_location_id`) REFERENCES `locations` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `trips_ibfk_4` FOREIGN KEY (`arrival_location_id`) REFERENCES `locations` (`id`) ON DELETE NO ACTION ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
