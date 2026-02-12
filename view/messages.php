<?php
// messages.php

// Inclure la configuration de la base de données
require_once '../config/config.php';
// Vérifier l'authentification
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

require_once 'partials/headerMe.php';

$userId = $_SESSION['user_id'];
$userRole = $user_role ?? 'student';
$userName = $user_name ?? 'Utilisateur';
$userAvatar = $user_avatar ?? '../uploads/avatar.jfif';
$userRoleDisplay = $_SESSION['role'] ?? 'student';

$db = Database::getInstance()->getConnection();
?>


<!DOCTYPE html>
<html lang="fr" class="h-full <?php echo $theme_class; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie - StudyBuddy</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #3b82f6;
            --primary-dark: #2563eb;
            --secondary-color: #8b5cf6;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-bg: #111827;
            --dark-surface: #1f2937;
            --light-bg: #f9fafb;
            --light-surface: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            height: 100vh;
        }
        
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.5);
            border-radius: 20px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(156, 163, 175, 0.8);
        }
        
        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(75, 85, 99, 0.5);
        }
        
        .dark .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(75, 85, 99, 0.8);
        }
        
        /* Message Bubbles */
        .message-bubble {
            max-width: 100%;
            position: relative;
            animation: fadeIn 0.3s ease-out;
        }
        
        .message-bubble.sent {
            margin-left: auto;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 18px 18px 4px 18px;
        }
        
        .message-bubble.received {
            margin-right: auto;
            background: var(--light-surface);
            color: #1f2937;
            border-radius: 18px 18px 18px 4px;
            border: 1px solid #e5e7eb;
        }
        
        .dark .message-bubble.received {
            background: var(--dark-surface);
            color: #f9fafb;
            border-color: #374151;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        @keyframes typing {
            0%, 100% { transform: scale(0.9); opacity: 0.5; }
            50% { transform: scale(1); opacity: 1; }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
        
        .animate-slideInRight {
            animation: slideInRight 0.3s ease-out;
        }
        
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Typing Indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #9ca3af;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }
        
        /* Online Status */
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
            position: absolute;
            bottom: 0;
            right: 0;
        }
        
        .dark .status-indicator {
            border-color: var(--dark-bg);
        }
        
        .status-online { background-color: var(--success-color); }
        .status-away { background-color: var(--warning-color); }
        .status-offline { background-color: #9ca3af; }
        .status-busy { background-color: var(--danger-color); }
        
        /* Emoji Picker */
        .emoji-picker {
            position: absolute;
            bottom: 100%;
            right: 0;
            width: 320px;
            height: 350px;
            background: var(--light-surface);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            overflow: hidden;
            display: none;
        }
        
        .dark .emoji-picker {
            background: var(--dark-surface);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }
        
        /* File Preview */
        .file-preview {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .file-preview:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .dark .file-preview:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        /* Voice Recorder */
        .voice-recorder {
            position: absolute;
            bottom: 100%;
            left: 0;
            width: 280px;
            background: var(--light-surface);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: none;
        }
        
        .dark .voice-recorder {
            background: var(--dark-surface);
        }
        
        .recording-indicator {
            animation: pulse 1.5s infinite;
        }
        
        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        .dark .skeleton {
            background: linear-gradient(90deg, #374151 25%, #4b5563 50%, #374151 75%);
            background-size: 200% 100%;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Mentions */
        .mention {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .dark .mention {
            background-color: rgba(59, 130, 246, 0.2);
        }
        
        /* Reactions */
        .reaction-badge {
            position: absolute;
            bottom: -8px;
            right: -8px;
            background: var(--light-surface);
            border-radius: 12px;
            padding: 2px 6px;
            font-size: 12px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 2px;
        }
        
        .dark .reaction-badge {
            background: var(--dark-surface);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .message-bubble {
                max-width: 85%;
            }
            
            .chat-container {
                height: calc(100vh - 140px);
            }
            
            .conversation-sidebar {
                width: 100%;
                position: absolute;
                z-index: 40;
                height: 100vh;
            }
            
            .chat-main {
                width: 100%;
            }
            
            .sidebar-hidden {
                transform: translateX(-100%);
            }
            
            .chat-visible {
                transform: translateX(0);
            }
        }
        
        /* Modal Transitions */
        .modal-enter {
            opacity: 0;
            transform: scale(0.95);
        }
        
        .modal-enter-active {
            opacity: 1;
            transform: scale(1);
            transition: opacity 200ms, transform 200ms;
        }
        
        /* Message Transitions */
        .message-enter {
            opacity: 0;
            transform: translateY(20px);
        }
        
        .message-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 300ms, transform 300ms;
        }
        
        /* Textarea auto-resize */
        textarea {
            min-height: 44px;
            max-height: 120px;
            resize: none;
        }
        
        /* Chat layout */
        .chat-height {
            height: calc(100vh - 64px);
        }
        
        @media (max-width: 768px) {
            .chat-height {
                height: calc(100vh - 56px);
            }
        }
        
        /* Smooth transitions */
        .transition-all {
            transition: all 0.3s ease;
        }

        /* ========== NOUVEAUX STYLES AMÉLIORÉS ========== */
        
        /* Background pattern for chat area */
        .chat-background {
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(59, 130, 246, 0.1) 2%, transparent 0%),
                radial-gradient(circle at 75px 75px, rgba(139, 92, 246, 0.1) 2%, transparent 0%);
            background-size: 100px 100px;
            background-attachment: fixed;
        }
        
        .dark .chat-background {
            background-image: 
                radial-gradient(circle at 25px 25px, rgba(59, 130, 246, 0.05) 2%, transparent 0%),
                radial-gradient(circle at 75px 75px, rgba(139, 92, 246, 0.05) 2%, transparent 0%);
        }
        
        /* Chat layout improvements */
        .chat-container {
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 64px);
            height: 100%;
        }
        
        .chat-messages-area {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-height: 0;
        }
        
        .chat-scroll-container {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 28px 24px 140px 24px; /* bottom padding so messages aren't hidden behind input */
            position: relative;
        }
        
        .chat-messages-wrapper {
            max-width: 920px;
            margin: 0 auto;
            width: 100%;
            padding-bottom: 24px;
        }
        
        /* Improved message bubbles */
        .message-bubble {
            max-width: 100%;
            position: relative;
            animation: fadeIn 0.28s ease-out;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-shadow: 0 6px 18px rgba(2,6,23,0.06);
            backdrop-filter: blur(6px);
        }
        
        .dark .message-bubble {
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.3);
        }
        
        .message-bubble.sent {
            margin-left: auto;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 20px 20px 6px 20px;
            border-bottom-right-radius: 6px;
        }
        
        .message-bubble.received {
            margin-right: auto;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.95));
            color: #1f2937;
            border-radius: 20px 20px 20px 6px;
            border: 1px solid rgba(229, 231, 235, 0.5);
            backdrop-filter: blur(10px);
        }
        
        .dark .message-bubble.received {
            background: linear-gradient(135deg, rgba(31, 41, 55, 0.9), rgba(31, 41, 55, 0.95));
            color: #f9fafb;
            border-color: rgba(55, 65, 81, 0.5);
        }
        
        /* Message content styling */
        .message-content {
            line-height: 1.5;
            font-size: 0.95rem;
        }
        
        .message-content p {
            margin-bottom: 4px;
        }
        
        .message-content p:last-child {
            margin-bottom: 0;
        }
        
        /* Timestamp styling */
        .message-timestamp {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 4px;
        }
        
        /* Status indicators */
        .message-status {
            display: inline-flex;
            margin-left: 4px;
        }
        
        /* Avatar improvements */
        .avatar-container {
            position: relative;
            flex-shrink: 0;
        }
        
        .avatar-image {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid white;
        }
        
        .dark .avatar-image {
            border-color: #1f2937;
        }
        
        .avatar-initials {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid white;
        }
        
        .dark .avatar-initials {
            border-color: #1f2937;
        }
        
        /* Group avatar styling */
        .group-avatar {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
        }
        
        /* Input area improvements */
        .chat-input-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(229, 231, 235, 0.5);
        }
        
        .dark .chat-input-container {
            background: rgba(31, 41, 55, 0.95);
            border-top: 1px solid rgba(55, 65, 81, 0.5);
        }
        
        /* Message date separator */
        .date-separator {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px 0;
            position: relative;
        }
        
        .date-separator::before {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
        }
        
        .dark .date-separator::before {
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.2), transparent);
        }
        
        .date-separator span {
            padding: 4px 12px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 12px;
            font-size: 0.75rem;
            color: var(--primary-color);
            font-weight: 500;
            margin: 0 12px;
        }
        
        .dark .date-separator span {
            background: rgba(59, 130, 246, 0.2);
        }
        
        /* Loading animation */
        .loading-messages {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .loading-bubble {
            height: 60px;
            border-radius: 20px;
            animation: pulse 2s infinite;
        }
        
        .loading-bubble.sent {
            margin-left: auto;
            width: 65%;
            background: linear-gradient(90deg, #3b82f6, #2563eb, #3b82f6);
            background-size: 200% 100%;
        }
        
        .loading-bubble.received {
            margin-right: auto;
            width: 55%;
            background: linear-gradient(90deg, #f3f4f6, #e5e7eb, #f3f4f6);
            background-size: 200% 100%;
        }
        
        .dark .loading-bubble.received {
            background: linear-gradient(90deg, #374151, #4b5563, #374151);
        }
        
        /* Message reactions */
        .message-reactions {
            display: flex;
            gap: 4px;
            margin-top: 4px;
            flex-wrap: wrap;
        }
        
        .reaction-item {
            display: flex;
            align-items: center;
            gap: 2px;
            padding: 2px 6px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(229, 231, 235, 0.8);
            border-radius: 12px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .dark .reaction-item {
            background: rgba(31, 41, 55, 0.9);
            border-color: rgba(55, 65, 81, 0.8);
        }
        
        .reaction-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .reaction-item.user-reacted {
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4);
        }
        
        /* Scroll to bottom button */
        .scroll-to-bottom {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transition: all 0.3s;
            border: none;
            z-index: 10;
        }
        
        .scroll-to-bottom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }
        
        /* Message actions */
        .message-actions {
            position: absolute;
            top: -8px;
            right: -8px;
            display: none;
            gap: 4px;
        }
        
        .message-bubble:hover .message-actions {
            display: flex;
        }
        
        .message-action-btn {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(229, 231, 235, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            color: #6b7280;
            transition: all 0.2s;
        }
        
        .dark .message-action-btn {
            background: rgba(31, 41, 55, 0.9);
            border-color: rgba(55, 65, 81, 0.8);
            color: #9ca3af;
        }
        
        .message-action-btn:hover {
            background: white;
            color: #374151;
            transform: scale(1.1);
        }
        
        .dark .message-action-btn:hover {
            background: #4b5563;
            color: white;
        }
        
        /* Smooth transitions */
        .message-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Gradient borders */
        .gradient-border {
            position: relative;
        }
        
        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            pointer-events: none;
        }
        
        /* Responsive improvements */
        @media (max-width: 768px) {
            .message-bubble {
                max-width: 85%;
            }
            
            .chat-scroll-container {
                padding: 12px;
            }
            
            .chat-messages-wrapper {
                max-width: 100%;
            }
            
            .avatar-image,
            .avatar-initials {
                width: 32px;
                height: 32px;
                border-radius: 10px;
            }
        }
        
        @media (max-width: 640px) {
            .message-bubble {
                max-width: 90%;
            }
            
            .message-content {
                font-size: 0.875rem;
            }
        }
        
        /* Custom scrollbar for chat */
        .chat-scroll-container::-webkit-scrollbar {
            width: 8px;
        }
        
        .chat-scroll-container::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
        }
        
        .chat-scroll-container::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.3);
            border-radius: 4px;
        }
        
        .chat-scroll-container::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.5);
        }
        
        .dark .chat-scroll-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .dark .chat-scroll-container::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.4);
        }
        
        .dark .chat-scroll-container::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.6);
        }
        
        /* New animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slideInUp {
            animation: slideInUp 0.3s ease-out;
        }
        
        .animate-slideInDown {
            animation: slideInDown 0.3s ease-out;
        }
        
        /* Message highlight for new messages */
        .message-highlight {
            animation: highlight 2s ease-out;
        }
        
        @keyframes highlight {
            0% {
                background-color: rgba(59, 130, 246, 0.3);
            }
            100% {
                background-color: transparent;
            }
        }
    </style>
