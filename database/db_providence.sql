-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Jan 2026 pada 03.49
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_providence`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bike_models`
--

CREATE TABLE `bike_models` (
  `id` int(11) NOT NULL,
  `model_name` varchar(50) NOT NULL,
  `manufacturer` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bike_models`
--

INSERT INTO `bike_models` (`id`, `model_name`, `manufacturer`) VALUES
(1, 'YZF-R25/MT-25', 'Yamaha'),
(2, 'CBR250RR', 'Honda'),
(3, 'Ninja ZX-25RR', 'Kawasaki'),
(4, 'Universal/Semua Motor', 'Universal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Exhaust Hanger'),
(2, 'Bodywork'),
(3, 'Safety Parts');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `bike_model_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `bike_model_id`, `name`, `description`, `price`, `stock`, `image`) VALUES
(1, 1, 1, 'Hanger Knalpot R25/MT-25 (Model ARRC)', 'Exhaust hanger/gantungan knalpot yamaha r25/mt25 UNTUK SILINCER BESAR.', 250000.00, 8, 'hanger_r25-mt25.jpeg'),
(2, 1, 2, 'Hanger Knalpot CBR250RR (Model ARRC One Piece)', 'Bracket knalpot racing /untuk mengantikan step standar ketebalan 6mm sangat kuat dan anti getar', 250000.00, 16, 'hanger_cbr250rr_onePiece.jpeg'),
(3, 1, 2, 'Hanger Knalpot CBR250RR (Model ARRC Two Piece)', 'Bracket knalpot racing yang di rancang untuk race dan daily untuk mempermudah ketika maintenance', 250000.00, 30, 'hanger_cbr250rr_twoPiece.jpeg'),
(4, 1, 3, 'Hanger Knalpot ZX-25RR (Model KRT)', 'Bracket knalpot racing yang di rancang untuk race dan daily', 250000.00, 10, 'hanger_zx25rr.jpeg'),
(5, 3, 4, 'TOE chain guard (Universal)', 'TOE chain guard /pelindung kaki dirancang khusus untuk melindungi kaki anda saat terjadi crash. Ini adalah aksesori penting yang membantu mencegah kerusakan pada kaki.', 150000.00, 29, 'toe_guard.jpeg'),
(6, 2, 1, 'Undercowl R25/MT25(Model Race)', 'Undercowl dirancang khusus untuk membuat look motor menjadi lebih padat', 550000.00, 5, 'UC.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@providence.com', 'admin123', 'admin', '2026-01-14 05:33:47'),
(2, 'Barjo', 'barjo@providence.com', '$2y$10$2h5MQh5nrtCnDfU3uluZOOVz46lnwqOYAGv8b0xIHxd52i2PCpTC6', 'admin', '2026-01-15 01:31:55'),
(3, 'epen22', 'epen@gmail.com', '$2y$10$2KowfSGh5eQHOg8uYkhOxesEDlAyQRj6r4KscQ1mTdiMTj.UzC7oy', 'customer', '2026-01-15 02:39:55');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bike_models`
--
ALTER TABLE `bike_models`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `bike_model_id` (`bike_model_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bike_models`
--
ALTER TABLE `bike_models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`bike_model_id`) REFERENCES `bike_models` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
