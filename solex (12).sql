-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 03:59 PM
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
-- Database: `solex`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `bid` int(11) NOT NULL,
  `bname` varchar(80) NOT NULL,
  `bpic` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`bid`, `bname`, `bpic`) VALUES
(1, 'Nike', 'uploads/Nike.jpg'),
(9, 'Adidas', 'uploads/adidas-logo-png-black-0.png'),
(12, 'Puma ', 'uploads/puma-logo-png-1.png'),
(22, 'Skechers ', 'uploads/Skechers.png'),
(23, 'Bata ', 'uploads/320dca6a6dc9b558c54483bd6d57ca38.png'),
(24, 'Reebok ', 'uploads/56f5a1af27cac77576c8f35f582c66f0.png'),
(25, 'New Balance ', 'uploads/new-balance-logo-png-white-0.png'),
(26, 'Campus ', 'uploads/logo_-02_53777780-c212-4164-a815-374989629149_200x.avif'),
(27, 'Red Tape', 'uploads/Red-Tape-Logo-Vector.svg-.png'),
(28, 'Sparx ', 'uploads/sparx-logo-png_seeklogo-324277.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `userid`, `pid`, `quantity`, `created_at`) VALUES
(1, 0, 0, 6, '2026-08-21 10:01:16'),
(5, 0, 13, 2, '2026-08-21 17:07:41'),
(6, 0, 12, 1, '2026-08-21 17:07:45'),
(29, 12, 19, 2, '2026-09-19 19:16:55'),
(30, 12, 18, 2, '2026-09-19 19:17:21'),
(38, 15, 17, 1, '2026-10-28 17:33:57'),
(44, 2, 15, 1, '2026-11-13 16:12:05');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cid` int(11) NOT NULL,
  `cname` varchar(50) NOT NULL,
  `cpic` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cid`, `cname`, `cpic`) VALUES
(44, 'Sports Shoes', 'uploads/PU097SH552EMTH-2.webp'),
(45, 'Casual Shoes', 'uploads/4_5c1e2468-f31f-47d5-8a09-0da85ed12fc9.webp'),
(49, 'Walking Shoes', 'uploads/1_e9695763-fd2e-4743-99b2-08431c82346f.webp'),
(50, 'Running Shoes ', 'uploads/4_3e911626-c60d-43ff-9ac0-8bebe704246d.webp'),
(51, 'SLIDES & CLOGS FOR MEN ', 'uploads/4_c6bbdb90-6e1d-4bc9-ac2a-273dce453ba3.webp'),
(52, 'LOW PROFILE SNEAKERS  ', 'uploads/1203A879.250_1.webp'),
(53, 'Slip-On Shoes ', 'uploads/1_b82022c9-3ca6-4a31-bf9b-5fd2952b8374.webp'),
(60, 'xksks ', 'uploads/ChatGPT Image Sep 15, 2026, 07_21_28 PM.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `order_id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'COD',
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`order_id`, `userid`, `order_date`, `total_amount`, `payment_method`, `status`) VALUES
(1, 2, '2026-08-26 15:19:26', 1299.00, 'COD', 'Cancelled'),
(2, 2, '2026-08-26 15:32:34', 1399.00, 'COD', 'Delivered'),
(3, 2, '2026-08-28 12:52:08', 399.00, 'COD', 'Confirmed'),
(4, 2, '2026-08-29 16:13:51', 1000.00, 'COD', 'Processing'),
(5, 2, '2026-08-29 23:19:29', 4999.00, 'COD', 'Pending'),
(6, 2, '2026-08-29 23:27:13', 29998.00, 'COD', 'Delivered'),
(7, 2, '2026-08-30 00:36:17', 4999.00, 'COD', 'Pending'),
(8, 2, '2026-08-30 00:37:17', 14999.00, 'COD', 'Processing'),
(9, 2, '2026-08-30 00:38:55', 14999.00, 'COD', 'Shipped'),
(10, 12, '2026-09-18 21:43:37', 1299.00, 'COD', 'Shipped'),
(11, 12, '2026-09-18 21:43:54', 1299.00, 'COD', 'Delivered'),
(12, 2, '2026-09-19 23:55:32', 8999.00, 'COD', 'Delivered'),
(13, 2, '2026-09-19 23:57:29', 14999.00, 'COD', 'Shipped'),
(15, 12, '2026-09-20 00:19:54', 14999.00, 'Cash on Delivery', 'Pending'),
(18, 12, '2026-09-20 00:31:42', 14999.00, 'UPI', 'Delivered'),
(19, 12, '2026-09-20 00:35:10', 6298.00, 'Cash on Delivery', 'Confirmed'),
(20, 2, '2026-09-21 10:34:22', 77996.00, 'Cash on Delivery', 'Pending'),
(21, 2, '2026-11-13 20:39:40', 29998.00, 'UPI', 'Pending'),
(22, 2, '2026-11-13 21:13:11', 1299.00, 'Cash on Delivery', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_detail`
--

CREATE TABLE `tbl_order_detail` (
  `detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order_detail`
--

INSERT INTO `tbl_order_detail` (`detail_id`, `order_id`, `pid`, `quantity`, `price`) VALUES
(1, 1, 13, 1, 0.00),
(2, 2, 9, 1, 0.00),
(3, 2, 12, 1, 0.00),
(4, 3, 12, 1, 0.00),
(5, 4, 9, 1, 0.00),
(6, 5, 14, 1, 4999.00),
(7, 6, 18, 2, 14999.00),
(8, 7, 14, 1, 4999.00),
(9, 8, 19, 1, 14999.00),
(10, 9, 19, 1, 14999.00),
(11, 10, 11, 1, 1299.00),
(12, 11, 11, 1, 1299.00),
(13, 12, 15, 1, 8999.00),
(14, 13, 19, 1, 14999.00),
(16, 15, 19, 1, 14999.00),
(17, 18, 19, 1, 14999.00),
(18, 19, 14, 1, 4999.00),
(19, 19, 10, 1, 1299.00),
(20, 20, 19, 2, 14999.00),
(21, 20, 17, 1, 34999.00),
(22, 20, 20, 1, 12999.00),
(23, 21, 18, 1, 14999.00),
(24, 21, 19, 1, 14999.00),
(25, 22, 11, 1, 1299.00);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `pid` int(11) NOT NULL,
  `cid` int(11) NOT NULL,
  `pname` varchar(80) NOT NULL,
  `pic` text NOT NULL,
  `description` text NOT NULL,
  `gender` text NOT NULL,
  `material` varchar(80) NOT NULL,
  `brand_name` varchar(80) NOT NULL,
  `best_seller` tinyint(1) NOT NULL,
  `new_arrival` tinyint(1) NOT NULL,
  `discount` varchar(50) NOT NULL,
  `limted_edition` tinyint(1) NOT NULL,
  `pprice` int(11) NOT NULL,
  `pmrp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`pid`, `cid`, `pname`, `pic`, `description`, `gender`, `material`, `brand_name`, `best_seller`, `new_arrival`, `discount`, `limted_edition`, `pprice`, `pmrp`) VALUES
