-- ============================================================
-- База данных: vodit_rf
-- Портал «Водить.РФ» — запись на курсы вождения речного транспорта
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `vodit_rf`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `vodit_rf`;

-- --------------------------------------------------------
-- Таблица ролей
-- --------------------------------------------------------
CREATE TABLE `roles` (
  `role_id`   int(11)      NOT NULL AUTO_INCREMENT,
  `role_name` varchar(55)  NOT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Администратор'),
(2, 'Пользователь');

-- --------------------------------------------------------
-- Таблица пользователей
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id_user`     int(11)      NOT NULL AUTO_INCREMENT,
  `username`    varchar(55)  NOT NULL,
  `password`    varchar(55)  NOT NULL,
  `last_name`   varchar(55)  NOT NULL,
  `first_name`  varchar(55)  NOT NULL,
  `middle_name` varchar(55)  NOT NULL,
  `birth_date`  date         NOT NULL,
  `phone`       varchar(25)  NOT NULL,
  `email`       varchar(55)  NOT NULL,
  `role_id`     int(11)      NOT NULL DEFAULT 2,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id_user`, `username`, `password`, `last_name`, `first_name`, `middle_name`, `birth_date`, `phone`, `email`, `role_id`) VALUES
(1, 'Admin26',  'Demo20',   'Администратов', 'Админ',  'Adminович',  '1990-01-01', '9001234567', 'admin@vodit.rf',     1),
(2, 'ivanov26', 'pass1234', 'Иванов',        'Иван',   'Иванович',   '1995-06-15', '9009876543', 'ivanov@mail.ru',    2),
(3, 'petrova8', 'pass5678', 'Петрова',       'Мария',  'Сергеевна',  '1998-03-22', '9001112233', 'petrova@mail.ru',   2);

-- --------------------------------------------------------
-- Таблица видов транспорта
-- --------------------------------------------------------
CREATE TABLE `transport_types` (
  `id_transport`   int(11)      NOT NULL AUTO_INCREMENT,
  `transport_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id_transport`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `transport_types` (`id_transport`, `transport_name`) VALUES
(1, 'Катер'),
(2, 'Круизный лайнер'),
(3, 'Яхта');

-- --------------------------------------------------------
-- Таблица статусов заявок
-- --------------------------------------------------------
CREATE TABLE `statuses` (
  `id_status`   int(11)      NOT NULL AUTO_INCREMENT,
  `status_name` varchar(55)  NOT NULL,
  PRIMARY KEY (`id_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `statuses` (`id_status`, `status_name`) VALUES
(1, 'Новая'),
(2, 'Идёт обучение'),
(3, 'Обучение завершено');

-- --------------------------------------------------------
-- Таблица заявок
-- --------------------------------------------------------
CREATE TABLE `applications` (
  `id_application` int(11)      NOT NULL AUTO_INCREMENT,
  `id_user`        int(11)      NOT NULL,
  `id_transport`   int(11)      NOT NULL,
  `start_date`     date         NOT NULL,
  `payment_method` varchar(55)  NOT NULL,
  `id_status`      int(11)      NOT NULL DEFAULT 1,
  `review`         text         DEFAULT NULL,
  PRIMARY KEY (`id_application`),
  KEY `id_user`      (`id_user`),
  KEY `id_transport` (`id_transport`),
  KEY `id_status`    (`id_status`),
  CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`id_user`)      REFERENCES `users`           (`id_user`)      ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`id_transport`) REFERENCES `transport_types` (`id_transport`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `applications_ibfk_3` FOREIGN KEY (`id_status`)    REFERENCES `statuses`        (`id_status`)    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `applications` (`id_application`, `id_user`, `id_transport`, `start_date`, `payment_method`, `id_status`, `review`) VALUES
(1, 2, 1, '2026-06-15', 'Банковская карта', 2, NULL),
(2, 2, 3, '2026-07-22', 'Наличные',         1, NULL),
(3, 3, 2, '2026-04-10', 'Банковская карта', 3, 'Отличный курс, преподаватели профессионалы!');

COMMIT;
