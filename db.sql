-- =============================================
-- STUDYBUDDY - BASE DE DONNÉES COMPLÈTE
-- Plateforme de Mentorat Étudiant Gratuite
-- =============================================

CREATE DATABASE IF NOT EXISTS studybuddy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE studybuddy;

-- =============================================
-- TABLE DES UTILISATEURS
-- =============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(200) UNIQUE NOT NULL,
    password VARCHAR(200) NOT NULL,
    role ENUM('student', 'mentor', 'admin', 'super_admin') NOT NULL DEFAULT 'student',
    
    -- Informations personnelles
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    
    -- Informations académiques
    university VARCHAR(200),
    field_of_study VARCHAR(200),
    year_of_study INT,
    student_id VARCHAR(100),
    
    -- Profil public
    avatar VARCHAR(200),
    bio TEXT,
    motivation TEXT,
    teaching_approach TEXT,
    
    -- Localisation
    city VARCHAR(100),
    country VARCHAR(100),
    timezone VARCHAR(50) DEFAULT 'Europe/Paris',
    
    -- Préférences
    preferred_language VARCHAR(10) DEFAULT 'fr',
    notification_email BOOLEAN DEFAULT TRUE,
    notification_sms BOOLEAN DEFAULT FALSE,
    theme VARCHAR(2) DEFAULT '1',
    avis BOOLEAN DEFAULT TRUE,
    song BOOLEAN DEFAULT TRUE,
    public_profile BOOLEAN DEFAULT TRUE,
    email_visible BOOLEAN DEFAULT FALSE,
    phone_visible BOOLEAN DEFAULT FALSE,
    notifications_enabled BOOLEAN DEFAULT TRUE,
    donnees_partagees BOOLEAN DEFAULT TRUE,
    donnees_anonymisees BOOLEAN DEFAULT TRUE,
    double_authentication BOOLEAN DEFAULT FALSE,
    notification_push BOOLEAN DEFAULT TRUE,
    notification_sounds BOOLEAN DEFAULT TRUE,
    notification_frequency ENUM('immédiat', 'quotidien', 'hebdomadaire') DEFAULT 'immédiat',
    notification_browser BOOLEAN DEFAULT FALSE,
    academic_research_consent BOOLEAN DEFAULT FALSE,
    show_sessions_active BOOLEAN DEFAULT TRUE,
    show_sessions_completed BOOLEAN DEFAULT TRUE,
    show_sessions_upcoming BOOLEAN DEFAULT TRUE,
    show_notifications_badge BOOLEAN DEFAULT TRUE,
    show_activity_stats BOOLEAN DEFAULT TRUE,
    language VARCHAR(10) DEFAULT 'fr',
    date_format VARCHAR(20) DEFAULT 'DD/MM/YYYY',
    time_format ENUM('12h', '24h') DEFAULT '24h',
    compact_mode BOOLEAN DEFAULT FALSE,
    reduce_animations BOOLEAN DEFAULT FALSE,
    high_contrast_mode BOOLEAN DEFAULT FALSE,
    font_size ENUM('small', 'medium', 'large') DEFAULT 'medium',
    hide_online_status BOOLEAN DEFAULT FALSE,
    auto_archive_completed BOOLEAN DEFAULT TRUE,
    session_reminder_hours INT DEFAULT 24,
    email_digest_frequency ENUM('never', 'daily', 'weekly', 'monthly') DEFAULT 'weekly',
    delete_account_requested BOOLEAN DEFAULT FALSE,
    delete_account_scheduled TIMESTAMP NULL,
    two_factor_enabled BOOLEAN DEFAULT FALSE,
    two_factor_method ENUM('email', 'authenticator', 'sms') DEFAULT 'email',
    last_password_change TIMESTAMP NULL,
    
    -- Statut et validation
    is_verified BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    verification_token VARCHAR(200),
    email_verified_at TIMESTAMP NULL,
    
    -- Documents (mentors)
    cv_path VARCHAR(200),
    student_card_path VARCHAR(200),
    diploma_path VARCHAR(200),
    
    -- Métadonnées
    last_login_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_role (role),
    INDEX idx_verified (is_verified),
    INDEX idx_active (is_active),
    INDEX idx_university (university),
    INDEX idx_created (created_at)
);

-- Table pour l'historique des changements de paramètres
CREATE TABLE IF NOT EXISTS settings_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    setting_name VARCHAR(100) NOT NULL,
    old_value TEXT,
    new_value TEXT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_setting (user_id, setting_name)
);

-- Table pour les sessions actives
CREATE TABLE IF NOT EXISTS active_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    session_id VARCHAR(200) NOT NULL,
    user_agent TEXT,
    ip_address VARCHAR(45),
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_session (session_id),
    INDEX idx_user_current (user_id, is_current)
);

-- =============================================
-- TABLE DES MATIÈRES
-- =============================================
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category ENUM('sciences', 'lettres', 'langues', 'sante', 'droit', 'economie', 'informatique', 'autres') NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- =============================================
-- COMPÉTENCES DES MENTORS
-- =============================================
CREATE TABLE mentor_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    subject_id INT NOT NULL,
    expertise_level ENUM('beginner', 'intermediate', 'expert') NOT NULL,
    years_experience INT DEFAULT 0,
    description TEXT,
    hourly_rate DECIMAL(8,2) DEFAULT 0.00,
    is_verified BOOLEAN DEFAULT FALSE,
    verified_by INT NULL,
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_mentor_subject (user_id, subject_id),
    INDEX idx_expertise (expertise_level),
    INDEX idx_verified (is_verified)
);

