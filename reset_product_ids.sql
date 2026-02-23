

USE handicraft_store;

DELETE FROM products;

ALTER TABLE products AUTO_INCREMENT = 1;

SELECT AUTO_INCREMENT 
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'handicraft_store' 
AND TABLE_NAME = 'products';
