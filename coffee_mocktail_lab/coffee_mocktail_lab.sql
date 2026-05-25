SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

CREATE DATABASE IF NOT EXISTS `coffee_mocktail_lab`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `coffee_mocktail_lab`;

DROP TABLE IF EXISTS `recipes`;
CREATE TABLE `recipes` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL,
  `base_coffee`   VARCHAR(100) NOT NULL,
  `ingredients`   TEXT NOT NULL,
  `method`        ENUM('Shake','Stir','Build','Blend','Pour Over') NOT NULL DEFAULT 'Build',
  `flavor_notes`  VARCHAR(255) DEFAULT NULL,
  `difficulty`    ENUM('Easy','Medium','Hard') NOT NULL DEFAULT 'Easy',
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `recipes` (`name`, `base_coffee`, `ingredients`, `method`, `flavor_notes`, `difficulty`) VALUES
('Mango Espresso Fizz',   'Double Espresso',    'Mango puree 60ml, Soda water 120ml, Simple syrup 15ml, Ice cubes, Dried mango slice (garnish)', 'Build',    'Tropical, Sweet, Effervescent',  'Easy'),
('Strawberry Cold Drip',  'Cold Drip Coffee',   'Fresh strawberry 5 pcs, Basil leaves 3 pcs, Lemon juice 10ml, Honey 20ml, Ice cubes', 'Shake',    'Fruity, Herbal, Bright',         'Medium'),
('Yuzu Americano Spritz', 'Americano',          'Yuzu juice 30ml, Tonic water 100ml, Sugar syrup 10ml, Orange peel, Ice cubes',          'Pour Over', 'Citrusy, Bitter, Refreshing',    'Easy'),
('Lychee Nitro Blend',    'Nitro Cold Brew',    'Lychee syrup 40ml, Coconut water 80ml, Rose water 5ml, Lychee fruit 3 pcs',             'Stir',     'Floral, Sweet, Creamy',          'Easy'),
('Tamarind Dark Roast',   'Dark Roast Drip',    'Tamarind concentrate 25ml, Palm sugar syrup 20ml, Chili salt pinch, Soda water 90ml, Ice', 'Build',  'Sour, Sweet, Smoky, Spicy',      'Hard'),
('Passion Fruit V60',     'V60 Light Roast',    'Passion fruit pulp 50ml, Elderflower cordial 15ml, Sparkling water 100ml, Mint 3 leaves', 'Pour Over','Bright, Tart, Elegant',         'Medium');

COMMIT;



