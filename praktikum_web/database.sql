CREATE DATABASE IF NOT EXISTS `praktikum_web` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `praktikum_web`;

DROP TABLE IF EXISTS `mahasiswa`;
CREATE TABLE `mahasiswa` (
  `id`        INT(11)        NOT NULL AUTO_INCREMENT,
  `nama`      VARCHAR(100)   NOT NULL,
  `nim`       VARCHAR(20)    NOT NULL UNIQUE,
  `prodi`     VARCHAR(50)    NOT NULL,
  `ipk`       DECIMAL(3,2)   NOT NULL,
  `semester`  INT(2)         NOT NULL,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO `mahasiswa` (`nama`, `nim`, `prodi`, `ipk`, `semester`) VALUES
('Alyssa Intan',     '2301001', 'Teknologi Rekayasa Elektro',    3.75, 4),
('Putri Araya',      '2301002', 'Teknologi Rekayasa Instrumentasi Kontrol',      3.40, 4),
('Salwa Dyah',        '2301003', 'Teknologi Rekayasa Perangkat Lunak',        2.85, 6),
('Anindya Pandu',       '2301004', 'Teknologi Rekayasa Internet', 3.90, 2),
('Stefanie Felice',        '2301005', 'Teknologi Rekayasa Perangkat Lunak',    2.10, 8);
