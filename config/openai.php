<?php
/**
 * OpenAI API Configuration
 * 
 * SECURITY: This file should be added to .gitignore.
 * Do NOT commit API keys to version control.
 * 
 * To configure:
 * 1. Get your API key from https://platform.openai.com/api-keys
 * 2. Replace the empty string below with your key
 */

// Set OPENAI_API_KEY in Apache's environment or create config/openai.local.php
// returning/defining OPENAI_API_KEY locally (the local file is gitignored).
if (file_exists(__DIR__ . '/openai.local.php')) require_once __DIR__ . '/openai.local.php';
if (!defined('OPENAI_API_KEY')) define('OPENAI_API_KEY', getenv('OPENAI_API_KEY') ?: '');
define('OPENAI_MODEL', 'gpt-4o-mini'); // Model to use (cost-effective)
define('OPENAI_MAX_TOKENS', 1000);
define('OPENAI_TEMPERATURE', 0.7);

/**
 * Check if OpenAI API is configured.
 * @return bool
 */
function isOpenAIConfigured(): bool {
    return !empty(OPENAI_API_KEY);
}