(9, 43, 'Running Shoes', 'PU097SH552EMTH-2.webp', 'bvcjhvk,m', 'Men', '7', '9', 0, 0, '10', 0, 1000, 1200),
(10, 43, 'Air1', '4_3e911626-c60d-43ff-9ac0-8bebe704246d.webp', 'QWERTYU SDFGHJ RTYUIKM FGHJK ', 'Men', '7', '1', 0, 0, '25', 0, 1299, 1499),
(11, 45, 'Shoes 1', '2_ba534b5f-b722-4c82-8a82-7a856e5ec72d.webp', 'ASDFG HJKL ASDFGH ', 'Men', '10', '9', 1, 1, '10', 0, 1299, 1499),
(12, 51, 'Slides ', '4_c6bbdb90-6e1d-4bc9-ac2a-273dce453ba3.webp', 'ZXCVB KJHG VBNMK', 'Men', '7', '12', 1, 0, '5', 0, 399, 499),
(13, 52, 'Black Fade Sneakers', '1_b82022c9-3ca6-4a31-bf9b-5fd2952b8374.webp', 'QWERT YUIO FGHJ HJK', 'Women', '6', '9', 1, 0, '10', 0, 1299, 1499),
(14, 43, 'DRIPP Off White Mens Sneakers', '4_c4c70ddf-5488-4dca-82b6-b4c196dceb71.png', 'DRIPP Off White Mens Sneakers', 'Men', '6', '26', 1, 0, '10', 0, 4999, 5999),
(15, 43, 'Sneakers', 'DRIPP_22G-13383_GRNLILY-ICEBERG_01_900x (1).png', 'DRIPP SNEAKERS', 'Men', '9', '22', 1, 1, '10', 1, 8999, 9999),
(16, 43, 'DRIPP Off White Mens Sneakers', 'DRIPP_22G-13383_GRNLILY-ICEBERG_01_900x (1).png', 'DRIPP Off White Mens Sneakers', 'Women', '10', '26', 1, 0, '10', 0, 4999, 5999),
(17, 52, 'AIR JORDAN 1 RETRO HIGH OG', '4_26d665dc-55b6-43d4-94a4-c50a192fc0ca.webp', 'AIR JORDAN 1 RETRO HIGH OG', 'Women', '10', '1', 1, 1, '10', 0, 34999, 35999),
(18, 49, 'New Balance', '1_691a95b2-6a86-4556-a134-7cc3c5f4224f.webp', 'New Balance', 'Men', '7', '25', 1, 1, '10', 0, 14999, 15999),
(19, 49, 'New Balance', '1_f8303fc2-0e33-462b-8f04-d24f4915c6c4.webp', 'New Balance', 'Men', '9', '25', 1, 0, '10', 0, 14999, 15999),
(20, 50, 'ZOOM VOMERO 5 SE', '4_d931324a-1944-4c13-9ed3-303d69d72791.webp', 'ZOOM VOMERO 5 SE', 'Men', '10', '24', 1, 0, '15', 0, 12999, 15999);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobileno` varchar(10) NOT NULL,
  `address` varchar(300) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `username`, `password`, `email`, `mobileno`, `address`, `role`) VALUES
(1, 'Hari', '123456', 'hari@gmail.com', '6352698256', 'surat', 'admin'),
(2, 'Ankit', '123456', 'ankit@gmail.com', '9898550981', 'Vesu', 'user'),
(11, 'Nimesh ', '123456', 'bhavyamashruwala7@gmail.com', '6352698255', 'vesu', 'user'),
(13, 'Vicky', '123456', 'vicky@gmail.com', '6351858966', 'Vesu', 'user'),
(14, 'Vicky', '123123', 'vicky1@gmail.com', '1234567890', 'Surat', 'user'),
(15, 'Admin', 'admin123', 'admin@gmail.com', '', '', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`bid`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `tbl_order_detail`
--
ALTER TABLE `tbl_order_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `bid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_order_detail`
--
ALTER TABLE `tbl_order_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
