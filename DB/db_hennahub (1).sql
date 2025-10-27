-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 12, 2025 at 09:33 AM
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
-- Database: `db_hennahub`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(20) NOT NULL,
  `admin_email` varchar(20) NOT NULL,
  `admin_password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'risna', 'risna@gamil.com', 'Risu@234'),
(3, 'mufeedha', 'mufeedha@gmail.com', 'Mufee@63');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_amount` varchar(60) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_status` int(60) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL,
  `deliverypartner_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_amount`, `booking_date`, `booking_status`, `user_id`, `deliverypartner_id`) VALUES
(1, '160.00', '2025-08-20', 6, 9, 4),
(2, '100.00', '2025-08-20', 6, 9, 4),
(3, '120.00', '2025-09-27', 6, 14, 5),
(8, '220.00', '2025-09-29', 6, 15, 4),
(9, '150.00', '2025-10-02', 6, 15, 4),
(10, '150.00', '2025-10-05', 6, 20, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `cart_qty` int(11) NOT NULL DEFAULT 1,
  `cart_status` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cart_qty`, `cart_status`, `booking_id`, `product_id`) VALUES
(1, 1, 1, 1, 1),
(2, 5, 1, 2, 2),
(5, 1, 1, 3, 1),
(9, 3, 1, 8, 1),
(10, 2, 1, 8, 2),
(11, 3, 1, 9, 2),
(12, 2, 1, 10, 1),
(13, 1, 1, 10, 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(5, 'Henna');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(200) NOT NULL,
  `complaint_details` varchar(200) NOT NULL,
  `complaint_reply` varchar(60) NOT NULL,
  `complaint_status` int(60) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_details`, `complaint_reply`, `complaint_status`, `user_id`) VALUES
(7, 'Damage', 'Product is Damaged', 'Sorry!.We will sent you the same without any damage', 1, 15);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_deliverypartner`
--

CREATE TABLE `tbl_deliverypartner` (
  `deliverypartner_id` int(11) NOT NULL,
  `deliverypartner_name` varchar(60) NOT NULL,
  `deliverypartner_email` varchar(60) NOT NULL,
  `deliverypartner_contact` varchar(60) NOT NULL,
  `deliverypartner_address` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL,
  `deliverypartner_password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_deliverypartner`
--

INSERT INTO `tbl_deliverypartner` (`deliverypartner_id`, `deliverypartner_name`, `deliverypartner_email`, `deliverypartner_contact`, `deliverypartner_address`, `place_id`, `deliverypartner_password`) VALUES
(3, 'Jomon', 'jomon@gmail.com', '5635890934', 'gh', 5, 'Jomon@45'),
(4, 'risna', 'risna@gmail.com', '5467832159', 'nareekkamttom(h)\r\nasammannoor(p.o)\r\nodakkaly', 4, '21@Abcd23'),
(5, 'Tom James', 'tom23@gmail.com', '9754442099', 'Kalamassery\r\nErnakulam', 8, 'Tom@99951'),
(6, 'Jesna Joy', 'Jesna12@gmail.com', '7766554433', 'Poonjeriyil(H)\r\nPezhakkappilly P.O\r\nMuvattupuzha', 4, 'Jesna@12345');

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
(1, 'Idukki'),
(4, 'Ernakulam');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `user_id`) VALUES
(2, 'Good Product', 1),
(3, 'good', 6),
(4, 'Good Service', 15);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `email` varchar(60) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`) VALUES
(4, 'Muvattupuzha'),
(5, 'kothamangalam'),
(6, 'Perumbavoor'),
(7, 'Aluva'),
(8, 'Ernakulam'),
(10, 'Kakkanad');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(60) NOT NULL,
  `product_details` varchar(200) NOT NULL,
  `product_photo` varchar(100) NOT NULL,
  `product_price` varchar(90) NOT NULL,
  `category_id` int(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `product_details`, `product_photo`, `product_price`, `category_id`) VALUES
(1, 'Hand Cone', 'Organic .Red Stain\r\n', 'hand cone.png', '40', 5),
(2, 'Nail Cone', 'Good Stain Pure Henna\r\n', 'Nail.png', '50', 5),
(3, 'Liquid Henna', 'Black Liquid Henna\r\nGives Black stain\r\nOrganic ', 'henna extract.png', '90', 5),
(7, 'Stencil', 'Good Stencil with Good Design.\r\nAttractive', 'stencil.png', '70', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(200) NOT NULL,
  `rating_data` varchar(60) NOT NULL,
  `rating_datetime` datetime(6) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_data`, `rating_datetime`, `product_id`, `user_id`) VALUES
