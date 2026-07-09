-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 22 juin 2026 à 20:19
-- Version du serveur :  5.7.31
-- Version de PHP : 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `faso_zaaka`
--

-- --------------------------------------------------------

--
-- Structure de la table `affectations`
--

DROP TABLE IF EXISTS `affectations`;
CREATE TABLE IF NOT EXISTS `affectations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `date_affectation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `agent_id` (`agent_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `agents`
--

DROP TABLE IF EXISTS `agents`;
CREATE TABLE IF NOT EXISTS `agents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `assignations`
--

DROP TABLE IF EXISTS `assignations`;
CREATE TABLE IF NOT EXISTS `assignations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_id` int(11) NOT NULL,
  `bailleur_id` int(11) DEFAULT NULL,
  `date_affectation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `client_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_id` (`bailleur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `assignations`
--

INSERT INTO `assignations` (`id`, `agent_id`, `bailleur_id`, `date_affectation`, `client_id`) VALUES
(1, 11, 9, '2026-06-16 20:01:35', NULL),
(2, 11, 15, '2026-06-18 09:03:27', NULL),
(3, 12, 16, '2026-06-18 09:14:40', NULL),
(4, 13, 17, '2026-06-18 09:14:48', NULL),
(5, 14, 18, '2026-06-18 09:14:52', NULL),
(6, 12, 19, '2026-06-18 09:15:01', NULL),
(7, 11, 20, '2026-06-18 10:46:41', NULL),
(8, 11, NULL, '2026-06-18 10:47:20', 15),
(9, 11, NULL, '2026-06-18 10:47:12', 9),
(12, 12, NULL, '2026-06-18 14:37:51', 19),
(11, 12, 1, '2026-06-18 14:04:18', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `demandes_visite`
--

DROP TABLE IF EXISTS `demandes_visite`;
CREATE TABLE IF NOT EXISTS `demandes_visite` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `propriete_id` int(11) NOT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `date_visite` date DEFAULT NULL,
  `message` text,
  `statut` enum('en_attente','validee','refusee') DEFAULT 'en_attente',
  `date_demande` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_demande` (`client_id`,`propriete_id`),
  KEY `propriete_id` (`propriete_id`),
  KEY `agent_id` (`agent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `demandes_visite`
--

INSERT INTO `demandes_visite` (`id`, `client_id`, `propriete_id`, `agent_id`, `date_visite`, `message`, `statut`, `date_demande`) VALUES
(6, 9, 15, NULL, '2026-06-20', 'grrand', 'validee', '2026-06-17 20:00:16'),
(7, 9, 13, NULL, NULL, NULL, 'en_attente', '2026-06-17 20:00:41'),
(8, 9, 14, NULL, '2026-06-28', 'ujyhtgvfc', 'validee', '2026-06-17 20:20:54'),
(9, 9, 19, NULL, NULL, NULL, 'en_attente', '2026-06-18 15:57:56'),
(10, 9, 10, NULL, '2026-06-28', 'tfcygvs', 'validee', '2026-06-18 16:16:48');

-- --------------------------------------------------------

--
-- Structure de la table `favoris`
--

DROP TABLE IF EXISTS `favoris`;
CREATE TABLE IF NOT EXISTS `favoris` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `propriete_id` int(11) NOT NULL,
  `date_ajout` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favori` (`client_id`,`propriete_id`),
  KEY `propriete_id` (`propriete_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `favoris`
--

INSERT INTO `favoris` (`id`, `client_id`, `propriete_id`, `date_ajout`) VALUES
(1, 8, 3, '2026-06-15 21:47:37'),
(2, 9, 0, '2026-06-17 18:08:47'),
(4, 9, 15, '2026-06-17 20:20:45');

-- --------------------------------------------------------

--
-- Structure de la table `historique_annonces`
--

DROP TABLE IF EXISTS `historique_annonces`;
CREATE TABLE IF NOT EXISTS `historique_annonces` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `proprietes_id` int(11) NOT NULL,
  `statut` varchar(50) NOT NULL,
  `ancien_statut` varchar(50) DEFAULT NULL,
  `date_modification` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `proprietes_id` (`proprietes_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `photos`
--

DROP TABLE IF EXISTS `photos`;
CREATE TABLE IF NOT EXISTS `photos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `propriete_id` int(11) NOT NULL,
  `photo` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `propriete_id` (`propriete_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `proprietes`
--

DROP TABLE IF EXISTS `proprietes`;
CREATE TABLE IF NOT EXISTS `proprietes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bailleur_id` int(11) DEFAULT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `titre` varchar(255) NOT NULL,
  `type` enum('Maison','Villa','Terrain','Appartement','Commerce') NOT NULL,
  `usage_propriete` enum('Residence','Bureau','Commerce','Agriculture') NOT NULL,
  `option_propriete` enum('Location','Vente') NOT NULL,
  `zone_geographique` varchar(100) DEFAULT NULL,
  `superficie` decimal(10,2) DEFAULT NULL,
  `prix` decimal(15,2) NOT NULL,
  `description` text,
  `statut` enum('en_attente','publiee','retiree','refusee') DEFAULT 'en_attente',
  `date_publication` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `photo` varchar(255) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bailleur_id` (`bailleur_id`),
  KEY `agent_id` (`agent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `proprietes`
--

INSERT INTO `proprietes` (`id`, `bailleur_id`, `agent_id`, `titre`, `type`, `usage_propriete`, `option_propriete`, `zone_geographique`, `superficie`, `prix`, `description`, `statut`, `date_publication`, `photo`, `client_id`) VALUES
(14, NULL, 11, 'Maison de luxe', 'Terrain', 'Agriculture', 'Vente', 'Sapone', '40000.00', '20000000.00', 'Terrain agricole fertile, idéal pour la culture du riz. Sol adapté à la rétention d’eau, favorable aux rizières et aux cultures irriguées. Accès facile et environnement propice aux activités agricoles. Convient parfaitement aux agriculteurs ou investisseurs dans le domaine agroalimentaire.', 'retiree', '2026-06-17 16:57:27', 'istockphoto-476892336-170667a.jpg', NULL),
(12, 1, NULL, 'Terrain à Komsilga', 'Terrain', 'Agriculture', 'Vente', 'Komsilga', '20000.00', '12000000.00', 'Nous mettons en vente un terrain bien situé, idéal pour un projet résidentiel, commercial ou d\'investissement. Bénéficiant d\'un emplacement stratégique et d\'un accès facile aux principales voies de circulation, ce terrain offre un fort potentiel de valorisation.\r\n\r\nLe terrain est situé dans une zone calme, à Komsilga. Il convient parfaitement à la pratique de l\'agriculture.\r\n\r\nCaractéristiques :\r\n\r\n- Terrain plat et facilement exploitable\r\n-Accès facile à la route\r\n- Environnement calme et agréable\r\n- Zone en développement\r\n- Documents administratifs disponibles\r\n- Convient à un usage résidentiel ou commercial\r\n\r\nUne excellente opportunité pour les particuliers et les investisseurs souhaitant acquérir un bien de qualité.\r\n\r\nPour toute information complémentaire ou pour organiser une visite, n\'hésitez pas à prendre un rendez-vous.', 'publiee', '2026-06-16 12:47:01', 'OIP (2).webp', NULL),
(13, 1, NULL, 'Duplex', 'Villa', 'Residence', 'Vente', 'Ouaga 2000', '1500.00', '250000000.00', 'Découvrez ce magnifique duplex offrant un cadre de vie confortable, moderne et sécurisé. Réparti sur deux niveaux, ce bien immobilier séduit par ses espaces généreux, sa luminosité naturelle et ses finitions de qualité.\r\n\r\nIdéal pour une famille, ce duplex bénéficie d\'une excellente distribution des pièces et d\'un emplacement privilégié à proximité des écoles, commerces, centres de santé et principaux axes routiers.\r\n\r\nCaractéristiques :\r\n\r\n Duplex moderne sur deux niveaux\r\n\r\n Chambres spacieuses et bien aérées\r\n\r\n Grand salon avec espace salle à manger\r\n\r\n Cuisine fonctionnelle et moderne\r\n\r\n Salles d\'eau et sanitaires modernes\r\n\r\n Cour aménagée et espace extérieur\r\n\r\n Garage sécurisé\r\n\r\n Grande piscine\r\n\r\n Quartier calme et sécurisé\r\n\r\n Accès facile aux commodités essentielles\r\n\r\n Construction récente avec finitions soignées\r\n\r\nCe duplex représente une excellente opportunité pour les familles ou les investisseurs à la recherche d\'un bien alliant confort, modernité et accessibilité.\r\n', 'retiree', '2026-06-16 13:01:41', 'télécharger (5).webp', NULL),
(10, 1, NULL, 'Bureau moderne', 'Appartement', 'Residence', 'Location', 'Saaba', '30.00', '120000.00', 'Nous mettons en location un bureau fonctionnel de 30 m², idéal pour une activité professionnelle, un cabinet de consultation, une agence ou un espace de travail indépendant. Situé dans un environnement calme et facilement accessible, ce bureau offre un cadre propice à la productivité et au développement de vos activités.\r\n\r\nLe local bénéficie d\'une bonne luminosité, d\'une ventilation adéquate et d\'un espace optimisé pour accueillir votre matériel de travail. Sa localisation stratégique permet un accès facile pour les collaborateurs et les clients.\r\n\r\nCaractéristiques :\r\n\r\nSuperficie : 30 m²\r\nUsage : Bureau professionnel\r\nEnvironnement calme et sécurisé\r\nFacilité d\'accès\r\nConvient aux professions libérales, consultants, startups et petites entreprises\r\n\r\nContactez-nous dès maintenant pour plus d\'informations ou pour organiser une visite.', 'publiee', '2026-06-16 12:22:19', 'télécharger (4).webp', NULL),
(15, NULL, 11, 'Maison de luxe', 'Maison', 'Residence', 'Location', 'Sapone', '40000.00', '20000000.00', 'fgjhkjn', 'publiee', '2026-06-17 17:39:06', '1.jpg', NULL),
(16, 1, NULL, 'Terrain à Komsilga', 'Terrain', 'Agriculture', 'Location', 'Tanghin', '67000.00', '20000000.00', 'BONJOUR', 'en_attente', '2026-06-17 17:53:29', 'bnn-royal-palm-hotel.jpg', NULL),
(17, 20, NULL, 'Parcelle en vente à Komsilga', 'Terrain', 'Residence', 'Vente', 'Tanghin', '200.00', '2000000.00', 'Découvrez cette belle parcelle de 200 m² idéalement située dans une zone calme, accessible et en plein développement. Elle convient parfaitement pour la construction d\'une résidence familiale, d\'un immeuble locatif ou pour un investissement immobilier rentable.\r\n\r\nLa parcelle bénéficie d\'un emplacement stratégique avec un accès facile aux principaux axes routiers, aux commerces, aux écoles et aux services essentiels. Le terrain est plat, bien délimité et prêt à accueillir votre projet de construction.\r\n\r\nCaractéristiques :\r\n\r\nSuperficie : 200 m²\r\nTerrain plat et constructible\r\nZone sécurisée et attractive\r\nAccès facile aux voies principales\r\nIdéal pour habitation ou investissement\r\n\r\nNe manquez pas cette opportunité d\'acquérir un terrain offrant un excellent potentiel de valorisation.', 'refusee', '2026-06-18 08:35:08', '1781786287_0.jpg', NULL),
(24, 20, NULL, 'Maison de luxe', 'Maison', 'Residence', 'Location', 'Ouaga 2000', '10000.00', '250000.00', 'hhhj', 'en_attente', '2026-06-22 18:45:56', '5587508_uploaded_image1_1761216867.jpg', NULL),
(19, 20, NULL, 'Villa luxieuse', 'Villa', 'Residence', 'Location', 'Korsimoro', '5000.00', '1200000.00', 'Offrez-vous un cadre de vie exceptionnel avec cette magnifique villa de standing disponible en location. Située dans un quartier résidentiel calme, sécurisé et facilement accessible, cette propriété allie confort, élégance et modernité.\r\n\r\nLa villa dispose de vastes espaces de vie lumineux, de chambres spacieuses avec finitions de qualité, d\'une cuisine moderne, de salles d\'eau confortables ainsi que d\'une cour aménagée offrant un environnement agréable pour toute la famille.\r\n\r\nCaractéristiques :\r\n Villa haut standing\r\n Grandes chambres spacieuses\r\n Salon moderne et lumineux\r\n Cuisine fonctionnelle et équipée\r\n Salles d\'eau modernes\r\n Cour clôturée et sécurisée\r\n Parking privé\r\n Quartier calme et accessible\r\nEau et électricité disponibles\r\n\r\nCette villa représente une opportunité idéale pour les personnes recherchant confort, sécurité et prestige dans un cadre de vie exceptionnel.\r\n\r\nContactez-nous dès maintenant pour une visite.\r\n', 'publiee', '2026-06-18 08:56:05', 'télécharger.webp', NULL),
(20, 20, NULL, 'Bonne affaire qui n\'est pas louche', 'Appartement', 'Residence', 'Vente', 'Ouaga 2000', '10000.00', '250000.00', 'Prix débattable ', 'refusee', '2026-06-18 09:00:02', '1781786543_00.jpg', NULL),
(21, NULL, 11, 'Maison de luxe', 'Maison', 'Residence', 'Location', 'Sapone', '40000.00', '20000000.00', 'rytfh', 'publiee', '2026-06-18 11:10:27', 'bnn-royal-palm-hotel.jpg', NULL),
(22, 20, NULL, 'Maison de luxe', 'Terrain', 'Commerce', 'Location', 'Ouaga 2000', '10000.00', '250000.00', 'swfxdcgvb', 'publiee', '2026-06-18 16:18:17', '3.jpg', NULL),
(23, NULL, 11, 'Maison de luxe', 'Maison', 'Residence', 'Location', 'Sapone', '40000.00', '20000000.00', 'fdxgcfvb', 'publiee', '2026-06-18 16:23:03', '779733_5.jpg', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('client','bailleur','agent','manager') NOT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `identifiant` varchar(50) DEFAULT NULL,
  `agent_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `identifiant` (`identifiant`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `telephone`, `mot_de_passe`, `role`, `date_creation`, `identifiant`, `agent_id`) VALUES
(1, 'Sam', 'Marcus', 'marcussam884@gmail.com', '54384874', '$2y$10$c7U66xS2bCAXxZJfEPBkQ.lc7C3auYgbDnn7WFdZADOm0to5gP0ey', 'bailleur', '2026-05-19 16:52:35', 'BAI454', NULL),
(9, 'Ouedraogo', 'Ibrahim', 'ouedraogoibrahim001@gmail.com', '06743565', '$2y$10$3mgsCY49XdtnGgKzpnvZbOTK2XRxPJPvEUSr7NMI0l/GgVg.QZOFi', 'client', '2026-06-16 17:31:09', 'CLI5195', 11),
(10, 'Alphonse', 'Sam', 'alphsam012@gmail.com', '54384874', '$2y$10$uUGcs1ylF874fyavtQ4VLeui3p2IF4.X5tM4JGsrg71DKIcGxcYca', 'manager', '2026-06-16 17:57:44', 'MA1234', NULL),
(11, 'Domboue', 'Harris', 'harrisdomboe001@gmail.com', '58042764', '$2y$10$9ahJg/zrwCGQ8xF9FPSISuhWE4uMKQfUJ7ZVVxWsYeKJLoPhKv2dy', 'agent', '2026-06-16 19:00:22', 'AG5303', NULL),
(12, 'Sawadogo', 'Inoussa', 'inoussasawad54@gmail.com', '70096301', '$2y$10$Gyq8Wvrdj/EB8mKvFks8V.Luljcvhs2b8QVso9dY9lehxYjXwXuFu', 'agent', '2026-06-18 08:08:27', 'AG1001', NULL),
(13, 'Ouedraogo', 'Baba', 'babaouedraogo56@gmail.com', '70047002', '$2y$10$Gyq8Wvrdj/EB8mKvFks8V.Luljcvhs2b8QVso9dY9lehxYjXwXuFu', 'agent', '2026-06-18 08:08:27', 'AG1002', NULL),
(14, 'Ouangrawa', 'Kevin', 'kevinouangrawa75@gmail.com', '56290003', '$2y$10$Gyq8Wvrdj/EB8mKvFks8V.Luljcvhs2b8QVso9dY9lehxYjXwXuFu', 'agent', '2026-06-18 08:08:27', 'AG1003', NULL),
(15, 'Ouattara', 'Abasse', 'abasseouattara12@gmail.com', '65309674', '$2y$10$fW9d3OsnT0y0HoI/6eVriOEOdQ4x3tbGAf6kfFWPM31pTnuGAJ/Dy', 'client', '2026-06-18 08:16:29', 'CLI1098', NULL),
(16, 'Kabore', 'Moussa', 'moussakabor12@gmail.com', '78563423', '$2y$10$Koqh3gQdYjEmTHHTjW66.eREcibWv4/nR4pAT4fmBi6SnJQrMwRPG', 'client', '2026-06-18 08:17:41', 'CLI8268', NULL),
(17, 'Traore', 'Aminata', 'amitraore65@gmail.com', '67895634', '$2y$10$QXQTRby7bOJQgJ7jYEBO/.6wvKQ2KTNKUp3nby/3uvKZ7okwdsjXy', 'client', '2026-06-18 08:19:14', 'CLI2403', NULL),
(18, 'Zongo', 'Fatou', 'fatouzng86@gmail.com', '06476568', '$2y$10$RxvvRt1lr9ldQNZTImBaWO/..FfiK4t77cAMr8ic/xn3QQGoZrjwm', 'client', '2026-06-18 08:20:32', 'CLI2293', NULL),
(19, 'Nabi', 'Samuel', 'samuelnabi33@gmail.com', '54812328', '$2y$10$hi/nf.8mPg5ltWbXcJ21SuRpJze7DPJ9sS2Jek0zI3uhcVR5Znvea', 'client', '2026-06-18 08:22:21', 'CLI9724', NULL),
(20, 'Bognini', 'Abasse', 'abassebgni87@gmail.com', '77614033', '$2y$10$7i3IvYGl2y8RJq4DXQ2Oou7GNRcQ3E8LieBaSXZnd2hvHmyq8Drne', 'bailleur', '2026-06-18 08:24:54', 'BAI9490', NULL);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
