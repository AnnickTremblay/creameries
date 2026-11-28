-- ============================================================
-- Projet Web 1 : crèmeries (Annick Tremblay, Amélie Hénault)
-- Script de création de la base MySQL : 13 tables
-- Ordre de création : les tables référencées d'abord.
-- ============================================================

CREATE DATABASE IF NOT EXISTS cremeries
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cremeries;

-- ---------- Lieux ----------

CREATE TABLE provinces (
  id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name  VARCHAR(100) NOT NULL,
  code  CHAR(2)      NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_provinces_code (code)
) ENGINE=InnoDB;

CREATE TABLE cities (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  province_id  INT UNSIGNED NOT NULL,
  name         VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cities_province_name (province_id, name),
  CONSTRAINT fk_cities_province FOREIGN KEY (province_id)
    REFERENCES provinces (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- Utilisateurs ----------

CREATE TABLE users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  first_name     VARCHAR(100) NOT NULL,
  last_name      VARCHAR(100) NOT NULL,
  email          VARCHAR(255) NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,              -- password_hash() en PHP
  role           ENUM('client','owner','admin') NOT NULL DEFAULT 'client',  -- owner = propriétaire de crèmerie (rôle donné par l'admin)
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE customer_profiles (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      INT UNSIGNED NOT NULL,
  phone        VARCHAR(20)  NULL,
  address      VARCHAR(255) NULL,
  birth_date   DATE         NULL,                     -- pour connaître l'âge
  city_id      INT UNSIGNED NULL,
  postal_code  VARCHAR(7)   NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_profiles_user (user_id),               -- un profil par client (1 à 1)
  CONSTRAINT fk_profiles_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_profiles_city FOREIGN KEY (city_id)
    REFERENCES cities (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- Crèmeries ----------

CREATE TABLE shops (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  owner_id     INT UNSIGNED NULL,                     -- propriétaire (rôle owner) qui gère la fiche
  city_id      INT UNSIGNED NOT NULL,
  name         VARCHAR(150) NOT NULL,
  description  TEXT NULL,
  address      VARCHAR(255) NOT NULL,
  postal_code  VARCHAR(7)   NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_shops_name (name),
  CONSTRAINT fk_shops_owner FOREIGN KEY (owner_id)
    REFERENCES users (id) ON DELETE SET NULL,
  CONSTRAINT fk_shops_city FOREIGN KEY (city_id)
    REFERENCES cities (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE shop_images (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  shop_id    INT UNSIGNED NOT NULL,
  image_url  VARCHAR(500) NOT NULL,
  position   TINYINT UNSIGNED NOT NULL DEFAULT 1,    -- 1 à 3 images par crèmerie
  PRIMARY KEY (id),
  UNIQUE KEY uq_images_shop_position (shop_id, position),
  CONSTRAINT ck_images_position CHECK (position BETWEEN 1 AND 3),
  CONSTRAINT fk_images_shop FOREIGN KEY (shop_id)
    REFERENCES shops (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Catégories (filtres de l'accueil) ----------

CREATE TABLE categories (
  id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name  VARCHAR(100) NOT NULL,
  type  ENUM('sorte','restriction') NOT NULL,          -- sorte de glace ou restriction alimentaire
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

CREATE TABLE shop_categories (
  shop_id      INT UNSIGNED NOT NULL,
  category_id  INT UNSIGNED NOT NULL,
  PRIMARY KEY (shop_id, category_id),                  -- relation N à N
  CONSTRAINT fk_shopcat_shop FOREIGN KEY (shop_id)
    REFERENCES shops (id) ON DELETE CASCADE,
  CONSTRAINT fk_shopcat_category FOREIGN KEY (category_id)
    REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Favoris et avis ----------

CREATE TABLE favorites (
  user_id     INT UNSIGNED NOT NULL,
  shop_id     INT UNSIGNED NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, shop_id),                      -- pas deux fois la même crèmerie
  CONSTRAINT fk_favorites_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_favorites_shop FOREIGN KEY (shop_id)
    REFERENCES shops (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  shop_id     INT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,
  comment     TEXT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reviews_user_shop (user_id, shop_id),  -- un avis par client et par crèmerie
  CONSTRAINT ck_reviews_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_reviews_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_reviews_shop FOREIGN KEY (shop_id)
    REFERENCES shops (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Produits et commandes ----------

CREATE TABLE products (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  shop_id  INT UNSIGNED NOT NULL,
  name     VARCHAR(150) NOT NULL,
  price    DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT ck_products_price CHECK (price >= 0),
  CONSTRAINT fk_products_shop FOREIGN KEY (shop_id)
    REFERENCES shops (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id       INT UNSIGNED NOT NULL,
  order_number  VARCHAR(20) NOT NULL,
  status        ENUM('payee','annulee') NOT NULL DEFAULT 'payee',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_number (order_number),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB;
-- Pas de colonne total : le total se calcule avec SUM(quantity * unit_price).

CREATE TABLE order_items (
  order_id    INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  quantity    INT UNSIGNED NOT NULL,
  unit_price  DECIMAL(8,2) NOT NULL,                  -- prix au moment de l'achat
  PRIMARY KEY (order_id, product_id),                 -- relation identifiante : une ligne par produit dans une commande
  CONSTRAINT ck_items_quantity CHECK (quantity > 0),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id)
    REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id)
    REFERENCES products (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Exemple : total de chaque commande d'un client
-- SELECT o.id, o.order_number, SUM(i.quantity * i.unit_price) AS total
-- FROM orders o JOIN order_items i ON i.order_id = o.id
-- WHERE o.user_id = ?
-- GROUP BY o.id, o.order_number;