-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2025 at 09:59 AM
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
-- Database: `gestion_stagiaires`
--

-- --------------------------------------------------------

--
-- Table structure for table `filiere`
--

CREATE TABLE `filiere` (
  `idFiliere` int(4) NOT NULL,
  `nomFiliere` varchar(50) DEFAULT NULL,
  `niveau` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `filiere`
--

INSERT INTO `filiere` (`idFiliere`, `nomFiliere`, `niveau`) VALUES
(1, 'GINFOMARTIQUES', 'Master'),
(2, 'GELECTRIQUE', 'TECHNICIEN'),
(3, 'GELCTRONIQUE', 'LICENCE'),
(4, 'EOLOGIE', 'Technicien'),
(5, 'MECANIQUE', 'QUALIFIER'),
(6, 'PYSCHOLOGIE', 'Licence');

-- --------------------------------------------------------

--
-- Table structure for table `personne`
--

CREATE TABLE `personne` (
  `idStagiaire` int(4) NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `adresse` varchar(50) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personne`
--

INSERT INTO `personne` (`idStagiaire`, `nom`, `prenom`, `adresse`, `sex`) VALUES
(1, 'ADHULE', 'Jean', 'BUTEMBO', 'M'),
(2, 'SAD', 'Calvin', 'BENI', 'M'),
(3, 'AMEMA', 'Joseph', 'GOMA', 'F'),
(4, 'FATUMA', 'Rachel', 'WATSA', 'M'),
(5, 'KAHINDO', 'Sanyu', 'DURBA', 'F'),
(6, 'KITOKO', 'neema', 'ARU', 'F'),
(7, 'SIKULI', 'Prince', 'BUNIA', 'M'),
(8, 'AGGEE', 'Systeme', 'ARIWARA', 'M'),
(9, 'LETASI', 'agel', 'MAHAGI', 'F'),
(10, 'ELEKU', 'guyline', 'UGANDA', 'F'),
(11, 'L_REZ', 'zaki', 'MUGBERE', 'F');

-- --------------------------------------------------------

--
-- Table structure for table `stagiaire`
--

CREATE TABLE `stagiaire` (
  `idStagiaire` int(4) NOT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `civilite` varchar(1) DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `idFiliere` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stagiaire`
--

INSERT INTO `stagiaire` (`idStagiaire`, `nom`, `prenom`, `civilite`, `photo`, `idFiliere`) VALUES
(1, 'david', 'musoro', 'M', 'stagiaire_68473a208905b4.96977626.png', 5),
(2, 'Bob', 'lay', 'M', 'bob.jpg', 1),
(3, 'Claire', 'rachel', 'F', 'claire.jpg', 2),
(4, 'David', 'alphan', 'M', 'david.jpg', 4),
(5, 'Eva', 'elonga', 'F', 'eva.jpg', 4),
(6, 'Frank', 'franck', 'M', 'frank.jpg', 1),
(7, 'Grace', 'grace', 'M', 'grace.jpg', 2),
(8, 'Henry', 'henry', 'M', 'henry.jpg', 2),
(9, 'Isabel', 'tonton', 'F', 'stagiaire_6841e51f19c6d3.57739789.png', 3),
(10, 'Jack', 'jack', 'M', 'stagiaire_684083e3ad98a6.33123948.jpg', 5),
(29, 'Queen', 'happy', 'F', 'photo_6838b25e681530.77971308.jpg', 5),
(30, 'jemima', 'merva', 'F', 'photo_68396163e79917.68832140.jpg', 5),
(31, 'BIENFAIT', 'musoro', 'F', 'photo_683961e7bfb6e4.16462860.jpg', 5),
(32, 'malisava', 'volonte', 'M', 'stagiaire_683dc6e250cd79.64676342.jpg', 4),
(33, 'louange', 'baraka', 'F', 'stagiaire_683f11f97c2021.75809823.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `idUser` int(4) NOT NULL,
  `login` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `etat` int(1) DEFAULT NULL,
  `pwd` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`idUser`, `login`, `email`, `role`, `etat`, `pwd`) VALUES
(1, 'ADMIN', 'admi@gmail.com', 'ADMIN', 1, '0000'),
(2, 'USER1', 'user1@gmail.com', 'VISITEUR', 0, '0000'),
(3, 'USER2', 'user2@gmail.com', 'VISITEUR', 0, '0000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `filiere`
--
ALTER TABLE `filiere`
  ADD PRIMARY KEY (`idFiliere`);

--
-- Indexes for table `personne`
--
ALTER TABLE `personne`
  ADD PRIMARY KEY (`idStagiaire`);

--
-- Indexes for table `stagiaire`
--
ALTER TABLE `stagiaire`
  ADD PRIMARY KEY (`idStagiaire`),
  ADD KEY `fk_filiere` (`idFiliere`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`idUser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `filiere`
--
ALTER TABLE `filiere`
  MODIFY `idFiliere` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `personne`
--
ALTER TABLE `personne`
  MODIFY `idStagiaire` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `stagiaire`
--
ALTER TABLE `stagiaire`
  MODIFY `idStagiaire` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `idUser` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `stagiaire`
--
ALTER TABLE `stagiaire`
  ADD CONSTRAINT `fk_filiere` FOREIGN KEY (`idFiliere`) REFERENCES `filiere` (`idFiliere`) ON DELETE CASCADE,
  ADD CONSTRAINT `stagiaire_ibfk_1` FOREIGN KEY (`idFiliere`) REFERENCES `filiere` (`idFiliere`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
