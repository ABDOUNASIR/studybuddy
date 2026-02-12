<?php
// model/mentor/MentorDashboardModel.php

class MentorDashboardModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getStats($mentorId) {
        $stats = [
            'weekly' => 0,
            'hours' => 0,
            'requests' => 0,
            'rating' => '0.0'
        ];

        // Sessions cette semaine
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'confirmed' AND YEARWEEK(session_date, 1) = YEARWEEK(CURDATE(), 1)");
        $stmt->execute([$mentorId]);
        $stats['weekly'] = $stmt->fetchColumn();

        // Heures totales et Note (depuis volunteer_stats)
        $stmt = $this->db->prepare("SELECT total_hours, average_rating FROM volunteer_stats WHERE user_id = ?");
        $stmt->execute([$mentorId]);
        $vol = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($vol) {
            $stats['hours'] = $vol['total_hours'];
            $stats['rating'] = $vol['average_rating'];
        }

        // Demandes en attente
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'pending'");
        $stmt->execute([$mentorId]);
        $stats['requests'] = $stmt->fetchColumn();

        return $stats;
    }

    public function getCurrentSession($mentorId) {
        $sql = "SELECT b.id, s.name as subject, CONCAT(u.first_name, ' ', u.last_name) as student_name 
                FROM bookings b 
                JOIN users u ON b.student_id = u.id 
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status = 'confirmed' 
                AND b.session_date = CURDATE() 
                AND CURTIME() BETWEEN b.start_time AND b.end_time LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUpcomingSessions($mentorId) {
        $sql = "SELECT 
                    b.id, CONCAT(u.first_name, ' ', u.last_name) as student, 
                    s.name as subject, b.session_date as date, b.start_time as time, 
                    CONCAT(b.duration_minutes, ' min') as duration, b.meeting_link as meetingLink,
                    u.year_of_study as studentLevel, b.objectives
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status = 'confirmed' AND b.session_date >= CURDATE()
                ORDER BY b.session_date ASC, b.start_time ASC LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingRequests($mentorId) {
        $sql = "SELECT 
                    b.id, CONCAT(u.first_name, ' ', u.last_name) as student, 
                    s.name as subject, b.session_date as requestedDate, b.start_time as requestedTime, 
                    CONCAT(b.duration_minutes, ' min') as duration, u.year_of_study as studentLevel, 
                    b.description as message
                FROM bookings b
                JOIN users u ON b.student_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ? AND b.status = 'pending'
                ORDER BY b.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        
        // Ajout d'une urgence simulée (pour le design)
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($results as &$row) {
            $row['urgency'] = (strtotime($row['requestedDate']) < strtotime('+2 days')) ? 'high' : 'medium';
        }
        return $results;
    }

    public function getRecentReviews($mentorId) {
        $sql = "SELECT 
                    r.id, CONCAT(u.first_name, ' ', u.last_name) as student, 
                    r.rating, r.comment, r.created_at as date, s.name as subject
                FROM reviews r
                JOIN bookings b ON r.booking_id = b.id
                JOIN users u ON r.author_id = u.id
                JOIN subjects s ON b.subject_id = s.id
                WHERE b.mentor_id = ?
                ORDER BY r.created_at DESC LIMIT 3";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>