-- =============================================
-- DISPONIBILITÉS DES MENTORS
-- =============================================
CREATE TABLE availabilities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    -- Type de disponibilité
    availability_type ENUM('recurring', 'one_time') NOT NULL,
    
    -- Pour les récurrences
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NULL,
    
    -- Pour les créneaux ponctuels
    specific_date DATE NULL,
    
    -- Horaires
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    
    -- Modalité
    modality ENUM('online', 'in_person', 'both') DEFAULT 'online',
    location VARCHAR(200) NULL,
    
    -- Statut
    is_active BOOLEAN DEFAULT TRUE,
    max_sessions_per_week INT DEFAULT 10,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_active (user_id, is_active),
    INDEX idx_day_time (day_of_week, start_time),
    INDEX idx_specific_date (specific_date)
);

-- =============================================
-- RÉSERVATIONS
-- =============================================
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Participants
    mentor_id INT NOT NULL,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    
    -- Détails de la session
    title VARCHAR(200) NOT NULL,
    description TEXT,
    objectives TEXT,
    difficulty_level ENUM('beginner', 'intermediate', 'advanced') DEFAULT 'intermediate',
    
    -- Horaires
    session_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration_minutes INT NOT NULL,
    
    -- Modalité
    modality ENUM('online', 'in_person') NOT NULL,
    meeting_link VARCHAR(500) NULL,
    location VARCHAR(200) NULL,
    
    -- Statut
    status ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show', 'rejected') DEFAULT 'pending',
    
    -- Notes et préparation
    student_notes TEXT,
    mentor_notes TEXT,
    preparation_materials TEXT,
    
    -- Suivi
    reminder_sent BOOLEAN DEFAULT FALSE,
    follow_up_sent BOOLEAN DEFAULT FALSE,
    
    -- Annulation
    cancelled_by ENUM('student', 'mentor', 'system') NULL,
    cancellation_reason TEXT,
    cancelled_at TIMESTAMP NULL,
    
    -- Timestamps
    confirmed_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (mentor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    
    INDEX idx_mentor_date (mentor_id, session_date),
    INDEX idx_student_date (student_id, session_date),
    INDEX idx_status (status),
    INDEX idx_upcoming (session_date, status)
);

-- =============================================
-- AVIS ET NOTES
-- =============================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    
    -- Auteur de l'avis
    author_id INT NOT NULL,
    author_role ENUM('student', 'mentor') NOT NULL,
    
    -- Notes (1-5 étoiles)
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    
    -- Catégories de notation
    clarity_rating INT NULL CHECK (clarity_rating >= 1 AND clarity_rating <= 5),
    patience_rating INT NULL CHECK (patience_rating >= 1 AND patience_rating <= 5),
    expertise_rating INT NULL CHECK (expertise_rating >= 1 AND expertise_rating <= 5),
    
    -- Commentaires
    title VARCHAR(200),
    comment TEXT,
    
    -- Réponse du mentor
    mentor_reply TEXT,
    replied_at TIMESTAMP NULL,
    
    -- Modération
    is_approved BOOLEAN DEFAULT TRUE,
    reported BOOLEAN DEFAULT FALSE,
    reported_reason TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_booking_review (booking_id, author_role),
    INDEX idx_rating (rating),
    INDEX idx_approved (is_approved)
);

-- =============================================
-- MESSAGES
-- =============================================
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    sender_id INT NOT NULL,
    
    -- Contenu
    message_type ENUM('text', 'file', 'system') DEFAULT 'text',
    content TEXT,
    file_path VARCHAR(200) NULL,
    file_name VARCHAR(200) NULL,
    file_size INT NULL,
    
    -- Statut de lecture
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_booking (booking_id),
    INDEX idx_created (created_at),
    INDEX idx_read (is_read)
);

-- =============================================
-- LOGS D'ACTIVITÉ
-- =============================================
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    
    -- Activité
    activity_type VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    
    -- Contexte
    ip_address VARCHAR(45),
    user_agent TEXT,
    url VARCHAR(500),
    
    -- Données supplémentaires
    additional_data JSON,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_user_activity (user_id, activity_type),
    INDEX idx_created (created_at)
);

-- =============================================
-- TABLES POUR LE SYSTÈME DE CHAT
-- =============================================

-- Table des conversations
CREATE TABLE IF NOT EXISTS conversations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NULL,
    type ENUM('private', 'group') DEFAULT 'private',
    avatar VARCHAR(500) NULL,
    subject VARCHAR(200) NULL,
    description TEXT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_message_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_type (type),
    INDEX idx_last_message (last_message_at),
    INDEX idx_active (is_active),
    INDEX idx_created_by (created_by)
);

-- Table des participants aux conversations
CREATE TABLE IF NOT EXISTS conversation_participants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    user_id INT NOT NULL,
    role ENUM('member', 'admin', 'creator') DEFAULT 'member',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_read_at TIMESTAMP NULL,
    is_muted BOOLEAN DEFAULT FALSE,
    is_pinned BOOLEAN DEFAULT FALSE,
    notification_preference ENUM('all', 'mentions', 'none') DEFAULT 'all',
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participant (conversation_id, user_id),
    INDEX idx_user_conversation (user_id, conversation_id),
    INDEX idx_last_read (conversation_id, last_read_at)
);

