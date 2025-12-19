-- --------------------------------------------------------
-- Database creation
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `BD<Numéro>` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `BD<Numéro>`;

-- --------------------------------------------------------
-- Table: membres
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `membres` (
    `email` VARCHAR(50) NOT NULL,
    `NomPrenom` VARCHAR(50) NOT NULL,
    `MotPasse` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: films
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `films` (
    `numFilm` INT NOT NULL AUTO_INCREMENT,
    `titre` VARCHAR(100) NOT NULL,
    `genre` VARCHAR(50) NOT NULL,
    `duree` INT NOT NULL CHECK (duree > 0),
    PRIMARY KEY (`numFilm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: evaluations
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `evaluations` (
    `numFilm` INT NOT NULL,
    `email` VARCHAR(50) NOT NULL,
    `Note` DECIMAL(4,2) NOT NULL,
    `DateEva` DATE NOT NULL,
    PRIMARY KEY (`numFilm`, `email`),
    FOREIGN KEY (`numFilm`) REFERENCES `films`(`numFilm`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`email`) REFERENCES `membres`(`email`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Insert sample data: films
-- --------------------------------------------------------
INSERT INTO `films` (`numFilm`, `titre`, `genre`, `duree`) VALUES
(1, 'No Other Land', 'Drame', 102),
(2, 'Frères du desert', 'Aventure', 150),
(3, 'Sahbek Rajel', 'Comédie', 135);

-- --------------------------------------------------------
-- Insert sample data: membres
-- --------------------------------------------------------
INSERT INTO `membres` (`email`, `NomPrenom`, `MotPasse`) VALUES
('mohamedsellami@gmail.com', 'Mohamed sellami', 'aaa2025'),
('sarrabouzid@gmail.com', 'Sarra Bouzid', 'bbbb2025'),
('karimlassoid@gmail.com', 'Karim lassoid', 'cccc2025');

-- --------------------------------------------------------
-- Optional: create evaluation table empty (will be filled via evaluation.php)
-- --------------------------------------------------------
-- Already created above
