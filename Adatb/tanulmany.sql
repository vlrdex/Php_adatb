-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 20, 2024 at 03:44 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tanulmany`
--

-- --------------------------------------------------------

--
-- Table structure for table `Felhasznalo`
--

CREATE TABLE `Felhasznalo` (
  `felhasznalonev` varchar(255) NOT NULL,
  `jelszo` varchar(255) NOT NULL,
  `nev` varchar(255) DEFAULT NULL,
  `szuletesi_hely` varchar(255) DEFAULT NULL,
  `szuletesi_datum` date DEFAULT NULL,
  `statusz` enum('oktato','hallgato') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Felhasznalo`
--

INSERT INTO `Felhasznalo` (`felhasznalonev`, `jelszo`, `nev`, `szuletesi_hely`, `szuletesi_datum`, `statusz`) VALUES
('horvathbela', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Horváth Béla', 'Sopron', '1975-01-30', 'oktato'),
('juhaszadam', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Juhász Ádám', 'Debrecen', '1998-11-12', 'hallgato'),
('lakatosgyorgy', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Lakatos György', 'Nyíregyháza', '2003-05-17', 'hallgato'),
('mullerjozsef', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Müller József', 'Kecskemét', '1999-09-29', 'hallgato'),
('nagyedit', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Nagy Edit', 'Győr', '1989-08-22', 'oktato'),
('szabopiroska', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Szabó Piroska', 'Pécs', '2001-02-18', 'hallgato'),
('teszto', '$2y$10$7f7pxv9szC7Ivwv50CRmku77ke3WELy3W2.smM7bk0r8InNzmvRDW', 'Tóth Péter', 'Szeged', '2004-04-26', 'oktato'),
('virdex', '$2y$10$h82h4Fvq0LBCUiRRo4A9/uuuIJ1haUc1Jk9Ka58KiThdKGhB5VPku', 'Tóth Péter', 'Szeged', '2004-07-26', 'hallgato');

-- --------------------------------------------------------

--
-- Table structure for table `Kurzus`
--

CREATE TABLE `Kurzus` (
  `kod` varchar(10) NOT NULL,
  `szemeszter` char(11) NOT NULL,
  `cim` varchar(255) DEFAULT NULL,
  `ferohely` int(11) DEFAULT NULL,
  `jelleg` varchar(255) DEFAULT NULL,
  `heti_oraszam` int(11) DEFAULT NULL,
  `terem_nev` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Kurzus`
--

INSERT INTO `Kurzus` (`kod`, `szemeszter`, `cim`, `ferohely`, `jelleg`, `heti_oraszam`, `terem_nev`) VALUES
('12345', '2024/2025-1', 'Számítógépes hálózatok', 1, 'gyakorlat', 2, 'Számítógépes terem'),
('IB153e', '2024/2025-1', 'Programozás alapjai', 200, 'előadás', 4, 'Aula'),
('IB153g', '2024/2025-1', 'Programozás alapjai', 30, 'gyakorlat', 2, 'Számítógépes terem'),
('IB203e', '2024/2025-1', 'Algoritmusok és adatszerkezetek', 150, 'előadás', 3, 'Előadó'),
('IB203g', '2024/2025-1', 'Algoritmusok és adatszerkezetek', 30, 'gyakorlat', 2, 'Labor'),
('IB251e', '2024/2025-1', 'Számítógépes hálózatok', 180, 'előadás', 4, 'Konferencia terem'),
('IB251g', '2024/2025-1', 'Számítógépes hálózatok', 25, 'gyakorlat', 2, 'Számítógépes terem'),
('IB302g', '2024/2025-1', 'Bevezetés az informatikába', 30, 'gyakorlat', 2, 'Számítógépes terem'),
('IB501g', '2024/2025-1', 'Adatbázisok', 25, 'labor', 3, 'Labor'),
('MBNXK114G', '2024/2025-1', 'Mesterséges intelligencia alapjai', 20, 'labor', 3, 'Nagy Labor'),
('MBNXK301E', '2024/2025-1', 'Haladó adatbáziskezelés', 100, 'előadás', 3, 'Aula');

-- --------------------------------------------------------

--
-- Table structure for table `Kurzusra_jar`
--

CREATE TABLE `Kurzusra_jar` (
  `felhasznalonev` varchar(255) NOT NULL,
  `kod` varchar(10) NOT NULL,
  `szemeszter` char(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Kurzusra_jar`
--

INSERT INTO `Kurzusra_jar` (`felhasznalonev`, `kod`, `szemeszter`) VALUES
('horvathbela', 'IB153e', '2024/2025-1'),
('horvathbela', 'IB153g', '2024/2025-1'),
('horvathbela', 'IB203e', '2024/2025-1'),
('horvathbela', 'IB251e', '2024/2025-1'),
('horvathbela', 'MBNXK301E', '2024/2025-1'),
('juhaszadam', '12345', '2024/2025-1'),
('juhaszadam', 'IB153e', '2024/2025-1'),
('juhaszadam', 'IB153g', '2024/2025-1'),
('juhaszadam', 'IB251g', '2024/2025-1'),
('juhaszadam', 'IB501g', '2024/2025-1'),
('juhaszadam', 'MBNXK114G', '2024/2025-1'),
('lakatosgyorgy', 'IB153e', '2024/2025-1'),
('lakatosgyorgy', 'IB153g', '2024/2025-1'),
('lakatosgyorgy', 'IB251e', '2024/2025-1'),
('lakatosgyorgy', 'IB501g', '2024/2025-1'),
('lakatosgyorgy', 'MBNXK114G', '2024/2025-1'),
('mullerjozsef', 'IB203g', '2024/2025-1'),
('mullerjozsef', 'IB251g', '2024/2025-1'),
('mullerjozsef', 'IB302g', '2024/2025-1'),
('nagyedit', 'IB153e', '2024/2025-1'),
('nagyedit', 'IB153g', '2024/2025-1'),
('nagyedit', 'IB203e', '2024/2025-1'),
('nagyedit', 'IB501g', '2024/2025-1'),
('nagyedit', 'MBNXK301E', '2024/2025-1'),
('szabopiroska', 'IB153e', '2024/2025-1'),
('szabopiroska', 'IB203g', '2024/2025-1'),
('szabopiroska', 'IB302g', '2024/2025-1'),
('szabopiroska', 'IB501g', '2024/2025-1'),
('szabopiroska', 'MBNXK114G', '2024/2025-1'),
('teszto', 'IB153e', '2024/2025-1'),
('teszto', 'IB153g', '2024/2025-1'),
('teszto', 'IB203g', '2024/2025-1'),
('teszto', 'IB251e', '2024/2025-1'),
('teszto', 'MBNXK301E', '2024/2025-1'),
('virdex', 'IB153g', '2024/2025-1'),
('virdex', 'IB203e', '2024/2025-1'),
('virdex', 'IB251e', '2024/2025-1'),
('virdex', 'IB302g', '2024/2025-1');

-- --------------------------------------------------------

--
-- Table structure for table `Terem`
--

CREATE TABLE `Terem` (
  `nev` varchar(255) NOT NULL,
  `ajto` varchar(255) DEFAULT NULL,
  `emelet` int(11) DEFAULT NULL,
  `cim` varchar(255) DEFAULT NULL,
  `jelleg` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Terem`
--

INSERT INTO `Terem` (`nev`, `ajto`, `emelet`, `cim`, `jelleg`) VALUES
('Aula', 'A001', 0, 'Főépület, 1. szám', 'előadó'),
('Előadó', 'E101', 2, 'C épület, 5. szám', 'előadó'),
('Konferencia terem', 'K001', 3, 'D épület, 7. szám', 'konferencia'),
('Labor', 'L101', 1, 'B épület, 10. szám', 'labor'),
('Nagy Labor', 'L102', 1, 'B épület, 10. szám', 'labor'),
('Számítógépes terem', 'S001', 0, 'A épület, 12. szám', 'számítógépes');

-- --------------------------------------------------------

--
-- Table structure for table `Vizsga`
--

CREATE TABLE `Vizsga` (
  `idopont` datetime NOT NULL,
  `ferohely` int(11) DEFAULT NULL,
  `jelleg` varchar(255) DEFAULT NULL,
  `kod` varchar(10) NOT NULL,
  `szemeszter` char(11) NOT NULL,
  `terem_nev` varchar(255) DEFAULT NULL,
  `meghirdeto_felhasznalonev` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Vizsga`
--

INSERT INTO `Vizsga` (`idopont`, `ferohely`, `jelleg`, `kod`, `szemeszter`, `terem_nev`, `meghirdeto_felhasznalonev`) VALUES
('2024-10-24 16:00:00', 20, 'Gyakorlat', '12345', '2024/2025-1', 'Konferencia terem', 'teszto'),
('2024-11-15 09:00:00', 25, 'írásbeli', 'IB153e', '2024/2025-1', 'Aula', 'teszto'),
('2024-11-18 13:00:00', 30, 'írásbeli', 'MBNXK301E', '2024/2025-1', 'Előadó', 'horvathbela'),
('2024-11-20 10:00:00', 20, 'szóbeli', 'IB203g', '2024/2025-1', 'Konferencia terem', 'nagyedit'),
('2024-11-22 14:00:00', 18, 'labor', 'IB251e', '2024/2025-1', 'Labor', 'teszto'),
('2024-12-01 15:00:00', 22, 'írásbeli', 'IB302g', '2024/2025-1', 'Számítógépes terem', 'horvathbela'),
('2024-12-05 09:30:00', 35, 'szóbeli', 'IB501g', '2024/2025-1', 'Nagy Labor', 'nagyedit'),
('2024-12-15 10:00:00', 30, 'szóbeli', 'IB153e', '2024/2025-1', 'Előadó', 'teszto'),
('2024-12-16 14:00:00', 50, 'írásbeli', 'MBNXK301E', '2024/2025-1', 'Konferencia terem', 'horvathbela'),
('2024-12-18 09:00:00', 40, 'írásbeli', 'IB203e', '2024/2025-1', 'Aula', 'nagyedit'),
('2024-12-19 13:00:00', 25, 'labor', 'IB251e', '2024/2025-1', 'Labor', 'teszto');

-- --------------------------------------------------------

--
-- Table structure for table `Vizsgara_jelentkezett`
--

CREATE TABLE `Vizsgara_jelentkezett` (
  `felhasznalonev` varchar(255) NOT NULL,
  `kod` varchar(10) NOT NULL,
  `szemeszter` char(11) NOT NULL,
  `idopont` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Dumping data for table `Vizsgara_jelentkezett`
--

INSERT INTO `Vizsgara_jelentkezett` (`felhasznalonev`, `kod`, `szemeszter`, `idopont`) VALUES
('juhaszadam', '12345', '2024/2025-1', '2024-10-24 16:00:00'),
('juhaszadam', 'IB501g', '2024/2025-1', '2024-12-05 09:30:00'),
('lakatosgyorgy', 'IB153e', '2024/2025-1', '2024-11-15 09:00:00'),
('lakatosgyorgy', 'IB251e', '2024/2025-1', '2024-11-22 14:00:00'),
('lakatosgyorgy', 'IB501g', '2024/2025-1', '2024-12-05 09:30:00'),
('mullerjozsef', 'IB203g', '2024/2025-1', '2024-11-20 10:00:00'),
('mullerjozsef', 'IB302g', '2024/2025-1', '2024-12-01 15:00:00'),
('szabopiroska', 'IB302g', '2024/2025-1', '2024-12-01 15:00:00'),
('szabopiroska', 'IB501g', '2024/2025-1', '2024-12-05 09:30:00'),
('virdex', '12345', '2024/2025-1', '2024-10-24 16:00:00'),
('virdex', 'IB251e', '2024/2025-1', '2024-12-19 13:00:00'),
('virdex', 'IB302g', '2024/2025-1', '2024-12-01 15:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Felhasznalo`
--
ALTER TABLE `Felhasznalo`
  ADD PRIMARY KEY (`felhasznalonev`);

--
-- Indexes for table `Kurzus`
--
ALTER TABLE `Kurzus`
  ADD PRIMARY KEY (`kod`,`szemeszter`),
  ADD KEY `Kurzus_ibfk_1` (`terem_nev`);

--
-- Indexes for table `Kurzusra_jar`
--
ALTER TABLE `Kurzusra_jar`
  ADD PRIMARY KEY (`felhasznalonev`,`kod`,`szemeszter`),
  ADD KEY `Kurzusra_jar_ibfk_2` (`kod`,`szemeszter`);

--
-- Indexes for table `Terem`
--
ALTER TABLE `Terem`
  ADD PRIMARY KEY (`nev`);

--
-- Indexes for table `Vizsga`
--
ALTER TABLE `Vizsga`
  ADD PRIMARY KEY (`idopont`,`kod`,`szemeszter`),
  ADD KEY `Vizsga_ibfk_1` (`kod`,`szemeszter`),
  ADD KEY `Vizsga_ibfk_3` (`meghirdeto_felhasznalonev`),
  ADD KEY `Vizsga_ibfk_2` (`terem_nev`);

--
-- Indexes for table `Vizsgara_jelentkezett`
--
ALTER TABLE `Vizsgara_jelentkezett`
  ADD PRIMARY KEY (`felhasznalonev`,`kod`,`szemeszter`,`idopont`),
  ADD KEY `Vizsgara_jelentkezett_ibfk_2` (`kod`,`szemeszter`),
  ADD KEY `Vizsgara_jelentkezett_ibfk_3` (`idopont`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Kurzus`
--
ALTER TABLE `Kurzus`
  ADD CONSTRAINT `Kurzus_ibfk_1` FOREIGN KEY (`terem_nev`) REFERENCES `Terem` (`nev`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `Kurzusra_jar`
--
ALTER TABLE `Kurzusra_jar`
  ADD CONSTRAINT `Kurzusra_jar_ibfk_1` FOREIGN KEY (`felhasznalonev`) REFERENCES `Felhasznalo` (`felhasznalonev`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Kurzusra_jar_ibfk_2` FOREIGN KEY (`kod`,`szemeszter`) REFERENCES `Kurzus` (`kod`, `szemeszter`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `Vizsga`
--
ALTER TABLE `Vizsga`
  ADD CONSTRAINT `Vizsga_ibfk_1` FOREIGN KEY (`kod`,`szemeszter`) REFERENCES `Kurzus` (`kod`, `szemeszter`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Vizsga_ibfk_2` FOREIGN KEY (`terem_nev`) REFERENCES `Terem` (`nev`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `Vizsga_ibfk_3` FOREIGN KEY (`meghirdeto_felhasznalonev`) REFERENCES `Felhasznalo` (`felhasznalonev`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `Vizsgara_jelentkezett`
--
ALTER TABLE `Vizsgara_jelentkezett`
  ADD CONSTRAINT `Vizsgara_jelentkezett_ibfk_1` FOREIGN KEY (`felhasznalonev`) REFERENCES `Felhasznalo` (`felhasznalonev`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Vizsgara_jelentkezett_ibfk_2` FOREIGN KEY (`kod`,`szemeszter`) REFERENCES `Kurzus` (`kod`, `szemeszter`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `Vizsgara_jelentkezett_ibfk_3` FOREIGN KEY (`idopont`) REFERENCES `Vizsga` (`idopont`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
