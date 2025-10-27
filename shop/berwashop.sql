-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 26, 2025 at 03:13 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `berwashop`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `Productid` int(11) NOT NULL,
  `ProductName` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`Productid`, `ProductName`) VALUES
(51, 'beer'),
(56, 'imyumbati ');

-- --------------------------------------------------------

--
-- Table structure for table `productin`
--

CREATE TABLE `productin` (
  `Productid` int(11) NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Quantity` int(11) NOT NULL,
  `UniquePrice` int(11) NOT NULL,
  `TotalPrice` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `productin`
--

INSERT INTO `productin` (`Productid`, `Date`, `Quantity`, `UniquePrice`, `TotalPrice`) VALUES
(51, '2024-06-15 07:14:33', 200, 100, 20000),
(56, '2025-05-23 13:57:48', 100, 500, 50000),
(56, '2025-05-23 13:59:17', 100, 500, 50000);

-- --------------------------------------------------------

--
-- Table structure for table `productout`
--

CREATE TABLE `productout` (
  `Productid` int(11) NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `Quantity` int(11) NOT NULL,
  `UniquePrice` int(11) NOT NULL,
  `TotalPrice` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `productout`
--

INSERT INTO `productout` (`Productid`, `Date`, `Quantity`, `UniquePrice`, `TotalPrice`) VALUES
(51, '2024-06-15 07:14:52', 100, 12, 1200),
(56, '2025-05-23 13:58:23', 50, 600, 30000);

-- --------------------------------------------------------

--
-- Table structure for table `shopkeeper`
--

CREATE TABLE `shopkeeper` (
  `ShopkeeperId` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `shopkeeper`
--

INSERT INTO `shopkeeper` (`ShopkeeperId`, `UserName`, `Password`) VALUES
(1, 'iddo', '1234'),
(2, 'bruce', ''),
(3, 'bruce', ''),
(4, 'bruce', '1234'),
(5, 'ishiddo', '1234'),
(6, 'pro', '123'),
(7, 'iddo', '123'),
(8, 'iddo', '123'),
(9, 'henesy', 'iddo'),
(10, 'teteri', 'celine'),
(11, 'lourent', '1234'),
(12, 'ai', '123'),
(13, 'pop', 'ish'),
(14, 'teta', 'rock'),
(15, 'arphati', 'joy'),
(16, 'irene', 'mika'),
(17, 'iddo', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`Productid`);

--
-- Indexes for table `productin`
--
ALTER TABLE `productin`
  ADD KEY `Productid` (`Productid`);

--
-- Indexes for table `productout`
--
ALTER TABLE `productout`
  ADD KEY `Productid` (`Productid`);

--
-- Indexes for table `shopkeeper`
--
ALTER TABLE `shopkeeper`
  ADD PRIMARY KEY (`ShopkeeperId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `Productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `shopkeeper`
--
ALTER TABLE `shopkeeper`
  MODIFY `ShopkeeperId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `productin`
--
ALTER TABLE `productin`
  ADD CONSTRAINT `productin_ibfk_1` FOREIGN KEY (`Productid`) REFERENCES `product` (`Productid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `productout`
--
ALTER TABLE `productout`
  ADD CONSTRAINT `productout_ibfk_1` FOREIGN KEY (`Productid`) REFERENCES `product` (`Productid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