-- Table des messages
CREATE TABLE IF NOT EXISTS chat_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    sender_id INT NOT NULL,
    message_type ENUM('text', 'image', 'video', 'audio', 'file', 'system', 'call') DEFAULT 'text',
    content TEXT,
    file_path VARCHAR(500) NULL,
    file_name VARCHAR(200) NULL,
    file_size BIGINT NULL,
    file_type VARCHAR(100) NULL,
    thumbnail_path VARCHAR(500) NULL,
    duration_seconds INT NULL,
    is_edited BOOLEAN DEFAULT FALSE,
    edited_at TIMESTAMP NULL,
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    read_by TEXT NULL,
    deleted_at TIMESTAMP NULL,
    deleted_by INT NULL,
    reply_to_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reply_to_id) REFERENCES chat_messages(id) ON DELETE SET NULL,
    FOREIGN KEY (deleted_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_conversation_created (conversation_id, created_at),
    INDEX idx_sender (sender_id),
    INDEX idx_read_status (conversation_id, is_read, created_at),
    INDEX idx_message_type (message_type)
);

-- Table pour les réactions aux messages
CREATE TABLE IF NOT EXISTS message_reactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message_id INT NOT NULL,
    user_id INT NOT NULL,
    reaction VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (message_id) REFERENCES chat_messages(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_message_reaction (message_id, user_id, reaction),
    INDEX idx_message (message_id),
    INDEX idx_user (user_id)
);

-- Table pour les appels
CREATE TABLE IF NOT EXISTS chat_calls (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    caller_id INT NOT NULL,
    call_type ENUM('audio', 'video') DEFAULT 'audio',
    room_name VARCHAR(200) NOT NULL UNIQUE,
    call_id VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('calling', 'in_progress', 'completed', 'missed', 'rejected', 'cancelled') DEFAULT 'calling',
    started_at TIMESTAMP NULL,
    ended_at TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    participants_count INT DEFAULT 0,
    recording_path VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (caller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_conversation_status (conversation_id, status),
    INDEX idx_room_name (room_name),
    INDEX idx_call_id (call_id)
);

-- Table pour les participants aux appels
CREATE TABLE IF NOT EXISTS chat_call_participants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    call_id INT NOT NULL,
    user_id INT NOT NULL,
    joined_at TIMESTAMP NULL,
    left_at TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    video_enabled BOOLEAN DEFAULT FALSE,
    audio_enabled BOOLEAN DEFAULT TRUE,
    screen_shared BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (call_id) REFERENCES chat_calls(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_call_participant (call_id, user_id),
    INDEX idx_call_user (call_id, user_id)
);

-- Table pour les messages épinglés
CREATE TABLE IF NOT EXISTS pinned_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    message_id INT NOT NULL,
    pinned_by INT NOT NULL,
    pinned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    note TEXT NULL,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (message_id) REFERENCES chat_messages(id) ON DELETE CASCADE,
    FOREIGN KEY (pinned_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_pinned_message (conversation_id, message_id),
    INDEX idx_conversation (conversation_id)
);

-- Table pour les mentions
CREATE TABLE IF NOT EXISTS message_mentions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message_id INT NOT NULL,
    mentioned_user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (message_id) REFERENCES chat_messages(id) ON DELETE CASCADE,
    FOREIGN KEY (mentioned_user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_message_mention (message_id, mentioned_user_id),
    INDEX idx_user_mentions (mentioned_user_id, created_at)
);

-- Table pour le statut en ligne des utilisateurs
CREATE TABLE IF NOT EXISTS user_online_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    status ENUM('online', 'away', 'busy', 'offline') DEFAULT 'offline',
    last_seen_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    device_type VARCHAR(50) NULL,
    is_typing BOOLEAN DEFAULT FALSE,
    typing_conversation_id INT NULL,
    custom_status VARCHAR(100) NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_last_seen (last_seen_at)
);

-- Table pour les paramètres de chat
CREATE TABLE IF NOT EXISTS chat_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    show_read_receipts BOOLEAN DEFAULT TRUE,
    show_typing_indicator BOOLEAN DEFAULT TRUE,
    message_preview BOOLEAN DEFAULT TRUE,
    notification_sounds BOOLEAN DEFAULT TRUE,
    theme VARCHAR(20) DEFAULT 'light',
    font_size VARCHAR(10) DEFAULT 'medium',
    language VARCHAR(10) DEFAULT 'fr',
    auto_download_media BOOLEAN DEFAULT FALSE,
    media_quality ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_settings (user_id)
);

-- Table pour les fichiers uploadés
CREATE TABLE IF NOT EXISTS chat_files (
    id INT PRIMARY KEY AUTO_INCREMENT,
    conversation_id INT NOT NULL,
    user_id INT NOT NULL,
    file_name VARCHAR(200) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(100),
    file_size BIGINT,
    thumbnail_path VARCHAR(500) NULL,
    download_count INT DEFAULT 0,
    is_encrypted BOOLEAN DEFAULT FALSE,
    encryption_key VARCHAR(200) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_conversation_file (conversation_id, created_at),
    INDEX idx_user_files (user_id)
);

-- Table pour les messages supprimés (archive)
CREATE TABLE IF NOT EXISTS deleted_messages_archive (
    id INT PRIMARY KEY AUTO_INCREMENT,
    original_message_id INT NOT NULL,
    conversation_id INT NOT NULL,
    sender_id INT NOT NULL,
    message_type VARCHAR(20),
    content TEXT,
    file_path VARCHAR(500) NULL,
    deleted_by INT NOT NULL,
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason VARCHAR(100) NULL,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
    INDEX idx_deleted_by (deleted_by),
    INDEX idx_deleted_at (deleted_at)
);

-- =============================================
-- TABLES POUR LA VISIOCONFÉRENCE
-- =============================================

-- Table pour les salles de visioconférence
CREATE TABLE IF NOT EXISTS video_rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    room_id VARCHAR(100) NOT NULL UNIQUE,
    room_name VARCHAR(200) NOT NULL,
    room_password VARCHAR(100),
    created_by INT NOT NULL,
    status ENUM('waiting', 'active', 'ended', 'cancelled') DEFAULT 'waiting',
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    max_participants INT DEFAULT 10,
    recording_enabled BOOLEAN DEFAULT FALSE,
    waiting_room_enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_room_id (room_id),
    INDEX idx_status (status),
    INDEX idx_booking (booking_id)
);

