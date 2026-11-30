












SET @db := DATABASE();


SET @sql := (
    SELECT IF(
        COUNT(*) = 0,
        'ALTER TABLE `detalle_compra` ADD COLUMN `id_servicio` VARCHAR(10) NULL AFTER `id_producto`',
        'SELECT ''La columna detalle_compra.id_servicio ya existe.'' AS aviso'
    )
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = @db
      AND TABLE_NAME = 'detalle_compra'
      AND COLUMN_NAME = 'id_servicio'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


SET @sql := (
    SELECT IF(
        COUNT(*) = 0,
        'ALTER TABLE `detalle_compra` ADD KEY `idx_detalle_compra_servicio` (`id_servicio`)',
        'SELECT ''El índice idx_detalle_compra_servicio ya existe.'' AS aviso'
    )
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = @db
      AND TABLE_NAME = 'detalle_compra'
      AND INDEX_NAME = 'idx_detalle_compra_servicio'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = @db
  AND TABLE_NAME = 'detalle_compra'
  AND COLUMN_NAME = 'id_servicio';


INSERT INTO `metodo_pago` (`id_metodoPago`, `nombre_metodoPago`, `tipo`, `estado`)
SELECT 'MP01', 'Efectivo', 'efectivo', 'activo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `metodo_pago` WHERE `id_metodoPago` = 'MP01');

INSERT INTO `metodo_pago` (`id_metodoPago`, `nombre_metodoPago`, `tipo`, `estado`)
SELECT 'MP02', 'Transferencia', 'transferencia', 'activo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `metodo_pago` WHERE `id_metodoPago` = 'MP02');

INSERT INTO `metodo_pago` (`id_metodoPago`, `nombre_metodoPago`, `tipo`, `estado`)
SELECT 'MP03', 'QR', 'qr', 'activo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `metodo_pago` WHERE `id_metodoPago` = 'MP03');

INSERT INTO `metodo_pago` (`id_metodoPago`, `nombre_metodoPago`, `tipo`, `estado`)
SELECT 'MP04', 'Tarjeta', 'tarjeta', 'activo' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `metodo_pago` WHERE `id_metodoPago` = 'MP04');


SELECT `id_metodoPago`, `nombre_metodoPago`, `estado`
FROM `metodo_pago`
ORDER BY `id_metodoPago`;
