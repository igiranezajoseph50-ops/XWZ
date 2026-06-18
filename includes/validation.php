<?php
/**
 * XWZ School - Student Registration System
 * Validation Helpers
 */

/**
 * Validate email format
 */
function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 * - At least 8 characters
 * - At least one uppercase letter
 * - At least one lowercase letter
 * - At least one number
 * - At least one special character
 */
function validatePassword(string $password): array {
    $errors = [];
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number.';
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = 'Password must contain at least one special character.';
    }
    return $errors;
}

/**
 * Validate student ID format (alphanumeric, 3-20 chars)
 */
function validateStudentId(string $studentId): bool {
    return preg_match('/^[A-Za-z0-9\-]{3,20}$/', $studentId) === 1;
}

/**
 * Validate contact number
 */
function validateContact(string $contact): bool {
    return preg_match('/^[0-9+\-\s]{7,20}$/', $contact) === 1;
}

/**
 * Validate year (1-6)
 */
function validateYear(int $year): bool {
    return $year >= 1 && $year <= 6;
}

/**
 * Check if email already exists in database
 */
function emailExists(string $email, ?int $excludeId = null): bool {
    $db = getDB();
    $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
    $params = ['email' => $email];
    if ($excludeId !== null) {
        $sql .= " AND id != :id";
        $params['id'] = $excludeId;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn() > 0;
}

/**
 * Check if student ID already exists
 */
function studentIdExists(string $studentId, ?int $excludeId = null): bool {
    $db = getDB();
    $sql = "SELECT COUNT(*) FROM students WHERE student_id = :sid";
    $params = ['sid' => $studentId];
    if ($excludeId !== null) {
        $sql .= " AND id != :id";
        $params['id'] = $excludeId;
    }
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn() > 0;
}

/**
 * Display validation errors as HTML
 */
function displayErrors(array $errors): string {
    if (empty($errors)) return '';
    $html = '<div class="alert alert-error"><ul>';
    foreach ($errors as $error) {
        $html .= '<li>' . htmlspecialchars($error) . '</li>';
    }
    $html .= '</ul></div>';
    return $html;
}
