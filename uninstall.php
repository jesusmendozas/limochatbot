<?php
/**
 * Desinstalación del plugin — por defecto NO borra datos guardados.
 *
 * Configuración, leads, vehículos y tablas permanecen en la base de datos
 * para que al volver a instalar el plugin todo siga disponible.
 *
 * Solo si en wp-config.php defines:
 *   define( 'QQ_QUOTE_PURGE_ON_DELETE', true );
 * se eliminarán opciones qq_chatbot_* y las tablas del plugin al desinstalar.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

if (!defined('QQ_QUOTE_PURGE_ON_DELETE') || !QQ_QUOTE_PURGE_ON_DELETE) {
    return;
}

global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'qq_chatbot_%'");

require_once plugin_dir_path(__FILE__) . 'config/db.php';
$db = LCB_Database::get_instance();
$db->drop_tables();
