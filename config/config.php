<?php
// ============================================================
// ODE — Application Configuration
// ============================================================

define('APP_NAME',    'Owner Discovery Engine');
define('APP_VERSION', '1.0.0');
define('APP_ENV',     getenv('APP_ENV') ?: 'development'); // development | production
define('BASE_URL',    getenv('BASE_URL') ?: 'http://localhost/ode');
define('BASE_PATH',   dirname(__DIR__));

// ── Database ─────────────────────────────────────────────────
define('DB_HOST',     getenv('DB_HOST')     ?: 'localhost');
define('DB_PORT',     getenv('DB_PORT')     ?: '3306');
define('DB_NAME',     getenv('DB_NAME')     ?: 'africadi_ode');
define('DB_USER',     getenv('DB_USER')     ?: 'africadi_ode');
define('DB_PASS',     getenv('DB_PASS')     ?: 'YBFc5pRk4rFa2Hf6K5Ma');
define('DB_CHARSET',  'utf8mb4');

// ── AI API ───────────────────────────────────────────────────
define('AI_API_KEY',  getenv('AI_API_KEY')  ?: '');
define('AI_MODEL',    getenv('AI_MODEL')    ?: 'claude-sonnet-4-20250514');
define('AI_MAX_TOKENS', 1000);

// ── Storage paths ─────────────────────────────────────────────
define('STORAGE_PATH',    BASE_PATH . '/storage');
define('DOCUMENTS_PATH',  STORAGE_PATH . '/documents');
define('EXPORTS_PATH',    STORAGE_PATH . '/exports');
define('UPLOADS_PATH',    STORAGE_PATH . '/uploads');
define('LOGS_PATH',       BASE_PATH . '/logs');

// ── Scraper settings ──────────────────────────────────────────
define('SCRAPER_DELAY_MS',    1500);   // ms between requests (be polite)
define('SCRAPER_TIMEOUT_SEC', 30);
define('SCRAPER_USER_AGENT',  'ODE-Bot/1.0 (asset recovery research)');

// ── Opportunity scoring weights ───────────────────────────────
define('SCORE_WEIGHT_VALUE',      0.40);
define('SCORE_WEIGHT_MATCH',      0.30);
define('SCORE_WEIGHT_CONTACT',    0.15);
define('SCORE_WEIGHT_COMPLEXITY', 0.15);

// ── Default fee ───────────────────────────────────────────────
define('DEFAULT_FEE_PERCENTAGE', 20.00);

// ── Pagination ────────────────────────────────────────────────
define('DEFAULT_PAGE_SIZE', 25);

// ── Session ───────────────────────────────────────────────────
define('SESSION_NAME',    'ode_session');
define('SESSION_LIFETIME', 7200); // 2 hours
