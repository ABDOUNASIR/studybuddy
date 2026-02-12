<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_GET['session_id'])) {
    die("Accès non autorisé.");
}
$bookingId = (int)$_GET['session_id'];
$myUserId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salle de Classe - StudyBuddy</title>
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jitsi -->
    <script src='https://meet.jit.si/external_api.js'></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Fabric.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            font-family: 'Inter', system-ui, sans-serif;
        }

        /* Header amélioré */
        #header {
            background: linear-gradient(to bottom, #1e293b, #111827);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            height: 4rem;
        }

        /* Vidéo + Whiteboard */
        #video-area {
            position: relative;
            background: #000;
            flex: 1;
            overflow: hidden;
        }

        #whiteboard-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            z-index: 50;
            display: none;
            flex-direction: column;
        }

        /* Whiteboard toolbar compact */
        .wb-toolbar {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 6px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            gap: 5px;
            z-index: 60;
            border: 1px solid #e2e8f0;
            min-width: 40px;
        }

        .wb-toolbar button {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .wb-toolbar button:hover {
            background: #e2e8f0;
            transform: translateY(-1px);
        }

        .wb-toolbar button.active {
            background: #3b82f6;
            color: white;
            border-color: #2563eb;
        }

        .color-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin: 2px;
        }

        .wb-canvas-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        #wb-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100% !important;
            height: 100% !important;
            cursor: crosshair;
        }

        /* Sidebar */
        #sidebar-area {
            background: linear-gradient(to left, #1e293b, #111827);
            border-left: 1px solid #334155;
            box-shadow: -8px 0 20px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 380px;
            min-width: 0;
        }

        .tab-btn {
            padding: 12px 16px;
            color: #94a3b8;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
            font-size: 0.9rem;
        }

        .tab-btn:hover {
            background: #334155;
            color: #e2e8f0;
        }

        .tab-btn.active {
            color: #60a5fa;
            background: #1e40af0f;
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #60a5fa;
            border-radius: 3px 3px 0 0;
        }

        /* Chat amélioré */
        #chat-content {
            flex: 1;
            overflow-y: auto;
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: #0f172a;
        }

        .msg {
            max-width: 90%;
            padding: 6px 10px;
            border-radius: 14px;
            font-size: 0.85rem;
            line-height: 1.3;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .msg.me {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .msg.other {
            background: #1e293b;
            color: #e2e8f0;
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            border: 1px solid #334155;
        }

        .msg .sender {
            font-size: 0.7rem;
            opacity: 0.9;
            margin-bottom: 2px;
            font-weight: 600;
            display: block;
        }

        .msg .time {
            font-size: 0.65rem;
            opacity: 0.7;
            margin-top: 2px;
            display: block;
            text-align: right;
        }

        /* Images dans le chat */
        .chat-image {
            max-width: 160px;
            max-height: 160px;
            border-radius: 6px;
            margin-top: 4px;
            cursor: pointer;
            transition: transform 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .chat-image:hover {
            transform: scale(1.02);
        }

        /* Modal pour images */
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .image-modal img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Indicateur de nouveaux messages */
        .new-messages-indicator {
            position: absolute;
            bottom: 70px;
            right: 15px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 5px 10px;
            border-radius: 14px;
            font-size: 0.75rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            animation: pulse 2s infinite;
            display: none;
            z-index: 10;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(59, 130, 246, 0); }
            100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }

        /* Scrollbar améliorée */
        #chat-content::-webkit-scrollbar {
            width: 6px;
        }

        #chat-content::-webkit-scrollbar-track {
            background: transparent;
        }

        #chat-content::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }

        #chat-content::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Fichiers */
        .file-item {
            background: #1e293b;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #334155;
            transition: all 0.2s;
        }

        .file-item:hover {
            background: #334155;
        }

        /* Zone d'upload */
        .upload-zone {
            border: 2px dashed #475569;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #1e293b;
            margin-top: 10px;
            font-size: 0.85rem;
        }

        .upload-zone:hover {
            border-color: #3b82f6;
            background: #1e293b;
        }

        .upload-zone.dragover {
            border-color: #3b82f6;
            background: #1e293b;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            #sidebar-area {
                max-width: 320px;
            }
            
            .tab-btn {
                padding: 10px 14px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 768px) {
            #main-container {
                flex-direction: column;
            }
            
            #sidebar-area {
                max-width: 100%;
                height: 40vh;
                min-height: 300px;
                border-left: none;
                border-top: 1px solid #334155;
                box-shadow: 0 -8px 20px rgba(0, 0, 0, 0.3);
            }
            
            #video-area {
                height: 60vh;
            }
            
            #header {
                height: 3.5rem;
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            #roomTitle {
                max-width: 200px;
                font-size: 0.9rem;
            }
            
            #timer {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }
            
            .wb-toolbar {
                top: 5px;
                left: 5px;
                padding: 4px;
                gap: 3px;
            }
            
            .wb-toolbar button {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
            
            .chat-image {
                max-width: 120px;
                max-height: 120px;
            }
        }

        @media (max-width: 480px) {
            #header {
                padding: 0.5rem;
                height: 3rem;
            }
            
            #header h1 {
                font-size: 0.8rem;
                max-width: 150px;
            }
            
            #timer {
                display: none;
            }
            
            .tab-btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }
            
            .tab-btn i {
                font-size: 0.9rem;
            }
            
            #chat-content {
                padding: 8px 12px;
            }
            
            .msg {
                font-size: 0.8rem;
                padding: 5px 8px;
            }
            
            .msg .sender {
                font-size: 0.65rem;
            }
            
            .msg .time {
                font-size: 0.6rem;
            }
            
            .file-item {
                padding: 8px;
                font-size: 0.85rem;
            }
            
            .upload-zone {
                padding: 12px;
                font-size: 0.8rem;
            }
            
            #chatForm {
                padding: 12px;
            }
            
            #chatInput {
                padding: 8px 12px;
                font-size: 0.9rem;
            }
            
            button[onclick="toggleWhiteboard()"] span,
            button[onclick="quitSession()"] span {
                display: none;
            }
            
            button[onclick="toggleWhiteboard()"],
            button[onclick="quitSession()"] {
                padding: 0.5rem 0.75rem;
                font-size: 0.8rem;
            }
            
            .new-messages-indicator {
                bottom: 60px;
                right: 10px;
                padding: 4px 8px;
                font-size: 0.7rem;
            }
        }

        @media (max-height: 600px) {
            #header {
                height: 3rem;
            }
            
            #video-area {
                height: 55vh;
            }
            
            #sidebar-area {
                height: 45vh;
                min-height: 250px;
            }
            
            .tab-btn {
                padding: 8px 12px;
            }
        }

        /* Mode paysage mobile */
        @media (max-height: 480px) and (orientation: landscape) {
            #main-container {
                flex-direction: row;
            }
            
            #video-area {
                height: 100vh;
            }
            
            #sidebar-area {
                height: 100vh;
                max-width: 300px;
            }
            
            #header {
                height: 3rem;
            }
        }

        /* Utilitaires responsive */
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body>

    <!-- Modal pour les images -->
    <div id="imageModal" class="image-modal">
        <div class="close-modal" onclick="closeImageModal()">&times;</div>
        <img id="modalImage" src="" alt="Image agrandie">
    </div>

    <!-- Header -->
    <div id="header" class="flex items-center justify-between px-4 sm:px-6 text-white shadow-lg">
        <div class="flex items-center gap-2 sm:gap-4 overflow-hidden">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-2 h-2 sm:w-3 sm:h-3 bg-red-500 rounded-full animate-pulse"></div>
                <span class="text-xs sm:text-sm font-medium text-gray-300">En direct</span>
            </div>
            <h1 class="text-base sm:text-lg md:text-xl font-bold truncate max-w-xs sm:max-w-md" id="roomTitle">Connexion en cours...</h1>
            <div class="text-xs sm:text-sm font-mono bg-gray-800/70 px-2 py-1 sm:px-3 sm:py-1.5 rounded-lg hidden sm:block" id="timer">00:00:00</div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <button onclick="toggleWhiteboard()" class="bg-gray-700 hover:bg-gray-600 px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg transition flex items-center gap-1 sm:gap-2 text-xs sm:text-sm font-medium">
                <i class="fas fa-pen text-sm sm:text-base"></i>
                <span class="hidden sm:inline">Tableau</span>
            </button>
            <button onclick="quitSession()" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 sm:px-5 sm:py-2 rounded-lg font-bold transition flex items-center gap-1 sm:gap-2 text-xs sm:text-sm">
                <i class="fas fa-sign-out-alt text-sm sm:text-base"></i>
                <span class="hidden sm:inline">Quitter</span>
            </button>
        </div>
    </div>

    <!-- Main Container -->
    <div id="main-container" class="flex flex-1 overflow-hidden flex-col md:flex-row">

        <!-- Zone Vidéo + Whiteboard -->
        <div id="video-area" class="flex-1 relative h-60vh md:h-auto">
            <div id="jitsi-meet" class="w-full h-full"></div>

            <!-- Whiteboard Overlay -->
            <div id="whiteboard-container">
                <div class="wb-canvas-container">
                    <canvas id="wb-canvas"></canvas>
                </div>
                <div class="wb-toolbar">
                    <button onclick="setTool('pencil')" id="tool-pencil" class="active" title="Crayon">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button onclick="setTool('eraser')" id="tool-eraser" title="Gomme">
                        <i class="fas fa-eraser"></i>
                    </button>
                    <div class="h-px bg-gray-300 my-1"></div>
                    <button onclick="wbSetColor('#000000')" title="Noir" style="color: #000000">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button onclick="wbSetColor('#ef4444')" title="Rouge" style="color: #ef4444">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button onclick="wbSetColor('#3b82f6')" title="Bleu" style="color: #3b82f6">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button onclick="wbSetColor('#10b981')" title="Vert" style="color: #10b981">
                        <i class="fas fa-pen"></i>
                    </button>
                    <div class="h-px bg-gray-300 my-1"></div>
                    <button onclick="changeBrushSize(-1)" title="Pinceau plus fin">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button onclick="changeBrushSize(1)" title="Pinceau plus épais">
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="h-px bg-gray-300 my-1"></div>
                    <button onclick="undoAction()" title="Annuler">
                        <i class="fas fa-undo"></i>
                    </button>
                    <button onclick="redoAction()" title="Rétablir">
                        <i class="fas fa-redo"></i>
                    </button>
                    <button onclick="wbClear()" title="Effacer tout">
                        <i class="fas fa-trash"></i>
                    </button>
                    <div class="h-px bg-gray-300 my-1"></div>
                    <button onclick="toggleWhiteboard()" title="Fermer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div id="sidebar-area" class="flex flex-col">

            <!-- Tabs -->
            <div class="flex border-b border-gray-700">
                <button class="tab-btn active flex-1 flex items-center justify-center gap-1 sm:gap-2" onclick="switchTab('chat')">
                    <i class="fas fa-comments text-sm sm:text-base"></i>
                    <span class="truncate">Chat</span>
                    <span id="unread-count" class="bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 sm:px-2 hidden">0</span>
                </button>
                <button class="tab-btn flex-1 flex items-center justify-center gap-1 sm:gap-2" onclick="switchTab('files')">
                    <i class="fas fa-folder text-sm sm:text-base"></i>
                    <span class="truncate">Fichiers</span>
                </button>
            </div>

            <!-- Chat Tab -->
            <div id="tab-chat" class="flex flex-col flex-1 min-h-0">
                <div id="chat-content" class="flex-1 overflow-y-auto"></div>
                <div id="new-messages" class="new-messages-indicator" onclick="scrollToBottom()">
                    Nouveaux messages ↓
                </div>
                <form id="chatForm" class="p-3 sm:p-4 bg-gray-800/50 border-t border-gray-700">
                    <div class="flex gap-2">
                        <input type="text" id="chatInput" placeholder="Écrire un message..." class="flex-1 px-3 py-2 sm:px-4 sm:py-3 rounded-full bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 text-sm sm:text-base" autocomplete="off">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center transition shadow-lg">
                            <i class="fas fa-paper-plane text-sm sm:text-base"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Files Tab -->
            <div id="tab-files" class="flex flex-col flex-1 min-h-0 hidden p-3 sm:p-4">
                <div id="files-list" class="flex-1 overflow-y-auto"></div>
                
                <div class="upload-zone" onclick="$('#fileInput').click()" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)" ondrop="handleDrop(event)">
                    <i class="fas fa-cloud-upload-alt text-2xl sm:text-3xl text-gray-500 mb-2"></i>
                    <div class="text-xs sm:text-sm text-gray-400">Glissez-déposez des fichiers ici ou cliquez pour sélectionner</div>
                    <div class="text-xs text-gray-500 mt-1">Formats acceptés : images, PDF, documents</div>
                    <input type="file" id="fileInput" class="hidden" multiple>
                </div>
            </div>
        </div>
    </div>

    <script>
        const bookingId = <?php echo $bookingId; ?>;
        const myUserId = <?php echo $myUserId; ?>;
        const apiUrl = '../model/video_api.php';
        
        let roomId = null;
        let jitsiApi = null;
        let canvas = null;
        let isWhiteboardOpen = false;
        let currentTool = 'pencil';
        let history = [];
        let historyIndex = -1;
        let lastMessageId = 0;
        let isScrolledToBottom = true;
        let chatUpdateInProgress = false;
        let lastChatUpdate = 0;
        const CHAT_UPDATE_INTERVAL = 2000; // 2 secondes
        const SCROLL_THRESHOLD = 100; // pixels du bas pour considérer qu'on est en bas

        $(document).ready(function() {
            initSession();
            
            // Configuration du drag & drop
            $('#fileInput').change(function() {
                handleFiles(this.files);
            });

            // Détection du scroll dans le chat
            $('#chat-content').on('scroll', checkScrollPosition);

            // Envoi du message avec Enter
            $('#chatInput').keypress(function(e) {
                if(e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    $('#chatForm').submit();
                }
            });
            
            // Redimensionner le canvas quand la fenêtre change
            $(window).on('resize', updateCanvasSize);
        });

        function initSession() {
            $.post(apiUrl + '?action=join_room', { booking_id: bookingId }, function(res) {
                if(res.error) {
                    alert(res.error);
                    window.location.href = 'student_dashboard';
                    return;
                }

                roomId = res.room_id;
                $('#roomTitle').text(res.subject || 'Session de cours');
                
                initJitsi(res.jitsi_room, res.user_name);
                initWhiteboard();
                startTimers();
                loadChat(true); // Chargement initial

            }, 'json').fail(function() {
                alert("Erreur de connexion au serveur");
                window.location.href = 'student_dashboard';
            });
        }

        function initJitsi(roomName, userName) {
            const domain = 'meet.jit.si';
            const options = {
                roomName: roomName,
                width: '100%',
                height: '100%',
                parentNode: document.querySelector('#jitsi-meet'),
                userInfo: { displayName: userName },
                configOverwrite: { 
                    startWithAudioMuted: true, 
                    startWithVideoMuted: true,
                    prejoinPageEnabled: false,
                    disableDeepLinking: true,
                    constraints: {
                        video: {
                            aspectRatio: 16/9,
                            height: {
                                ideal: 720,
                                max: 720,
                                min: 240
                            }
                        }
                    }
                },
                interfaceConfigOverwrite: {
                    TOOLBAR_BUTTONS: ['microphone', 'camera', 'desktop', 'fullscreen', 'tileview', 'hangup'],
                    SHOW_JITSI_WATERMARK: false,
                    DEFAULT_BACKGROUND: '#000000',
                    MOBILE_APP_PROMO: false,
                    DISABLE_VIDEO_BACKGROUND: true
                }
            };
            jitsiApi = new JitsiMeetExternalAPI(domain, options);
            jitsiApi.addEventListener('videoConferenceLeft', quitSession);
            
            // Ajuster la configuration pour mobile
            if (window.innerWidth < 768) {
                jitsiApi.executeCommand('setTileView', true);
            }
        }

        function initWhiteboard() {
            const container = $('.wb-canvas-container')[0];
            const c = document.getElementById('wb-canvas');
            
            // Fonction de mise à jour de la taille
            window.updateCanvasSize = function() {
                if (!container || !c) return;
                
                const width = container.offsetWidth;
                const height = container.offsetHeight;
                
                // Définir les dimensions du canvas
                c.setAttribute('width', width);
                c.setAttribute('height', height);
                
                // Mettre à jour les dimensions Fabric.js si le canvas existe déjà
                if (canvas) {
                    canvas.setWidth(width);
                    canvas.setHeight(height);
                    canvas.renderAll();
                }
            };

            // Initialiser le canvas Fabric.js
            canvas = new fabric.Canvas('wb-canvas', {
                isDrawingMode: true,
                backgroundColor: '#ffffff',
                preserveObjectStacking: true,
                enableRetinaScaling: true,
                selection: false
            });

            // Configurer le pinceau
            canvas.freeDrawingBrush = new fabric.PencilBrush(canvas);
            canvas.freeDrawingBrush.width = window.innerWidth < 768 ? 2 : 3;
            canvas.freeDrawingBrush.color = "#000000";
            canvas.freeDrawingBrush.shadowBlur = 0;

            // Sauvegarder l'état initial
            saveToHistory();

            // Événements pour la synchronisation
            canvas.on('path:created', function() {
                saveToHistory();
                syncWhiteboard();
            });

            canvas.on('object:modified', function() {
                saveToHistory();
                syncWhiteboard();
            });

            canvas.on('object:removed', function() {
                saveToHistory();
                syncWhiteboard();
            });
            
            // Initialiser la taille
            updateCanvasSize();
            
            // Charger l'état initial du tableau
            loadWhiteboard();
        }

        function setTool(tool) {
            currentTool = tool;
            $('.wb-toolbar button').removeClass('active');
            
            if (tool === 'pencil') {
                canvas.isDrawingMode = true;
                $('#tool-pencil').addClass('active');
            } else if (tool === 'eraser') {
                canvas.isDrawingMode = false;
                $('#tool-eraser').addClass('active');
                canvas.forEachObject(function(obj) {
                    obj.selectable = true;
                });
            }
        }

        function wbSetColor(color) {
            canvas.freeDrawingBrush.color = color;
            setTool('pencil');
        }

        function changeBrushSize(delta) {
            let newSize = canvas.freeDrawingBrush.width + (delta * 2);
            newSize = Math.max(1, Math.min(20, newSize));
            canvas.freeDrawingBrush.width = newSize;
        }

        function saveToHistory() {
            // Limiter l'historique à 50 états
            if (history.length > 50) {
                history.shift();
                if (historyIndex > 0) historyIndex--;
            }
            
            // Sauvegarder l'état actuel
            history.push(JSON.stringify(canvas.toJSON()));
            historyIndex = history.length - 1;
        }

        function undoAction() {
            if (historyIndex > 0) {
                historyIndex--;
                canvas.loadFromJSON(history[historyIndex], function() {
                    canvas.renderAll();
                    syncWhiteboard();
                });
            }
        }

        function redoAction() {
            if (historyIndex < history.length - 1) {
                historyIndex++;
                canvas.loadFromJSON(history[historyIndex], function() {
                    canvas.renderAll();
                    syncWhiteboard();
                });
            }
        }

        function wbClear() {
            if (confirm("Voulez-vous vraiment effacer tout le tableau ?")) {
                canvas.clear();
                saveToHistory();
                syncWhiteboard();
            }
        }

        function syncWhiteboard() {
            const json = JSON.stringify(canvas.toJSON());
            $.post(apiUrl + '?action=update_board', { 
                room_id: roomId, 
                data: json 
            }).fail(function() {
                console.error("Erreur de synchronisation du tableau");
            });
        }

        function toggleWhiteboard() {
            isWhiteboardOpen = !isWhiteboardOpen;
            const container = $('#whiteboard-container');
            
            if (isWhiteboardOpen) {
                container.show();
                // Forcer le redimensionnement
                setTimeout(() => {
                    updateCanvasSize();
                    loadWhiteboard();
                }, 100);
            } else {
                container.hide();
            }
        }

        function loadWhiteboard() {
            if (!isWhiteboardOpen) return;
            
            $.get(apiUrl + '?action=get_board&room_id=' + roomId, function(res) {
                if (res.success && res.data) {
                    try {
                        const serverData = JSON.parse(res.data);
                        const currentData = JSON.stringify(canvas.toJSON());
                        
                        // Ne charger que si les données sont différentes
                        if (serverData !== currentData) {
                            canvas.loadFromJSON(serverData, function() {
                                canvas.renderAll();
                            });
                        }
                    } catch(e) {
                        console.error("Erreur lors du chargement du tableau:", e);
                    }
                }
            }).fail(function() {
                console.error("Erreur de connexion au serveur");
            });
        }

        // Fonctions pour le chat
        function checkScrollPosition() {
            const container = $('#chat-content');
            const scrollBottom = container[0].scrollHeight - container.scrollTop() - container.outerHeight();
            isScrolledToBottom = scrollBottom <= SCROLL_THRESHOLD;
            
            // Cacher l'indicateur si on scroll vers le bas
            if (isScrolledToBottom) {
                $('#new-messages').hide();
                $('#unread-count').hide();
            }
        }

        function loadChat(initialLoad = false) {
            // Éviter les appels simultanés
            if (chatUpdateInProgress) return;
            
            const now = Date.now();
            if (!initialLoad && now - lastChatUpdate < CHAT_UPDATE_INTERVAL) {
                return;
            }
            
            chatUpdateInProgress = true;
            lastChatUpdate = now;
            
            $.get(apiUrl + '?action=get_chat&room_id=' + roomId + '&last_id=' + lastMessageId, function(res) {
                if (res.success) {
                    const container = $('#chat-content');
                    const wasScrolledToBottom = isScrolledToBottom;
                    
                    // Ajouter seulement les nouveaux messages
                    let newMessagesCount = 0;
                    
                    res.messages.forEach(m => {
                        if (m.id > lastMessageId) {
                            lastMessageId = m.id;
                            addMessageToChat(m);
                            newMessagesCount++;
                        }
                    });
                    
                    // Mettre à jour le compteur de nouveaux messages si on n'est pas en bas
                    if (newMessagesCount > 0 && !wasScrolledToBottom && !initialLoad) {
                        const currentCount = parseInt($('#unread-count').text()) || 0;
                        $('#unread-count').text(currentCount + newMessagesCount).show();
                        $('#new-messages').show();
                    }
                    
                    // Scroll automatique seulement si on était déjà en bas
                    if (wasScrolledToBottom && newMessagesCount > 0) {
                        setTimeout(scrollToBottom, 100);
                    }
                }
                chatUpdateInProgress = false;
            }).fail(function() {
                chatUpdateInProgress = false;
                console.error("Erreur de chargement du chat");
            });
        }

        function addMessageToChat(message) {
            const container = $('#chat-content');
            const isMe = (message.user_id == myUserId);
            
            let content = '';
            
            if (message.message_type === 'file') {
                const fileExt = message.file_name.split('.').pop().toLowerCase();
                const isImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(fileExt);
                
                if (isImage) {
                    content = `
                        <div class="mt-1">
                            <a href="javascript:void(0)" onclick="showImageModal('../${message.file_path}')">
                                <img src="../${message.file_path}" alt="${message.file_name}" class="chat-image">
                            </a>
                            <div class="text-xs mt-1 opacity-70 truncate">${message.file_name}</div>
                        </div>
                    `;
                } else {
                    content = `
                        <div class="flex items-center gap-2 bg-black/30 p-2 rounded-lg mt-1">
                            <i class="fas fa-file text-blue-400"></i>
                            <div class="flex-1 min-w-0">
                                <a href="../${message.file_path}" download class="font-medium text-blue-300 hover:text-blue-200 truncate block">
                                    ${message.file_name}
                                </a>
                                <div class="text-xs opacity-70">
                                    ${formatFileSize(message.file_size)}
                                </div>
                            </div>
                        </div>
                    `;
                }
            } else {
                content = message.message.replace(/\n/g, '<br>');
            }
            
            const time = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            const msgHtml = `
                <div class="msg ${isMe ? 'me' : 'other'}">
                    ${!isMe ? `<span class="sender">${message.first_name}</span>` : ''}
                    ${content}
                    <span class="time">${time}</span>
                </div>
            `;
            
            container.append(msgHtml);
        }

        $('#chatForm').submit(function(e) {
            e.preventDefault();
            const msg = $('#chatInput').val().trim();
            if (!msg) return;
            
            // Désactiver temporairement l'input
            $('#chatInput').prop('disabled', true);
            
            $.post(apiUrl + '?action=send_chat', { 
                room_id: roomId, 
                message: msg 
            }, function() {
                $('#chatInput').val('').prop('disabled', false).focus();
                // Recharger le chat pour voir notre message
                setTimeout(() => loadChat(), 500);
            }).fail(function() {
                $('#chatInput').prop('disabled', false);
                alert("Erreur d'envoi du message");
            });
            
            return false;
        });

        function scrollToBottom() {
            const container = $('#chat-content');
            container.animate({
                scrollTop: container[0].scrollHeight
            }, 300);
            $('#new-messages').hide();
            $('#unread-count').hide();
            isScrolledToBottom = true;
        }

        function showImageModal(src) {
            $('#modalImage').attr('src', src);
            $('#imageModal').fadeIn();
            $('body').css('overflow', 'hidden');
        }

        function closeImageModal() {
            $('#imageModal').fadeOut();
            $('body').css('overflow', '');
        }

        // Gestion des fichiers
        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            $(e.currentTarget).addClass('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            $(e.currentTarget).removeClass('dragover');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            $(e.currentTarget).removeClass('dragover');
            
            if (e.originalEvent.dataTransfer.files.length) {
                handleFiles(e.originalEvent.dataTransfer.files);
            }
        }

        function handleFiles(files) {
            if (!files.length) return;
            
            Array.from(files).forEach(file => {
                if (file.size > 50 * 1024 * 1024) { // 50MB max
                    alert(`Le fichier "${file.name}" dépasse la taille maximale de 50MB`);
                    return;
                }
                
                uploadFile(file);
            });
        }

        function uploadFile(file) {
            const fd = new FormData();
            fd.append('file', file);
            fd.append('room_id', roomId);
            
            $.ajax({
                url: apiUrl + '?action=upload_file',
                type: 'POST',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        // Recharger le chat pour voir le fichier
                        loadChat();
                        switchTab('chat');
                    } else {
                        alert("Erreur lors de l'upload: " + (res.error || 'Erreur inconnue'));
                    }
                },
                error: function() {
                    alert("Erreur de connexion lors de l'upload");
                }
            });
        }

        function loadFiles() {
            $.get(apiUrl + '?action=get_files&room_id=' + roomId, function(res) {
                if (res.success) {
                    const list = $('#files-list').empty();
                    
                    if (res.files.length === 0) {
                        list.html(`
                            <div class="text-center py-6 sm:py-8 text-gray-500 text-sm sm:text-base">
                                <i class="fas fa-folder-open text-2xl sm:text-3xl mb-2"></i>
                                <div>Aucun fichier partagé</div>
                            </div>
                        `);
                        return;
                    }
                    
                    res.files.forEach(f => {
                        list.append(`
                            <div class="file-item">
                                <div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
                                    <i class="fas fa-file text-blue-400 text-sm sm:text-base"></i>
                                    <div class="flex-1 min-w-0">
                                        <div class="font-medium truncate text-sm sm:text-base">${f.file_name}</div>
                                        <div class="text-xs text-gray-400">
                                            ${formatFileSize(f.file_size)} • ${f.first_name}
                                        </div>
                                    </div>
                                </div>
                                <a href="../${f.file_path}" download class="text-blue-400 hover:text-blue-300 ml-2 text-sm sm:text-base">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        `);
                    });
                }
            });
        }

        function formatFileSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(1) + ' MB';
        }

        function switchTab(tab) {
            $('.tab-btn').removeClass('active');
            $(`button[onclick="switchTab('${tab}')"]`).addClass('active');
            
            if (tab === 'chat') {
                $('#tab-chat').show();
                $('#tab-files').hide();
                loadChat();
                $('#unread-count').hide();
                $('#new-messages').hide();
            } else {
                $('#tab-chat').hide();
                $('#tab-files').show();
                loadFiles();
            }
        }

        function startTimers() {
            // Timer de session
            let seconds = 0;
            setInterval(() => {
                seconds++;
                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const secs = seconds % 60;
                $('#timer').text(
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
                );
            }, 1000);

            // Actualisation périodique du chat
            setInterval(() => loadChat(), CHAT_UPDATE_INTERVAL);
            
            // Actualisation périodique du tableau blanc
            setInterval(() => loadWhiteboard(), 3000);
        }

        // Fermeture de session
        window.quitSession = function() {
            if (confirm("Voulez-vous vraiment quitter la session ?")) {
                if (jitsiApi) {
                    jitsiApi.dispose();
                }
                window.location.href = 'student_dashboard';
            }
        };

        // Fermer le modal avec Escape
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });
        
        // Gérer le redimensionnement de la fenêtre
        $(window).on('resize', function() {
            // Forcer le redimensionnement du whiteboard s'il est ouvert
            if (isWhiteboardOpen) {
                setTimeout(updateCanvasSize, 100);
            }
            
            // Ajuster l'affichage Jitsi pour mobile
            if (jitsiApi && window.innerWidth < 768) {
                jitsiApi.executeCommand('setTileView', true);
            }
        });
    </script>
</body>
</html>