-- Table pour les participants aux sessions vidéo
CREATE TABLE IF NOT EXISTS video_participants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id VARCHAR(100) NOT NULL,
    user_id INT NOT NULL,
    participant_id VARCHAR(100) NOT NULL,
    role ENUM('host', 'participant', 'guest') DEFAULT 'participant',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    left_at TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    video_enabled BOOLEAN DEFAULT TRUE,
    audio_enabled BOOLEAN DEFAULT TRUE,
    screen_shared BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (room_id) REFERENCES video_rooms(room_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participant_session (room_id, user_id),
    INDEX idx_room_user (room_id, user_id)
);

-- Table pour les enregistrements
CREATE TABLE IF NOT EXISTS video_recordings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id VARCHAR(100) NOT NULL,
    recording_id VARCHAR(200) NOT NULL,
    file_path VARCHAR(500),
    file_size BIGINT,
    duration_seconds INT,
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    status ENUM('processing', 'completed', 'failed', 'deleted') DEFAULT 'processing',
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES video_rooms(room_id) ON DELETE CASCADE,
    INDEX idx_recording_id (recording_id),
    INDEX idx_status (status)
);

-- Table pour les messages de chat pendant la visio
CREATE TABLE IF NOT EXISTS video_chat_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id VARCHAR(100) NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    message_type ENUM('text', 'file', 'system') DEFAULT 'text',
    file_path VARCHAR(500) NULL,
    file_name VARCHAR(200) NULL,
    file_size INT NULL,
    is_pinned BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES video_rooms(room_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_room_created (room_id, created_at)
);

-- Table pour le tableau blanc collaboratif
CREATE TABLE IF NOT EXISTS whiteboard_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id VARCHAR(100) NOT NULL,
    session_data JSON,
    created_by INT NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES video_rooms(room_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_room_active (room_id, is_active)
);

-- Table pour les partages de fichiers pendant la session
CREATE TABLE IF NOT EXISTS session_files (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id VARCHAR(100) NOT NULL,
    user_id INT NOT NULL,
    file_name VARCHAR(200) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(100),
    file_size BIGINT,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES video_rooms(room_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_room_file (room_id, created_at)
);

-- =============================================
-- BADGES
-- =============================================
CREATE TABLE badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100) NOT NULL,
    badge_type ENUM('progression', 'achievement', 'special', 'admin') NOT NULL,
    
    -- Critères d'attribution automatique
    criteria_type ENUM('sessions_count', 'hours_volunteered', 'rating', 'subjects_count', 'response_time', 'manual') DEFAULT 'manual',
    criteria_value DECIMAL(10,2) NULL,
    
    -- Style
    color VARCHAR(7) DEFAULT '#3B82F6',
    text_color VARCHAR(7) DEFAULT '#FFFFFF',
    
    -- Métadonnées
    is_active BOOLEAN DEFAULT TRUE,
    position INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_type (badge_type),
    INDEX idx_active (is_active)
);

-- =============================================
-- BADGES UTILISATEURS
-- =============================================
CREATE TABLE user_badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    
    -- Attribution
    awarded_by INT NULL,
    awarded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    award_reason TEXT,
    
    -- Priorité d'affichage
    is_featured BOOLEAN DEFAULT FALSE,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE,
    FOREIGN KEY (awarded_by) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_user_badge (user_id, badge_id),
    INDEX idx_awarded (awarded_at)
);

-- =============================================
-- STATISTIQUES BÉNÉVOLAT
-- =============================================
CREATE TABLE volunteer_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    -- Statistiques globales
    total_sessions INT DEFAULT 0,
    total_hours DECIMAL(8,2) DEFAULT 0.00,
    total_students_helped INT DEFAULT 0,
    
    -- Statistiques mensuelles
    sessions_this_month INT DEFAULT 0,
    hours_this_month DECIMAL(8,2) DEFAULT 0.00,
    
    -- Performance
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    response_rate DECIMAL(5,2) DEFAULT 0.00,
    cancellation_rate DECIMAL(5,2) DEFAULT 0.00,
    
    -- Dernière mise à jour
    last_session_at TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_user (user_id),
    INDEX idx_rating (average_rating),
    INDEX idx_hours (total_hours)
);

-- =============================================
-- SIGNALEMENTS
-- =============================================
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Signalement
    reporter_id INT NOT NULL,
    reported_user_id INT NOT NULL,
    booking_id INT NULL,
    
    -- Détails
    report_type ENUM('behavior', 'content', 'safety', 'technical', 'other') NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    evidence TEXT,
    
    -- Statut
    status ENUM('pending', 'investigating', 'resolved', 'dismissed') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    
    -- Traitement
    assigned_admin_id INT NULL,
    admin_notes TEXT,
    resolution TEXT,
    resolved_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reported_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_admin_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_status (status),
    INDEX idx_priority (priority),
    INDEX idx_reported_user (reported_user_id)
);

-- =============================================
-- NOTIFICATIONS
-- =============================================
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    
    -- Contenu
    type ENUM('booking_request', 'booking_confirmed', 'booking_cancelled', 
              'message_received', 'review_received', 'badge_earned', 
              'mentor_validated', 'reminder', 'system') NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    
    -- Lien et actions
    action_url VARCHAR(500) NULL,
    action_label VARCHAR(100) NULL,
    
    -- Référence
    reference_id INT NULL,
    reference_type VARCHAR(50) NULL,
    
    -- Statut
    is_read BOOLEAN DEFAULT FALSE,
    is_email_sent BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_unread (user_id, is_read),
    INDEX idx_created (created_at),
    INDEX idx_type (type)
);

