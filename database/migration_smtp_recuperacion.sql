








SET @existe_indice = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'recuperacion_password'
      AND INDEX_NAME = 'idx_recuperacion_ip'
);

SET @sql_indice = IF(
    @existe_indice = 0,
    'ALTER TABLE `recuperacion_password` ADD KEY `idx_recuperacion_ip` (`ip`, `creado_en`)',
    'SELECT 1'
);

PREPARE stmt_indice FROM @sql_indice;
EXECUTE stmt_indice;
DEALLOCATE PREPARE stmt_indice;
