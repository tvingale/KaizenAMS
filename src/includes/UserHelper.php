<?php
/**
 * UserHelper - Efficient user data fetching with session caching
 * Fetches user data from KaizenAuth API and caches in session
 */

require_once __DIR__ . '/KaizenAuthAPI.php';

class UserHelper {
    private $sso;
    private $api;
    private $cacheKey = 'kaizen_user_cache';
    private $cacheExpiry = 1800; // 30 minutes

    /**
     * Initialize UserHelper with SSO instance
     *
     * @param KaizenSSO $sso SSO instance (kept for backward compatibility)
     */
    public function __construct($sso = null) {
        $this->sso = $sso; // Keep for backward compatibility
        $this->api = new KaizenAuthAPI(); // Use existing KaizenAuth API

        // Initialize cache if not exists
        if (!isset($_SESSION[$this->cacheKey])) {
            $_SESSION[$this->cacheKey] = [
                'users' => [],
                'timestamp' => time()
            ];
        }

        // Clear cache if expired
        if (time() - $_SESSION[$this->cacheKey]['timestamp'] > $this->cacheExpiry) {
            $_SESSION[$this->cacheKey] = [
                'users' => [],
                'timestamp' => time()
            ];
        }
    }

    /**
     * Get user data by ID (with caching)
     *
     * @param int $userId User ID
     * @return array|null User data or null if not found
     */
    public function getUserById($userId) {
        if (empty($userId)) {
            return null;
        }

        // Check cache first
        if (isset($_SESSION[$this->cacheKey]['users'][$userId])) {
            return $_SESSION[$this->cacheKey]['users'][$userId];
        }

        // Fetch from KaizenAuth API
        $result = $this->api->getUserDetails($userId);

        if ($result['success'] && !empty($result['data'])) {
            // Normalize the data structure
            $userData = $this->normalizeUserData($result['data']);

            // Only cache if normalization succeeded
            if ($userData !== null) {
                // Store in cache
                $_SESSION[$this->cacheKey]['users'][$userId] = $userData;
                return $userData;
            }
        }

        return null;
    }

    /**
     * Get multiple users by IDs (batch fetch with caching)
     *
     * @param array $userIds Array of user IDs
     * @return array Associative array of userId => user data
     */
    public function getUsersByIds($userIds) {
        if (empty($userIds) || !is_array($userIds)) {
            return [];
        }

        $users = [];
        $uncachedIds = [];

        // Check cache for each user
        foreach ($userIds as $userId) {
            if (empty($userId)) {
                continue;
            }

            if (isset($_SESSION[$this->cacheKey]['users'][$userId])) {
                $users[$userId] = $_SESSION[$this->cacheKey]['users'][$userId];
            } else {
                $uncachedIds[] = $userId;
            }
        }

        // Fetch uncached users from API (batch)
        if (!empty($uncachedIds)) {
            $result = $this->api->getBulkUserDetails($uncachedIds);

            if ($result['success'] && !empty($result['data']['users'])) {
                foreach ($result['data']['users'] as $userData) {
                    if (!isset($userData['id'])) {
                        continue;
                    }

                    $userId = $userData['id'];
                    $normalizedData = $this->normalizeUserData($userData);

                    // Only cache if normalization succeeded
                    if ($normalizedData !== null) {
                        // Store in cache
                        $_SESSION[$this->cacheKey]['users'][$userId] = $normalizedData;
                        $users[$userId] = $normalizedData;
                    }
                }
            }
        }

        return $users;
    }

    /**
     * Get user display name by ID
     *
     * @param int $userId User ID
     * @param string $fallback Fallback text if user not found
     * @return string Display name or fallback
     */
    public function getUserDisplayName($userId, $fallback = null) {
        if (empty($userId)) {
            return $fallback ?? 'Unknown User';
        }

        $user = $this->getUserById($userId);

        if (!$user) {
            return $fallback ?? "User #$userId";
        }

        return $user['display_name'] ?? $user['username'] ?? "User #$userId";
    }

    /**
     * Get user username by ID
     *
     * @param int $userId User ID
     * @param string $fallback Fallback text if user not found
     * @return string Username or fallback
     */
    public function getUserUsername($userId, $fallback = null) {
        if (empty($userId)) {
            return $fallback ?? 'unknown';
        }

        $user = $this->getUserById($userId);

        if (!$user) {
            return $fallback ?? "user_$userId";
        }

        return $user['username'] ?? "user_$userId";
    }