-- =============================================
-- SESSIONS DE VISIOCONFÉRENCE
-- =============================================
CREATE TABLE video_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    
    -- Session Jitsi
    room_name VARCHAR(200) NOT NULL,
    room_password VARCHAR(100) NULL,
    
    -- Participation
    mentor_joined BOOLEAN DEFAULT FALSE,
    student_joined BOOLEAN DEFAULT FALSE,
    
    -- Durée
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    actual_duration_minutes INT NULL,
    
    -- Qualité
    recording_url VARCHAR(500) NULL,
    quality_rating ENUM('poor', 'fair', 'good', 'excellent') NULL,
    
    -- Problèmes techniques
    technical_issues TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_booking (booking_id),
    INDEX idx_room (room_name)
);

-- =============================================
-- FAVORIS
-- =============================================
CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    mentor_id INT NOT NULL,
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (mentor_id) REFERENCES users(id) ON DELETE CASCADE,
    
    UNIQUE KEY unique_favorite (student_id, mentor_id),
    INDEX idx_student (student_id)
);

ALTER TABLE `badges` ADD `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `created_at`; 
ALTER TABLE `settings_history` ADD `setting_key` VARCHAR(200) NULL DEFAULT NULL AFTER `ip_address`; 
ALTER TABLE `system_settings` ADD `setting_name` VARCHAR(200) NULL DEFAULT NULL AFTER `id`; 

ALTER TABLE `subjects` ADD `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `created_at`; 
-- =============================================
-- PARAMÈTRES SYSTÈME
-- =============================================
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_key (setting_key)
);

-- =============================================
-- DONNÉES DE TEST ET CONFIGURATION
-- =============================================

-- Insertion des matières principales
INSERT INTO subjects (name, category, description, icon) VALUES
('Mathématiques', 'sciences', 'Algèbre, analyse, géométrie, probabilités', 'fas fa-calculator'),
('Physique', 'sciences', 'Mécanique, électromagnétisme, thermodynamique', 'fas fa-atom'),
('Chimie', 'sciences', 'Chimie organique, inorganique, analytique', 'fas fa-flask'),
('Informatique', 'informatique', 'Programmation, algorithmes, bases de données', 'fas fa-laptop-code'),
('Français', 'lettres', 'Grammaire, littérature, dissertation', 'fas fa-book'),
('Anglais', 'langues', 'Conversation, grammaire, préparation examens', 'fas fa-language'),
('Économie', 'economie', 'Microéconomie, macroéconomie, économétrie', 'fas fa-chart-line'),
('Droit', 'droit', 'Droit civil, droit des affaires, constitutionnel', 'fas fa-gavel'),
('Médecine', 'sante', 'Anatomie, physiologie, pharmacologie', 'fas fa-heartbeat'),
('Histoire', 'lettres', 'Histoire moderne, contemporaine, géopolitique', 'fas fa-monument');

-- Insertion des badges par défaut
INSERT INTO badges (name, description, icon, badge_type, criteria_type, criteria_value, color) VALUES
('Premier Pas', 'Première session de mentorat donnée', 'fas fa-baby', 'progression', 'sessions_count', 1, '#10B981'),
('Engagé', '5 sessions de mentorat complétées', 'fas fa-heart', 'progression', 'sessions_count', 5, '#3B82F6'),
('Dévoué', '20 sessions de mentorat complétées', 'fas fa-hand-holding-heart', 'progression', 'sessions_count', 20, '#8B5CF6'),
('Expert', '50 sessions de mentorat complétées', 'fas fa-crown', 'progression', 'sessions_count', 50, '#F59E0B'),
('Mentor Étoile', 'Note moyenne supérieure à 4.5/5', 'fas fa-star', 'achievement', 'rating', 4.5, '#F59E0B'),
('Polyvalent', 'Aide dans 5 matières différentes', 'fas fa-shapes', 'achievement', 'subjects_count', 5, '#EF4444'),
('Rapidité', 'Taux de réponse inférieur à 1 heure', 'fas fa-bolt', 'achievement', 'response_time', 1, '#06B6D4'),
('Fiabilité', 'Aucune annulation de session', 'fas fa-shield-check', 'achievement', 'sessions_count', 10, '#10B981'),
('Bienveillant', 'Excellents retours sur l''approche pédagogique', 'fas fa-hands-helping', 'special', 'manual', NULL, '#8B5CF6'),
('Mentor du Mois', 'Désigné mentor du mois par l''équipe', 'fas fa-trophy', 'admin', 'manual', NULL, '#F59E0B');

-- Insertion des paramètres système
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('platform_name', 'StudyBuddy', 'string', 'Nom de la plateforme', TRUE),
('platform_slogan', 'L''entraide étudiante, gratuite et solidaire', 'string', 'Slogan de la plateforme', TRUE),
('max_sessions_per_week', '10', 'integer', 'Nombre maximum de sessions par semaine pour un mentor', FALSE),
('session_reminder_hours', '24', 'integer', 'Heures avant envoi du rappel de session', FALSE),
('auto_cancel_hours', '2', 'integer', 'Heures avant annulation automatique si non confirmée', FALSE),
('min_rating_public', '3.5', 'integer', 'Note minimum pour affichage public des mentors', FALSE),
('contact_email', 'contact@studybuddy.com', 'string', 'Email de contact de la plateforme', TRUE);

-- =============================================
-- VUES UTILES
-- =============================================