</head>
<body class="font-sans bg-gray-50 dark:bg-gray-900 flex flex-col transition-colors duration-300">
  

    <!-- Main Container -->
    <div class="flex h-screen">
        <!-- Sidebar Conversations -->
        <div class="conversation-sidebar w-96 border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex flex-col h-full transition-all duration-300 md:relative absolute z-40">
            <!-- Header -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-2xl text-purple-600 font-bold">
                        <i class="fas fa-comments text-blue-500 mr-2"></i>
                        Messagerie
                    </h1>
                    <a href="student_dashboard" id="toggleDarkMode" class="p-2 text-purple-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-arrow-left"></i>
                        Retour 
                    </a>
                </div>
                
                <!-- Search Bar -->
                <div class="relative">
                    <input type="text" 
                           id="conversationSearch"
                           placeholder="Rechercher une conversation..."
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all">
                    <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                </div>
            </div>
        
            <!-- New Conversation Button -->
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <button id="newConversationBtn" 
                        class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Nouvelle conversation</span>
                </button>
                   <div class="p-4 border-t border-gray-200 dark:border-gray-700 hidde" id="createGroupSection">
                <button id="createGroupBtn" class="w-full bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-users"></i>
                    <span>Créer un groupe</span>
                </button>
            </div>
            </div>
            
            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto custom-scrollbar">
                <!-- Loading Skeleton -->
                <div id="conversationsLoading" class="p-4 space-y-3">
                    <?php for($i = 0; $i < 5; $i++): ?>
                    <div class="flex items-center space-x-3">
                        <div class="skeleton w-12 h-12 rounded-full"></div>
                        <div class="flex-1 space-y-2">
                            <div class="skeleton h-4 w-3/4 rounded"></div>
                            <div class="skeleton h-3 w-1/2 rounded"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
                
                <!-- Conversations Container -->
                <div id="conversationsContainer" class="hidden">
                    <!-- Conversations will be loaded here -->
                </div>
                
                <!-- No Conversations -->
                <div id="noConversations" class="hidden p-8 text-center">
                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Aucune conversation
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">
                        Commencez une nouvelle conversation pour discuter avec d'autres utilisateurs
                    </p>
                </div>
            </div>
            
            <!-- User Profile -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <?php if (!empty($userAvatar)): ?>
                        <img src="<?php echo htmlspecialchars($userAvatar); ?>" 
                             alt="<?php echo htmlspecialchars($userName); ?>"
                             class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                            <?php echo strtoupper(substr($userName, 0, 1)); ?>
                        </div>
                        <?php endif; ?>
                        <div class="status-indicator status-online"></div>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold  text-purple-400 truncate"><?php echo htmlspecialchars($userName); ?></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo $userRoleDisplay === 'mentor' ? '👨‍🏫 Mentor' : '🎓 Étudiant'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Chat Area -->
        <div class="chat-main flex-1 flex flex-col h-full relative">
            <!-- Chat Header (hidden by default) -->
            <div id="chatHeader" class="hidden p-4 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <a href="" id="backToConversations" class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        
                        <div class="relative">
                            <div id="chatAvatar" class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                                <!-- Avatar will be loaded here -->
                            </div>
                            <div id="chatStatus" class="status-indicator status-offline"></div>
                        </div>
                        
                        <div>
                            <h2 id="chatTitle" class="font-bold text-lg">...</h2>
                            <p id="chatSubtitle" class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                                <!-- Status will be loaded here -->
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button id="voiceCallBtn" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500">
                            <i class="fas fa-phone"></i>
                        </button>
                        <button id="videoCallBtn" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500">
                            <i class="fas fa-video"></i>
                        </button>
                        <button id="conversationInfoBtn" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500">
                            <i class="fas fa-info-circle"></i>
                        </button>
                        <button id="conversationMenuBtn" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Empty State -->
            <div id="emptyChat" class="flex-1 flex flex-col items-center justify-center p-8">
                <div class="w-24 h-24 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-comments text-blue-500 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-3">
                    Aucune conversation sélectionnée
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-center max-w-md mb-8">
                    Sélectionnez une conversation dans la liste pour commencer à discuter ou créez une nouvelle conversation.
                </p>
                <button id="startNewChatBtn" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    <span>Nouvelle conversation</span>
                </button>
            </div>
            
            <!-- Chat Messages Area (hidden by default) - VERSION AMÉLIORÉE -->
            <div id="chatArea" class="hidden flex-1 flex flex-col chat-height">
                <!-- Messages Container -->
                <div class="chat-container">
                    <div id="chatMessagesArea" class="chat-messages-area">
                        <div id="chatScrollContainer" class="chat-scroll-container custom-scrollbar chat-background">
                            <!-- Scroll to bottom button -->
                            <button id="scrollToBottomBtn" class="scroll-to-bottom hidden">
                                <i class="fas fa-arrow-down"></i>
                            </button>
                            
                            <div id="chatMessagesWrapper" class="chat-messages-wrapper">
                                <!-- Loading skeleton -->
                                <div id="messagesLoading" class="loading-messages">
                                    <div class="loading-bubble received"></div>
                                    <div class="loading-bubble sent"></div>
                                    <div class="loading-bubble received"></div>
                                </div>
                                
                                <!-- Load more control -->
                                <div class="p-2 flex justify-center">
                                    <button id="loadMoreBtn" class="hidden text-sm text-gray-600 dark:text-gray-300 px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition">Charger plus</button>
                                </div>

                                <!-- Messages will be loaded here -->
                                <div id="messagesContainer" class="space-y-6 hidden">
                                    <!-- Messages will be rendered here -->
                                </div>
                                
                                <!-- No messages -->
                                <div id="noMessages" class="hidden text-center py-12">
                                    <div class="w-20 h-20 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-comment-alt text-blue-500 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">
                                        Aucun message
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 max-w-md mx-auto">
                                        Soyez le premier à envoyer un message dans cette conversation
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Typing Indicator -->
                        <div id="typingIndicator" class="hidden px-6 py-3 bg-gradient-to-t from-white to-transparent dark:from-gray-800 dark:to-transparent">
                            <div class="max-w-800px mx-auto">
                                <div class="flex items-center space-x-3">
                                    <div class="avatar-container">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white text-sm font-semibold">
                                            <span>?</span>
                                        </div>
                                    </div>
                                    <div class="bg-white dark:bg-gray-800 rounded-2xl rounded-tl-none p-4 shadow-sm border border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center space-x-2">
                                            <div class="typing-indicator">
                                                <div class="typing-dot"></div>
                                                <div class="typing-dot"></div>
                                                <div class="typing-dot"></div>
                                            </div>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">écrit...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Input -->
                    <div class="chat-input-container">
                        <div class="max-w-800px mx-auto px-4 py-3">
                            <!-- File Preview -->
                            <div id="filePreview" class="hidden mb-3 p-3 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl border border-blue-200 dark:border-blue-800/50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-file text-white"></i>
                                        </div>
                                        <div>
                                            <p id="fileName" class="font-medium text-gray-800 dark:text-white"></p>
                                            <p id="fileSize" class="text-sm text-gray-600 dark:text-gray-400"></p>
                                        </div>
                                    </div>
                                    <button id="clearFileBtn" class="text-gray-500 hover:text-red-500 transition-colors">
                                        <i class="fas fa-times text-lg"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flex items-end space-x-3">
                                <!-- Action Buttons -->
                                <div class="flex items-center space-x-1">
                                    <button id="emojiBtn" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-yellow-500 transition-all">
                                        <i id="emojiBtn" class="fas fa-smile text-xl"></i>
                                    </button>
                                    <button id="fileBtn" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500 transition-all">
                                        <i class="fas fa-paperclip text-xl"></i>
                                    </button>
                                    <button id="voiceBtn" class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-red-500 transition-all">
                                        <i class="fas fa-microphone text-xl"></i>
                                    </button>
                                </div>
                                
                                <!-- Message Input -->
                                <div class="flex-1 relative">
                                    <textarea id="messageInput" 
                                              placeholder="Tapez votre message..."
                                              rows="1"
                                              class="w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-gray-300 dark:border-gray-600 rounded-2xl focus:border-blue-500 dark:focus:border-blue-500 focus:ring-0 outline-none resize-none overflow-y-auto min-h-[44px] max-h-32 transition-all"></textarea>
                                    
                                    <!-- Mention Suggestions -->
                                    <div id="mentionSuggestions" class="hidden absolute bottom-full mb-2 w-full bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-60 overflow-y-auto z-50">
                                        <!-- Mention suggestions will appear here -->
                                    </div>
                                </div>
                                
                                <!-- Send Button -->
                                <button id="sendBtn" class="p-3.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-full transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                    <i class="fas fa-paper-plane text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hidden File Input -->
    <input type="file" id="fileInput" class="hidden" multiple accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.ppt,.pptx,.zip,.rar">
    
    <!-- ==================== MODALS ==================== -->
    
    <!-- New Conversation Modal -->
    <div id="newConversationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-hidden animate-fadeIn">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Nouvelle conversation</h3>
                    <button id="closeNewConversationModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="relative">
                    <input type="text" 
                           id="userSearchInput"
                           placeholder="Rechercher un étudiant ou mentor..."
                           class="w-full pl-10 pr-4 py-3 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                    <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                </div>
            </div>
            
            <div class="p-4 max-h-96 overflow-y-auto custom-scrollbar" id="userSearchResults">
                <!-- User search results will be loaded here -->
                <div class="text-center py-8">
                    <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                    <p class="text-gray-500 dark:text-gray-400">Commencez à taper pour rechercher des utilisateurs</p>
                </div>
            </div>
            
         
        </div>
    </div>
    
    <!-- Create Group Modal -->
   <div id="createGroupModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full max-h-[80vh] overflow-hidden animate-fadeIn">
        
        <!-- Header (fixe) -->
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Créer un groupe</h3>
            <button id="closeGroupModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Contenu scrollable -->
        <div class="overflow-y-auto px-6 py-4 custom-scrollbar" style="max-height: calc(80vh - 80px);">
            
            <form id="createGroupForm" class="space-y-4">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nom du groupe *</label>
                    <input type="text" id="groupName" required
                        class="w-full px-4 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Nom du groupe...">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rechercher des participants</label>
                    <div class="relative mb-4">
                        <input type="text" id="groupUserSearch"
                            class="w-full pl-10 pr-4 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Rechercher des participants...">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Participants sélectionnés</label>
                    <div id="selectedParticipants"
                        class="flex flex-wrap gap-2 min-h-[50px] p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900/50">
                        <p class="text-gray-500 dark:text-gray-400 text-sm w-full text-center py-2">
                            Aucun participant sélectionné
                        </p>
                    </div>
                </div>

                <div id="groupUserSearchResults"
                    class="max-h-48 overflow-y-auto space-y-2 custom-scrollbar">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Message de bienvenue (optionnel)
                    </label>
                    <textarea id="groupWelcomeMessage" rows="3"
                        class="w-full px-4 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                        placeholder="Message de bienvenue..."></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold transition-colors">
                    <i class="fas fa-users mr-2"></i>Créer le groupe
                </button>

            </form>
        </div>
    </div>
