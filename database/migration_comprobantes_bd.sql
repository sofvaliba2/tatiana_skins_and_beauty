










ALTER TABLE `pago_reserva`
    ADD COLUMN IF NOT EXISTS `comprobante_nombre` VARCHAR(255) NULL AFTER `comprobante`,
    ADD COLUMN IF NOT EXISTS `comprobante_tipo` VARCHAR(60) NULL AFTER `comprobante_nombre`,
    ADD COLUMN IF NOT EXISTS `comprobante_datos` LONGBLOB NULL AFTER `comprobante_tipo`;





INSERT INTO `categoria_servicio` (`id_categoriaS`, `nombre_cservicio`) VALUES
    ('CS01', 'Depilaciones'),
    ('CS02', 'Faciales'),
    ('CS03', 'Corporales')
ON DUPLICATE KEY UPDATE `nombre_cservicio` = VALUES(`nombre_cservicio`);

UPDATE `servicio` SET `id_categoriaS` = 'CS02' WHERE `id_servicio` = 'SERV01';
UPDATE `servicio` SET `id_categoriaS` = 'CS01' WHERE `id_servicio` IN ('SERV02', 'SERV03', 'SERV04');