-- Vue pour les mentors vérifiés avec statistiques
CREATE VIEW mentor_profiles AS
SELECT 
    u.id,
    u.first_name,
    u.last_name,
    u.university,
    u.avatar,
    u.bio,
    u.teaching_approach,
    vs.total_sessions,
    vs.total_hours,
    vs.average_rating,
    vs.total_students_helped,
    GROUP_CONCAT(DISTINCT s.name) as subjects
FROM users u
LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
LEFT JOIN mentor_subjects ms ON u.id = ms.user_id
LEFT JOIN subjects s ON ms.subject_id = s.id
WHERE u.role = 'mentor' 
AND u.is_verified = TRUE 
AND u.is_active = TRUE
GROUP BY u.id;

-- Vue pour les sessions à venir
CREATE VIEW upcoming_sessions AS
SELECT 
    b.id,
    b.session_date,
    b.start_time,
    b.end_time,
    b.title,
    b.status,
    b.meeting_link,
    mentor.first_name as mentor_first_name,
    mentor.last_name as mentor_last_name,
    student.first_name as student_first_name,
    student.last_name as student_last_name,
    s.name as subject_name
FROM bookings b
JOIN users mentor ON b.mentor_id = mentor.id
JOIN users student ON b.student_id = student.id
JOIN subjects s ON b.subject_id = s.id
WHERE b.session_date >= CURDATE()
AND b.status IN ('confirmed', 'pending')
ORDER BY b.session_date, b.start_time;

-- Vue pour les conversations avec statistiques
CREATE OR REPLACE VIEW conversation_stats AS
SELECT 
    c.id,
    c.name,
    c.type,
    c.avatar,
    c.created_at,
    c.last_message_at,
    COUNT(DISTINCT cp.user_id) as participant_count,
    COUNT(DISTINCT cm.id) as message_count,
    MAX(cm.created_at) as last_message_time,
    (
        SELECT content FROM chat_messages
        WHERE conversation_id = c.id
        AND deleted_at IS NULL
        ORDER BY created_at DESC LIMIT 1
    ) as last_message_content,
    (
        SELECT sender_id FROM chat_messages
        WHERE conversation_id = c.id
        AND deleted_at IS NULL
        ORDER BY created_at DESC LIMIT 1
    ) as last_message_sender_id
FROM conversations c
LEFT JOIN conversation_participants cp ON c.id = cp.conversation_id
LEFT JOIN chat_messages cm ON c.id = cm.conversation_id AND cm.deleted_at IS NULL
WHERE c.is_active = TRUE
GROUP BY c.id;

-- Vue pour les messages non lus par conversation
CREATE OR REPLACE VIEW unread_messages_count AS
SELECT 
    cp.conversation_id,
    cp.user_id,
    COUNT(DISTINCT cm.id) as unread_count
FROM conversation_participants cp
LEFT JOIN chat_messages cm ON cp.conversation_id = cm.conversation_id 
    AND cm.created_at > COALESCE(cp.last_read_at, '1970-01-01')
    AND cm.sender_id != cp.user_id
    AND cm.deleted_at IS NULL
GROUP BY cp.conversation_id, cp.user_id;

-- Vue pour les participants en ligne
CREATE OR REPLACE VIEW online_participants AS
SELECT 
    cp.conversation_id,
    cp.user_id,
    uos.status,
    uos.last_seen_at,
    u.first_name,
    u.last_name,
    u.avatar
FROM conversation_participants cp
JOIN user_online_status uos ON cp.user_id = uos.user_id
JOIN users u ON cp.user_id = u.id
WHERE uos.status = 'online'
ORDER BY cp.conversation_id;

-- =============================================
-- INDEX POUR LES PERFORMANCES
-- =============================================

-- Index pour la recherche de mentors
CREATE INDEX idx_mentor_search ON mentor_subjects(subject_id, expertise_level, is_verified);
CREATE INDEX idx_mentor_availability ON availabilities(user_id, day_of_week, start_time, is_active);

-- Index pour les performances générales
CREATE INDEX idx_user_role_active ON users(role, is_active, is_verified);
CREATE INDEX idx_booking_dates_status ON bookings(session_date, start_time, status);
CREATE INDEX idx_review_ratings ON reviews(rating, is_approved, created_at);

-- Index pour les analytics
CREATE INDEX idx_activity_logs ON activity_logs(user_id, activity_type, created_at);
CREATE INDEX idx_notifications ON notifications(user_id, is_read, created_at);

-- Index pour les recherches de messages
CREATE INDEX idx_message_search ON chat_messages(conversation_id, content(100), created_at);
CREATE INDEX idx_file_messages ON chat_messages(conversation_id, message_type, file_name(100));

-- Index pour les notifications
CREATE INDEX idx_unread_notifications ON chat_messages(conversation_id, is_read, sender_id, created_at);

-- Index pour les appels
CREATE INDEX idx_calls_by_conversation ON chat_calls(conversation_id, status, created_at);

-- Index pour les fichiers
CREATE INDEX idx_files_by_type ON chat_files(conversation_id, file_type, created_at);

-- =============================================
-- FIN DU SCRIPT
-- =============================================

SELECT 'Base de données StudyBuddy créée avec succès!' as status;



-- 🎯 Scénario Complet de la Base de Données StudyBuddy
-- 📖 Histoire de la Plateforme à Travers les Données
-- 1. Phase d'Inscription et Validation
-- Scénario : Léa, étudiante en L2 Maths, veut devenir mentor

-- sql
-- -- Étape 1: Léa s'inscrit comme mentor
-- INSERT INTO users (email, password, role, first_name, last_name, university, field_of_study, motivation)
-- VALUES ('lea.maths@univ.fr', 'hash_password', 'mentor', 'Léa', 'Martin', 'Université Paris-Saclay', 
--         'Mathématiques', 'Je veux aider les étudiants en difficulté comme j''ai été aidée');