(1, 'good', '5', '2025-08-27 11:53:20.000000', 1, 11),
(2, 'good', '4', '2025-09-25 10:55:12.000000', 3, 11),
(3, 'excellent', '3', '2025-09-26 10:21:14.000000', 2, 1),
(5, 'Nice Products,I liked it,will buy again later\n', '5', '2025-09-29 20:50:49.000000', 1, 15),
(6, 'Good Product.Thankyou', '5', '2025-10-02 10:45:54.000000', 2, 15),
(7, 'Good Service.Good Products,Have Enough Quantity\n', '5', '2025-10-02 16:43:38.000000', 1, 16),
(8, 'Attractive Design.Good Product', '4', '2025-10-05 10:58:16.000000', 7, 20);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(11) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `stock_date` date NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_quantity`, `stock_date`, `product_id`) VALUES
(1, 30, '2025-08-06', 0),
(5, 58, '2025-08-13', 1),
(8, 58, '2025-08-20', 2),
(9, 50, '2025-09-26', 3),
(10, 60, '2025-09-27', 2),
(11, 60, '2025-09-27', 4),
(12, 50, '2025-09-27', 5),
(13, 70, '2025-09-27', 6),
(14, 40, '2025-10-05', 7);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(60) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'Candy', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(60) NOT NULL,
  `user_email` varchar(60) NOT NULL,
  `user_contact` varchar(60) NOT NULL,
  `user_address` varchar(100) NOT NULL,
  `user_photo` varchar(200) NOT NULL,
  `user_password` varchar(60) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_photo`, `user_password`, `place_id`) VALUES
(1, 'Risna', 'risna@gmail.com', '7306414854', 'nareekkamttom(h)\r\nasammannoor(p.o)\r\nodakkaly', 'Screenshot (2).png', 'Aa123@56', 4),
(7, 'Angel', 'angel@gmail.com', '1234567891', 'nareekkamttom(h)\r\nasammannoor(p.o)\r\nodakkaly', 'Screenshot (2).png', 'An@23476', 5),
(9, 'Fasna', 'fasna56@gmail.com', '1234567891', 'fghhjvjkkfmkfm', 'Screenshot (2).png', 'Fas@7654', 4),
(11, 'Alan', 'alan@gmail.com', '7736919657', 'neduveetiil(h)\r\nnangelil,kothamangalam', 'Screenshot (2).png', 'Q4567996b', 4),
(12, 'Alan thomas', 'alan@gmail.com', '7234567898', 'vfndjhdjgnm,b', 'Screenshot (4).png', '45689vhcghA', 4),
(13, 'Rees', 'rees32@gmail.com', '9995167253', 'Ponjassery \r\nErnakulam', 'reviewer-3.jpg', 'Rees@2345', 8),
(14, 'Hannah', 'hannah32@gmail.com', '8547921099', 'Kakkanad\r\nErnakulam', 'reviewer-3.jpg', 'Hannah@3245', 8),
(15, 'Muhsin', 'muhsinp6@gmail.com', '8129565743', 'Poonjeriyil(H)\r\nPezhakkappilly P.O\r\nMuvattupuzha', 'reviewer-1.jpg', 'Muhsin34@12', 4),
(16, 'Ameena T A', 'ameena99@gmail.com', '9747951617', 'Thattuparambil(H)\r\nPezhakkappilly P.O\r\nMuvattupuzha', 'reviewer-3.jpg', 'Ameena@12345', 4),
(18, 'RoseMary', 'rose@gmail.com', '9987654321', 'Kalloorkkad\r\nMuvattupuzha', 'reviewer-3.jpg', 'Rose@9876', 4),
(19, 'Aswin Manoj', 'aswin23@gmail.com', '7606543458', 'Kaloor\r\nThodupuzha', 'reviewer-1.jpg', 'Aswin@3465', 4),
(20, 'Rabiya K M', 'rabi@gmail.com', '7856341209', 'Marine Drive\r\nErnakulam\r\nKochi', 'reviewer-3.jpg', 'Rabi@3456', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_deliverypartner`
--
ALTER TABLE `tbl_deliverypartner`
  ADD PRIMARY KEY (`deliverypartner_id`);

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
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_deliverypartner`
--
ALTER TABLE `tbl_deliverypartner`
  MODIFY `deliverypartner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
