



ALTER TABLE `servicio`
    ADD COLUMN IF NOT EXISTS `imagen_url` VARCHAR(255) DEFAULT NULL AFTER `descripcion`;
