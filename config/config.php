<?php

// Database configuration
define('DB_FILE', __DIR__ . '/../data/mods.db');

// AI API configuration (Replace with actual keys or use .env)
define('AI_API_KEY', getenv('AI_API_KEY') ?: 'your_api_key_here');
define('AI_API_URL', 'https://api.openai.com/v1/chat/completions'); // Default example

// App settings
define('APP_NAME', 'Minecraft AI Mod Generator');
define('UPLOADS_DIR', __DIR__ . '/../uploads/mods/');
