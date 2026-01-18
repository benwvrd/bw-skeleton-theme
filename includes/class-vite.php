<?php
class Vite_Loader {
    private static $manifest = null;

    public static function get_asset($entry) {
        // 1. Check for Dev Mode (Local by Flywheel)
        // You can use a constant or check if the dev server is responding
        $is_dev = defined('WP_DEBUG') && WP_DEBUG; 

        if ($is_dev) {
            return "http://localhost:5173/" . $entry;
        }

        // 2. Production Mode: Read manifest.json
        if (self::$manifest === null) {
            $path = get_template_directory() . '/assets/.vite/manifest.json';
            // Note: Newer Vite versions put manifest in .vite/ folder
            if (!file_exists($path)) {
                $path = get_template_directory() . '/assets/manifest.json';
            }

            if (file_exists($path)) {
                self::$manifest = json_decode(file_get_contents($path), true);
            }
        }

        if (isset(self::$manifest[$entry])) {
            return get_template_directory_uri() . '/assets/' . self::$manifest[$entry]['file'];
        }

        return '';
    }
}