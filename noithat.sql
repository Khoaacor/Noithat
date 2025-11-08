-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th2 26, 2025 lúc 06:07 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shop_mvc`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bill`
--

CREATE TABLE `bill` (
  `ID_hd` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `zipcode` varchar(20) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `shipping` decimal(10,3) NOT NULL DEFAULT 0.000,
  `total` decimal(10,3) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Processing orders !','Order confirmed !','Package seller !','Shipping unit sent !','Delivered within the next 24 hours !','Please pay attention to your phone !','Cancel order !','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bill`
--

INSERT INTO `bill` (`ID_hd`, `user_id`, `firstname`, `lastname`, `country`, `address`, `city`, `state`, `zipcode`, `phone`, `email`, `notes`, `shipping`, `total`, `payment_method`, `created_at`, `status`) VALUES
('HD1740506157', 5, 'Khoa', 'Nguyễn', 'Việt Nam', '12', '12', '121', '', '1313', 'nhatkhoathpt@gmail.com', '121212', 70.000, 570.000, 'check', '2025-02-25 17:55:57', 'Processing orders !'),
('HD1740507524', 5, 'Khoa', 'Nguyễn', 'Việt Nam', '32', '32', '323', '', '323', 'nhatkhoathpt@gmail.com', '232323', 30.000, 1730.000, 'bank', '2025-02-25 18:18:44', 'Processing orders !'),
('MAI1740532970', 5, 'Khoa', 'Nguyễn', 'Việt Nam', '1212', '121', '12', '', '12', 'nhatkhoathpt@gmail.com', '121212', 70.000, 1420.000, 'check', '2025-02-26 01:22:50', 'Processing orders !'),
('MAI1740540872', 4, 'Khoa', 'Nguyễn', 'Việt Nam', '12', '12131', '42451235', '', '524524', 'nhatkhoathcs1@gmail.com', '245245245', 70.000, 2020.000, 'bank', '2025-02-26 03:34:32', 'Processing orders !');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `billdetail`
--

CREATE TABLE `billdetail` (
  `ID_detail` int(11) NOT NULL,
  `ID_hd` varchar(50) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(10,3) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `billdetail`
--

INSERT INTO `billdetail` (`ID_detail`, `ID_hd`, `product_name`, `product_price`, `product_quantity`, `user_id`) VALUES
(2, 'HD1740506157', 'Easy Modern Chair', 500.000, 1, 0),
(3, 'HD1740507524', 'New Modern Sofa Set', 850.000, 2, 0),
(4, 'MAI1740532970', 'Easy Modern Chair', 500.000, 1, 0),
(5, 'MAI1740532970', 'New Modern Sofa Set', 850.000, 1, 0),
(6, 'MAI1740540872', 'Easy Modern Chair', 500.000, 3, 0),
(7, 'MAI1740540872', 'Easy Modern Chair', 450.000, 1, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` decimal(10,3) NOT NULL,
  `product_image` varchar(150) NOT NULL,
  `product_quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `category_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_description`) VALUES
(1, 'Chair', 'A chair is a piece of furniture with legs, designed for sitting, usually featuring a backrest and optionally armrests. It comes in various styles and materials such as wood, metal, plastic, or upholstered fabric, suitable for different spaces like homes, offices, and cafés.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n'),
(2, 'Table', 'A table is a piece of furniture with a flat top and one or more legs, used for placing objects, eating, working, or other activities. Tables come in various shapes, sizes, and materials, making them suitable for homes, offices, restaurants, and more.\r\n\r\n\r\n'),
(3, 'Light', 'Light is a form of energy that makes objects visible, allowing us to see. It can come from natural.'),
(4, 'Sofa', 'A sofa is a large, upholstered seating furniture designed for multiple people to sit comfortably. It typically has a backrest, armrests, and cushioned seats, making it ideal for living rooms, lounges, and offices. Sofas come in various styles, materials, and sizes to suit different spaces and preferences.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` decimal(10,3) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) NOT NULL,
  `stock` enum('In stock','Out of stock','','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `created_at`, `category_id`, `stock`) VALUES
(1, 'Easy Modern Chair12121212', 500.000, 'An Easy Modern Chair is a sleek, stylish, and comfortable seating option designed with simplicity and functionality in mind. It often features clean lines, ergonomic support, and high-quality materials like wood, metal, or upholstered fabric. This type of chair is perfect for contemporary homes, offices, and lounge areas.', 'product-2.webp', '2025-02-20 14:26:24', 1, 'In stock'),
(2, 'New Modern Sofa Set', 850.000, 'A New Modern Sofa Set is a stylish and comfortable furniture collection designed for contemporary spaces. It typically includes a sofa and matching chairs or sectionals, featuring sleek lines, premium upholstery, and ergonomic design. These sets enhance living rooms, lounges, or offices with a blend of elegance and functionality.', 'product-1.webp', '2025-02-20 14:27:32', 4, 'In stock'),
(3, 'Easy Modern Chair', 450.000, NULL, 'product-3.webp\r\n', '2025-02-20 14:32:20', 1, 'In stock'),
(4, 'Stylish Swing Chair', 380.000, NULL, 'product-4.webp\r\n', '2025-02-20 14:33:17', 1, 'Out of stock'),
(5, '12', 12.000, '121212', 'text_ng_n_23__2_51.webp', '2025-02-26 16:19:33', 2, 'Out of stock'),
(6, '12', 1313.000, '12', 'lenovo-thinkpad-x1-carbon-gen-12-undefined.webp', '2025-02-26 16:20:27', 2, 'Out of stock');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `image` varchar(100) NOT NULL DEFAULT 'default.png',
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `image`, `email`, `password`, `role`, `created`) VALUES
(7, 'Khoaacor', 'default.png', 'nhatkhoathcs@gmail.com', '$2y$10$hOFwgWi0DeRC1KV5OmjXGuNLSkittuDTMNcW0kxY6DlTHGIQVj/8y', 'admin', '2025-02-26 11:56:19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`ID_hd`);

--
-- Chỉ mục cho bảng `billdetail`
--
ALTER TABLE `billdetail`
  ADD PRIMARY KEY (`ID_detail`),
  ADD KEY `ID_hd` (`ID_hd`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `121212` (`category_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD KEY `1212` (`product_id`),
  ADD KEY `1313` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `billdetail`
--
ALTER TABLE `billdetail`
  MODIFY `ID_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `billdetail`
--
ALTER TABLE `billdetail`
  ADD CONSTRAINT `billdetail_ibfk_1` FOREIGN KEY (`ID_hd`) REFERENCES `bill` (`ID_hd`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `121212` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `1212` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `1313` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
