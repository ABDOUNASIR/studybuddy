<?php
// mentor/video-config.php
class VideoConferenceManager {
    private $jitsiDomain = 'meet.jit.si';
    private $apiKey = 'your_jitsi_api_key'; // À configurer en production
    
    public function generateRoom($sessionId, $mentorName, $studentName) {
        // Générer un nom de room unique et sécurisé
        $roomName = 'studybuddy-' . $sessionId . '-' . uniqid();
        $roomPassword = bin2hex(random_bytes(8));
        
        return [
            'room_name' => $roomName,
            'room_password' => $roomPassword,
            'meeting_url' => $this->generateMeetingUrl($roomName, $roomPassword),
            'session_id' => $sessionId
        ];
    }
    
    private function generateMeetingUrl($roomName, $password = '') {
        $baseUrl = "https://{$this->jitsiDomain}/{$roomName}";
        $params = [];
        
        if ($password) {
            $params[] = "config.startWithAudioMuted=true";
            $params[] = "config.startWithVideoMuted=false";
            $params[] = "config.prejoinPageEnabled=false";
        }
        
        // Configuration pour StudyBuddy
        $params[] = "config.disableInviteFunctions=false";
        $params[] = "config.toolbarButtons=['microphone', 'camera', 'hangup', 'profile', 'settings']";
        $params[] = "interfaceConfig.SHOW_JITSI_WATERMARK=false";
        $params[] = "interfaceConfig.SHOW_WATERMARK_FOR_GUESTS=false";
        $params[] = "interfaceConfig.DEFAULT_BACKGROUND='#f0fdf4'";
        
        // Paramètres responsive
        $params[] = "config.resolution=720"; // Optimisé pour mobile/desktop
        $params[] = "config.constraints.video.height.ideal=720";
        $params[] = "config.constraints.video.height.max=1080";
        $params[] = "config.constraints.video.height.min=180";
        $params[] = "config.disableRtx=false";
        $params[] = "config.enableLayerSuspension=true";
        
        if (!empty($params)) {
            $baseUrl .= '?' . implode('&', $params);
        }
        
        return $baseUrl;
    }
    
    public function validateRoomAccess($roomName, $userRole, $sessionData) {
        // Vérifier que l'utilisateur a le droit d'accéder à la room
        if ($userRole === 'mentor' && $sessionData['mentor_id'] == $_SESSION['user_id']) {
            return true;
        }
        
        if ($userRole === 'student' && $sessionData['student_id'] == $_SESSION['user_id']) {
            return true;
        }
        
        return false;
    }
    
    public function getRoomConfig($roomName, $isMobile = false) {
        // Détecter si l'utilisateur est sur mobile
        if (!isset($isMobile)) {
            $isMobile = $this->isMobileDevice();
        }
        
        $baseConfig = [
            'domain' => $this->jitsiDomain,
            'roomName' => $roomName,
            'width' => '100%',
            'height' => $isMobile ? '500' : '700',
            'parentNode' => '#jitsi-container',
            'configOverwrite' => [
                'prejoinPageEnabled' => false,
                'startWithAudioMuted' => true,
                'startWithVideoMuted' => false,
                'disableModeratorIndicator' => false,
                'startScreenSharing' => false,
                'enableEmailInStats' => false,
                'enableWelcomePage' => false,
                'enableClosePage' => false,
                'defaultLanguage' => 'fr',
                'resolution' => $isMobile ? 360 : 720,
                'constraints' => [
                    'video' => [
                        'height' => [
                            'ideal' => $isMobile ? 360 : 720,
                            'max' => 1080,
                            'min' => 180
                        ]
                    ]
                ],
                'enableLayerSuspension' => true,
                'disableRtx' => false,
                'p2p' => [
                    'enabled' => true,
                    'preferH264' => true,
                    'disableH264' => false,
                    'preferredCodec' => 'H264'
                ],
                'videoQuality' => [
                    'persist' => true,
                    'preferredCodec' => 'H264'
                ]
            ],
            'interfaceConfigOverwrite' => [
                'SHOW_JITSI_WATERMARK' => false,
                'SHOW_WATERMARK_FOR_GUESTS' => false,
                'SHOW_BRAND_WATERMARK' => false,
                'BRAND_WATERMARK_LINK' => '',
                'SHOW_POWERED_BY' => false,
                'SHOW_PROMOTIONAL_CLOSE_PAGE' => false,
                'TOOLBAR_BUTTONS' => $this->getToolbarButtons($isMobile),
                'SETTINGS_SECTIONS' => $isMobile ? ['devices', 'language'] : ['devices', 'language', 'moderator', 'profile', 'calendar'],
                'DEFAULT_BACKGROUND' => '#f0fdf4',
                'OPTIMAL_BROWSERS' => ['chrome', 'chromium', 'firefox', 'nwjs', 'electron', 'safari', 'edge'],
                'DEFAULT_REMOTE_DISPLAY_NAME' => 'Étudiant',
                'DEFAULT_LOCAL_DISPLAY_NAME' => 'Moi',
                'APP_NAME' => 'StudyBuddy',
                'LANG_DETECTION' => true,
                'INVITATION_POWERED_BY' => false,
                // Config responsive
                'VERTICAL_FILMSTRIP' => $isMobile ? true : false,
                'FILMSTRIP_MAX_HEIGHT' => $isMobile ? 120 : 200,
                'TILE_VIEW_MAX_COLUMNS' => $isMobile ? 3 : 5,
                'TOOLBAR_TIMEOUT' => $isMobile ? 2000 : 4000,
            ]
        ];
        
        return $baseConfig;
    }
    
