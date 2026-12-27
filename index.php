<?php
declare(strict_types=1);

/**
 * Fallback entry point when the full repository root is deployed to a PHP host
 * with Apache mod_rewrite disabled. When mod_rewrite is enabled, /.htaccess
 * internally routes all traffic directly to /public_html/.
 */
header('Location: public_html/index.php', true, 302);
exit;
