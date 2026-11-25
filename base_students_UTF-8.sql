-- phpMyAdmin SQL Dump
-- http://www.phpmyadmin.net
--

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données: `exercices_php`
--

-- --------------------------------------------------------

--
-- Structure de la table `student`
--

DROP TABLE IF EXISTS `student=`;
CREATE TABLE IF NOT EXISTS `student` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(40) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `birthday` date NOT NULL,
  `country_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10 ;

--
-- Contenu de la table `student`
--

INSERT INTO `student` (`id`, `name`, `firstname`, `birthday`, `country_id`, `course_id`) VALUES
(1, 'Draogo', 'Désiré', '2003-10-02', 5, 1),
(2, 'Mercier', 'Marie', '1996-03-15', 1, 2),
(3, 'O''Malley', 'Kevin', '1993-11-01', 4, 2),
(4, 'Kindo', 'Mounia', '2000-06-10', 3, 4),
(5, 'Leroy', 'Justine', '2002-05-28', 1, 1),
(6, 'Aswad', 'Ousmane', '1995-04-22', 2, 3),
(7, 'M''Baye', 'Mamadou', '2001-05-10', 5, 3),
(8, 'Kabore', 'Hervé', '1995-09-30', 5, 1),
(9, 'Leroy', 'Jules', '1999-07-12', 1, 4);

-- --------------------------------------------------------

--
-- Structure de la table `course`
--

DROP TABLE IF EXISTS `course`;
CREATE TABLE IF NOT EXISTS `course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

--
-- Contenu de la table `course`
--

INSERT INTO `course` (`id`, `name`) VALUES
(1, 'Master M1'),
(2, 'Master M2'),
(3, 'DU CPM'),
(4, 'DU TBM');

-- --------------------------------------------------------

--
-- Structure de la table `country`
--

DROP TABLE IF EXISTS `country`;
CREATE TABLE IF NOT EXISTS `country` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

--
-- Contenu de la table `country`
--

INSERT INTO `country` (`id`, `name`) VALUES
(1, 'France'),
(2, 'Maroc'),
(3, 'Burkina Faso'),
(4, 'Irlande'),
(5, 'Sénégal');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `student`
--

ALTER TABLE `student`
  ADD CONSTRAINT `FK_student_country` FOREIGN KEY (`country_id`) REFERENCES `country` (`id`),
  ADD CONSTRAINT `FK_student_course` FOREIGN KEY (`course_id`) REFERENCES `course` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
