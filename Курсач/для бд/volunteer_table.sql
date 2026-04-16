USE `animals_club`;

CREATE TABLE IF NOT EXISTS `volunteer_requests` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(100) NOT NULL,
  `phone`        VARCHAR(20)  NOT NULL,
  `email`        VARCHAR(150) NOT NULL,
  `age`          TINYINT UNSIGNED DEFAULT NULL,
  `availability` VARCHAR(50)  DEFAULT NULL,
  `activities`   TEXT         DEFAULT NULL COMMENT 'Направления деятельности через запятую',
  `about`        TEXT         DEFAULT NULL,
  `status`       ENUM('новая','рассмотрена','принята','отклонена') NOT NULL DEFAULT 'новая',
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Анкеты волонтёров';
