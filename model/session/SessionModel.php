<?php
// model/SessionModel.php

class SessionModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Récupérer les statistiques pour la page sessions
    public function getStats($studentId) {
        $stats = [];

        // À venir
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE student_id = ? AND status IN ('confirmed', 'pending') AND session_date >= CURDATE()");
        $stmt->execute([$studentId]);
        $stats['upcoming'] = $stmt->fetchColumn();

        // Terminées
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $stats['completed'] = $stmt->fetchColumn();

        // Heures totales (sur sessions terminées)
        $stmt = $this->db->prepare("SELECT SUM(duration_minutes) FROM bookings WHERE student_id = ? AND status = 'completed'");
        $stmt->execute([$studentId]);
        $minutes = $stmt->fetchColumn() ?: 0;
        $stats['hours'] = round($minutes / 60, 1);

        // Mentors différents
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT mentor_id) FROM bookings WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $stats['mentors'] = $stmt->fetchColumn();

        return $stats;
    }

    // Récupérer les sessions selon le filtre (tab)
    public function getSessionsByStatus($studentId, $statusGroup) {
        // Mapping des onglets vers les statuts SQL
        $statusMap = [
            'upcoming' => "status IN ('confirmed') AND session_date >= CURDATE()",
            'to_confirm' => "status = 'in_progress'",
            'pending'  => "status = 'pending'",
            'completed'=> "status = 'completed' OR (status = 'confirmed' AND session_date < CURDATE())", // Inclus les oubliés
            'cancelled'=> "status IN ('cancelled', 'rejected')"
        ];

        if (!isset($statusMap[$statusGroup])) {
            return [];
        }

        $whereClause = $statusMap[$statusGroup];

        $sql = "SELECT 
                    b.id, b.session_date, b.start_time, b.end_time, b.duration_minutes,
                    b.status, b.modality, b.meeting_link, b.description, b.objectives, b.student_notes,
                    s.name as subject_name,
                    u.first_name as mentor_first_name, u.last_name as mentor_last_name, u.avatar
                FROM bookings b
                JOIN users u ON b.mentor_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.student_id = :sid AND ($whereClause)
                ORDER BY b.session_date DESC, b.start_time DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':sid', $studentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Annuler une session
    public function cancelSession($sessionId, $studentId, $reason) {
        // Vérifier que la session appartient bien à l'étudiant
        $stmt = $this->db->prepare("SELECT id FROM bookings WHERE id = ? AND student_id = ? AND status IN ('pending', 'confirmed')");
        $stmt->execute([$sessionId, $studentId]);
        
        if (!$stmt->fetch()) {
            throw new Exception("Session introuvable ou déjà terminée.");
        }

        $update = $this->db->prepare("UPDATE bookings SET status = 'cancelled', cancelled_by = 'student', cancellation_reason = ?, cancelled_at = NOW() WHERE id = ?");
        return $update->execute([$reason, $sessionId]);
    }

    // Créer une réservation (booking)
    public function createBooking($studentId, $data) {
        $sql = "INSERT INTO bookings 
            (mentor_id, student_id, subject_id, title, description, objectives, difficulty_level, session_date, start_time, end_time, duration_minutes, modality, meeting_link, location, student_notes)
            VALUES (:mentor_id, :student_id, :subject_id, :title, :description, :objectives, :difficulty_level, :session_date, :start_time, :end_time, :duration_minutes, :modality, :meeting_link, :location, :student_notes)";

        $stmt = $this->db->prepare($sql);
        $params = [
            ':mentor_id' => $data['mentor_id'],
            ':student_id' => $studentId,
            ':subject_id' => $data['subject_id'],
            ':title' => $data['title'] ?? 'Session de tutorat',
            ':description' => $data['description'] ?? null,
            ':objectives' => $data['objectives'] ?? null,
            ':difficulty_level' => $data['difficulty_level'] ?? 'intermediate',
            ':session_date' => $data['session_date'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'],
            ':duration_minutes' => $data['duration_minutes'],
            ':modality' => $data['modality'] ?? 'online',
            ':meeting_link' => $data['meeting_link'] ?? null,
            ':location' => $data['location'] ?? null,
            ':student_notes' => $data['student_notes'] ?? null
        ];

        if (!$stmt->execute($params)) {
            $err = $stmt->errorInfo();
            throw new Exception('DB insert failed: ' . ($err[2] ?? 'unknown'));
        }
        

        return $this->db->lastInsertId();
    }
}
?>