    private function getToolbarButtons($isMobile) {
        if ($isMobile) {
            return [
                'microphone', 'camera', 'hangup', 'desktop', 'fullscreen',
                'fodeviceselection', 'profile', 'chat', 'settings', 'raisehand',
                'tileview', 'security', 'videoquality'
            ];
        } else {
            return [
                'microphone', 'camera', 'closedcaptions', 'desktop', 'fullscreen',
                'fodeviceselection', 'hangup', 'profile', 'chat', 'recording',
                'livestreaming', 'etherpad', 'sharedvideo', 'settings', 'raisehand',
                'videoquality', 'filmstrip', 'invite', 'feedback', 'stats', 'shortcuts',
                'tileview', 'videobackgroundblur', 'download', 'help', 'mute-everyone',
                'mute-video-everyone', 'security'
            ];
        }
    }
    
    private function isMobileDevice() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $mobileAgents = [
            'Android', 'webOS', 'iPhone', 'iPad', 'iPod', 
            'BlackBerry', 'Windows Phone', 'Opera Mini', 'IEMobile'
        ];
        
        foreach ($mobileAgents as $agent) {
            if (stripos($userAgent, $agent) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    public function getResponsiveStyles() {
        return "
            <style>
                /* Styles pour le conteneur Jitsi responsive */
                #jitsi-container {
                    width: 100%;
                    max-width: 100%;
                    height: 100vh;
                    max-height: 100vh;
                    position: relative;
                    background: #f0fdf4;
                    border-radius: 12px;
                    overflow: hidden;
                }
                
                @media (max-width: 768px) {
                    #jitsi-container {
                        height: 500px;
                        border-radius: 8px;
                    }
                    
                    .jitsi-iframe {
                        border-radius: 8px !important;
                    }
                }
                
                @media (max-width: 640px) {
                    #jitsi-container {
                        height: 450px;
                    }
                }
                
                @media (max-width: 480px) {
                    #jitsi-container {
                        height: 400px;
                    }
                }
                
                /* Optimisations pour les petits écrans */
                @media (max-width: 768px) {
                    .video-conference-controls {
                        padding: 10px;
                        gap: 8px;
                    }
                    
                    .control-button {
                        width: 40px;
                        height: 40px;
                        font-size: 14px;
                    }
                }
                
                /* Support paysage mobile */
                @media (max-height: 480px) and (orientation: landscape) {
                    #jitsi-container {
                        height: 300px;
                    }
                }
                
                /* Améliorations tactile */
                @media (hover: none) and (pointer: coarse) {
                    .control-button {
                        min-width: 44px;
                        min-height: 44px;
                    }
                    
                    .jitsi-toolbar-button {
                        padding: 12px;
                    }
                }
                
                /* Dark mode support */
                @media (prefers-color-scheme: dark) {
                    #jitsi-container {
                        background: #1f2937;
                    }
                }
            </style>
        ";
    }
    
    public function getDeviceOptimizationTips() {
        return [
            'desktop' => [
                'recommended_browser' => 'Chrome ou Firefox',
                'recommended_resolution' => '720p ou 1080p',
                'bandwidth' => 'Minimum 1 Mbps upload/download'
            ],
            'mobile' => [
                'recommended_browser' => 'Chrome Mobile ou Safari',
                'recommended_resolution' => '360p ou 480p',
                'bandwidth' => 'Minimum 512 Kbps upload/download',
                'tips' => [
                    'Utilisez le WiFi quand possible',
                    'Fermez les applications en arrière-plan',
                    'Activez le mode économie de données si nécessaire'
                ]
            ],
            'tablet' => [
                'recommended_browser' => 'Chrome ou Safari',
                'recommended_resolution' => '480p ou 720p',
                'bandwidth' => 'Minimum 768 Kbps upload/download'
            ]
        ];
    }
}
?>