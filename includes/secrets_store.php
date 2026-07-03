<?php
/**
 * ============================================================
 *  Central Secrets Manager
 * ------------------------------------------------------------
 *  Every API key and every panel password now lives in ONE
 *  gitignored file:  variables/secrets.php
 *  (kept in variables/ because that folder is writable on the
 *   server, so the panels can update keys & passwords there.)
 *
 *  Use these helpers everywhere instead of hardcoding keys:
 *      get_secret('groq_api_key')
 *      save_secrets(['serpapi_key' => '...'])
 * ============================================================
 */

if (!function_exists('digisoft_secrets_path')) {

    function digisoft_secrets_path() {
        // Stored in variables/ (a writable folder on the server) so the
        // Settings/Admin panels can save API keys & password changes.
        return dirname(__DIR__) . '/variables/secrets.php';
    }

    /**
     * Load all secrets as an associative array.
     * A real server environment variable (GROQ_API_KEY) always wins,
     * so the host can override the key without editing any file.
     */
    function load_secrets() {
        $path = digisoft_secrets_path();
        $data = array();
        if (file_exists($path)) {
            $loaded = include $path;
            if (is_array($loaded)) {
                $data = $loaded;
            }
        }
        $env_groq = getenv('GROQ_API_KEY');
        if ($env_groq) {
            $data['groq_api_key'] = $env_groq;
        }
        return $data;
    }

    /** Get a single secret value, with an optional fallback. */
    function get_secret($key, $default = '') {
        $data = load_secrets();
        return (isset($data[$key]) && $data[$key] !== '') ? $data[$key] : $default;
    }

    /**
     * Merge the given values into secrets.php and save it.
     * Used by the Settings/Admin panels to update API keys & passwords.
     */
    function save_secrets(array $updates) {
        $path = digisoft_secrets_path();

        // Read the current file fresh (no env override so we never persist env values)
        $data = array();
        if (file_exists($path)) {
            $loaded = include $path;
            if (is_array($loaded)) {
                $data = $loaded;
            }
        }

        foreach ($updates as $key => $value) {
            $data[$key] = $value;
        }

        $export  = "<?php\n";
        $export .= "// Auto-managed secrets file — DO NOT commit to git.\n";
        $export .= "// Holds all API keys and panel password hashes.\n";
        $export .= "return " . var_export($data, true) . ";\n";

        $ok = file_put_contents($path, $export, LOCK_EX) !== false;

        // Make sure PHP doesn't serve a cached (old) copy on the next request.
        if ($ok && function_exists('opcache_invalidate')) {
            @opcache_invalidate($path, true);
        }
        return $ok;
    }
}
