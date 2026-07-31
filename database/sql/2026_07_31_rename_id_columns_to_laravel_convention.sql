-- =====================================================================
-- Migration manuelle : standardisation des noms de colonnes id/xxx_id
-- =====================================================================
-- But : renommer les clés primaires "id_xxx" en "id", et les clés
-- étrangères correspondantes en "xxx_id" (convention standard Laravel),
-- sans perte de données.
--
-- Base de données : MySQL / MariaDB
--
-- Périmètre : couvre le schéma complet en production, y compris les
-- ajouts récents (photos produits/partenaires, slugs, spécialités du
-- moment, avis clients, colonne image/slug/is_special). Si l'une de
-- ces fonctionnalités n'a pas encore été déployée sur la base ciblée,
-- retirez simplement les lignes correspondant à `reviews` avant
-- exécution (section clairement délimitée ci-dessous).
--
-- Ordre d'exécution obligatoire :
--   1. Supprimer toutes les contraintes de clé étrangère existantes
--      (impossible de renommer une colonne référencée par une FK tant
--      que la contrainte existe).
--   2. Renommer les colonnes (PK puis FK).
--   3. Recréer les contraintes de clé étrangère avec les nouveaux noms.
--
-- A exécuter en une seule transaction. Faites une sauvegarde de la
-- base avant exécution.
-- =====================================================================

START TRANSACTION;

