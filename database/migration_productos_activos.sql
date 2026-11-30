
ALTER TABLE `producto`
    ADD COLUMN IF NOT EXISTS `activo` TINYINT(1) NOT NULL DEFAULT 1 AFTER `id_categoria`,
    ADD INDEX IF NOT EXISTS `idx_producto_activo` (`activo`);

UPDATE `producto` SET `activo` = 1 WHERE `activo` IS NULL;
