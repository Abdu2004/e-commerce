-- Run this in phpMyAdmin after your initial schema
INSERT INTO settings (setting_key, setting_value) 
VALUES ('store_logo', '')
ON DUPLICATE KEY UPDATE setting_key = setting_key;
