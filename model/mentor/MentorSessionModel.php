<?php
class MentorSessionPageModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getStats($mentorId) {
        // Stats pour les cartes du haut
        $stats = ['weekly' => 0, 'pending' => 0, 'acceptance_rate' => 100, 'monthly_hours' => 0];

        // Sessions cette semaine
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'confirmed' AND YEARWEEK(session_date, 1) = YEARWEEK(CURDATE(), 1)");
        $stmt->execute([$mentorId]);
        $stats['weekly'] = $stmt->fetchColumn();

        // En attente
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'pending'");
        $stmt->execute([$mentorId]);
        $stats['pending'] = $stmt->fetchColumn();

        // Taux d'acceptation
        $stmt = $this->db->prepare("SELECT status FROM bookings WHERE mentor_id = ? AND status IN ('confirmed', 'rejected')");
        $stmt->execute([$mentorId]);
        $all = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if (count($all) > 0) {
            $confirmed = count(array_filter($all, fn($s) => $s === 'confirmed'));
            $stats['acceptance_rate'] = round(($confirmed / count($all)) * 100);
        }

        // Heures ce mois
        $stmt = $this->db->prepare("SELECT SUM(duration_minutes) FROM bookings WHERE mentor_id = ? AND status = 'confirmed' AND MONTH(session_date) = MONTH(CURDATE())");
        $stmt->execute([$mentorId]);
        $minutes = $stmt->fetchColumn() ?: 0;
        $stats['monthly_hours'] = round($minutes / 60);

        return $stats;
    }

    public function getPendingRequests($mentorId) {
        $sql = "SELECT b.id, u.first_name, u.last_name, u.avatar, s.name as subject, 
                b.description as message, b.created_at, 'Intermédiaire' as level_label 
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status = 'pending'
                ORDER BY b.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConfirmedSessions($mentorId) {
        $sql = "SELECT b.id, u.first_name, u.last_name, s.name as subject, 
                b.session_date, b.start_time, b.end_time, b.duration_minutes, b.modality, b.meeting_link,
                b.objectives, b.student_notes, b.status
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status IN ('confirmed', 'in_progress', 'completed') AND b.session_date >= CURDATE()
                ORDER BY b.session_date ASC, b.start_time ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailabilities($mentorId) {
        $stmt = $this->db->prepare("SELECT * FROM availabilities WHERE user_id = ? AND is_active = 1 ORDER BY day_of_week, start_time");
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateRequestStatus($requestId, $mentorId, $status) {
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE id = ? AND mentor_id = ?");
        return $stmt->execute([$status, $requestId, $mentorId]);
    }

    public function addAvailability($mentorId, $data) {
        $sql = "INSERT INTO availabilities (user_id, availability_type, day_of_week, start_time, end_time, modality) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$mentorId, $data['type'], $data['day'], $data['start'], $data['end'], $data['modality']]);
    }

    // --- AJOUT : Suppression ---
    public function deleteAvailability($availabilityId, $mentorId) {
        // On supprime directement la ligne (ou on met is_active = 0 si vous préférez un soft delete)
        $sql = "DELETE FROM availabilities WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$availabilityId, $mentorId]);
    }
}
?>