-- ---------------------------------------------------------------------
-- ETAPE 1 : Suppression des contraintes de clé étrangère existantes
-- ---------------------------------------------------------------------
-- Remplacez les noms de contraintes ci-dessous si votre schéma en ligne
-- utilise des noms différents (vérifiez avec la requête de contrôle
-- fournie en bas de ce fichier avant d'exécuter cette section).

ALTER TABLE `products`          DROP FOREIGN KEY `products_id_partners_foreign`;
ALTER TABLE `products`          DROP FOREIGN KEY `products_id_category_foreign`;
ALTER TABLE `orders`            DROP FOREIGN KEY `orders_id_customers_foreign`;
ALTER TABLE `order_details`     DROP FOREIGN KEY `order_details_id_orders_foreign`;
ALTER TABLE `order_details`     DROP FOREIGN KEY `order_details_id_products_foreign`;
ALTER TABLE `delivery`          DROP FOREIGN KEY `delivery_id_orders_foreign`;
ALTER TABLE `delivery_details`  DROP FOREIGN KEY `delivery_details_id_delivery_foreign`;
ALTER TABLE `payment`           DROP FOREIGN KEY `payment_id_orders_foreign`;
ALTER TABLE `customers`         DROP FOREIGN KEY `customers_id_users_foreign`;
ALTER TABLE `partner_users`     DROP FOREIGN KEY `partner_users_id_users_foreign`;
ALTER TABLE `partner_users`     DROP FOREIGN KEY `partner_users_id_partners_foreign`;

-- --- Table reviews (spécialités/avis) : à retirer si non déployée ---
ALTER TABLE `reviews`           DROP FOREIGN KEY `reviews_id_customers_foreign`;
ALTER TABLE `reviews`           DROP FOREIGN KEY `reviews_id_partners_foreign`;

-- ---------------------------------------------------------------------
-- ETAPE 2 : Renommage des colonnes (clés primaires)
-- ---------------------------------------------------------------------

ALTER TABLE `category`   CHANGE COLUMN `id_category`   `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `customers`  CHANGE COLUMN `id_customers`  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `partners`   CHANGE COLUMN `id_partners`   `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `products`   CHANGE COLUMN `id_products`   `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `orders`     CHANGE COLUMN `id_orders`     `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `order_details`    CHANGE COLUMN `id_order_details`    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `delivery`         CHANGE COLUMN `id_delivery`         `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `delivery_details` CHANGE COLUMN `id_delivery_details` `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `payment`    CHANGE COLUMN `id_payment`    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;

-- --- Table reviews : à retirer si non déployée ---
ALTER TABLE `reviews`    CHANGE COLUMN `id_reviews`    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;

-- ---------------------------------------------------------------------
-- ETAPE 3 : Renommage des colonnes (clés étrangères)
-- ---------------------------------------------------------------------

ALTER TABLE `customers`        CHANGE COLUMN `id_users`     `user_id`     BIGINT UNSIGNED NULL;
ALTER TABLE `products`         CHANGE COLUMN `id_partners`  `partner_id`  BIGINT UNSIGNED NOT NULL;
ALTER TABLE `products`         CHANGE COLUMN `id_category`  `category_id` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `orders`           CHANGE COLUMN `id_customers` `customer_id` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `order_details`    CHANGE COLUMN `id_orders`    `order_id`    BIGINT UNSIGNED NOT NULL;
ALTER TABLE `order_details`    CHANGE COLUMN `id_products`  `product_id`  BIGINT UNSIGNED NOT NULL;
ALTER TABLE `delivery`         CHANGE COLUMN `id_orders`    `order_id`    BIGINT UNSIGNED NOT NULL;
ALTER TABLE `delivery_details` CHANGE COLUMN `id_delivery`  `delivery_id` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `payment`          CHANGE COLUMN `id_orders`    `order_id`    BIGINT UNSIGNED NOT NULL;
ALTER TABLE `partner_users`    CHANGE COLUMN `id_users`     `user_id`     BIGINT UNSIGNED NOT NULL;
ALTER TABLE `partner_users`    CHANGE COLUMN `id_partners`  `partner_id`  BIGINT UNSIGNED NOT NULL;

-- --- Table reviews : à retirer si non déployée ---
ALTER TABLE `reviews`          CHANGE COLUMN `id_customers` `customer_id` BIGINT UNSIGNED NOT NULL;
ALTER TABLE `reviews`          CHANGE COLUMN `id_partners`  `partner_id`  BIGINT UNSIGNED NULL;

-- ---------------------------------------------------------------------
-- ETAPE 4 : Recréation des contraintes de clé étrangère
-- ---------------------------------------------------------------------

ALTER TABLE `customers`
    ADD CONSTRAINT `customers_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;

ALTER TABLE `products`
    ADD CONSTRAINT `products_partner_id_foreign`
    FOREIGN KEY (`partner_id`) REFERENCES `partners`(`id`) ON DELETE RESTRICT;

ALTER TABLE `products`
    ADD CONSTRAINT `products_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `category`(`id`) ON DELETE RESTRICT;

ALTER TABLE `orders`
    ADD CONSTRAINT `orders_customer_id_foreign`
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT;

ALTER TABLE `order_details`
    ADD CONSTRAINT `order_details_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT;

ALTER TABLE `order_details`
    ADD CONSTRAINT `order_details_product_id_foreign`
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT;

ALTER TABLE `delivery`
    ADD CONSTRAINT `delivery_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT;

ALTER TABLE `delivery_details`
    ADD CONSTRAINT `delivery_details_delivery_id_foreign`
    FOREIGN KEY (`delivery_id`) REFERENCES `delivery`(`id`) ON DELETE RESTRICT;

ALTER TABLE `payment`
    ADD CONSTRAINT `payment_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE RESTRICT;

ALTER TABLE `partner_users`
    ADD CONSTRAINT `partner_users_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE;

ALTER TABLE `partner_users`
    ADD CONSTRAINT `partner_users_partner_id_foreign`
    FOREIGN KEY (`partner_id`) REFERENCES `partners`(`id`) ON DELETE CASCADE;

-- --- Table reviews : à retirer si non déployée ---
ALTER TABLE `reviews`
    ADD CONSTRAINT `reviews_customer_id_foreign`
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE;

ALTER TABLE `reviews`
    ADD CONSTRAINT `reviews_partner_id_foreign`
    FOREIGN KEY (`partner_id`) REFERENCES `partners`(`id`) ON DELETE SET NULL;

COMMIT;

-- =====================================================================
-- REQUETE DE CONTROLE A LANCER AVANT LA MIGRATION
-- =====================================================================
-- Si les noms de contraintes générés automatiquement par Laravel sur
-- votre base en ligne diffèrent de ceux utilisés dans l'ETAPE 1
-- ci-dessus (par exemple si une contrainte a été renommée manuellement
-- par le passé), lancez d'abord cette requête pour lister les vrais
-- noms de contraintes et adaptez l'ETAPE 1 en conséquence :
--
-- SELECT TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
-- FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
-- WHERE REFERENCED_TABLE_NAME IS NOT NULL
--   AND TABLE_SCHEMA = DATABASE()
-- ORDER BY TABLE_NAME;
--
-- Cette même requête permet aussi de vérifier si la table `reviews`
-- existe déjà en production (si elle n'apparaît pas dans le résultat
-- ni dans SHOW TABLES, retirez les lignes "Table reviews" ci-dessus).
-- =====================================================================