    /**
     * Get user email by ID
     *
     * @param int $userId User ID
     * @param string $fallback Fallback text if user not found
     * @return string Email or fallback
     */
    public function getUserEmail($userId, $fallback = null) {
        if (empty($userId)) {
            return $fallback ?? '';
        }

        $user = $this->getUserById($userId);

        if (!$user) {
            return $fallback ?? '';
        }

        return $user['email'] ?? '';
    }

    /**
     * Preload users for a list of records
     * Useful for list pages to avoid N+1 queries
     *
     * @param array $records Array of records
     * @param array $userFields Field names that contain user IDs (e.g., ['created_by', 'updated_by'])
     * @return array Users indexed by ID
     */
    public function preloadUsers($records, $userFields = ['created_by']) {
        $userIds = [];

        // Collect all unique user IDs from records
        foreach ($records as $record) {
            foreach ($userFields as $field) {
                if (isset($record[$field]) && !empty($record[$field])) {
                    $userIds[] = $record[$field];
                }
            }
        }

        // Remove duplicates
        $userIds = array_unique($userIds);

        // Batch fetch
        return $this->getUsersByIds($userIds);
    }

    /**
     * Clear user cache (useful after user updates)
     *
     * @param int|null $userId Specific user ID to clear, or null for all
     */
    public function clearCache($userId = null) {
        if ($userId === null) {
            // Clear all
            $_SESSION[$this->cacheKey] = [
                'users' => [],
                'timestamp' => time()
            ];
        } else {
            // Clear specific user
            if (isset($_SESSION[$this->cacheKey]['users'][$userId])) {
                unset($_SESSION[$this->cacheKey]['users'][$userId]);
            }
        }
    }

    /**
     * Get cache statistics (for debugging)
     *
     * @return array Cache stats
     */
    public function getCacheStats() {
        return [
            'cached_users' => count($_SESSION[$this->cacheKey]['users'] ?? []),
            'cache_age_seconds' => time() - ($_SESSION[$this->cacheKey]['timestamp'] ?? time()),
            'cache_expiry_seconds' => $this->cacheExpiry
        ];
    }

    /**
     * Format user for display in lists
     *
     * @param int $userId User ID
     * @return array Formatted user data for display
     */
    public function formatUserForDisplay($userId) {
        if (empty($userId)) {
            return [
                'id' => null,
                'display_name' => 'Unknown',
                'username' => 'unknown',
                'email' => '',
                'badge_class' => 'badge-secondary',
                'initials' => '?'
            ];
        }

        $user = $this->getUserById($userId);

        if (!$user) {
            return [
                'id' => $userId,
                'display_name' => "User #$userId",
                'username' => "user_$userId",
                'email' => '',
                'badge_class' => 'badge-warning',
                'initials' => 'U'
            ];
        }

        // Generate initials
        $initials = '';
        if (!empty($user['first_name'])) {
            $initials .= strtoupper(substr($user['first_name'], 0, 1));
        }
        if (!empty($user['last_name'])) {
            $initials .= strtoupper(substr($user['last_name'], 0, 1));
        }
        if (empty($initials) && !empty($user['username'])) {
            $initials = strtoupper(substr($user['username'], 0, 2));
        }

        return [
            'id' => $user['id'],
            'display_name' => $user['display_name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'first_name' => $user['first_name'] ?? '',
            'last_name' => $user['last_name'] ?? '',
            'badge_class' => $user['is_active'] ? 'badge-success' : 'badge-secondary',
            'initials' => $initials ?: '??',
            'is_active' => $user['is_active'] ?? true
        ];
    }

    /**
     * Normalize user data from KaizenAuth API to standardized format
     *
     * @param array $apiData User data from KaizenAuth API
     * @return array|null Normalized user data or null if invalid
     */
    private function normalizeUserData($apiData) {
        // Check for required 'id' field
        if (empty($apiData) || !isset($apiData['id'])) {
            return null;
        }

        // KaizenAuth API returns: id, username, email, name (full name), mobile, is_active
        // We need to convert to: id, username, email, first_name, last_name, display_name, mobile, is_active

        $userId = $apiData['id'];
        $firstName = '';
        $lastName = '';
        $fullName = $apiData['name'] ?? '';

        // Try to split full name into first and last
        if (!empty($fullName)) {
            $nameParts = explode(' ', trim($fullName), 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';
        }

        return [
            'id' => $userId,
            'username' => $apiData['username'] ?? 'user_' . $userId,
            'email' => $apiData['email'] ?? '',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'display_name' => $fullName ?: ($apiData['username'] ?? 'User #' . $userId),
            'mobile' => $apiData['mobile'] ?? null,
            'is_active' => $apiData['is_active'] ?? true
        ];
    }
}
?>
