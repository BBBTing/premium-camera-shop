<?php
// Copy this file to config/encryption_key.php and set a strong 32-byte key (never commit the real key).
return getenv('APP_ENCRYPTION_KEY') ?: 'replace_with_32_byte_random_key_here';
?>
