<?php
/*
 * Script temporal para limpiar cache de YOOtheme
 * Ejecutar una vez y luego eliminar este archivo
 */

// Limpiar cache de WordPress
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}

// Limpiar transients de YOOtheme
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_yootheme%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_yootheme%'");

// Limpiar opciones de cache específicas
delete_option('yootheme_cache');
delete_option('yootheme_elements');
delete_option('yootheme_builder_cache');

echo "Cache limpiado exitosamente. Recarga YOOtheme Builder.";
?>