-- -- Étape 2: Elle soumet ses documents
-- UPDATE users SET 
--   cv_path = 'uploads/cv_lea.pdf',
--   student_card_path = 'uploads/carte_lea.jpg'
-- WHERE email = 'lea.maths@univ.fr';

-- -- Étape 3: Elle ajoute ses compétences
-- INSERT INTO mentor_subjects (user_id, subject_id, expertise_level, years_experience, description)
-- VALUES 
-- (LAST_INSERT_ID(), 1, 'expert', 3, 'Spécialisée en algèbre linéaire et analyse'),
-- (LAST_INSERT_ID(), 2, 'intermediate', 2, 'Mécanique classique et électromagnétisme');

-- -- Étape 4: L'admin valide son profil
-- UPDATE users SET is_verified = TRUE WHERE id = 1;
-- UPDATE mentor_subjects SET is_verified = TRUE, verified_by = 10 WHERE user_id = 1;
-- 2. Recherche et Réservation d'une Session
-- Scénario : Thomas, étudiant en difficulté, cherche de l'aide en maths

-- sql
-- -- Étape 1: Thomas recherche des mentors en maths
-- SELECT 
--   u.id, u.first_name, u.last_name, u.university, u.avatar,
--   vs.average_rating, vs.total_hours,
--   ms.expertise_level,
--   GROUP_CONCAT(s.name) as subjects
-- FROM users u
-- JOIN mentor_subjects ms ON u.id = ms.user_id
-- JOIN subjects s ON ms.subject_id = s.id
-- LEFT JOIN volunteer_stats vs ON u.id = vs.user_id
-- WHERE s.name LIKE '%Mathématiques%'
-- AND u.is_verified = TRUE
-- AND u.is_active = TRUE
-- GROUP BY u.id
-- HAVING vs.average_rating >= 4.0;

-- -- Étape 2: Il consulte les disponibilités de Léa
-- SELECT day_of_week, start_time, end_time, modality
-- FROM availabilities 
-- WHERE user_id = 1 
-- AND is_active = TRUE
-- AND day_of_week = 'wednesday';

-- -- Étape 3: Il réserve une session
-- INSERT INTO bookings (mentor_id, student_id, subject_id, title, description, objectives,
--                      session_date, start_time, end_time, duration_minutes, modality,
--                      difficulty_level, student_notes)
-- VALUES (1, 2, 1, 'Aide en algèbre linéaire', 'Comprendre les espaces vectoriels',
--         'Maîtriser les applications linéaires', '2024-01-15', '14:00:00', '15:00:00', 
--         60, 'online', 'intermediate', 'Je bloque sur les valeurs propres');

-- -- Étape 4: Léa reçoit une notification
-- INSERT INTO notifications (user_id, type, title, message, action_url, reference_id, reference_type)
-- VALUES (1, 'booking_request', 'Nouvelle demande de réservation',
--         'Thomas a réservé une session en Mathématiques', '/mentor/bookings/5', 5, 'booking');
-- 3. Déroulement d'une Session
-- Scénario : Session entre Léa et Thomas

-- sql
-- -- Étape 1: Léa accepte la réservation
-- UPDATE bookings SET status = 'confirmed', confirmed_at = NOW() WHERE id = 5;

-- -- Étape 2: Génération de la salle de visioconférence
-- INSERT INTO video_sessions (booking_id, room_name, room_password)
-- VALUES (5, 'studybuddy-session-5-thomas-lea', 'maths123');

-- UPDATE bookings SET meeting_link = 'https://meet.jit.si/studybuddy-session-5-thomas-lea' 
-- WHERE id = 5;

-- -- Étape 3: La session a lieu (tracking)
-- UPDATE video_sessions SET 
--   mentor_joined = TRUE,
--   student_joined = TRUE,
--   start_time = NOW(),
--   quality_rating = 'good'
-- WHERE booking_id = 5;

-- -- Étape 4: Session terminée
-- UPDATE bookings SET status = 'completed', completed_at = NOW() WHERE id = 5;
-- UPDATE video_sessions SET end_time = NOW(), actual_duration_minutes = 65 WHERE booking_id = 5;

-- -- Le trigger after_booking_completed met automatiquement à jour volunteer_stats
-- 4. Système de Reconnaissance et Feedback
-- Scénario : Thomas donne son avis sur la session

-- sql
-- -- Étape 1: Thomas laisse un avis
-- INSERT INTO reviews (booking_id, author_id, author_role, rating, 
--                     clarity_rating, patience_rating, expertise_rating,
--                     title, comment)
-- VALUES (5, 2, 'student', 5, 5, 5, 5,
--         'Explication très claire!', 
--         'Léa a su m''expliquer les concepts complexes avec patience. Je recommande!');

-- -- Étape 2: Mise à jour automatique des statistiques de Léa
-- UPDATE volunteer_stats SET 
--   average_rating = (
--     SELECT AVG(rating) FROM reviews r 
--     JOIN bookings b ON r.booking_id = b.id 
--     WHERE b.mentor_id = 1
--   )
-- WHERE user_id = 1;

-- -- Étape 3: Attribution automatique de badges (via trigger)
-- -- Léa reçoit le badge "Premier Pas" après sa première session
-- -- Et "Mentor Étoile" si sa moyenne dépasse 4.5
-- 5. Tableau de Bord Mentor
-- Scénario : Léa consulte ses statistiques

