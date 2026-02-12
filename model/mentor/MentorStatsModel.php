<?php
class MentorStatsModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getGlobalStats($mentorId) {
        $stats = [
            'total_sessions' => 0,
            'total_hours' => 0,
            'students_helped' => 0,
            'average_rating' => 0.0
        ];

        // Sessions totales
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'completed'");
        $stmt->execute([$mentorId]);
        $stats['total_sessions'] = $stmt->fetchColumn();

        // Heures totales et Note moyenne
        $stmt = $this->db->prepare("SELECT total_hours, average_rating, total_students_helped FROM volunteer_stats WHERE user_id = ?");
        $stmt->execute([$mentorId]);
        $vol = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($vol) {
            $stats['total_hours'] = $vol['total_hours'];
            $stats['students_helped'] = $vol['total_students_helped'];
            $stats['average_rating'] = $vol['average_rating'];
        }

        return $stats;
    }

    public function getSubjectsDistribution($mentorId) {
        $sql = "SELECT s.name, COUNT(*) as count 
                FROM bookings b 
                JOIN subjects s ON b.subject_id = s.id 
                WHERE b.mentor_id = ? AND b.status = 'completed'
                GROUP BY s.id 
                ORDER BY count DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRatingsDistribution($mentorId) {
        // Init 1 à 5 étoiles
        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        
        $sql = "SELECT rating, COUNT(*) as count FROM reviews WHERE booking_id IN (SELECT id FROM bookings WHERE mentor_id = ?) GROUP BY rating";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($results as $row) {
            $dist[$row['rating']] = $row['count'];
        }
        return $dist;
    }

    public function getMonthlyProgress($mentorId) {
        // Comparaison mois actuel vs mois dernier
        $sql = "SELECT 
                    SUM(CASE WHEN MONTH(session_date) = MONTH(CURDATE()) THEN 1 ELSE 0 END) as sessions_current,
                    SUM(CASE WHEN MONTH(session_date) = MONTH(CURDATE() - INTERVAL 1 MONTH) THEN 1 ELSE 0 END) as sessions_last
                FROM bookings WHERE mentor_id = ? AND status = 'completed'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRecentReviews($mentorId) {
        $sql = "SELECT r.comment, r.rating, r.created_at, u.first_name, u.last_name, u.avatar 
                FROM reviews r 
                JOIN bookings b ON r.booking_id = b.id 
                JOIN users u ON r.author_id = u.id 
                WHERE b.mentor_id = ? ORDER BY r.created_at DESC LIMIT 3";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>