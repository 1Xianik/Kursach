-- ============================================================
--  БАЗА ДАННЫХ: Клуб любителей животных
--  Как использовать:
--  1. Откройте phpMyAdmin (обычно http://localhost/phpmyadmin)
--  2. Нажмите "Импорт" → выберите этот файл → "Вперёд"
-- ============================================================

CREATE DATABASE IF NOT EXISTS `animals_club`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `animals_club`;

-- ------------------------------------------------------------
-- Таблица: пользователи / члены клуба
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL COMMENT 'Имя',
  `phone`        VARCHAR(20)  NOT NULL COMMENT 'Телефон',
  `email`        VARCHAR(150) NOT NULL COMMENT 'Email',
  `pet_type`     ENUM('Собака','Кошка','Другое','Нет питомца') NOT NULL DEFAULT 'Нет питомца' COMMENT 'Тип питомца',
  `role`         ENUM('user','volunteer','admin') NOT NULL DEFAULT 'user' COMMENT 'Роль',
  `password`     VARCHAR(255) NOT NULL COMMENT 'Хэш пароля (password_hash)',
  `created_at`   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Пользователи клуба';

-- ------------------------------------------------------------
-- Таблица: питомцы
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pets` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL COMMENT 'Кличка',
  `species`      ENUM('Кошка','Собака','Грызун','Птица','Другое') NOT NULL COMMENT 'Вид животного',
  `breed`        VARCHAR(100)          DEFAULT NULL COMMENT 'Порода',
  `age_years`    TINYINT UNSIGNED      DEFAULT NULL COMMENT 'Возраст (лет)',
  `gender`       ENUM('М','Ж')         DEFAULT NULL,
  `description`  TEXT                  DEFAULT NULL COMMENT 'Описание',
  `photo`        VARCHAR(255)          DEFAULT NULL COMMENT 'Путь к фото (images/...)',
  `status`       ENUM('ищет_дом','нашёл_дом','передержка') NOT NULL DEFAULT 'ищет_дом',
  `created_at`   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Питомцы';

-- ------------------------------------------------------------
-- Таблица: заявки на вступление в клуб (форма с главной страницы)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `join_requests` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `phone`        VARCHAR(20)  NOT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `pet_type`     VARCHAR(50)  NOT NULL DEFAULT 'Нет питомца',
  `status`       ENUM('новая','обработана','отклонена') NOT NULL DEFAULT 'новая',
  `created_at`   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Заявки на вступление';

-- ------------------------------------------------------------
-- Таблица: обращения через форму контактов
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `message`      TEXT         NOT NULL,
  `is_read`      TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Сообщения с контактной страницы';

-- ------------------------------------------------------------
-- Таблица: мероприятия / события
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `events` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(200) NOT NULL COMMENT 'Название',
  `description`  TEXT                  DEFAULT NULL,
  `event_date`   DATE         NOT NULL COMMENT 'Дата',
  `location`     VARCHAR(200)          DEFAULT NULL COMMENT 'Место',
  `created_at`   TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Мероприятия';

-- ============================================================
-- ТЕСТОВЫЕ ДАННЫЕ
-- ============================================================

-- Питомцы (те же, что на сайте + ещё несколько)
INSERT INTO `pets` (`name`, `species`, `breed`, `age_years`, `gender`, `description`, `photo`, `status`) VALUES
  ('Марсель',      'Кошка',  'Беспородный', 3, 'М', 'Ласковый, любит сидеть на руках.',         'images/Марсель.jpg',       'ищет_дом'),
  ('Граф Австрийский', 'Собака', 'Немецкая овчарка', 5, 'М', 'Умный, воспитанный, знает команды.', 'images/Граф.jpg',       'ищет_дом'),
  ('Ядерная бомба','Грызун', 'Кролик',      1, 'Ж', 'Активная крольчиха, обожает морковку.',     'images/Ядерная бомба.jpg', 'ищет_дом'),
  ('Игнат',        'Кошка',  'Беспородный', 2, 'М', 'Спокойный домашний кот.',                   'images/Кот.jpg',           'ищет_дом'),
  ('Лайка',        'Собака', 'Дворняга',    4, 'Ж', 'Дружелюбная, любит детей.',                 NULL,                       'ищет_дом');

-- Тестовая заявка
INSERT INTO `join_requests` (`name`, `phone`, `email`, `pet_type`) VALUES
  ('Иван Иванов', '+7 (900) 123-45-67', 'ivan@example.ru', 'Собака');

-- Тестовое мероприятие
INSERT INTO `events` (`title`, `description`, `event_date`, `location`) VALUES
  ('Ярмарка помощи приюту', 'Сбор корма, игрушек и средств для приюта "Добрые руки"', '2026-04-15', 'ул. Лесная, 12');

-- Add message column to join_requests if not exists
ALTER TABLE `join_requests` ADD COLUMN IF NOT EXISTS `message` TEXT DEFAULT NULL COMMENT 'Вопрос/пожелание пользователя';
