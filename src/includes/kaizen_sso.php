<?php
/**
 * KaizenAuth JWT-Based SSO Integration Library
 * Updated to handle JWT tokens in cookies (real KaizenAuth behavior)
 */

class KaizenSSO {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
        
        // Validate required configuration
        $required = ['auth_domain', 'app_id', 'app_secret'];
        foreach ($required as $key) {
            if (empty($config[$key])) {
                throw new Exception("Missing required configuration: $key");
            }
        }
    }
    
    /**
     * Decode JWT token
     */
    private function decodeJWT($jwt) {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }
        
        try {
            // Decode header and payload
            $header = json_decode(base64_decode(strtr($parts[0], '-_', '+/')), true);
            $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
            
            if (!$header || !$payload) {
                return null;
            }
            
            return [
                'header' => $header,
                'payload' => $payload,
                'signature' => $parts[2]
            ];
        } catch (Exception $e) {
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                error_log("JWT decode error: " . $e->getMessage());
            }
            return null;
        }
    }
    
    /**
     * Get JWT token from cookies
     */
    private function getJWTFromCookies() {
        // Check for kaizen_refresh token first
        if (isset($_COOKIE['kaizen_refresh'])) {
            return $_COOKIE['kaizen_refresh'];
        }
        
        // Check for other possible KaizenAuth token names (updated based on findings)
        $possibleTokens = ['kaizen_refresh', 'kaizen_token', 'kaizen_access', 'kaizen_auth'];
        foreach ($possibleTokens as $tokenName) {
            if (isset($_COOKIE[$tokenName])) {
                return $_COOKIE[$tokenName];
            }
        }
        
        return null;
    }
    
    /**
     * Check if user is authenticated via JWT token in cookies
     */
    public function isAuthenticated() {
        $jwt = $this->getJWTFromCookies();
        
        if (!$jwt) {
            return false;
        }
        
        $decoded = $this->decodeJWT($jwt);
        
        if (!$decoded || !isset($decoded['payload'])) {
            return false;
        }
        
        $payload = $decoded['payload'];
        
        // Check token expiry
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                error_log("KaizenAuth: JWT token expired");
            }
            return false;
        }
        
        // Check if token has required user info
        if (!isset($payload['user_id']) || !isset($payload['username'])) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get authenticated user information from JWT
     */
    public function getUserInfo() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        $jwt = $this->getJWTFromCookies();
        $decoded = $this->decodeJWT($jwt);
        $payload = $decoded['payload'];
        
        
        // Enhanced JWT now contains complete user information - no parsing needed!
        return [
            'id' => $payload['user_id'],
            'username' => $payload['username'],
            'email' => $payload['email'] ?? $payload['username'] . '@' . parse_url($this->config['auth_domain'], PHP_URL_HOST),
            'name' => $payload['name'] ?? $payload['username'],
            'first_name' => $payload['first_name'] ?? $payload['username'],
            'last_name' => $payload['last_name'] ?? '',
            'display_name' => $payload['name'] ?? trim(($payload['first_name'] ?? '') . ' ' . ($payload['last_name'] ?? '')) ?: $payload['username'],
            'role' => $payload['role'] ?? 'user',
            'mobile' => $payload['mobile'] ?? null,
            'is_active' => $payload['is_active'] ?? true,
            'email_verified' => $payload['email_verified'] ?? false,
            'mobile_verified' => $payload['mobile_verified'] ?? false,
            'profile_picture' => $payload['profile_picture'] ?? null
        ];
    }
    
    /**
     * Redirect user to KaizenAuth login page
     */
    public function redirectToLogin() {
        // Store return URL for redirect back
        $_SESSION['kaizen_return_url'] = $this->getCurrentUrl();
        $_SESSION['kaizen_app_id'] = $this->config['app_id'];
        
        $loginUrl = $this->config['auth_domain'] . '/index.php';
        
        // Debug logging
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            error_log("KaizenAuth: Redirecting to login: " . $loginUrl);
            error_log("KaizenAuth: Return URL set: " . $_SESSION['kaizen_return_url']);
        }
        
        // Ensure no output before redirect
        if (ob_get_length()) {
            ob_clean();
        }
        
        header('Location: ' . $loginUrl);
        exit;
    }
    
    /**
     * Handle successful authentication
     */
    public function handleAuthCallback() {
        if (!$this->isAuthenticated()) {
            return [
                'success' => false, 
                'error' => 'Authentication failed - no valid JWT token'
            ];
        }
        
        $user = $this->getUserInfo();
        
        if (!$user) {
            return [
                'success' => false,
                'error' => 'Failed to get user information from JWT'
            ];
        }
        
        // Store user info in session for compatibility
        $_SESSION['kaizen_authenticated'] = true;
        $_SESSION['kaizen_user'] = $user;
        $_SESSION['kaizen_token'] = $this->getJWTFromCookies();
        
        // Legacy session variables for backward compatibility
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
        $_SESSION['token'] = $this->getJWTFromCookies();
        
        // Log successful authentication
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            error_log("KaizenAuth: JWT Authentication successful for user: " . json_encode($user));
        }
        
        return [
            'success' => true,
            'user' => $user,
            'token' => $this->getJWTFromCookies()
        ];
    }
    
    /**
     * Clear authentication session
     */
    public function clearSession() {
        unset($_SESSION['kaizen_authenticated']);
        unset($_SESSION['kaizen_user']);
        unset($_SESSION['kaizen_token']);
        unset($_SESSION['kaizen_return_url']);
        unset($_SESSION['kaizen_app_id']);
        unset($_SESSION['user_id']);
        unset($_SESSION['user']);
        unset($_SESSION['token']);
    }
    
    /**
     * Logout user and redirect to KaizenAuth logout
     */
    public function logout() {
        $this->clearSession();
        
        // Clear local session
        session_unset();
        session_destroy();
        
        // Redirect to KaizenAuth logout page
        $logoutUrl = $this->config['auth_domain'] . '/logout.php?' . http_build_query([
            'app_id' => $this->config['app_id'],
            'return_url' => $this->config['app_url'] ?? $this->getCurrentUrl()
        ]);
        
        header('Location: ' . $logoutUrl);
        exit;
    }
    
    /**
     * Require authentication - redirect to login if not authenticated
     */
    public function requireAuthentication() {
        if (!$this->isAuthenticated()) {
            $this->redirectToLogin();
        }
        
        return true;
    }
    
    /**
     * Validate JWT token (basic validation)
     */
    public function validateToken() {
        return $this->isAuthenticated();
    }
    
    /**
     * Get current URL for return redirect
     */
    private function getCurrentUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'];
        $uri = $_SERVER['REQUEST_URI'];
        return $protocol . $host . $uri;
    }
    
    /**
     * Get debug information
     */
    public function getDebugInfo() {
        $jwt = $this->getJWTFromCookies();
        $decoded = $jwt ? $this->decodeJWT($jwt) : null;
        
        return [
            'has_jwt_cookie' => !empty($jwt),
            'jwt_valid' => !empty($decoded),
            'jwt_payload' => $decoded ? $decoded['payload'] : null,
            'is_authenticated' => $this->isAuthenticated(),
            'cookies' => $_COOKIE
        ];
    }
    
    /**
     * Validate app credentials
     */
    public function validateCredentials() {
        // This would typically make an API call to validate credentials
        // For now, we assume they're valid if properly configured
        return !empty($this->config['app_id']) && !empty($this->config['app_secret']);
    }

    /**
     * Fetch user information by ID from KaizenAuth API
     *
     * @param int $userId User ID to fetch
     * @return array|null User information or null if not found/error
     */
    public function getUserById($userId) {
        if (empty($userId)) {
            return null;
        }

        // Build API URL
        $apiUrl = rtrim($this->config['auth_domain'], '/') . '/api/users/' . intval($userId);

        // Get current JWT token for authentication
        $jwt = $this->getJWTFromCookies();

        if (!$jwt) {
            error_log("KaizenAuth API: No JWT token available for API call");
            return null;
        }

        // Make API request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $jwt,
            'X-App-ID: ' . $this->config['app_id'],
            'X-App-Secret: ' . $this->config['app_secret'],
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 second timeout

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            error_log("KaizenAuth API Error: " . $error);
            return null;
        }

        if ($httpCode !== 200) {
            error_log("KaizenAuth API: HTTP $httpCode for user $userId");
            return null;
        }

        $data = json_decode($response, true);

        if (!$data || !isset($data['id'])) {
            return null;
        }

        // Return standardized user data
        return [
            'id' => $data['id'],
            'username' => $data['username'] ?? 'Unknown',
            'email' => $data['email'] ?? '',
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'display_name' => $data['display_name'] ?? trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')) ?: ($data['username'] ?? 'User #' . $userId),
            'mobile' => $data['mobile'] ?? null,
            'is_active' => $data['is_active'] ?? true
        ];
    }

    /**
     * Fetch multiple users by IDs from KaizenAuth API (batch)
     *
     * @param array $userIds Array of user IDs
     * @return array Associative array of userId => user data
     */
    public function getUsersByIds($userIds) {
        if (empty($userIds) || !is_array($userIds)) {
            return [];
        }

        // Remove duplicates and invalid values
        $userIds = array_filter(array_unique($userIds), function($id) {
            return !empty($id) && is_numeric($id);
        });

        if (empty($userIds)) {
            return [];
        }

        // Build API URL for batch request
        $apiUrl = rtrim($this->config['auth_domain'], '/') . '/api/users/batch';

        // Get current JWT token
        $jwt = $this->getJWTFromCookies();

        if (!$jwt) {
            error_log("KaizenAuth API: No JWT token available for batch API call");
            return [];
        }

        // Make API request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['user_ids' => array_values($userIds)]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $jwt,
            'X-App-ID: ' . $this->config['app_id'],
            'X-App-Secret: ' . $this->config['app_secret'],
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10 second timeout for batch

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error || $httpCode !== 200) {
            error_log("KaizenAuth Batch API Error: HTTP $httpCode - " . $error);
            // Fallback: fetch individually
            $users = [];
            foreach ($userIds as $userId) {
                $userData = $this->getUserById($userId);
                if ($userData) {
                    $users[$userId] = $userData;
                }
            }
            return $users;
        }

        $data = json_decode($response, true);

        if (!$data || !isset($data['users'])) {
            return [];
        }

        // Standardize and index by user ID
        $users = [];
        foreach ($data['users'] as $userData) {
            if (isset($userData['id'])) {
                $users[$userData['id']] = [
                    'id' => $userData['id'],
                    'username' => $userData['username'] ?? 'Unknown',
                    'email' => $userData['email'] ?? '',
                    'first_name' => $userData['first_name'] ?? '',
                    'last_name' => $userData['last_name'] ?? '',
                    'display_name' => $userData['display_name'] ?? trim(($userData['first_name'] ?? '') . ' ' . ($userData['last_name'] ?? '')) ?: ($userData['username'] ?? 'User #' . $userData['id']),
                    'mobile' => $userData['mobile'] ?? null,
                    'is_active' => $userData['is_active'] ?? true
                ];
            }
        }

        return $users;
    }
}
?>