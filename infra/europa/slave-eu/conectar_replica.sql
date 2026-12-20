-- Ejecutar en slave-EU:  mysql -u root -p < conectar_replica.sql
-- Archivo y posicion: los da el Compañero 2 con SHOW MASTER STATUS; en el master
STOP REPLICA;
CHANGE REPLICATION SOURCE TO
  SOURCE_HOST     = '10.20.0.IP_MASTER_WG1',
  SOURCE_PORT     = 3306,
  SOURCE_USER     = 'replica',
  SOURCE_PASSWORD = 'CONTRASEÑA_REPLICA',
  SOURCE_LOG_FILE = 'binlog.000001',
  SOURCE_LOG_POS  = 0,
  GET_SOURCE_PUBLIC_KEY = 1;
START REPLICA;

-- Usuario de SOLO LECTURA para page1/page2 de Europa
CREATE USER IF NOT EXISTS 'app_lectura'@'IP_PRIVADA_PAGE1_EU' IDENTIFIED BY 'CONTRASEÑA_LECTURA';
CREATE USER IF NOT EXISTS 'app_lectura'@'IP_PRIVADA_PAGE2_EU' IDENTIFIED BY 'CONTRASEÑA_LECTURA';
GRANT SELECT ON NOMBRE_DE_TU_BASE.* TO 'app_lectura'@'IP_PRIVADA_PAGE1_EU';
GRANT SELECT ON NOMBRE_DE_TU_BASE.* TO 'app_lectura'@'IP_PRIVADA_PAGE2_EU';

SHOW REPLICA STATUS\G
-- Replica_IO_Running: Yes  y  Replica_SQL_Running: Yes  => listo