-- sql
-- -- Ses statistiques globales
-- SELECT 
--   total_sessions,
--   total_hours,
--   average_rating,
--   total_students_helped,
--   sessions_this_month
-- FROM volunteer_stats 
-- WHERE user_id = 1;

-- -- Ses badges
-- SELECT b.name, b.icon, b.color, ub.awarded_at
-- FROM user_badges ub
-- JOIN badges b ON ub.badge_id = b.id
-- WHERE ub.user_id = 1
-- ORDER BY ub.awarded_at DESC;

-- -- Ses prochaines sessions
-- SELECT 
--   b.session_date,
--   b.start_time,
--   b.title,
--   u.first_name as student_first_name,
--   u.last_name as student_last_name
-- FROM bookings b
-- JOIN users u ON b.student_id = u.id
-- WHERE b.mentor_id = 1
-- AND b.session_date >= CURDATE()
-- AND b.status = 'confirmed'
-- ORDER BY b.session_date, b.start_time;
-- 🔄 Flux de Données Complets
-- Cycle de Vie d'une Réservation
-- text
-- Étudiant recherche → Trouve mentor → Réserve créneau → 
-- Notification mentor → Mentor accepte → Session confirmée → 
-- Rappel envoyé → Session se déroule → Session terminée → 
-- Avis donné → Statistiques mises à jour → Badges attribués
-- Gestion des États (Bookings)
-- sql
-- -- Évolution typique d'une réservation
-- 'pending' → 'confirmed' → 'completed'
-- 'pending' → 'rejected' (mentor refuse)
-- 'confirmed' → 'cancelled' (annulation)
-- 📊 Analytics et Reporting
-- Tableau de Bord Administrateur
-- sql
-- -- Statistiques globales
-- SELECT 
--   COUNT(*) as total_users,
--   SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as total_students,
--   SUM(CASE WHEN role = 'mentor' AND is_verified = TRUE THEN 1 ELSE 0 END) as active_mentors,
--   (SELECT COUNT(*) FROM bookings WHERE status = 'completed') as completed_sessions,
--   (SELECT SUM(duration_minutes)/60 FROM bookings WHERE status = 'completed') as total_hours
-- FROM users 
-- WHERE is_active = TRUE;

-- -- Top mentors
-- SELECT 
--   u.first_name,
--   u.last_name,
--   vs.total_sessions,
--   vs.total_hours,
--   vs.average_rating
-- FROM users u
-- JOIN volunteer_stats vs ON u.id = vs.user_id
-- WHERE u.role = 'mentor' 
-- AND u.is_verified = TRUE
-- ORDER BY vs.total_hours DESC
-- LIMIT 10;

-- -- Matières les plus demandées
-- SELECT 
--   s.name,
--   COUNT(b.id) as session_count
-- FROM bookings b
-- JOIN subjects s ON b.subject_id = s.id
-- WHERE b.status = 'completed'
-- GROUP BY s.id
-- ORDER BY session_count DESC;
-- 🛡️ Sécurité et Modération
-- Gestion des Signalements
-- sql
-- -- Scénario: Un étudiant signale un problème
-- INSERT INTO reports (reporter_id, reported_user_id, booking_id, 
--                     report_type, title, description, priority)
-- VALUES (2, 1, 5, 'behavior', 'Problème de comportement',
--         'Le mentor était fréquemment en retard et peu patient', 'medium');

-- -- L'admin traite le signalement
-- UPDATE reports SET 
--   status = 'investigating',
--   assigned_admin_id = 10,
--   admin_notes = 'Enquête en cours - vérification des logs'
-- WHERE id = 1;
-- 🔧 Automatisations Intelligentes
-- Tâches Cron Quotidiennes
-- sql
-- -- Rappels 24h avant les sessions
-- UPDATE bookings SET reminder_sent = TRUE
-- WHERE session_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
-- AND status = 'confirmed'
-- AND reminder_sent = FALSE;

-- -- Nettoyage des sessions expirées
-- UPDATE bookings SET status = 'cancelled', cancelled_by = 'system'
-- WHERE session_date < CURDATE()
-- AND status = 'pending';

-- -- Attribution de badges mensuels
-- INSERT INTO user_badges (user_id, badge_id, awarded_by, award_reason)
-- SELECT 
--   vs.user_id,
--   4, -- Badge "Mentor du Mois"
--   10, -- Admin système
--   'Mentor le plus actif du mois'
-- FROM volunteer_stats vs
-- WHERE vs.sessions_this_month = (
--   SELECT MAX(sessions_this_month) FROM volunteer_stats
-- )
-- LIMIT 1;
-- 📈 Impact Mesurable
-- Métriques Clés de la Plateforme
-- sql
-- -- Taux de satisfaction global
-- SELECT AVG(rating) as global_satisfaction FROM reviews WHERE is_approved = TRUE;

-- -- Engagement des mentors
-- SELECT 
--   AVG(total_sessions) as avg_sessions_per_mentor,
--   AVG(total_hours) as avg_hours_per_mentor,
--   COUNT(*) as active_mentors
-- FROM volunteer_stats;

-- -- Croissance mensuelle
-- SELECT 
--   DATE_FORMAT(created_at, '%Y-%m') as month,
--   COUNT(*) as new_users,
--   SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as new_students,
--   SUM(CASE WHEN role = 'mentor' THEN 1 ELSE 0 END) as new_mentors
-- FROM users 
-- GROUP BY DATE_FORMAT(created_at, '%Y-%m')
-- ORDER BY month DESC;
-- Ce scénario complet montre comment la base de données StudyBuddy supporte l'ensemble du cycle de vie de la plateforme, depuis l'inscription jusqu'à la reconnaissance des mentors, en passant par la gestion des sessions et l'analyse des performances.
