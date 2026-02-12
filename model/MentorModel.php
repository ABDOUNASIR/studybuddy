<?php
// model/MentorModel.php

class MentorModel
{
    private $db;

    public function __construct($dbConnection)
    {
        $this->db = $dbConnection;
    }

    // Récupérer les infos de l'étudiant pour le pré-remplissage
    public function getStudentInfo($userId)
    {
        $stmt = $this->db->prepare("SELECT first_name, last_name, email, university, year_of_study FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer la liste des matières disponibles (pour le select)
    public function getAllSubjects()
    {
        $stmt = $this->db->query("SELECT id, name FROM subjects ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Traitement de la candidature
    public function submitApplication($userId, $data, $files)
    {
        try {
            $this->db->beginTransaction();

            // 1. Mettre à jour les infos utilisateur
            $sqlUser = "UPDATE users SET 
                year_of_study = :year,
                motivation = :motivation,
                teaching_approach = :approach,
                student_card_path = :card_path,
                cv_path = :cv_path,
                diploma_path = :transcripts_path
                WHERE id = :id";

            $stmtUser = $this->db->prepare($sqlUser);
            $result = $stmtUser->execute([
                ':year' => $data['year_of_study'],
                ':motivation' => $data['motivation'],
                ':approach' => $data['teaching_approach'],
                ':card_path' => $files['student_card'] ?? null,
                ':cv_path' => $files['cv'] ?? null,
                ':transcripts_path' => $files['transcripts'] ?? null,
                ':id' => $userId
            ]);

            if (!$result) {
                throw new Exception("Erreur lors de la mise à jour du profil: " . implode(' ', $stmtUser->errorInfo()));
            }

            // 2. Insérer les matières (Mentor Subjects)
            // D'abord, on nettoie les anciennes demandes si elles existent
            $deleteStmt = $this->db->prepare("DELETE FROM mentor_subjects WHERE user_id = ?");
            $deleteStmt->execute([$userId]);

            $insertStmt = $this->db->prepare("
                INSERT INTO mentor_subjects (user_id, subject_id, expertise_level, description) 
                VALUES (:uid, :sid, :level, :desc)
            ");

            // Valider que les sujets existent
            $validateStmt = $this->db->prepare("SELECT id FROM subjects WHERE id = ?");

            // On boucle sur les matières sélectionnées
            // Le Front envoie un tableau d'IDs ou de noms. Ici on attend des IDs.
            foreach ($data['subjects'] as $subjectId) {
                // Vérifier que le sujet existe
                $validateStmt->execute([$subjectId]);
                if (!$validateStmt->fetch()) {
                    throw new Exception("Sujet invalide: $subjectId");
                }

                $result = $insertStmt->execute([
                    ':uid' => $userId,
                    ':sid' => $subjectId,
                    ':level' => $data['expertise_level'],
                    ':desc' => "En attente de validation" // Description par défaut
                ]);

                if (!$result) {
                    throw new Exception("Erreur lors de l'ajout du sujet $subjectId: " . implode(' ', $insertStmt->errorInfo()));
                }
            }

            // 3. (Optionnel) Créer une notification pour les admins
            // ... (Code notification ici)

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // NOUVELLE MÉTHODE : Vérifier le statut de la candidature
    public function getApplicationStatus($userId)
    {
        // 1. Vérifier si l'utilisateur est déjà Mentor
        $stmtUser = $this->db->prepare("SELECT role FROM users WHERE id = ?");
        $stmtUser->execute([$userId]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['role'] === 'mentor') {
            return 'approved'; // Déjà validé
        }

        // 2. Vérifier s'il a des matières en attente de validation dans mentor_subjects
        // (Si des lignes existent mais qu'il est encore role='student', c'est que c'est en attente)
        $stmtSub = $this->db->prepare("SELECT COUNT(*) FROM mentor_subjects WHERE user_id = ?");
        $stmtSub->execute([$userId]);
        $count = $stmtSub->fetchColumn();

        if ($count > 0) {
            return 'pending'; // Candidature envoyée, en attente
        }

        return 'none'; // Aucune candidature, peut postuler
    }
}
