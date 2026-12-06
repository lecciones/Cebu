<?php
/**
 * Keep the Groq API key outside the web root where possible.
 * Set GROQ_API_KEY in your Apache/PHP environment or in a private local config.
 * Never commit a real API key to Git.
 */
$groqKey = getenv('GROQ_API_KEY') ?: '';
if ($groqKey === '') {
    $privateConfig = dirname(__DIR__) . '/private-config.php';
    if (is_file($privateConfig)) {
        require_once $privateConfig; // May define GROQ_API_KEY locally.
        $groqKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';
    }
}
if (!defined('GROQ_API_KEY')) {
    define('GROQ_API_KEY', $groqKey);
}
define('GROQ_API_URL', 'https://api.groq.com/openai/v1/chat/completions');
define('GROQ_MODEL', 'openai/gpt-oss-20b');
