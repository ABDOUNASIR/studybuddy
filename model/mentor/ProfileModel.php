<?php
// model/mentor/ProfileModel.php
require_once '../../config/Database.php';

class ProfileModel {
    private $conn;
    private $userId;

    public function __construct($dbConnection = null) {
        // Initialize DB connection either from provided connection or by creating a new one
        if ($dbConnection) {
            $this->conn = $dbConnection;
        } else {
            // Use the singleton Database instance
            $this->conn = Database::getInstance()->getConnection();
        }

        // Initialize user id from session if available
        $this->userId = $_SESSION['user_id'] ?? 0;
    }

    // Safe wrapper for bind_param to ensure types length matches number of params
    private function bindParamsSafe($stmt, $types, $params) {
        if (!is_string($types)) {
            error_log('ProfileModel::bindParamsSafe: types is not a string');
            return false;
        }
        $expected = strlen($types);
        $actual = is_array($params) ? count($params) : 0;
        if ($expected !== $actual) {
            error_log("ProfileModel::bindParamsSafe mismatch: types='$types' (len=$expected) vs params_count=$actual");
            error_log('ProfileModel::bindParamsSafe types: ' . $types . ' params: ' . json_encode($params));
            return false;
        }

        $refs = [];
        foreach ($params as $key => $value) {
            $refs[$key] = &$params[$key];
        }
        array_unshift($refs, $types);
        return call_user_func_array([$stmt, 'bind_param'], $refs);
    }

    
    
    // Récupérer les informations du profil
    public function getProfile() {
        if (!$this->userId) {
            return ['success' => false, 'error' => 'Non connecté'];
        }
        
        try {
            // Récupérer les informations de base
            $query = "
                SELECT 
                    u.*,
                    vs.total_sessions,
                    vs.total_hours,
                    vs.average_rating,
                    vs.total_students_helped,
                    vs.sessions_this_month,
                    vs.hours_this_month
                FROM users u
                LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
                WHERE u.id = ?
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $this->userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                // Normaliser l'URL de l'avatar pour qu'elle soit accessible depuis le navigateur
                if (!empty($row['avatar'])) {
                    $avatar = $row['avatar'];
                    // Si l'avatar n'est pas déjà une URL absolue
                    if (strpos($avatar, 'http') !== 0) {
                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                        $host = $_SERVER['HTTP_HOST'] ?? '';
                        $parts = explode('/', ltrim($_SERVER['SCRIPT_NAME'], '/'));
                        $root = '';
                        if (count($parts) > 0) {
                            // assume first segment is the application folder (e.g. 'studybuddy')
                            $root = '/' . $parts[0];
                        }
                        $baseUrl = rtrim($protocol . '://' . $host . $root, '/');
                        $row['avatar'] = $baseUrl . '/' . ltrim($avatar, '/');
                    }
                }

                // Récupérer les compétences du mentor
                $skills = $this->getMentorSkills();
                $row['skills'] = $skills;

                // Récupérer les badges
                $badges = $this->getUserBadges();
                $row['badges'] = $badges;

                // Récupérer les statistiques avancées
                $advancedStats = $this->getAdvancedStats();
                $row['advanced_stats'] = $advancedStats;

                return ['success' => true, 'profile' => $row];
            }
            
            return ['success' => false, 'error' => 'Profil non trouvé'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Mettre à jour les informations du profil
    public function updateProfile($data) {
        if (!$this->userId) {
            return ['success' => false, 'error' => 'Non connecté'];
        }
        
        try {
            $this->conn->begin_transaction();
            
            // Préparer les champs pour la mise à jour
            $allowedFields = [
                'first_name', 'last_name', 'email', 'phone', 
                'date_of_birth', 'city', 'country', 'university',
                'field_of_study', 'year_of_study', 'student_id',
                'bio', 'motivation', 'teaching_approach'
            ];
            
            $updates = [];
            $params = [];
            $types = '';
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updates[] = "$field = ?";
                    $params[] = $data[$field];
                    $types .= "s";
                }
            }
            
            if (empty($updates)) {
                return ['success' => false, 'error' => 'Aucune donnée à mettre à jour'];
            }
            
            // Ajouter l'ID utilisateur
            $params[] = $this->userId;
            $types .= "i";
            
            // Construire la requête
            $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            
            // Lier les paramètres dynamiquement (sécurisé)
            if (!$this->bindParamsSafe($stmt, $types, $params)) {
                throw new Exception('Erreur de liaison des paramètres');
            }
            
            if (!$stmt->execute()) {
                throw new Exception("Erreur lors de la mise à jour: " . $stmt->error);
            }
            
            // Mettre à jour les préférences si présentes
            if (isset($data['preferences'])) {
                $this->updatePreferences($data['preferences']);
            }
            
            $this->conn->commit();
            
            // Journaliser l'activité
            $this->logActivity('profile_update', 'Mise à jour du profil');
            
            return ['success' => true, 'message' => 'Profil mis à jour avec succès'];
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Mettre à jour l'avatar
    public function updateAvatar($file) {
        if (!$this->userId) {
            return ['success' => false, 'error' => 'Non connecté'];
        }
        
        try {
            // Vérifications de sécurité
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Erreur lors de l\'upload du fichier');
            }
            
            if ($file['size'] > $maxSize) {
                throw new Exception('Fichier trop volumineux (max 5MB)');
            }
            
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception('Type de fichier non autorisé');
            }
            
            // Créer le dossier uploads/avatars s'il n'existe pas
            $uploadDir = __DIR__ . '/../../uploads/avatars/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Générer un nom de fichier unique
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'avatar_' . $this->userId . '_' . time() . '.' . $extension;
            $filePath = $uploadDir . $fileName;
            
            // Déplacer le fichier
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                throw new Exception('Erreur lors du déplacement du fichier');
            }
            
