<?php
class Env {
    private static $variables = [];
    
    public static function load($path) {
        if (!file_exists($path)) {
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $value = trim($parts[1]);
                self::$variables[$key] = $value;
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
    
    public static function get($key, $default = null) {
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }
        return self::$variables[$key] ?? $default;
    }
}

// 載入 .env 檔案
Env::load(__DIR__ . '/../.env');
?>
