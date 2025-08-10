<?php
/*
Plugin Name: Simple Audio Player
Plugin URI: https://audioyoo.com
Description: Un reproductor de audio sencillo y elegante para YOOtheme Pro con controles personalizables
Version: 1.0.3
Author: AudioYoo
Author URI: https://audioyoo.com
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: simple-audio-player
Domain Path: /languages
*/

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

use YOOtheme\Application;
 

class SimpleAudioPlayer {
    
    private $plugin_version = '1.0.3';
    
    function __construct() {
        // Hooks principales
        add_action('wp_loaded', array($this, 'load_simple_audio_player'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('customize_preview_init', array($this, 'enqueue_assets'));
        
        // Hook de activación
        register_activation_hook(__FILE__, array($this, 'activate_plugin'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate_plugin'));
    }
    
    function load_textdomain() {
        load_plugin_textdomain('simple-audio-player', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    function activate_plugin() {
        // Verificar si YOOtheme Pro está activo
        if (!$this->is_yootheme_active()) {
            deactivate_plugins(plugin_basename(__FILE__));
            wp_die(
                __('Simple Audio Player requiere YOOtheme Pro para funcionar.', 'simple-audio-player'),
                __('Error de Activación', 'simple-audio-player'),
                array('back_link' => true)
            );
        }
        
        // Guardar versión del plugin
        update_option('simple_audio_player_version', $this->plugin_version);
    }
    
    function deactivate_plugin() {
        // Limpiar opciones si es necesario
        delete_option('simple_audio_player_version');
    }
    
    function is_yootheme_active() {
        // Evitar llamar a is_plugin_active si no existe
        $is_plugin_active = false;
        if (function_exists('is_plugin_active')) {
            $is_plugin_active = is_plugin_active('yootheme/yootheme.php');
        }
        return class_exists('YOOtheme\\Application') ||
               $is_plugin_active ||
               (function_exists('wp_get_theme') && wp_get_theme()->get('Name') === 'YOOtheme Pro');
    }

    function enqueue_assets() {
        $src_js = plugins_url('assets/audioyoo.js', __FILE__);
        wp_enqueue_script('audioyoo-player', $src_js, array(), $this->plugin_version, true);

        // Encolar estilos del reproductor (CSS externo)
        // Font Awesome (para iconos de play/pause)
        $fa_cdn = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css';
        wp_enqueue_style('font-awesome-6', $fa_cdn, array(), '6.5.1');

        $src_css = plugins_url('assets/audioyoo.css', __FILE__);
        wp_enqueue_style('audioyoo-player-style', $src_css, array('font-awesome-6'), $this->plugin_version);
    }
    
    function load_simple_audio_player() {
        
        if (!class_exists(Application::class, false)) {
            // Mostrar aviso si YOOtheme no está disponible
            add_action('admin_notices', array($this, 'yootheme_missing_notice'));
            return;
        }
        
        // Verificar que no se haya cargado ya
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;
        
        $application = Application::getInstance();
        $application->load(dirname(__FILE__).'/elements/yootheme/uikit.php');
        
        // Limpiar cache de YOOtheme si estamos en admin
        if (is_admin()) {
            add_action('admin_init', array($this, 'clear_yootheme_cache'), 10);
        }
    }
    
    function clear_yootheme_cache() {
        // Ejecutar solo una vez por sesión
        static $cache_cleared = false;
        if ($cache_cleared) {
            return;
        }
        $cache_cleared = true;
        
        // Limpiar cache de elementos personalizados
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
        }
        
        // Limpiar transients de YOOtheme
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_yootheme%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_yootheme%'");
        
        // Limpiar opciones específicas de elementos
        delete_option('yootheme_cache');
        delete_option('yootheme_elements');
        delete_option('yootheme_builder_cache');
        
        // Limpiar cualquier referencia a elementos antiguos
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '%simple_audio%'");
    }
    
    function yootheme_missing_notice() {
        ?>
        <div class="notice notice-error">
            <p>
                <strong><?php _e('Simple Audio Player:', 'simple-audio-player'); ?></strong>
                <?php _e('Este plugin requiere YOOtheme Pro para funcionar correctamente.', 'simple-audio-player'); ?>
            </p>
        </div>
        <?php
    }
}

new SimpleAudioPlayer();
