<?php
class MentorAvailabilityModel {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Récupérer toutes les disponibilités actives
    public function getAll($mentorId) {
        $sql = "SELECT * FROM availabilities 
                WHERE user_id = ? AND is_active = 1 
                ORDER BY availability_type, day_of_week, specific_date, start_time";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mentorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter une disponibilité
    public function add($mentorId, $data) {
        $sql = "INSERT INTO availabilities 
                (user_id, availability_type, day_of_week, specific_date, start_time, end_time, modality, location, max_sessions_per_week) 
                VALUES (:uid, :type, :day, :date, :start, :end, :modality, :loc, :max)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid' => $mentorId,
            ':type' => $data['type'],
            ':day' => $data['dayOfWeek'] ?? null,
            ':date' => $data['specificDate'] ?: null, // NULL si vide
            ':start' => $data['startTime'],
            ':end' => $data['endTime'],
            ':modality' => $data['modality'],
            ':loc' => $data['location'] ?? null,
            ':max' => $data['maxSessions'] ?? 5
        ]);
    }

    // Modifier une disponibilité
    public function update($id, $mentorId, $data) {
        $sql = "UPDATE availabilities SET 
                availability_type = :type,
                day_of_week = :day,
                specific_date = :date,
                start_time = :start,
                end_time = :end,
                modality = :modality,
                location = :loc,
                max_sessions_per_week = :max
                WHERE id = :id AND user_id = :uid";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':type' => $data['type'],
            ':day' => $data['dayOfWeek'] ?? null,
            ':date' => $data['specificDate'] ?: null,
            ':start' => $data['startTime'],
            ':end' => $data['endTime'],
            ':modality' => $data['modality'],
            ':loc' => $data['location'] ?? null,
            ':max' => $data['maxSessions'],
            ':id' => $id,
            ':uid' => $mentorId
        ]);
    }

    // Supprimer (Soft delete ou Hard delete)
    public function delete($id, $mentorId) {
        $sql = "DELETE FROM availabilities WHERE id = ? AND user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $mentorId]);
    }

    // Calculer les stats
    public function getStats($mentorId) {
        $stats = ['total_slots' => 0, 'hours_week' => 0];
        
        $list = $this->getAll($mentorId);
        $stats['total_slots'] = count($list);

        foreach ($list as $item) {
            // Calcul approximatif des heures
            $start = strtotime($item['start_time']);
            $end = strtotime($item['end_time']);
            $hours = ($end - $start) / 3600;
            
            // Si c'est récurrent, on compte dans la semaine type
            if ($item['availability_type'] === 'recurring') {
                $stats['hours_week'] += $hours;
            }
        }
        
        $stats['hours_week'] = round($stats['hours_week']);
        return $stats;
    }
}
?>