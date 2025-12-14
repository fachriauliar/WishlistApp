DROP DATABASE IF EXISTS `wishlist`;
CREATE DATABASE `wishlist`;
USE `wishlist`;

CREATE TABLE `wishlist` (
  `id_wishlist` varchar(50) NOT NULL,
  `nama_item` varchar(255) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `tanggal_ditambahkan` date NOT NULL,
  `harga_estimasi` int NOT NULL,
  `status` enum('Pending','Dibeli','Ditunda') NOT NULL,
  `catatan` varchar(255) NOT NULL,
  PRIMARY KEY (`id_wishlist`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `wishlist`
(`id_wishlist`, `nama_item`, `kategori`, `tanggal_ditambahkan`, `harga_estimasi`, `status`, `catatan`) VALUES
('WL001', 'Headphone Bluetooth', 'Elektronik', '2025-01-10', 'Rp_500000', 'Pending', 'Mau beli yang noise cancelling'),
('WL002', 'Sepatu Sneakers', 'Fashion', '2025-01-15', 'Rp_1000000', 'Ditunda', 'Nunggu diskon 11.11'),
('WL003', 'Keyboard Mechanical', 'Elektronik', '2025-01-20', 'Rp_500000', 'Dibeli', 'Sudah dapet di marketplace');

CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `user` (`username`, `password`) VALUES
('Ikmal', 'kelompok'),
('fachri', '123');