</div>

    
    <!-- Conversation Info Modal -->
    <div id="conversationInfoModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-hidden animate-fadeIn">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">Informations</h3>
                    <button id="closeInfoModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6" id="conversationInfoContent">
                <!-- Conversation info will be loaded here -->
            </div>
        </div>
    </div>
    
    <!-- File Preview Modal -->
    <div id="filePreviewModal" class="fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center p-4 z-[100] hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col animate-fadeIn">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Prévisualisation</h3>
                <div class="flex space-x-2">
                    <a id="downloadFileBtn" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400 hover:text-blue-500">
                        <i class="fas fa-download"></i>
                    </a>
                    <button id="closeFilePreview" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="flex-1 overflow-auto p-4 flex items-center justify-center">
                <div id="filePreviewContent" class="text-center">
                    <!-- File preview will be loaded here -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- Voice Recorder -->
    <div id="voiceRecorder" class="voice-recorder p-4">
        <div class="flex flex-col items-center space-y-4">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center recording-indicator">
                <i class="fas fa-microphone text-red-500 text-2xl"></i>
            </div>
            <div class="text-center">
                <p id="recordingTime" class="text-xl font-semibold">00:00</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">Enregistrement en cours...</p>
            </div>
            <div class="flex space-x-4">
                <button id="stopRecording" class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                    Arrêter
                </button>
                <button id="cancelRecording" class="px-6 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    Annuler
                </button>
            </div>
        </div>
    </div>
    
    <!-- Voice Message Player -->
    <div id="voiceMessagePlayer" class="fixed bottom-24 right-6 bg-white dark:bg-gray-800 rounded-xl shadow-xl p-4 z-40 hidden animate-slideInRight">
        <div class="flex items-center space-x-4">
            <button id="voicePlayBtn" class="w-12 h-12 bg-blue-500 hover:bg-blue-600 rounded-full flex items-center justify-center text-white transition-colors">
                <i class="fas fa-play"></i>
            </button>
            <div class="flex-1">
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-800 dark:text-white">Message vocal</span>
                    <span id="voiceDuration" class="text-sm text-gray-600 dark:text-gray-400">00:00</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                    <div id="voiceProgress" class="bg-blue-500 h-2 rounded-full w-0"></div>
                </div>
            </div>
            <button id="closeVoicePlayer" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    
    <!-- Emoji Picker -->
    <div id="emojiPicker" class="emoji-picker">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <input type="text" 
                   id="emojiSearch"
                   placeholder="Rechercher un emoji..."
                   class="w-full px-3 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
        </div>
        <div class="p-4 h-[calc(100%-80px)] overflow-y-auto custom-scrollbar">
            <div id="emojiCategories" class="space-y-4">
                <!-- Emoji categories will be populated by JavaScript -->
            </div>
        </div>
    </div>
    
    <!-- Context Menu -->
    <div id="contextMenu" class="fixed bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 z-50 hidden animate-fadeIn">
        <div class="py-1 min-w-[160px]">
            <button id="copyMessageBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-copy mr-2"></i>Copier
            </button>
            <button id="editMessageBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Modifier
            </button>
            <button id="deleteMessageBtn" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-trash mr-2"></i>Supprimer
            </button>
        </div>
    </div>
    
    <!-- Toast Notifications -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <?php include 'partials/footer.php'?>
    
    <!-- JavaScript -->
    <script>
        // Configuration
        const CURRENT_USER_ID = <?php echo json_encode($userId); ?>;
        const CURRENT_USER_NAME = <?php echo json_encode($userName); ?>;
        const CURRENT_USER_ROLE = <?php echo json_encode($userRole); ?>;
        const CURRENT_USER_AVATAR = <?php echo json_encode($userAvatar); ?>;
        const API_BASE_URL = '../model/chat/api.php';
        const UPLOADS_BASE_URL = '../model/chat/uploads/';
        const PROFILE_IMAGES_BASE_URL = '../';
        
        // Émojis définis dans le backend
        const EMOJI_CATEGORIES = [
            '😀 Visages', '👨‍👩‍👧‍👦 Personnes', '🐻 Animaux', '🍔 Nourriture',
            '⚽ Activités', '🚗 Voyages', '💡 Objets', '💖 Symboles'
        ];
        
        const EMOJIS = {
            '😀 Visages': ['😀', '😃', '😄', '😁', '😆', '😅', '😂', '🤣', '😊', '😇', '🙂', '🙃', '😉', '😌', '😍', '🥰', '😘', '😗', '😙', '😚', '😋', '😛', '😝', '😜', '🤪', '🤨', '🧐', '🤓', '😎', '🤩', '🥳', '😏', '😒', '😞', '😔', '😟', '😕', '🙁', '☹️', '😣', '😖', '😫', '😩', '🥺', '😢', '😭', '😤', '😠', '😡', '🤬', '🤯', '😳', '🥵', '🥶', '😱', '😨', '😰', '😥', '😓', '🤗', '🤔', '🤭', '🤫', '🤥', '😶', '😐', '😑', '😬', '🙄', '😯', '😦', '😧', '😮', '😲', '🥱', '😴', '🤤', '😪', '😵', '🤐', '🥴', '🤢', '🤮', '🤧', '😷', '🤒', '🤕', '🤑', '🤠', '😈', '👿', '👹', '👺', '🤡', '💩', '👻', '💀', '☠️', '👽', '👾', '🤖', '🎃', '😺', '😸', '😹', '😻', '😼', '😽', '🙀', '😿', '😾'],
            '👨‍👩‍👧‍👦 Personnes': ['👋', '🤚', '🖐️', '✋', '🖖', '👌', '🤏', '✌️', '🤞', '🤟', '🤘', '🤙', '👈', '👉', '👆', '👇', '☝️', '👍', '👎', '✊', '👊', '🤛', '🤜', '👏', '🙌', '👐', '🤲', '🤝', '🙏', '✍️', '💅', '🤳', '💪', '🦵', '🦶', '👂', '🦻', '👃', '🧠', '🦷', '🦴', '👀', '👁️', '👅', '👄', '👶', '🧒', '👦', '👧', '🧑', '👨', '👩', '🧔', '👨‍🦰', '👩‍🦰', '👨‍🦱', '👩‍🦱', '👨‍🦳', '👩‍🦳', '👨‍🦲', '👩‍🦲', '🧓', '👴', '👵', '🙍', '🙍‍♂️', '🙍‍♀️', '🙎', '🙎‍♂️', '🙎‍♀️', '🙅', '🙅‍♂️', '🙅‍♀️', '🙆', '🙆‍♂️', '🙆‍♀️', '💁', '💁‍♂️', '💁‍♀️', '🙋', '🙋‍♂️', '🙋‍♀️', '🧏', '🧏‍♂️', '🧏‍♀️', '🙇', '🙇‍♂️', '🙇‍♀️', '🤦', '🤦‍♂️', '🤦‍♀️', '🤷', '🤷‍♂️', '🤷‍♀️'],
            '🐻 Animaux': ['🐵', '🐒', '🦍', '🦧', '🐶', '🐕', '🦮', '🐕‍🦺', '🐩', '🐺', '🦊', '🦝', '🐱', '🐈', '🦁', '🐯', '🐅', '🐆', '🐴', '🐎', '🦄', '🦓', '🦌', '🐮', '🐂', '🐃', '🐄', '🐷', '🐖', '🐗', '🐽', '🐏', '🐑', '🐐', '🐪', '🐫', '🦙', '🦒', '🐘', '🦏', '🦛', '🐭', '🐁', '🐀', '🐹', '🐰', '🐇', '🐿️', '🦔', '🦇', '🐻', '🐨', '🐼', '🦥', '🦦', '🦨', '🦘', '🦡', '🐾', '🦃', '🐔', '🐓', '🐣', '🐤', '🐥', '🐦', '🐧', '🕊️', '🦅', '🦆', '🦢', '🦉', '🦩', '🦚', '🦜', '🐸', '🐊', '🐢', '🦎', '🐍', '🐲', '🐉', '🦕', '🦖', '🐳', '🐋', '🐬', '🐟', '🐠', '🐡', '🦈', '🐙', '🐚', '🐌', '🦋', '🐛', '🐜', '🐝', '🐞', '🦗', '🕷️', '🕸️', '🦂', '🦟', '🦠'],
            '🍔 Nourriture': ['🍏', '🍎', '🍐', '🍊', '🍋', '🍌', '🍉', '🍇', '🍓', '🫐', '🍈', '🍒', '🍑', '🥭', '🍍', '🥥', '🥝', '🍅', '🍆', '🥑', '🥦', '🥬', '🥒', '🌶️', '🫑', '🌽', '🥕', '🫒', '🧄', '🧅', '🥔', '🍠', '🥐', '🥯', '🍞', '🥖', '🥨', '🧀', '🥚', '🍳', '🧈', '🥞', '🧇', '🥓', '🥩', '🍗', '🍖', '🦴', '🌭', '🍔', '🍟', '🍕', '🫓', '🥪', '🥙', '🧆', '🌮', '🌯', '🫔', '🥗', '🥘', '🫕', '🥫', '🍝', '🍜', '🍲', '🍛', '🍣', '🍱', '🥟', '🦪', '🍤', '🍙', '🍚', '🍘', '🍥', '🥠', '🥮', '🍢', '🍡', '🍧', '🍨', '🍦', '🥧', '🧁', '🍰', '🎂', '🍮', '🍭', '🍬', '🍫', '🍿', '🍩', '🍪', '🌰', '🥜', '🍯', '🥛', '🍼', '🫖', '☕', '🍵', '🧃', '🥤', '🧋', '🍶', '🍺', '🍻', '🥂', '🍷', '🥃', '🍸', '🍹', '🧉', '🍾', '🧊', '🥄', '🍴', '🍽️', '🥣', '🥡', '🥢'],
            '⚽ Activités': ['⚽', '🏀', '🏈', '⚾', '🥎', '🎾', '🏐', '🏉', '🥏', '🎱', '🪀', '🏓', '🏸', '🏒', '🏑', '🥍', '🏏', '🪃', '🥅', '⛳', '🪁', '🏹', '🎣', '🤿', '🥊', '🥋', '🎽', '🛹', '🛼', '🛷', '⛸️', '🥌', '🎿', '⛷️', '🏂', '🪂', '🏋️', '🤼', '🤸', '🤺', '🤾', '🏌️', '🏇', '🧘', '🏄', '🏊', '🤽', '🚣', '🧗', '🚵', '🚴', '🏆', '🥇', '🥈', '🥉', '🏅', '🎖️', '🏵️', '🎗️', '🎫', '🎟️', '🎪', '🤹', '🎭', '🩰', '🎨', '🎬', '🎤', '🎧', '🎼', '🎹', '🥁', '🎷', '🎺', '🎸', '🪕', '🎻', '🎲', '♟️', '🎯', '🎳', '🎮', '🎰'],
            '🚗 Voyages': ['🚗', '🚕', '🚙', '🚌', '🚎', '🏎️', '🚓', '🚑', '🚒', '🚐', '🛻', '🚚', '🚛', '🚜', '🦯', '🦽', '🦼', '🛴', '🚲', '🛵', '🏍️', '🛺', '🚨', '🚔', '🚍', '🚘', '🚖', '🚡', '🚠', '🚟', '🚃', '🚋', '🚞', '🚝', '🚄', '🚅', '🚈', '🚂', '🚆', '🚇', '🚊', '🚉', '✈️', '🛫', '🛬', '🛩️', '💺', '🛰️', '🚀', '🛸', '🚁', '🛶', '⛵', '🚤', '🛥️', '🛳️', '⛴️', '🚢', '⚓', '⛽', '🚧', '🚦', '🚥', '🚏', '🗺️', '🗿', '🗽', '🗼', '🏰', '🏯', '🏟️', '🎡', '🎢', '🎠', '⛲', '⛱️', '🏖️', '🏝️', '🏜️', '🌋', '⛰️', '🏔️', '🗻', '🏕️', '⛺', '🛖', '🏠', '🏡', '🏘️', '🏚️', '🏗️', '🏭', '🏢', '🏬', '🏣', '🏤', '🏥', '🏦', '🏨', '🏪', '🏫', '🏩', '💒', '🏛️', '⛪', '🕌', '🛕', '🕍', '⛩️', '🕋', '✈️'],
            '💡 Objets': ['⌚', '📱', '📲', '💻', '⌨️', '🖥️', '🖨️', '🖱️', '🖲️', '🕹️', '🗜️', '💽', '💾', '💿', '📀', '📼', '📷', '📸', '📹', '🎥', '📽️', '🎞️', '📞', '☎️', '📟', '📠', '📺', '📻', '🎙️', '🎚️', '🎛️', '🧭', '⏱️', '⏲️', '⏰', '🕰️', '⌛', '⏳', '📡', '🔋', '🔌', '💡', '🔦', '🕯️', '🪔', '🧯', '🛢️', '💸', '💵', '💴', '💶', '💷', '💰', '💳', '💎', '⚖️', '🧰', '🔧', '🔨', '⚒️', '🛠️', '⛏️', '🔩', '⚙️', '🧱', '⛓️', '🧲', '🔫', '💣', '🧨', '🪓', '🔪', '🗡️', '⚔️', '🛡️', '🚬', '⚰️', '🪦', '⚱️', '🏺', '🔮', '📿', '🧿', '💈', '⚗️', '🔭', '🔬', '🕳️', '🩹', '🩺', '💊', '💉', '🩸', '🧬', '🦠', '🧫', '🧪', '🌡️', '🧹', '🧺', '🧻', '🚽', '🚰', '🚿', '🛁', '🧼', '🪒', '🧽', '🧴', '🛎️', '🔑', '🗝️', '🚪', '🪑', '🛋️', '🛏️', '🧸', '🖼️', '🛍️', '🛒'],
            '💖 Symboles': ['❤️', '🧡', '💛', '💚', '💙', '💜', '🖤', '🤍', '🤎', '💔', '❤️‍🔥', '❤️‍🩹', '❣️', '💕', '💞', '💓', '💗', '💖', '💘', '💝', '💟', '☮️', '✝️', '☪️', '🕉️', '☸️', '✡️', '🔯', '🕎', '☯️', '☦️', '🛐', '⛎', '♈', '♉', '♊', '♋', '♌', '♍', '♎', '♏', '♐', '♑', '♒', '♓', '🆔', '⚛️', '🉑', '☢️', '☣️', '📴', '📳', '🈶', '🈚', '🈸', '🈺', '🈷️', '✴️', '🆚', '💮', '🉐', '㊙️', '㊗️', '🈴', '🈵', '🈹', '🈲', '🅰️', '🅱️', '🆎', '🆑', '🅾️', '🆘', '❌', '⭕', '🛑', '⛔', '📛', '🚫', '💯', '💢', '♨️', '🚷', '🚯', '🚳', '🚱', '🔞', '📵', '🚭', '❗', '❕', '❓', '❔', '‼️', '⁉️', '🔅', '🔆', '〽️', '⚠️', '🚸', '🔱', '⚜️', '🔰', '♻️', '✅', '🈯', '💹', '❇️', '✳️', '❎', '🌐', '💠', 'Ⓜ️', '🌀', '💤', '🏧', '🚾', '♿', '🅿️', '🈳', '🈂️', '🛂', '🛃', '🛄', '🛅', '🚹', '🚺', '🚼', '⚧️', '🚻', '🚮', '🎦', '📶', '🈁', '🔣', 'ℹ️', '🔤', '🔡', '🔠', '🆖', '🆗', '🆙', '🆒', '🆕', '🆓', '0️⃣', '1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟', '🔢', '#️⃣', '*️⃣', '⏏️', '▶️', '⏸️', '⏯️', '⏹️', '⏺️', '⏭️', '⏮️', '⏩', '⏪', '⏫', '⏬', '◀️', '🔼', '🔽', '➡️', '⬅️', '⬆️', '⬇️', '↗️', '↘️', '↙️', '↖️', '↕️', '↔️', '↪️', '↩️', '⤴️', '⤵️', '🔀', '🔁', '🔂', '🔄', '🔃', '🎵', '🎶', '➕', '➖', '➗', '✖️', '♾️', '💲', '💱', '™️', '©️', '®️', '〰️', '➰', '➿', '🔚', '🔙', '🔛', '🔝', '🔜']
        };
        
        // Variables globales
        let currentConversation = null;
        let conversations = [];
        let messages = [];
        let selectedUsers = new Set();
        let typingUsers = new Set();
        let recording = false;
        let recordingTime = 0;
        let recordingTimer = null;
        let mediaRecorder = null;
        let audioChunks = [];
        let currentAudio = null;
        let isPlaying = false;
        let playbackTimer = null;
        let selectedMessage = null;
        let websocket = null;
        let lastMessageId = 0;
        let pollingInterval = null;
        
        // ==================== INITIALISATION ====================
        
        document.addEventListener('DOMContentLoaded', function() {
            init();
        });
        
        async function init() {
            // Vérifier le mode sombre
            initDarkMode();
            
            // Initialiser les événements
            initEventListeners();
            
            // Initialiser le sélecteur d'emoji
            initEmojiPicker();
            
            // Initialiser le scroll du chat
            initChatScroll();
            
            // Charger les conversations
            await loadConversations();
            
            // Vérifier les messages non lus
            checkUnreadMessages();
            
            // Démarrer le polling pour les nouveaux messages
            startPolling();
            
            // Connecter le WebSocket (si disponible)
            connectWebSocket();
            
            // Initialiser le textarea
            initTextarea();
        }
        
        function initDarkMode() {
            const isDarkMode = localStorage.getItem('darkMode') === 'true' ||
                              (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
            
            if (isDarkMode) {
                document.documentElement.classList.add('dark');
            }
            
            // Toggle dark mode
            document.getElementById('toggleDarkMode').addEventListener('click', function() {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('darkMode', isDark);
            });
        }
        
        function initEventListeners() {
            // Conversations
            document.getElementById('newConversationBtn').addEventListener('click', showNewConversationModal);
            document.getElementById('startNewChatBtn').addEventListener('click', showNewConversationModal);
            document.getElementById('conversationSearch').addEventListener('input', debounce(searchConversations, 300));
            
            // Messages
            document.getElementById('sendBtn').addEventListener('click', sendMessage);
            const messageInput = document.getElementById('messageInput');
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
            
            // Fichiers
            document.getElementById('fileBtn').addEventListener('click', function() {
                document.getElementById('fileInput').click();
            });
            document.getElementById('fileInput').addEventListener('change', handleFileSelect);
            document.getElementById('clearFileBtn').addEventListener('click', clearFilePreview);
            
            // Appels
            document.getElementById('voiceCallBtn').addEventListener('click', function() {
                initiateCall('audio');
            });
            document.getElementById('videoCallBtn').addEventListener('click', function() {
                initiateCall('video');
            });
            
            // Informations conversation
            document.getElementById('conversationInfoBtn').addEventListener('click', showConversationInfo);
            
            // Modal nouvelle conversation
            document.getElementById('closeNewConversationModal').addEventListener('click', hideNewConversationModal);
            document.getElementById('userSearchInput').addEventListener('input', debounce(function(e) { searchUsers(e.target.value); }, 300));
            
            // Modal groupe
            document.getElementById('createGroupBtn').addEventListener('click', showCreateGroupModal);
            document.getElementById('closeGroupModal').addEventListener('click', hideCreateGroupModal);
            document.getElementById('groupUserSearch').addEventListener('input', debounce(function(e) { searchUsersForGroup(e.target.value); }, 300));
            document.getElementById('createGroupForm').addEventListener('submit', createGroup);
            
            // Modal informations
            document.getElementById('closeInfoModal').addEventListener('click', hideConversationInfo);
            
            // Modal prévisualisation fichier
            document.getElementById('closeFilePreview').addEventListener('click', hideFilePreview);
            
            // Enregistrement vocal
            document.getElementById('voiceBtn').addEventListener('click', toggleVoiceRecorder);
            document.getElementById('stopRecording').addEventListener('click', stopRecording);
            document.getElementById('cancelRecording').addEventListener('click', cancelRecording);
            
            // Lecture message vocal
            document.getElementById('voicePlayBtn').addEventListener('click', toggleVoicePlayback);
            document.getElementById('closeVoicePlayer').addEventListener('click', closeVoicePlayer);
            
            // Émojis
            document.getElementById('emojiBtn').addEventListener('click', toggleEmojiPicker);
            document.getElementById('emojiSearch').addEventListener('input', searchEmojis);
            
            // Menu contextuel
            document.getElementById('copyMessageBtn').addEventListener('click', copyMessage);
            document.getElementById('editMessageBtn').addEventListener('click', editMessage);
            document.getElementById('deleteMessageBtn').addEventListener('click', deleteMessage);
            
            // Retour aux conversations (mobile)
            document.getElementById('backToConversations').addEventListener('click', function() {
                showConversationsOnMobile();
            });
            
            // Clic en dehors des modals
            document.addEventListener('click', function(e) {
                // Fermer les modals en cliquant en dehors
                const modals = ['newConversationModal', 'createGroupModal', 'conversationInfoModal', 'filePreviewModal'];
                modals.forEach(modalId => {
                    const modal = document.getElementById(modalId);
                    const openerBtn = document.getElementById(modalId.replace('Modal', 'Btn'));
                    if (modal && !modal.contains(e.target) && (!openerBtn || !openerBtn.contains(e.target))) {
                        modal.classList.add('hidden');
                    }
                });
                
                // Fermer le sélecteur d'emoji
                const emojiPicker = document.getElementById('emojiPicker');
                if (emojiPicker && !emojiPicker.contains(e.target) && e.target.id !== 'emojiBtn') {
                    emojiPicker.style.display = 'none';
                }
                
                // Fermer l'enregistreur vocal
                const voiceRecorder = document.getElementById('voiceRecorder');
                if (voiceRecorder && !voiceRecorder.contains(e.target) && e.target.id !== 'voiceBtn') {
                    voiceRecorder.style.display = 'none';
                    if (recording) stopRecording();
                }
                
                // Fermer le menu contextuel
                const contextMenu = document.getElementById('contextMenu');
                if (contextMenu && !contextMenu.contains(e.target)) {
                    contextMenu.classList.add('hidden');
                }
            });
            
            // Échap pour fermer les modals
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideAllModals();
                }
            });
            
            // Redimensionnement de la fenêtre
            window.addEventListener('resize', handleResize);
            
            // Scroll to bottom button
            document.getElementById('scrollToBottomBtn').addEventListener('click', function() {
                scrollToBottom(true);
            });

            // Load more messages
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    if (currentConversation) {
                        loadMessages(currentConversation, true);
                    }
                });
            }
        }
        
        function initTextarea() {
            const messageInput = document.getElementById('messageInput');
            
            // Auto-resize
            messageInput.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });
            
            // Focus sur le textarea quand on sélectionne une conversation
            messageInput.addEventListener('focus', function() {
                if (currentConversation) {
                    sendTypingIndicator();
                }
            });
        }
        
        function initEmojiPicker() {
            const emojiCategories = document.getElementById('emojiCategories');
            emojiCategories.innerHTML = '';
            
            EMOJI_CATEGORIES.forEach(category => {
                const categoryDiv = document.createElement('div');
                categoryDiv.className = 'space-y-2';
                
                const categoryTitle = document.createElement('h4');
                categoryTitle.className = 'font-semibold text-gray-700 dark:text-gray-300 text-sm mb-1';
                categoryTitle.textContent = category;
                categoryDiv.appendChild(categoryTitle);
                
                const emojiGrid = document.createElement('div');
                emojiGrid.className = 'grid grid-cols-8 gap-1';
                
                EMOJIS[category].forEach(emoji => {
                    const emojiBtn = document.createElement('button');
                    emojiBtn.className = 'text-xl hover:bg-gray-100 dark:hover:bg-gray-700 rounded p-1 transition-colors';
                    emojiBtn.textContent = emoji;
                    emojiBtn.title = emoji;
                    emojiBtn.dataset.emoji = emoji;
                    emojiBtn.addEventListener('click', function() {
                        insertEmoji(emoji);
                    });
                    emojiGrid.appendChild(emojiBtn);
                });
                
                categoryDiv.appendChild(emojiGrid);
                emojiCategories.appendChild(categoryDiv);
            });
        }
        
        function initChatScroll() {
            const container = document.getElementById('chatScrollContainer');
            const scrollBtn = document.getElementById('scrollToBottomBtn');
            
            if (!container || !scrollBtn) return;
            
            container.addEventListener('scroll', function() {
                const scrollBottom = container.scrollHeight - container.scrollTop - container.clientHeight;
                scrollBtn.classList.toggle('hidden', scrollBottom < 100);
            });
        }
        
        // ==================== CONVERSATIONS ====================
        
        async function loadConversations() {
            try {
                const response = await fetch(`${API_BASE_URL}?action=get_conversations`);
                const data = await response.json();
                
                if (data.success) {
                    conversations = data.conversations;
                    renderConversations();
                    
                    if (conversations.length === 0) {
                        document.getElementById('noConversations').classList.remove('hidden');
                        document.getElementById('conversationsLoading').classList.add('hidden');
                    } else {
                        document.getElementById('noConversations').classList.add('hidden');
                        document.getElementById('conversationsContainer').classList.remove('hidden');
                        document.getElementById('conversationsLoading').classList.add('hidden');
                    }
                }
            } catch (error) {
                console.error('Erreur lors du chargement des conversations:', error);
                showToast('Erreur lors du chargement des conversations', 'error');
            }
        }
        
        function renderConversations() {
            const container = document.getElementById('conversationsContainer');
            container.innerHTML = '';
            
            conversations.forEach(conversation => {
                const conversationElement = createConversationElement(conversation);
                container.appendChild(conversationElement);
            });
        }
        
        function createConversationElement(conversation) {
            const div = document.createElement('div');
            div.className = `p-3 border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition-colors ${currentConversation === conversation.id ? 'bg-blue-50 dark:bg-blue-900/20' : ''}`;
            div.dataset.conversationId = conversation.id;
            
            // Formater la date du dernier message
            const lastMessageTime = formatTime(conversation.last_message_time || conversation.created_at);
            
            // Nom de la conversation
            let conversationName = conversation.name || 'Conversation';
            let avatarHtml = '';
            
            if (conversation.type === 'private' && conversation.other_user) {
                conversationName = conversation.other_user.name;
                if (conversation.other_user.avatar) {
                    avatarHtml = `
                        <img src="${PROFILE_IMAGES_BASE_URL}${conversation.other_user.avatar}" 
                             alt="${conversationName}"
                             class="w-12 h-12 rounded-full object-cover">
                    `;
                } else {
                    const initials = conversationName ? conversationName.charAt(0).toUpperCase() : '?';
                    avatarHtml = `
                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                            ${initials}
                        </div>
                    `;
                }
            } else {
                // Groupe
                const initials = conversationName ? conversationName.charAt(0).toUpperCase() : '?';
                avatarHtml = `
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-semibold">
                        ${conversation.type === 'group' ? '<i class="fas fa-users"></i>' : initials}
                    </div>
                `;
            }
            
            // Badge non lu
            const unreadBadge = conversation.unread_count > 0 ? 
                `<span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">${conversation.unread_count}</span>` : '';
            
            // Dernier message
            let lastMessage = conversation.last_message || 'Aucun message';
            if (lastMessage.length > 40) {
                lastMessage = lastMessage.substring(0, 40) + '...';
            }
            
            div.innerHTML = `
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        ${avatarHtml}
                        ${unreadBadge}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <h4 class="font-semibold text-gray-800 dark:text-white truncate">
                                ${conversationName}
                                ${conversation.type === 'group' ? '<i class="fas fa-users ml-1 text-gray-400 text-xs"></i>' : ''}
                            </h4>
                            <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">${lastMessageTime}</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 truncate">
                            ${lastMessage}
                        </p>
                        ${conversation.subject ? `
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-1 rounded">
                                    ${conversation.subject}
                                </span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
            
            div.addEventListener('click', function() {
                selectConversation(conversation.id);
            });
            
            return div;
        }
        
        async function selectConversation(conversationId) {
            try {
                currentConversation = conversationId;
                
                // Mettre à jour l'interface
                document.querySelectorAll('[data-conversation-id]').forEach(item => {
                    item.classList.remove('bg-blue-50', 'dark:bg-blue-900/20');
                    if (item.dataset.conversationId == conversationId) {
                        item.classList.add('bg-blue-50', 'dark:bg-blue-900/20');
                    }
                });
                
                // Afficher la zone de chat
                document.getElementById('emptyChat').classList.add('hidden');
                document.getElementById('chatHeader').classList.remove('hidden');
                document.getElementById('chatArea').classList.remove('hidden');
                
                // Afficher le skeleton de chargement
                document.getElementById('messagesLoading').classList.remove('hidden');
                document.getElementById('messagesContainer').classList.add('hidden');
                document.getElementById('noMessages').classList.add('hidden');
                
                // Charger les détails de la conversation
                await loadConversationDetails(conversationId);
                
                // Charger les messages
                await loadMessages(conversationId);
                
                // Marquer comme lu
                await markAsRead(conversationId);
                
                // Cacher la liste des conversations sur mobile
                if (window.innerWidth < 768) {
                    document.querySelector('.conversation-sidebar').classList.add('hidden');
                }
                
            } catch (error) {
                console.error('Erreur lors de la sélection de la conversation:', error);
                showToast('Erreur lors du chargement de la conversation', 'error');
            }
        }
        
        async function loadConversationDetails(conversationId) {
            try {
                const response = await fetch(`${API_BASE_URL}?action=get_conversation_details&conversation_id=${conversationId}`);
                const data = await response.json();
                
                if (data.success) {
                    const conversation = data.conversation;
                    
                    // Mettre à jour l'en-tête du chat
                    document.getElementById('chatTitle').textContent = conversation.name || 'Conversation';
                    
                    // Avatar
                    const chatAvatar = document.getElementById('chatAvatar');
                    let avatarContent = '';
                    if (conversation.type === 'group') {
                        avatarContent = `
                            <div class="w-full h-full rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white">
                                <i class="fas fa-users"></i>
                            </div>
                        `;
                    } else {
                        const otherUser = conversation.participants?.find(p => p.id != CURRENT_USER_ID);
                        if (otherUser && otherUser.avatar) {
                            avatarContent = `
                                <img src="../${otherUser.avatar}" alt="${otherUser.first_name}" class="w-full h-full rounded-full object-cover">
                            `;
                        } else {
                            const initials = conversation.name ? conversation.name.charAt(0).toUpperCase() : '?';
                            avatarContent = initials;
                        }
                    }
                    chatAvatar.innerHTML = avatarContent;
                    
                    // Statut
                    let statusText = '';
                    let statusClass = 'status-offline';
                    
                    if (conversation.type === 'group') {
                        statusText = `${conversation.participant_count || 0} membres`;
                        statusClass = 'status-online';
                    } else {
                        // Pour les conversations privées, trouver l'autre utilisateur
                        const otherUser = conversation.participants?.find(p => p.id != CURRENT_USER_ID);
                        if (otherUser) {
                            statusText = otherUser.online_status === 'online' ? 'En ligne' :
                                        `Vu ${formatTime(otherUser.last_seen)}`;
                            statusClass = `status-${otherUser.online_status}`;
                            document.getElementById('chatTitle').textContent = `${otherUser.first_name} ${otherUser.last_name}`;
                        }
                    }
                    
                    document.getElementById('chatSubtitle').innerHTML = `
                        <span class="w-2 h-2 ${statusClass.replace('status-', 'bg-')} rounded-full mr-2 inline-block"></span>
                        ${statusText}
                    `;
                    
                    document.getElementById('chatStatus').className = `status-indicator ${statusClass}`;
                }
            } catch (error) {
                console.error('Erreur lors du chargement des détails:', error);
            }
        }
        
        // ==================== MESSAGES ====================
        
        async function loadMessages(conversationId, loadMore = false) {
            try {
                const scrollContainer = document.getElementById('chatScrollContainer');
                const loadMoreBtn = document.getElementById('loadMoreBtn');
                let previousScrollHeight = 0;

                if (!conversationId) return;

                if (!loadMore) {
                    messages = [];
                    lastMessageId = 0;
                    document.getElementById('messagesContainer').innerHTML = '';
                } else {
                    if (scrollContainer) previousScrollHeight = scrollContainer.scrollHeight;
                }

                const response = await fetch(`${API_BASE_URL}?action=get_messages&conversation_id=${conversationId}`);
                const data = await response.json();

                if (data.success) {
                    if (loadMore) {
                        messages = [...data.messages, ...messages];
                    } else {
                        messages = data.messages;
                    }

                    await renderMessages();

                    // Show/hide loadMore button if backend indicates more, otherwise guess by batch size
                    if (loadMoreBtn) {
                        if (data.has_more || (data.messages && data.messages.length >= 20)) {
                            loadMoreBtn.classList.remove('hidden');
                        } else {
                            loadMoreBtn.classList.add('hidden');
                        }
                    }

                    // Preserve scroll when loading older messages
                    if (loadMore && scrollContainer) {
                        const newHeight = scrollContainer.scrollHeight;
                        scrollContainer.scrollTop = newHeight - previousScrollHeight;
                    }

                    if (!loadMore) {
                        scrollToBottom();
                        lastMessageId = messages.length > 0 ? messages[messages.length - 1].id : 0;
                    }
                }
            } catch (error) {
                console.error('Erreur lors du chargement des messages:', error);
                showToast('Erreur lors du chargement des messages', 'error');
            }
        }
        
        async function renderMessages() {
            const container = document.getElementById('messagesContainer');
            const loading = document.getElementById('messagesLoading');
            const noMessages = document.getElementById('noMessages');
            
            container.innerHTML = '';
            
            if (messages.length === 0) {
                loading.classList.add('hidden');
                noMessages.classList.remove('hidden');
                container.classList.add('hidden');
                return;
            }
            
            loading.classList.add('hidden');
            noMessages.classList.add('hidden');
            container.classList.remove('hidden');
            
            // Grouper les messages par date
            const groupedMessages = groupMessagesByDate(messages);
            
            Object.entries(groupedMessages).forEach(([date, dateMessages]) => {
                // Ajouter le séparateur de date
                const dateSeparator = document.createElement('div');
                dateSeparator.className = 'date-separator';
                dateSeparator.innerHTML = `<span>${formatMessageDate(date)}</span>`;
                container.appendChild(dateSeparator);
                
                // Ajouter les messages de cette date
                dateMessages.forEach((message, index) => {
                    const messageElement = createMessageElement(message, index);
                    container.appendChild(messageElement);
                });
            });
            
            // Initialiser le scroll après le rendu
            setTimeout(() => {
                scrollToBottom();
                initChatScroll();
            }, 100);
        }
        
        function groupMessagesByDate(messages) {
            const groups = {};
            
            messages.forEach(message => {
                const date = new Date(message.created_at).toDateString();
                if (!groups[date]) {
                    groups[date] = [];
                }
                groups[date].push(message);
            });
            
            return groups;
        }
        
        function formatMessageDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffTime = Math.abs(now - date);
            const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 0) {
                return "Aujourd'hui";
            } else if (diffDays === 1) {
                return 'Hier';
            } else if (diffDays < 7) {
                return date.toLocaleDateString('fr-FR', { weekday: 'long' });
            } else {
                return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long' });
            }
        }
        
        // Retourne l'URL complète du fichier en tenant compte du chemin stocké
        function getFileUrl(filePath) {
            if (!filePath) return '';
            // Si c'est déjà une URL complète
            if (filePath.startsWith('http://') || filePath.startsWith('https://')) return filePath;
            // Si le chemin contient le dossier uploads déjà, éviter la double concaténation
            if (filePath.startsWith(UPLOADS_BASE_URL)) return filePath;
            return `${UPLOADS_BASE_URL}${filePath}`;
        }
        
        function createMessageElement(message, index) {
            const isCurrentUser = message.sender_id == CURRENT_USER_ID;
            const isSystem = message.message_type === 'system';
            const isFirstInGroup = index === 0 || messages[index - 1].sender_id !== message.sender_id;
            
            if (isSystem) {
                const div = document.createElement('div');
                div.className = 'flex justify-center my-4';
                div.innerHTML = `
                    <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/10 dark:from-blue-500/5 dark:to-purple-500/5 text-gray-600 dark:text-gray-400 text-sm px-4 py-2.5 rounded-full max-w-xs text-center border border-blue-200/50 dark:border-blue-800/50">
                        ${message.content}
                    </div>
                `;
                return div;
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `flex items-start space-x-3 ${isCurrentUser ? 'justify-end' : ''} message-transition`;
            
            // Avatar (seulement pour le premier message du groupe)
            let avatarHtml = '';
            if (!isCurrentUser && isFirstInGroup) {
                if (message.sender_avatar) {
                    avatarHtml = `
                        <div class="avatar-container">
                            <img src="${PROFILE_IMAGES_BASE_URL}${message.sender_avatar}" 
                                 alt="${message.sender_name}"
                                 class="avatar-image">
                        </div>
                    `;
                } else {
                    const initials = message.sender_name ? message.sender_name.charAt(0).toUpperCase() : '?';
                    avatarHtml = `
                        <div class="avatar-container">
                            <div class="avatar-initials bg-gradient-to-br from-blue-500 to-blue-600 text-white">
                                ${initials}
                            </div>
                        </div>
                    `;
                }
            } else if (isCurrentUser && isFirstInGroup) {
                if (CURRENT_USER_AVATAR) {
                    avatarHtml = `
                        <div class="avatar-container">
                            <img src="${CURRENT_USER_AVATAR}" 
                                 alt="Vous"
                                 class="avatar-image">
                        </div>
                    `;
                } else {
                    const initials = CURRENT_USER_NAME ? CURRENT_USER_NAME.charAt(0).toUpperCase() : 'Y';
                    avatarHtml = `
                        <div class="avatar-container">
                            <div class="avatar-initials bg-gradient-to-br from-green-500 to-green-600 text-white">
                                ${initials}
                            </div>
                        </div>
                    `;
                }
            } else {
                // Espace vide pour garder l'alignement
                avatarHtml = '<div class="w-10"></div>';
            }
            
            // Contenu du message
            let contentHtml = '';
            let messageContent = message.content || '';
            
            // Traiter les mentions
            messageContent = messageContent.replace(/@(\w+)/g, '<span class="mention">@$1</span>');
            
            // Gérer les sauts de ligne
            messageContent = messageContent.replace(/\n/g, '<br>');
            
            // Gérer les URLs
            messageContent = messageContent.replace(
                /(https?:\/\/[^\s]+)/g,
                '<a href="$1" target="_blank" class="text-blue-500 hover:text-blue-600 underline">$1</a>'
            );
            
            switch (message.message_type) {
                case 'image':
                    const imageUrl = getFileUrl(message.file_path);
                    contentHtml = `
                        <div class="message-bubble ${isCurrentUser ? 'sent' : 'received'} max-w-[100%] p-0 overflow-hidden">
                            <div class="p-3">
                                ${messageContent ? `<div class="message-content mb-2">${messageContent}</div>` : ''}
                            </div>
                            ${imageUrl ? `
                                <img src="${imageUrl}"
                                     alt="Image"
                                     class="max-w-xs md:max-w-md w-full cursor-pointer transition-transform hover:scale-105"
                                     onclick="previewFile('${message.file_path}', '${message.file_name}', 'image')">
                            ` : ''}
                        </div>
                    `;
                    break;
                    
                case 'file':
                    const fileIcon = getFileIcon(message.file_type);
                    const fileUrl = getFileUrl(message.file_path) || '#';
                    contentHtml = `
                        <div class="message-bubble ${isCurrentUser ? 'sent' : 'received'} p-4">
                            ${messageContent ? `<div class="message-content mb-3">${messageContent}</div>` : ''}
                            <div class="flex items-center space-x-3 p-3 bg-gradient-to-r from-blue-500/10 to-blue-600/10 dark:from-blue-500/5 dark:to-blue-600/5 rounded-xl cursor-pointer transition-all hover:from-blue-500/20 hover:to-blue-600/20"
                                 onclick="${fileUrl !== '#' ? `previewFile('${message.file_path}', '${message.file_name}', 'file')` : ''}">
                                <i class="${fileIcon} text-2xl ${isCurrentUser ? 'text-blue-200' : 'text-blue-500'}"></i>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold truncate">${message.file_name || 'Fichier'}</p>
                                    <p class="text-sm opacity-75">${formatFileSize(message.file_size)}</p>
                                </div>
                                <a href="${fileUrl}" ${fileUrl !== '#' ? 'download' : ''} 
                                   class="p-2 rounded-lg hover:bg-white/20 transition-colors">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'audio':
                    const audioUrl = getFileUrl(message.file_path);
                    contentHtml = `
                        <div class="message-bubble ${isCurrentUser ? 'sent' : 'received'} max-w-[100%] p-3">
                            ${messageContent ? `<div class="message-content mb-2">${messageContent}</div>` : ''}
                            <div class="mt-2 flex items-center space-x-3">
                                <button onclick="${audioUrl ? `playVoiceMessage('${message.file_path}')` : ''}" 
                                        class="w-10 h-10 rounded-full ${isCurrentUser ? 'bg-blue-600' : 'bg-gray-200 dark:bg-gray-700'} flex items-center justify-center hover:opacity-90 transition-opacity ${!audioUrl ? 'opacity-50 cursor-not-allowed' : ''}">
                                    <i class="fas fa-play ${isCurrentUser ? 'text-white' : 'text-gray-700 dark:text-gray-300'}"></i>
                                </button>
                                <div class="flex-1">
                                    <div class="w-full ${isCurrentUser ? 'bg-blue-400' : 'bg-gray-300 dark:bg-gray-600'} rounded-full h-2">
                                        <div class="bg-white h-2 rounded-full w-0"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'video':
                    const videoUrl = getFileUrl(message.file_path);
                    contentHtml = `
                        <div class="message-bubble ${isCurrentUser ? 'sent' : 'received'} max-w-[100%] p-2">
                            ${videoUrl ? `
                                <video controls class="max-w-xs md:max-w-md rounded-lg cursor-pointer file-preview"
                                       onclick="previewFile('${message.file_path}', '${message.file_name}', 'video')">
                                    <source src="${videoUrl}" type="${message.file_type || 'video/mp4'}">
                                </video>
                            ` : '<div class="max-w-xs md:max-w-md rounded-lg bg-gray-200 dark:bg-gray-700 h-48 flex items-center justify-center">Vidéo non disponible</div>'}
                            ${messageContent ? `<p class="mt-2 ${isCurrentUser ? 'text-white' : 'text-gray-800 dark:text-white'}">${messageContent}</p>` : ''}
                        </div>
                    `;
                    break;
                    
                default:
                  contentHtml = `
    <div class="message-bubble ${isCurrentUser ? 'sent' : 'received'} p-4 rounded-xl max-w-[100%] flex  break-words">
        
        <!-- Contenu du message -->
        <div class="message-content text-sm leading-relaxed break-words">
            ${messageContent}
        </div>

        <!-- Indicateur "modifié" -->
        ${message.is_edited ? `
            <div class="text-xs opacity-70 mt-1 flex items-center gap-1">
                <i class="fas fa-edit"></i>
                <span>modifié</span>
            </div>
        ` : ''}
        
    </div>
`;

            }
            
            // Timestamp
            const messageTime = message.created_at ? new Date(message.created_at).toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            }) : '';
            
            // Statut de lecture
            let readStatus = '';
            if (isCurrentUser) {
                readStatus = message.is_read ? 
                    '<i class="fas fa-check-double text-blue-400 ml-2"></i>' :
                    '<i class="fas fa-check text-purple-400 ml-2"></i>';
            }
            
            messageDiv.innerHTML = `
                ${!isCurrentUser ? avatarHtml : ''}
                
                <div class="flex flex-col ${isCurrentUser ? 'items-end' : 'items-start'} max-w-[70%]">
                    ${!isCurrentUser && isFirstInGroup ? `
                        <span class="text-xs font-medium text-purple-600 dark:text-gray-400 mb-1 ml-1">
                            ${message.sender_name || 'Utilisateur'}
                        </span>
                    ` : ''}
                    
                    <div class="relative group">
                        ${contentHtml}
                        <div class="flex items-center justify-end mt-1.5">
                            <span class="text-xs text-blue-400 opacity-75">${messageTime}</span>
                            ${readStatus}
                        </div>
                    </div>
                </div>
                
                ${isCurrentUser ? avatarHtml : ''}
            `;
            
            // Ajouter une animation pour les nouveaux messages
            messageDiv.classList.add('animate-slideInUp');
            messageDiv.classList.add('message-highlight');
            
            // Menu contextuel
            if (!isSystem) {
                messageDiv.addEventListener('contextmenu', function(e) {
                    e.preventDefault();
                    showContextMenu(e, message);
                });
            }
            
            return messageDiv;
        }
        
        async function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const content = messageInput.value.trim();
            const fileInput = document.getElementById('fileInput');
            
            if (!content && !fileInput.files[0]) {
                showToast('Veuillez entrer un message ou sélectionner un fichier', 'warning');
                return;
            }
            
            if (!currentConversation) {
                showToast('Veuillez sélectionner une conversation', 'warning');
                return;
            }
            
            try {
                let messageType = 'text';
                let fileData = null;
                
                // Gérer l'upload de fichier
                if (fileInput.files[0]) {
                    const file = fileInput.files[0];
                    messageType = getMessageTypeFromFile(file.type);
                    
                    const formData = new FormData();
                    formData.append('action', 'upload_file');
                    formData.append('file', file);
                    formData.append('conversation_id', currentConversation);
                    
                    const uploadResponse = await fetch(API_BASE_URL, {
                        method: 'POST',
                        body: formData
                    });
                    
                    const uploadData = await uploadResponse.json();
                    
                    if (uploadData.success) {
                        fileData = {
                            path: uploadData.file_path,
                            name: file.name,
                            size: file.size,
                            type: file.type
                        };
                    } else {
                        showToast('Erreur lors de l\'upload du fichier', 'error');
                        return;
                    }
                }
                
                // Envoyer le message
                const response = await fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'send_message',
                        conversation_id: currentConversation,
                        content: content,
                        message_type: messageType,
                        file_data: fileData
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Réinitialiser l'input
                    messageInput.value = '';
                    messageInput.style.height = 'auto';
                    fileInput.value = '';
                    clearFilePreview();
                    
                    // Recharger les messages
                    await loadMessages(currentConversation);
                    
                    // Recharger les conversations pour mettre à jour le dernier message
                    await loadConversations();
                    
                    // Envoyer un signal d'arrêt de frappe via WebSocket
                    if (websocket && websocket.readyState === WebSocket.OPEN) {
                        websocket.send(JSON.stringify({
                            type: 'typing_stop',
                            conversation_id: currentConversation,
                            user_id: CURRENT_USER_ID
                        }));
                    }
                    
                    // Focus sur l'input
                    messageInput.focus();
                } else {
                    showToast('Erreur lors de l\'envoi du message', 'error');
                }
            } catch (error) {
                console.error('Erreur lors de l\'envoi du message:', error);
                showToast('Erreur de connexion', 'error');
            }
        }
        
        // ==================== RECHERCHE ====================
        
        async function searchConversations(searchTerm) {
            try {
                const response = await fetch(`${API_BASE_URL}?action=search_conversations&search=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();
                
                if (data.success) {
                    conversations = data.conversations;
                    renderConversations();
                }
            } catch (error) {
                console.error('Erreur lors de la recherche:', error);
            }
        }
        
        async function searchUsers(searchTerm) {
            try {
                const response = await fetch(`${API_BASE_URL}?action=search_users&search=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();
                
                if (data.success) {
                    renderUserSearchResults(data.users);
                    
                    // Afficher le bouton "Créer un groupe" si plusieurs utilisateurs sont trouvés
                    if (data.users.length > 1) {
                        document.getElementById('createGroupSection').classList.remove('hidden');
                    } else {
                        document.getElementById('createGroupSection').classList.add('hidden');
                    }
                }
            } catch (error) {
                console.error('Erreur lors de la recherche d\'utilisateurs:', error);
            }
        }
        
        function renderUserSearchResults(users) {
            const container = document.getElementById('userSearchResults');
            container.innerHTML = '';
            
            if (users.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400">Aucun utilisateur trouvé</p>
                    </div>
                `;
                return;
            }
            
            users.forEach(user => {
                const userElement = createUserSearchElement(user);
                container.appendChild(userElement);
            });

            // Fallback: toggle createGroupSection based on rendered results
            const createGroupSection = document.getElementById('createGroupSection');
            if (createGroupSection) {
                if (users && users.length > 1) {
                    createGroupSection.classList.remove('hidden');
                    createGroupSection.style.display = '';
                } else {
                    createGroupSection.classList.add('hidden');
                    createGroupSection.style.display = 'none';
                }
            }
        }
        
        function createUserSearchElement(user) {
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-3 p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg cursor-pointer transition-colors';
            div.dataset.userId = user.id;
            
            const avatar = user.avatar ? 
                `<img src="${PROFILE_IMAGES_BASE_URL}${user.avatar}" alt="${user.first_name}" class="w-10 h-10 rounded-full object-cover">` :
                `<div class="w-10 h-10 rounded-full  text-purple-600 bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                    ${user.first_name ? user.first_name.charAt(0).toUpperCase() : '?'}
                </div>`;
            
            const statusClass = user.online_status === 'online' ? 'status-online' :
                              user.online_status === 'away' ? 'status-away' :
                              user.online_status === 'busy' ? 'status-busy' : 'status-offline';
            
            div.innerHTML = `
                <div class="relative">
                    ${avatar}
                    <div class="status-indicator ${statusClass}"></div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-purple-800 dark:text-white">${user.first_name} ${user.last_name}</h4>
                    <p class="text-sm text-purple-600 dark:text-gray-400">
                        ${user.role === 'mentor' ? '👨‍🏫 Mentor' : '🎓 Étudiant'}
                        ${user.university ? ` • ${user.university}` : ''}
                    </p>
                </div>
                <button onclick="startPrivateConversation(${user.id})" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold transition-colors">
                    Message
                </button>
            `;
            
            return div;
        }
        
        async function startPrivateConversation(userId) {
            try {
                const response = await fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'start_conversation',
                        participant_id: userId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    hideNewConversationModal();
                    await selectConversation(data.conversation_id);
                    showToast('Conversation démarrée', 'success');
                } else {
                    showToast('Erreur lors de la création de la conversation', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showToast('Erreur de connexion', 'error');
            }
        }
        
        // ==================== GROUPES ====================
        
        async function searchUsersForGroup(searchTerm) {
            try {
                const response = await fetch(`${API_BASE_URL}?action=search_users&search=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();
                
                if (data.success) {
                    renderGroupUserSearchResults(data.users);
                }
            } catch (error) {
                console.error('Erreur lors de la recherche d\'utilisateurs:', error);
            }
        }
        
        function renderGroupUserSearchResults(users) {
            const container = document.getElementById('groupUserSearchResults');
            container.innerHTML = '';
            
            users.forEach(user => {
                const userElement = createGroupUserElement(user);
                container.appendChild(userElement);
            });
        }
        
        function createGroupUserElement(user) {
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-3 p-3 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg cursor-pointer transition-colors';
            div.dataset.userId = user.id;
            
            const isSelected = selectedUsers.has(user.id);
            
            const avatar = user.avatar ? 
                `<img src="${PROFILE_IMAGES_BASE_URL}${user.avatar}" alt="${user.first_name}" class="w-10 h-10 rounded-full object-cover">` :
                `<div class="w-10 h-10  rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                    ${user.first_name ? user.first_name.charAt(0).toUpperCase() : '?'}
                </div>`;
            
            div.innerHTML = `
                <div class="relative">
                    ${avatar}
                    <div class="status-indicator ${user.online_status === 'online' ? 'status-online' : 'status-offline'}"></div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-purple-800 dark:text-white">${user.first_name} ${user.last_name}</h4>
                    <p class="text-sm text-purle-600 dark:text-gray-400">
                        ${user.role === 'mentor' ? '👨‍🏫 Mentor' : '🎓 Étudiant'}
                    </p>
                </div>
                <button onclick="toggleGroupUser(${user.id})" class="w-8 h-8 rounded-full border-2 ${isSelected ? 'bg-blue-500 border-blue-500' : 'border-gray-300 dark:border-gray-600'} flex items-center justify-center">
                    ${isSelected ? '<i class="fas fa-check text-white text-xs"></i>' : ''}
                </button>
            `;
            
            return div;
        }
        
        function toggleGroupUser(userId) {
            if (selectedUsers.has(userId)) {
                selectedUsers.delete(userId);
            } else {
                selectedUsers.add(userId);
            }
            
            updateSelectedParticipants();
            // Re-render avec les utilisateurs déjà chargés
            renderGroupUserSearchResults([...selectedUsers].map(id => ({id, first_name: 'Utilisateur', last_name: id})));
        }
        
        function updateSelectedParticipants() {
            const container = document.getElementById('selectedParticipants');
            
            if (selectedUsers.size === 0) {
                container.innerHTML = `
                    <p class="text-gray-500 dark:text-gray-400 text-sm w-full text-center py-2">
                        Aucun participant sélectionné
                    </p>
                `;
                return;
            }
            
            container.innerHTML = '';
            
            selectedUsers.forEach(userId => {
                const badge = document.createElement('div');
                badge.className = 'inline-flex items-center bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm px-3 py-1 rounded-full';
                badge.innerHTML = `
                    <span>Utilisateur ${userId}</span>
                    <button onclick="removeGroupUser(${userId})" class="ml-2 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                `;
                container.appendChild(badge);
            });
        }
        
        function removeGroupUser(userId) {
            selectedUsers.delete(userId);
            updateSelectedParticipants();
        }
        
        async function createGroup(e) {
            e.preventDefault();
            
            const groupName = document.getElementById('groupName').value.trim();
            
            if (!groupName) {
                showToast('Veuillez donner un nom au groupe', 'warning');
                return;
            }
            
            if (selectedUsers.size === 0) {
                showToast('Veuillez sélectionner au moins un participant', 'warning');
                return;
            }
            
            try {
                const response = await fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'create_group',
                        group_name: groupName,
                        participant_ids: Array.from(selectedUsers),
                        initial_message: document.getElementById('groupWelcomeMessage').value.trim()
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    hideCreateGroupModal();
                    await selectConversation(data.conversation_id);
                    showToast('Groupe créé avec succès', 'success');
                    
                    // Réinitialiser
                    selectedUsers.clear();
                    document.getElementById('groupName').value = '';
                    document.getElementById('groupWelcomeMessage').value = '';
                    updateSelectedParticipants();
                } else {
                    showToast('Erreur lors de la création du groupe', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showToast('Erreur de connexion', 'error');
            }
        }
        
        // ==================== FICHIERS ====================
        
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            // Vérifier la taille (max 50MB)
            if (file.size > 50 * 1024 * 1024) {
                showToast('Le fichier est trop volumineux (max 50MB)', 'error');
                return;
            }
            
            // Afficher la prévisualisation
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            document.getElementById('filePreview').classList.remove('hidden');
        }
        
        function clearFilePreview() {
            document.getElementById('fileInput').value = '';
            document.getElementById('filePreview').classList.add('hidden');
        }
        
        function previewFile(filePath, fileName, fileType) {
            const modal = document.getElementById('filePreviewModal');
            const content = document.getElementById('filePreviewContent');
            const downloadBtn = document.getElementById('downloadFileBtn');
            
            let previewHtml = '';
            
            const url = getFileUrl(filePath);
            switch (fileType) {
                case 'image':
                    previewHtml = `
                        <img src="${url}"
                             alt="${fileName}"
                             class="max-w-full max-h-[70vh] rounded-lg object-contain">
                    `;
                    break;

                case 'video':
                    previewHtml = `
                        <video controls class="max-w-full max-h-[70vh] rounded-lg">
                            <source src="${url}" type="video/mp4">
                        </video>
                    `;
                    break;

                case 'pdf':
                    previewHtml = `
                        <iframe src="${url}"
                                class="w-full h-[70vh] rounded-lg"
                                frameborder="0"></iframe>
                    `;
                    break;
                    
                default:
                    previewHtml = `
                        <div class="text-center">
                            <i class="fas fa-file text-blue-500 text-6xl mb-4"></i>
                            <h4 class="text-xl font-semibold mb-2">${fileName}</h4>
                            <p class="text-gray-600 dark:text-gray-400">
                                Ce fichier ne peut pas être prévisualisé
                            </p>
                        </div>
                    `;
            }
            
            content.innerHTML = previewHtml;
            downloadBtn.href = getFileUrl(filePath);
            downloadBtn.download = fileName;
            modal.classList.remove('hidden');
        }
        
        function hideFilePreview() {
            document.getElementById('filePreviewModal').classList.add('hidden');
        }
        
        // ==================== MESSAGES VOCAUX ====================
        
        async function toggleVoiceRecorder() {
            const voiceRecorder = document.getElementById('voiceRecorder');
            
            if (voiceRecorder.style.display === 'block') {
                voiceRecorder.style.display = 'none';
                if (recording) stopRecording();
            } else {
                voiceRecorder.style.display = 'block';
                
                // Positionner l'enregistreur
                const input = document.getElementById('messageInput');
                const rect = input.getBoundingClientRect();
                voiceRecorder.style.bottom = `${window.innerHeight - rect.top + 10}px`;
                voiceRecorder.style.left = `${rect.left}px`;
                
                await startRecording();
            }
        }
        
        async function startRecording() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showToast('Microphone non disponible', 'error');
                return;
            }
            
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];
                
                mediaRecorder.ondataavailable = (event) => {
                    if (event.data.size > 0) {
                        audioChunks.push(event.data);
                    }
                };
                
                mediaRecorder.onstop = async () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    
                    // Upload du fichier audio
                    const formData = new FormData();
                    formData.append('action', 'upload_file');
                    formData.append('file', audioBlob, `voice_${Date.now()}.webm`);
                    formData.append('conversation_id', currentConversation);
                    
                    const response = await fetch(API_BASE_URL, {
                        method: 'POST',
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Envoyer le message vocal
                        await fetch(API_BASE_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                action: 'send_message',
                                conversation_id: currentConversation,
                                content: 'Message vocal',
                                message_type: 'audio',
                                file_data: {
                                    path: data.file_path,
                                    name: `voice_${Date.now()}.webm`,
                                    size: audioBlob.size,
                                    type: 'audio/webm'
                                }
                            })
                        });
                        
                        // Recharger les messages
                        await loadMessages(currentConversation);
                    }
                };
                
                mediaRecorder.start();
                recording = true;
                recordingTime = 0;
                
                // Démarrer le timer
                recordingTimer = setInterval(() => {
                    recordingTime++;
                    const minutes = Math.floor(recordingTime / 60);
                    const seconds = recordingTime % 60;
                    document.getElementById('recordingTime').textContent =
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                    
                    // Arrêt automatique après 5 minutes
                    if (recordingTime >= 300) {
                        stopRecording();
                    }
                }, 1000);
                
            } catch (error) {
                console.error('Erreur lors de l\'enregistrement:', error);
                showToast('Erreur lors de l\'enregistrement', 'error');
            }
        }
        
        function stopRecording() {
            if (mediaRecorder && recording) {
                mediaRecorder.stop();
                recording = false;
                clearInterval(recordingTimer);
                document.getElementById('voiceRecorder').style.display = 'none';
                
                // Arrêter tous les tracks du stream
                mediaRecorder.stream?.getTracks().forEach(track => track.stop());
            }
        }
        
        function cancelRecording() {
            if (mediaRecorder && recording) {
                mediaRecorder.stop();
                recording = false;
                clearInterval(recordingTimer);
                document.getElementById('voiceRecorder').style.display = 'none';
                
                // Arrêter tous les tracks du stream
                mediaRecorder.stream?.getTracks().forEach(track => track.stop());
            }
        }
        
        function playVoiceMessage(filePath) {
            if (!filePath) {
                showToast('Fichier audio non disponible', 'error');
                return;
            }
            
            if (currentAudio) {
                currentAudio.pause();
                currentAudio = null;
            }
            const audioUrl = getFileUrl(filePath);
            currentAudio = new Audio(audioUrl);
            isPlaying = true;
            
            currentAudio.onplay = () => {
                document.getElementById('voiceMessagePlayer').classList.remove('hidden');
                document.getElementById('voicePlayBtn').innerHTML = '<i class="fas fa-pause"></i>';
            };
            
            currentAudio.ontimeupdate = () => {
                const progress = (currentAudio.currentTime / currentAudio.duration) * 100;
                document.getElementById('voiceProgress').style.width = `${progress}%`;
                
                const currentTime = Math.floor(currentAudio.currentTime);
                const minutes = Math.floor(currentTime / 60);
                const seconds = currentTime % 60;
                document.getElementById('voiceDuration').textContent =
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            };
            
            currentAudio.onended = () => {
                isPlaying = false;
                document.getElementById('voicePlayBtn').innerHTML = '<i class="fas fa-play"></i>';
                document.getElementById('voiceProgress').style.width = '0%';
            };
            
            currentAudio.play();
        }
        
        function toggleVoicePlayback() {
            if (!currentAudio) return;
            
            if (isPlaying) {
                currentAudio.pause();
                isPlaying = false;
                document.getElementById('voicePlayBtn').innerHTML = '<i class="fas fa-play"></i>';
            } else {
                currentAudio.play();
                isPlaying = true;
                document.getElementById('voicePlayBtn').innerHTML = '<i class="fas fa-pause"></i>';
            }
        }
        
        function closeVoicePlayer() {
            if (currentAudio) {
                currentAudio.pause();
                currentAudio = null;
            }
            isPlaying = false;
            document.getElementById('voiceMessagePlayer').classList.add('hidden');
        }
        
        // ==================== ÉMOJIS ====================
        
        function toggleEmojiPicker() {
            const emojiPicker = document.getElementById('emojiPicker');
            
            if (emojiPicker.style.display === 'block') {
                emojiPicker.style.display = 'none';
            } else {
                emojiPicker.style.display = 'block';
                
                // Positionner le sélecteur d'emoji
                const input = document.getElementById('messageInput');
                const rect = input.getBoundingClientRect();
                emojiPicker.style.bottom = `${window.innerHeight - rect.top + 10}px`;
                emojiPicker.style.right = `${window.innerWidth - rect.right}px`;
            }
        }
        
        function searchEmojis() {
            const searchTerm = document.getElementById('emojiSearch').value.toLowerCase();
            const categories = document.getElementById('emojiCategories');
            
            categories.innerHTML = '';
            
            EMOJI_CATEGORIES.forEach(category => {
                const filteredEmojis = EMOJIS[category].filter(emoji => 
                    emoji.toLowerCase().includes(searchTerm)
                );
                
                if (filteredEmojis.length > 0) {
                    const categoryDiv = document.createElement('div');
                    categoryDiv.className = 'space-y-2';
                    
                    const categoryTitle = document.createElement('h4');
                    categoryTitle.className = 'font-semibold text-gray-700 dark:text-gray-300 text-sm mb-1';
                    categoryTitle.textContent = category;
                    categoryDiv.appendChild(categoryTitle);
                    
                    const emojiGrid = document.createElement('div');
                    emojiGrid.className = 'grid grid-cols-8 gap-1';
                    
                    filteredEmojis.forEach(emoji => {
                        const emojiBtn = document.createElement('button');
                        emojiBtn.className = 'text-xl hover:bg-gray-100 dark:hover:bg-gray-700 rounded p-1 transition-colors';
                        emojiBtn.textContent = emoji;
                        emojiBtn.title = emoji;
                        emojiBtn.addEventListener('click', function() {
                            insertEmoji(emoji);
                        });
                        emojiGrid.appendChild(emojiBtn);
                    });
                    
                    categoryDiv.appendChild(emojiGrid);
                    categories.appendChild(categoryDiv);
                }
            });
        }
        
        function insertEmoji(emoji) {
            const messageInput = document.getElementById('messageInput');
            const start = messageInput.selectionStart;
            const end = messageInput.selectionEnd;
            messageInput.value = messageInput.value.substring(0, start) + emoji + messageInput.value.substring(end);
            messageInput.focus();
            messageInput.setSelectionRange(start + emoji.length, start + emoji.length);
            document.getElementById('emojiPicker').style.display = 'none';
            
            // Ajuster la hauteur
            messageInput.style.height = 'auto';
            messageInput.style.height = Math.min(messageInput.scrollHeight, 120) + 'px';
        }
        
        // ==================== MENU CONTEXTUEL ====================
        
        function showContextMenu(event, message) {
            event.preventDefault();
            
            const contextMenu = document.getElementById('contextMenu');
            contextMenu.style.left = `${event.pageX}px`;
            contextMenu.style.top = `${event.pageY}px`;
            contextMenu.classList.remove('hidden');
            
            selectedMessage = message;
        }
        
        function copyMessage() {
            if (selectedMessage && selectedMessage.content) {
                navigator.clipboard.writeText(selectedMessage.content)
                    .then(() => {
                        showToast('Message copié', 'success');
                    })
                    .catch(err => {
                        console.error('Erreur lors de la copie:', err);
                        showToast('Erreur lors de la copie', 'error');
                    });
            }
            
            document.getElementById('contextMenu').classList.add('hidden');
        }
        
        async function editMessage() {
            if (!selectedMessage) return;
            
            const newContent = prompt('Modifier le message:', selectedMessage.content);
            if (newContent !== null && newContent.trim() !== '' && newContent !== selectedMessage.content) {
                try {
                    const response = await fetch(API_BASE_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            action: 'edit_message',
                            message_id: selectedMessage.id,
                            content: newContent.trim()
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        showToast('Message modifié', 'success');
                        await loadMessages(currentConversation);
                    } else {
                        showToast('Erreur lors de la modification', 'error');
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    showToast('Erreur de connexion', 'error');
                }
            }
            
            document.getElementById('contextMenu').classList.add('hidden');
        }
        
        async function deleteMessage() {
            if (!selectedMessage || !confirm('Voulez-vous vraiment supprimer ce message ?')) {
                document.getElementById('contextMenu').classList.add('hidden');
                return;
            }
            
            try {
                const response = await fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'delete_message',
                        message_id: selectedMessage.id
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast('Message supprimé', 'success');
                    await loadMessages(currentConversation);
                } else {
                    showToast('Erreur lors de la suppression', 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showToast('Erreur de connexion', 'error');
            }
            
            document.getElementById('contextMenu').classList.add('hidden');
        }
        
        // ==================== INFORMATIONS CONVERSATION ====================
        
        async function showConversationInfo() {
            if (!currentConversation) return;
            
            try {
                const response = await fetch(`${API_BASE_URL}?action=get_conversation_details&conversation_id=${currentConversation}`);
                const data = await response.json();
                
                if (data.success) {
                    const conversation = data.conversation;
                    const content = document.getElementById('conversationInfoContent');
                    
                    let infoHtml = '';
                    
                    if (conversation.type === 'group') {
                        infoHtml = `
                            <div class="space-y-4">
                                <div class="text-center">
                                    <div class="w-20 h-20 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white text-2xl font-semibold mx-auto mb-3">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h4 class="text-xl font-bold mb-1">${conversation.name}</h4>
                                    <p class="text-gray-600 dark:text-gray-400">Groupe • ${conversation.participant_count || 0} membres</p>
                                    ${conversation.subject ? `<p class="text-gray-600 dark:text-gray-400 mt-1">${conversation.subject}</p>` : ''}
                                </div>
                                
                                <div>
                                    <h5 class="font-semibold mb-2">Participants</h5>
                                    <div class="space-y-2 max-h-60 overflow-y-auto custom-scrollbar">
                                        ${conversation.participants?.map(p => `
                                            <div class="flex items-center space-x-3 p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
                                                ${p.avatar ? `
                                                    <img src="${PROFILE_IMAGES_BASE_URL}${p.avatar}" alt="${p.first_name}" class="w-10 h-10 rounded-full object-cover">
                                                ` : `
                                                    <div class="w-10 h-10 rounded-full  bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold">
                                                        ${p.first_name ? p.first_name.charAt(0).toUpperCase() : '?'}
                                                    </div>
                                                `}
                                                <div>
                                                    <p class="font-medium">${p.first_name} ${p.last_name}</p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">${p.role === 'mentor' ? 'Mentor' : 'Étudiant'}</p>
                                                </div>
                                            </div>
                                        `).join('') || 'Aucun participant'}
                                    </div>
                                </div>
                                
                                <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <button onclick="leaveGroup()" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg transition-colors">
                                        Quitter le groupe
                                    </button>
                                </div>
                            </div>
                        `;
                    } else {
                        const otherUser = conversation.participants?.find(p => p.id != CURRENT_USER_ID);
                        
                        infoHtml = `
                            <div class="space-y-4">
                                <div class="text-center">
                                    ${otherUser?.avatar ? `
                                        <img src="${PROFILE_IMAGES_BASE_URL}${otherUser.avatar}" alt="${otherUser.first_name}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3">
                                    ` : `
                                        <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-semibold mx-auto mb-3">
                                            ${otherUser?.first_name ? otherUser.first_name.charAt(0).toUpperCase() : '?'}
                                        </div>
                                    `}
                                    <h4 class="text-xl font-bold mb-1">${otherUser?.first_name} ${otherUser?.last_name}</h4>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        ${otherUser?.role === 'mentor' ? '👨‍🏫 Mentor' : '🎓 Étudiant'}
                                        ${otherUser?.university ? ` • ${otherUser.university}` : ''}
                                    </p>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Statut</p>
                                        <p class="text-lg font-bold ${otherUser?.online_status === 'online' ? 'text-green-500' : 'text-gray-500'}">
                                            ${otherUser?.online_status === 'online' ? 'En ligne' : 'Hors ligne'}
                                        </p>
                                    </div>
                                    <div class="text-center p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Messages</p>
                                        <p class="text-lg font-bold">${conversation.message_count || 0}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    
                    content.innerHTML = infoHtml;
                    document.getElementById('conversationInfoModal').classList.remove('hidden');
                }
            } catch (error) {
                console.error('Erreur lors du chargement des informations:', error);
                showToast('Erreur lors du chargement des informations', 'error');
            }
        }
        
        function hideConversationInfo() {
            document.getElementById('conversationInfoModal').classList.add('hidden');
        }
        
        // ==================== APPELS ====================
        
        function initiateCall(type) {
            if (!currentConversation) {
                showToast('Veuillez sélectionner une conversation', 'warning');
                return;
            }
            
            showToast(`Appel ${type === 'audio' ? 'audio' : 'vidéo'} démarré`, 'info');
            
            // Implémenter la logique d'appel ici
            // Normalement, vous utiliseriez une API comme WebRTC
            console.log(`Démarrage d'un appel ${type} pour la conversation ${currentConversation}`);
        }
        
        // ==================== WEB SOCKET ====================
        
        function connectWebSocket() {
            try {
                const protocol = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
                const wsUrl = `${protocol}//${window.location.hostname}:8080?user_id=${CURRENT_USER_ID}`;
                
                websocket = new WebSocket(wsUrl);
                
                websocket.onopen = () => {
                    console.log('Connecté au serveur WebSocket');
                };
                
                websocket.onmessage = (event) => {
                    try {
                        const data = JSON.parse(event.data);
                        handleWebSocketMessage(data);
                    } catch (error) {
                        console.error('Erreur lors du parsing du message WebSocket:', error);
                    }
                };
                
                websocket.onclose = () => {
                    console.log('Déconnecté du serveur WebSocket');
                    // Tentative de reconnexion après 5 secondes
                    setTimeout(connectWebSocket, 5000);
                };
                
                websocket.onerror = (error) => {
                    console.error('Erreur WebSocket:', error);
                };
            } catch (error) {
                console.error('Erreur lors de la connexion WebSocket:', error);
            }
        }
        
        function handleWebSocketMessage(data) {
            switch (data.type) {
                case 'new_message':
                    if (data.conversation_id == currentConversation) {
                        addNewMessage(data.message);
                    }
                    updateConversationUnreadCount(data.conversation_id, data.unread_count);
                    break;
                    
                case 'typing':
                    if (data.conversation_id == currentConversation && data.user_id != CURRENT_USER_ID) {
                        showTypingIndicator(data.user_id, data.user_name);
                    }
                    break;
                    
                case 'typing_stop':
                    if (data.conversation_id == currentConversation) {
                        hideTypingIndicator(data.user_id);
                    }
                    break;
                    
                case 'user_online':
                    updateUserStatus(data.user_id, true);
                    break;
                    
                case 'user_offline':
                    updateUserStatus(data.user_id, false);
                    break;
                    
                case 'message_read':
                    if (data.conversation_id == currentConversation) {
                        updateMessageReadStatus(data.message_id);
                    }
                    break;
            }
        }
        
        function sendTypingIndicator() {
            if (websocket && websocket.readyState === WebSocket.OPEN && currentConversation) {
                websocket.send(JSON.stringify({
                    type: 'typing',
                    conversation_id: currentConversation,
                    user_id: CURRENT_USER_ID,
                    user_name: CURRENT_USER_NAME
                }));
            }
        }
        
        // ==================== UTILITAIRES ====================
        
        function formatTime(dateString) {
            if (!dateString) return 'Jamais';
            
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);
            
            if (diffMins < 1) return 'À l\'instant';
            if (diffMins < 60) return `Il y a ${diffMins} min`;
            if (diffHours < 24) return `Il y a ${diffHours} h`;
            if (diffDays === 1) return 'Hier';
            if (diffDays < 7) return `Il y a ${diffDays} jours`;
            
            return date.toLocaleDateString('fr-FR', {
                day: 'numeric',
                month: 'short'
            });
        }
        
        function formatFileSize(bytes) {
            if (!bytes || bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }
        
        function getFileIcon(mimeType) {
            if (!mimeType) return 'fas fa-file';
            
            if (mimeType.includes('pdf')) return 'fas fa-file-pdf text-red-500';
            if (mimeType.includes('word') || mimeType.includes('document')) return 'fas fa-file-word text-blue-500';
            if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'fas fa-file-excel text-green-500';
            if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) return 'fas fa-file-powerpoint text-orange-500';
            if (mimeType.includes('image')) return 'fas fa-file-image text-purple-500';
            if (mimeType.includes('audio')) return 'fas fa-file-audio text-yellow-500';
            if (mimeType.includes('video')) return 'fas fa-file-video text-pink-500';
            if (mimeType.includes('zip') || mimeType.includes('compressed')) return 'fas fa-file-archive text-gray-500';
            if (mimeType.includes('text')) return 'fas fa-file-alt text-gray-500';
            return 'fas fa-file text-gray-500';
        }
        
        function getMessageTypeFromFile(mimeType) {
            if (mimeType.includes('image')) return 'image';
            if (mimeType.includes('video')) return 'video';
            if (mimeType.includes('audio')) return 'audio';
            return 'file';
        }
        
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
        
        function scrollToBottom(smooth = false) {
            const container = document.getElementById('chatScrollContainer');
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: smooth ? 'smooth' : 'auto'
                });
            }
        }
        
        async function markAsRead(conversationId) {
            try {
                const resp = await fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'mark_as_read',
                        conversation_id: conversationId
                    })
                });

                const data = await resp.json();
                if (data.success) {
                    // Mettre à jour l'interface via la fonction existante
                    updateConversationUnreadCount(conversationId, 0);
                }
            } catch (error) {
                console.error('Erreur lors du marquage comme lu:', error);
            }
        }
        
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            
            // Supprimer les anciens toasts
            const existingToasts = container.querySelectorAll('.toast');
            existingToasts.forEach(toast => {
                if (toast.style.animation) {
                    toast.remove();
                }
            });
            
            const toast = document.createElement('div');
            toast.className = `toast p-4 rounded-lg shadow-lg animate-slideInRight ${type === 'error' ? 'bg-red-500' : type === 'success' ? 'bg-green-500' : type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'} text-white`;
            toast.innerHTML = `
                <div class="flex items-center space-x-3">
                    <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : type === 'success' ? 'fa-check-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Supprimer après 3 secondes
            setTimeout(() => {
                toast.style.animation = 'fadeOut 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
        
        function showNewConversationModal() {
            document.getElementById('newConversationModal').classList.remove('hidden');
            document.getElementById('userSearchInput').focus();
            searchUsers('');
        }
        
        function hideNewConversationModal() {
            document.getElementById('newConversationModal').classList.add('hidden');
            document.getElementById('userSearchInput').value = '';
            document.getElementById('userSearchResults').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-users text-gray-400 text-4xl mb-3"></i>
                    <p class="text-gray-500 dark:text-gray-400">Commencez à taper pour rechercher des utilisateurs</p>
                </div>
            `;
        }
        
        function showCreateGroupModal() {
            hideNewConversationModal();
            document.getElementById('createGroupModal').classList.remove('hidden');
            document.getElementById('groupUserSearch').focus();
            searchUsersForGroup('');
        }
        
        function hideCreateGroupModal() {
            document.getElementById('createGroupModal').classList.add('hidden');
        }
        
        function hideAllModals() {
            const modals = document.querySelectorAll('[id$="Modal"]');
            modals.forEach(modal => modal.classList.add('hidden'));
            
            document.getElementById('emojiPicker').style.display = 'none';
            document.getElementById('voiceRecorder').style.display = 'none';
            document.getElementById('contextMenu').classList.add('hidden');
        }
        
        function showConversationsOnMobile() {
            document.querySelector('.conversation-sidebar').classList.remove('sidebar-hidden');
            document.getElementById('chatHeader').classList.add('hidden');
            document.getElementById('chatArea').classList.add('hidden');
            document.getElementById('emptyChat').classList.remove('hidden');
        }
        
        function handleResize() {
            if (window.innerWidth >= 768) {
                document.querySelector('.conversation-sidebar').classList.remove('sidebar-hidden');
            }
        }
        
        function startPolling() {
            // Vérifier les nouveaux messages toutes les 10 secondes
            pollingInterval = setInterval(async () => {
                if (currentConversation && lastMessageId > 0) {
                    await checkNewMessages();
                }
            }, 10000);
        }
        
        async function checkNewMessages() {
            try {
                const response = await fetch(`${API_BASE_URL}?action=check_new_messages&conversation_id=${currentConversation}&last_message_id=${lastMessageId}`);
                const data = await response.json();
                
                if (data.success && data.new_messages.length > 0) {
                    data.new_messages.forEach(message => {
                        addNewMessage(message);
                        lastMessageId = Math.max(lastMessageId, message.id);
                    });
                }
            } catch (error) {
                console.error('Erreur lors de la vérification des nouveaux messages:', error);
            }
        }
        
        function addNewMessage(message) {
            const container = document.getElementById('messagesContainer');
            const noMessages = document.getElementById('noMessages');
            
            if (container.classList.contains('hidden')) {
                container.classList.remove('hidden');
                noMessages.classList.add('hidden');
            }
            
            const messageElement = createMessageElement(message, messages.length);
            container.appendChild(messageElement);
            
            // Vérifier si on a besoin d'un nouveau séparateur de date
            const lastMessage = messages[messages.length - 1];
            if (lastMessage) {
                const lastDate = new Date(lastMessage.created_at).toDateString();
                const newDate = new Date(message.created_at).toDateString();
                
                if (lastDate !== newDate) {
                    const dateSeparator = document.createElement('div');
                    dateSeparator.className = 'date-separator';
                    dateSeparator.innerHTML = `<span>${formatMessageDate(newDate)}</span>`;
                    container.appendChild(dateSeparator);
                }
            }
            
            messages.push(message);
            
            // Scroll seulement si l'utilisateur est en bas
            const scrollContainer = document.getElementById('chatScrollContainer');
            if (scrollContainer) {
                const scrollBottom = scrollContainer.scrollHeight - scrollContainer.scrollTop - scrollContainer.clientHeight;
                if (scrollBottom < 200) {
                    scrollToBottom(true);
                }
            }
        }
        
        function updateConversationUnreadCount(conversationId, unreadCount) {
            // Mettre à jour le badge dans la liste des conversations
            const conversationItem = document.querySelector(`[data-conversation-id="${conversationId}"]`);
            if (conversationItem) {
                let badge = conversationItem.querySelector('.absolute');
                
                if (unreadCount > 0) {
                    if (!badge) {
                        badge = document.createElement('span');
                        badge.className = 'absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold';
                        conversationItem.querySelector('.relative').appendChild(badge);
                    }
                    badge.textContent = unreadCount;
                } else if (badge) {
                    badge.remove();
                }
            }
        }
        
        function showTypingIndicator(userId, userName) {
            typingUsers.add({ id: userId, name: userName });
            
            const indicator = document.getElementById('typingIndicator');
            const names = Array.from(typingUsers).map(u => u.name).join(', ');
            
            indicator.innerHTML = `
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-full bg-gray-300 dark:bg-gray-700"></div>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl rounded-tl-none p-3 shadow-sm">
                        <div class="typing-indicator">
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                            <div class="typing-dot"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">${names} est en train d'écrire...</p>
                    </div>
                </div>
            `;
            
            indicator.classList.remove('hidden');
            
            // Cacher après 3 secondes
            setTimeout(() => {
                hideTypingIndicator(userId);
            }, 3000);
        }
        
        function hideTypingIndicator(userId) {
            typingUsers.forEach(user => {
                if (user.id === userId) {
                    typingUsers.delete(user);
                }
            });
            
            if (typingUsers.size === 0) {
                document.getElementById('typingIndicator').classList.add('hidden');
            } else {
                showTypingIndicator(null, null); // Mettre à jour avec les utilisateurs restants
            }
        }
        
        function updateUserStatus(userId, isOnline) {
            // Mettre à jour dans la liste des conversations
            document.querySelectorAll(`[data-user-id="${userId}"]`).forEach(item => {
                const statusIndicator = item.querySelector('.status-indicator');
                if (statusIndicator) {
                    statusIndicator.className = `status-indicator ${isOnline ? 'status-online' : 'status-offline'}`;
                }
            });
        }
        
        function updateMessageReadStatus(messageId) {
            // Mettre à jour le statut de lecture dans l'interface
            document.querySelectorAll(`[data-message-id="${messageId}"]`).forEach(message => {
                const checkIcon = message.querySelector('.fa-check');
                if (checkIcon) {
                    checkIcon.className = 'fas fa-check-double text-blue-500 text-xs';
                }
            });
        }
        
        function checkUnreadMessages() {
            // Vérifier les messages non lus toutes les 30 secondes
            setInterval(async () => {
                if (!currentConversation) {
                    await loadConversations();
                }
            }, 30000);
        }
        
        // ==================== FONCTIONS GLOBALES ====================
        
        // Exposer les fonctions nécessaires globalement
        window.previewFile = previewFile;
        window.playVoiceMessage = playVoiceMessage;
        window.startPrivateConversation = startPrivateConversation;
        window.toggleGroupUser = toggleGroupUser;
        window.removeGroupUser = removeGroupUser;
        window.leaveGroup = function() {
            if (!currentConversation) return;
            
            if (confirm('Voulez-vous vraiment quitter ce groupe ?')) {
                fetch(API_BASE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'leave_group',
                        conversation_id: currentConversation
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Vous avez quitté le groupe', 'success');
                        loadConversations();
                        showConversationsOnMobile();
                        hideConversationInfo();
                    } else {
                        showToast('Erreur lors de la sortie du groupe', 'error');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showToast('Erreur de connexion', 'error');
                });
            }
        };
    </script>

    <!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/j7of7tnmt0uwcmfth6jon60jab4nomirpjqfbkjz5qmexdb2/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>


</body>
</html>