            // Mettre à jour le chemin dans la base de données (chemin relatif à la racine du projet)
            $relativePath = 'uploads/avatars/' . $fileName;
            $query = "UPDATE users SET avatar = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $relativePath, $this->userId);
            $stmt->execute();
            
            // Journaliser l'activité
            $this->logActivity('avatar_update', 'Mise à jour de la photo de profil');
            
            // Construire une URL absolue pour l'avatar retourné au client
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? '';
            $parts = explode('/', ltrim($_SERVER['SCRIPT_NAME'], '/'));
            $root = '';
            if (count($parts) > 0) {
                $root = '/' . $parts[0];
            }
            $baseUrl = rtrim($protocol . '://' . $host . $root, '/');
            $fullUrl = $baseUrl . '/' . ltrim($relativePath, '/');

            return [
                'success' => true,
                'avatar_url' => $fullUrl,
                'message' => 'Photo de profil mise à jour avec succès'
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Récupérer les compétences du mentor
    private function getMentorSkills() {
        $query = "
            SELECT 
                ms.*,
                s.name as subject_name,
                s.category,
                s.icon
            FROM mentor_subjects ms
            JOIN subjects s ON ms.subject_id = s.id
            WHERE ms.user_id = ?
            ORDER BY FIELD(ms.expertise_level, 'expert', 'intermediate', 'beginner'), ms.years_experience DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $skills = [];
        while ($row = $result->fetch_assoc()) {
            $skills[] = $row;
        }
        
        return $skills;
    }
    
    // Récupérer les badges de l'utilisateur
    private function getUserBadges() {
        $query = "
            SELECT 
                b.*,
                ub.awarded_at,
                ub.is_featured
            FROM user_badges ub
            JOIN badges b ON ub.badge_id = b.id
            WHERE ub.user_id = ?
            ORDER BY ub.awarded_at DESC
            LIMIT 10
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $badges = [];
        while ($row = $result->fetch_assoc()) {
            $badges[] = $row;
        }
        
        return $badges;
    }
    
    // Récupérer les statistiques avancées
    private function getAdvancedStats() {
        $query = "
            SELECT 
                COUNT(DISTINCT b.id) as total_sessions,
                SUM(b.duration_minutes) as total_minutes,
                AVG(r.rating) as avg_rating,
                COUNT(DISTINCT b.student_id) as unique_students,
                COUNT(DISTINCT b.subject_id) as subjects_taught
            FROM bookings b
            LEFT JOIN reviews r ON b.id = r.booking_id AND r.author_role = 'student'
            WHERE b.mentor_id = ?
            AND b.status = 'completed'
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc() ?: [];
    }
    
    // Mettre à jour les préférences
    private function updatePreferences($preferences) {
        $allowedPrefs = [
            'preferred_language', 'notification_email', 'notification_sms',
            'theme', 'avis', 'song', 'public_profile', 'email_visible',
            'phone_visible', 'notifications_enabled'
        ];
        
        $updates = [];
        $params = [];
        $types = '';
        
        foreach ($allowedPrefs as $pref) {
            if (isset($preferences[$pref])) {
                $updates[] = "$pref = ?";
                $params[] = $preferences[$pref];
                $types .= "s";
            }
        }
        
        if (!empty($updates)) {
            $params[] = $this->userId;
            $types .= "i";
            
            $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
        }
    }
    
    // Désactiver le compte
    public function deactivateAccount($reason = '') {
        try {
            $query = "UPDATE users SET is_active = 0 WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $this->userId);
            $stmt->execute();
            
            // Journaliser la désactivation
            $this->logActivity('account_deactivated', 'Compte désactivé: ' . $reason);
            
            return ['success' => true, 'message' => 'Compte désactivé avec succès'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Demander la suppression du compte
    public function requestAccountDeletion($reason = '') {
        try {
            $deleteDate = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            $query = "
                UPDATE users SET 
                    delete_account_requested = 1,
                    delete_account_scheduled = ?
                WHERE id = ?
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("si", $deleteDate, $this->userId);
            $stmt->execute();
            
            // Journaliser la demande de suppression
            $this->logActivity('delete_requested', 'Demande de suppression du compte: ' . $reason);
            
            return [
                'success' => true, 
                'message' => 'Demande de suppression enregistrée. Votre compte sera supprimé le ' . date('d/m/Y', strtotime($deleteDate))
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Annuler la demande de suppression
    public function cancelDeletionRequest() {
        try {
            $query = "
                UPDATE users SET 
                    delete_account_requested = 0,
                    delete_account_scheduled = NULL
                WHERE id = ?
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $this->userId);
            $stmt->execute();
            
            return ['success' => true, 'message' => 'Demande de suppression annulée'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Journaliser les activités
    private function logActivity($type, $description) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $query = "
            INSERT INTO activity_logs (user_id, activity_type, description, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?)
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("issss", $this->userId, $type, $description, $ip, $userAgent);
        $stmt->execute();
    }
    
    // Gestion des compétences
    public function addSkill($skillData) {
        try {
            $query = "
                INSERT INTO mentor_subjects (user_id, subject_id, expertise_level, years_experience, description)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    expertise_level = VALUES(expertise_level),
                    years_experience = VALUES(years_experience),
                    description = VALUES(description)
            ";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                "iisis", 
                $this->userId,
                $skillData['subject_id'],
                $skillData['expertise_level'],
                $skillData['years_experience'],
                $skillData['description']
            );
            
            $stmt->execute();
            
            return [
                'success' => true, 
                'skill_id' => $this->conn->insert_id,
                'message' => 'Compétence ajoutée avec succès'
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public function removeSkill($skillId) {
        try {
            $query = "DELETE FROM mentor_subjects WHERE id = ? AND user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ii", $skillId, $this->userId);
            $stmt->execute();
            
            return ['success' => true, 'message' => 'Compétence supprimée'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // Récupérer les statistiques de sessions récentes
    public function getRecentStats() {
        $query = "
            SELECT 
                DATE_FORMAT(session_date, '%Y-%m') as month,
                COUNT(*) as sessions_count,
                SUM(duration_minutes) as total_minutes
            FROM bookings
            WHERE mentor_id = ?
            AND status = 'completed'
            AND session_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(session_date, '%Y-%m')
            ORDER BY month DESC
        ";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        
        return $stats;
    }
    
    // Changer le mot de passe
    public function changePassword($currentPassword, $newPassword) {
        try {
            // Vérifier l'ancien mot de passe
            $query = "SELECT password FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("i", $this->userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                if (!password_verify($currentPassword, $row['password'])) {
                    return ['success' => false, 'error' => 'Mot de passe actuel incorrect'];
                }
                
                // Mettre à jour avec le nouveau mot de passe
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateQuery = "UPDATE users SET password = ?, last_password_change = NOW() WHERE id = ?";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bind_param("si", $hashedPassword, $this->userId);
                $updateStmt->execute();
                
                $this->logActivity('password_change', 'Mot de passe modifié');
                
                return ['success' => true, 'message' => 'Mot de passe modifié avec succès'];
            }
            
            return ['success' => false, 'error' => 'Utilisateur non trouvé'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
?>