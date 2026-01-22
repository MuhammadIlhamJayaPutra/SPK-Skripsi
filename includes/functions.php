<?php
/**
 * Helper Functions untuk SPK Bantuan Sosial
 * Updated: 2026-01-06
 * Features: Dual password verification, CSRF protection, input sanitization
 */

// ============================================================================
// SECURITY FUNCTIONS - PHASE 1 (CRITICAL)
// ============================================================================

/**
 * Hash password dengan bcrypt (untuk user baru)
 * 
 * @param string $password Plain text password
 * @return string Bcrypt hash
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * DUAL PASSWORD VERIFICATION - Legacy SHA1 + Modern Bcrypt (ROBUST VERSION)
 * Auto-upgrade password ke bcrypt saat user login pertama kali
 * Handles both array and bool return types from db_execute
 * 
 * @param string $input_password Password dari form login
 * @param string $stored_hash Hash dari database
 * @param int $user_id User ID untuk update password
 * @param mysqli $conn Database connection
 * @return bool True jika password match
 */
function verify_password_dual($input_password, $stored_hash, $user_id = null, $conn = null) {
    // Type safety - ensure stored_hash is string
    $hash_length = strlen((string)$stored_hash);
    
    // LEGACY: SHA1 hash (40 characters)
    if ($hash_length === 40) {
        if (sha1($input_password) === $stored_hash) {
            // Password match! Auto-upgrade to bcrypt
            if ($user_id !== null && $conn !== null) {
                $new_hash = password_hash($input_password, PASSWORD_BCRYPT);
                
                $result = db_execute($conn, 
                    "UPDATE user SET password = ?, password_updated_at = NOW() WHERE user_id = ?",
                    [$new_hash, (int)$user_id],
                    'si'
                );
                
                // Support berbagai tipe return db_execute (array / bool)
                $ok = false;
                if (is_array($result) && isset($result['success'])) {
                    $ok = (bool)$result['success'];
                } elseif (is_bool($result)) {
                    $ok = $result;
                }
                
                if ($ok) {
                    error_log("Password upgraded to bcrypt for user_id: " . $user_id);
                }
            }
            return true;
        }
        return false;
        
    } 
    
    // MODERN: bcrypt hash (more accurate detection with regex)
    if (preg_match('/^\$2[ayb]\$/', $stored_hash)) {
        if (password_verify($input_password, $stored_hash)) {
            // Optional: Check if hash needs rehashing (e.g., cost changed)
            if ($user_id !== null && $conn !== null && password_needs_rehash($stored_hash, PASSWORD_BCRYPT)) {
                $new_hash = password_hash($input_password, PASSWORD_BCRYPT);
                
                $result = db_execute($conn,
                    "UPDATE user SET password = ?, password_updated_at = NOW() WHERE user_id = ?",
                    [$new_hash, (int)$user_id],
                    'si'
                );
                
                // Support berbagai tipe return
                $ok = false;
                if (is_array($result) && isset($result['success'])) {
                    $ok = (bool)$result['success'];
                } elseif (is_bool($result)) {
                    $ok = $result;
                }
                
                if ($ok) {
                    error_log("Password rehashed for user_id: " . $user_id);
                }
            }
            return true;
        }
        return false;
    }
    
    // Fallback: try password_verify anyway (for other hash types)
    return password_verify($input_password, $stored_hash);
}

/**
 * Verify password (wrapper untuk future compatibility)
 * 
 * @param string $password Plain text password
 * @param string $hash Bcrypt hash
 * @return bool
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 * 
 * @return string CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token Token dari form
 * @return bool True jika valid
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize user input
 * 
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Format tanggal Indonesia
 * 
 * @param string $date Date string (Y-m-d or Y-m-d H:i:s)
 * @param bool $with_time Include time
 * @return string Formatted date
 */
function format_tanggal($date, $with_time = false) {
    if (empty($date) || $date == '0000-00-00' || $date == '0000-00-00 00:00:00') {
        return '-';
    }
    
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($date);
    $hari = date('d', $timestamp);
    $bulan_angka = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    
    $formatted = $hari . ' ' . $bulan[$bulan_angka] . ' ' . $tahun;
    
    if ($with_time) {
        $jam = date('H:i', $timestamp);
        $formatted .= ' ' . $jam;
    }
    
    return $formatted;
}

/**
 * Display Bootstrap alert
 * 
 * @param string $message Alert message
 * @param string $type Alert type (success, danger, warning, info)
 * @return string HTML alert
 */
function display_alert($message, $type = 'info') {
    $icons = [
        'success' => 'check-circle',
        'danger' => 'exclamation-triangle',
        'warning' => 'exclamation-circle',
        'info' => 'info-circle'
    ];
    
    $icon = isset($icons[$type]) ? $icons[$type] : 'info-circle';
    
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                <i class="fas fa-' . $icon . '"></i> ' . $message . '
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>';
}


/**
 * Secure session configuration
 */
function init_secure_session() {
    if (session_status() == PHP_SESSION_NONE) {
        // Session configuration
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_strict_mode', 1);
        
        // Enable secure cookies if HTTPS
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            ini_set('session.cookie_secure', 1);
        }
        
        session_start();
    }
}

// ============================================================================
// AUTHENTICATION & AUTHORIZATION
// ============================================================================

/**
 * Redirect ke URL tertentu
 * 
 * @param string $url Target URL
 */
function redirect_to($url = '') {
    header('Location: ' . $url);
    exit();
}

/**
 * Cek login status - Redirect ke login jika belum login
 * 
 * @param array $allowed_roles Array of allowed roles (optional)
 */
function cek_login($allowed_roles = []) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        redirect_to("login.php");
    }
    
    // Check role if specified
    if (!empty($allowed_roles)) {
        $user_role = $_SESSION['role'];
        
        if (!in_array($user_role, $allowed_roles)) {
            // Unauthorized - redirect to dashboard
            redirect_to("dashboard.php");
        }
    }
}

/**
 * Get current user role
 * 
 * @return string|false User role atau false jika belum login
 */
function get_role() {
    if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
        return $_SESSION['role'];
    }
    return false;
}

/**
 * Check if current user is admin
 * 
 * @return bool
 */
function is_admin() {
    return get_role() === 'admin';
}

/**
 * Check if current user is ketua RT
 * 
 * @return bool
 */
function is_ketua_rt() {
    return get_role() === 'ketua_rt';
}

// ============================================================================
// UI HELPERS
// ============================================================================



/**
 * Generate CSRF token input field
 * 
 * @return string HTML input field
 */
function csrf_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

// ============================================================================
// VALIDATION HELPERS
// ============================================================================

/**
 * Validate required field
 * 
 * @param mixed $value Value to validate
 * @param string $field_name Field name untuk error message
 * @param array &$errors Error array (by reference)
 * @return bool
 */
function validate_required($value, $field_name, &$errors) {
    if (empty($value)) {
        $errors[] = "$field_name tidak boleh kosong";
        return false;
    }
    return true;
}

/**
 * Validate email format
 * 
 * @param string $email Email address
 * @param array &$errors Error array (by reference)
 * @return bool
 */
function validate_email($email, &$errors) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
        return false;
    }
    return true;
}

/**
 * Validate minimum length
 * 
 * @param string $value Value to validate
 * @param int $min_length Minimum length
 * @param string $field_name Field name untuk error message
 * @param array &$errors Error array (by reference)
 * @return bool
 */
function validate_min_length($value, $min_length, $field_name, &$errors) {
    if (strlen($value) < $min_length) {
        $errors[] = "$field_name minimal $min_length karakter";
        return false;
    }
    return true;
}
