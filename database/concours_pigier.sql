-- =====================================================================
--  Concours PIGIER CI — schéma et données de démonstration
--  MySQL 8+ / MariaDB 10.4+
--  Les noms ci-dessous sont fictifs.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `concours_pigier`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `concours_pigier`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `notes`;
DROP TABLE IF EXISTS `candidats`;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
--  Candidats
-- ---------------------------------------------------------------------
CREATE TABLE `candidats` (
  `matricule`      VARCHAR(15)  NOT NULL,
  `nom`            VARCHAR(50)  NOT NULL,
  `prenoms`        VARCHAR(80)  NOT NULL,
  `date_naissance` DATE         NOT NULL,
  `filiere`        VARCHAR(10)  NOT NULL,
  `cree_le`        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`matricule`),
  KEY `idx_candidats_filiere` (`filiere`),
  KEY `idx_candidats_nom` (`nom`, `prenoms`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Notes : une seule ligne par candidat (clé primaire = matricule),
--  supprimée automatiquement avec le candidat.
-- ---------------------------------------------------------------------
CREATE TABLE `notes` (
  `matricule`     VARCHAR(15)   NOT NULL,
  `info_ecrit`    DECIMAL(4,2)  NOT NULL,
  `info_oral`     DECIMAL(4,2)  NOT NULL,
  `anglais_ecrit` DECIMAL(4,2)  NOT NULL,
  `anglais_oral`  DECIMAL(4,2)  NOT NULL,
  `modifie_le`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`matricule`),
  CONSTRAINT `fk_notes_candidat` FOREIGN KEY (`matricule`)
    REFERENCES `candidats` (`matricule`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_notes_bornes` CHECK (
    `info_ecrit` BETWEEN 0 AND 20 AND `info_oral` BETWEEN 0 AND 20 AND
    `anglais_ecrit` BETWEEN 0 AND 20 AND `anglais_oral` BETWEEN 0 AND 20
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Données de démonstration (fictives)
--  Connexion candidat : matricule + date de naissance
-- ---------------------------------------------------------------------
INSERT INTO `candidats` (`matricule`, `nom`, `prenoms`, `date_naissance`, `filiere`) VALUES
('2600101', 'KOUASSI',  'Jean-Marc',      '2004-07-21', 'RGL'),
('2600102', 'KONÉ',     'Awa',            '2005-03-14', 'RGL'),
('2600103', 'N\'GUESSAN','Ange Désiré',   '2004-11-02', 'IDA'),
('2600104', 'DIALLO',   'Fatoumata',      '2006-01-30', 'RHCOM'),
('2600105', 'AKA',      'Serge Olivier',  '2005-08-18', 'IDA'),
('2600106', 'TRAORÉ',   'Mariam',         '2004-05-06', 'RGL'),
('2600107', 'BROU',     'Kevin',          '2005-02-09', 'IDA'),
('2600108', 'YAPI',     'Christelle',     '2006-09-12', 'RHCOM'),
('2600109', 'DJÉDJÉ',   'Emmanuel',       '2005-12-25', 'RGL'),
('2600110', 'OUATTARA', 'Salimata',       '2006-04-03', 'IDA');

INSERT INTO `notes` (`matricule`, `info_ecrit`, `info_oral`, `anglais_ecrit`, `anglais_oral`) VALUES
('2600101', 16.00, 16.00, 17.00, 19.00),
('2600102', 14.50, 12.00, 11.00,  9.50),
('2600103', 18.00, 17.00, 15.00, 16.00),
('2600104',  9.00, 11.00, 14.00, 15.50),
('2600105',  6.00,  7.50, 12.00, 10.00),
('2600106', 19.00, 18.50, 16.00, 17.00),
('2600107',  5.00,  9.00,  9.00,  9.00),
('2600108',  8.50,  7.00,  6.00,  8.00);
-- 2600109 et 2600110 : notes pas encore saisies
