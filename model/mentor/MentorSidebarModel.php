<?php
// model/mentor/MentorSidebarModel.php

class MentorSidebarModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function getSidebarData($mentorId) {
        $data = [
            'counts' => [
                'upcoming' => 0,
                'pending' => 0,
                'messages' => 0
            ],
            'stats' => [
                'hours_month' => 0,
                'students_total' => 0,
                'rating' => 'N/A'
            ]
        ];

        try {
            // 1. Compteurs pour les badges (Requête optimisée)
            // Sessions à venir
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'confirmed' AND CONCAT(session_date, ' ', start_time) >= NOW()");
            $stmt->execute([$mentorId]);
            $data['counts']['upcoming'] = $stmt->fetchColumn();

            // Demandes en attente
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE mentor_id = ? AND status = 'pending'");
            $stmt->execute([$mentorId]);
            $data['counts']['pending'] = $stmt->fetchColumn();

            // Messages non lus
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM messages WHERE recipient_id = ? AND is_read = 0");
            $stmt->execute([$mentorId]);
            $data['counts']['messages'] = $stmt->fetchColumn();

            // 2. Stats rapides (Widget du bas)
            // On regarde dans la table volunteer_stats ou on calcule à la volée
            $stmt = $this->db->prepare("
                SELECT 
                    COALESCE(hours_this_month, 0) as hours,
                    COALESCE(total_students_helped, 0) as students,
                    COALESCE(average_rating, 0) as rating
                FROM volunteer_stats 
                WHERE user_id = ?
            ");
            $stmt->execute([$mentorId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($stats) {
                $data['stats']['hours_month'] = round($stats['hours'], 1); // Arrondi 1 décimale
                $data['stats']['students_total'] = $stats['students'];
                $data['stats']['rating'] = $stats['rating'] > 0 ? number_format($stats['rating'], 1) : 'N/A';
            } else {
                // Si pas de stats, calcul fallback rapide pour les heures du mois
                $stmtMonth = $this->db->prepare("SELECT SUM(duration_minutes)/60 FROM bookings WHERE mentor_id = ? AND status = 'completed' AND MONTH(session_date) = MONTH(CURRENT_DATE())");
                $stmtMonth->execute([$mentorId]);
                $hours = $stmtMonth->fetchColumn();
                $data['stats']['hours_month'] = round($hours ?: 0, 1);
            }

        } catch (Exception $e) {
            // En cas d'erreur silencieuse, on garde les zéros par défaut
            error_log("Erreur Sidebar : " . $e->getMessage());
        }

        return $data;
    }
}
?>