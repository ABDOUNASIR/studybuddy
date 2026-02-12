<?php
// websocket/ws_server.php

require_once 'vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

class ChatWebSocket implements MessageComponentInterface {
    protected $clients;
    protected $users;
    
    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->users = [];
    }
    
    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        
        // Récupérer l'ID utilisateur depuis la query string
        $query = $conn->httpRequest->getUri()->getQuery();
        parse_str($query, $params);
        
        if (isset($params['user_id'])) {
            $userId = (int)$params['user_id'];
            $this->users[$userId] = $conn;
            $conn->userId = $userId;
            
            // Notifier que l'utilisateur est en ligne
            $this->broadcastUserStatus($userId, true);
        }
        
        echo "Nouvelle connexion: {$conn->resourceId}\n";
    }
    
    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);
        
        if (!$data) return;
        
        switch ($data['type']) {
            case 'new_message':
                $this->handleNewMessage($from, $data);
                break;
                
            case 'typing':
                $this->handleTyping($from, $data);
                break;
                
            case 'typing_stop':
                $this->handleTypingStop($from, $data);
                break;
        }
    }
    
    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        
        if (isset($conn->userId)) {
            unset($this->users[$conn->userId]);
            
            // Notifier que l'utilisateur est hors ligne
            $this->broadcastUserStatus($conn->userId, false);
        }
        
        echo "Connexion fermée: {$conn->resourceId}\n";
    }
    
    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Erreur: {$e->getMessage()}\n";
        $conn->close();
    }
    
    private function handleNewMessage($from, $data) {
        // Enregistrer le message dans la base de données
        $this->saveMessageToDatabase($data);
        
        // Diffuser le message à tous les participants
        $this->broadcastToConversation($data['conversation_id'], [
            'type' => 'new_message',
            'message' => $data['message'],
            'conversation_id' => $data['conversation_id'],
            'sender_id' => $data['sender_id']
        ]);
    }
    
    private function handleTyping($from, $data) {
        $this->broadcastToConversation($data['conversation_id'], [
            'type' => 'typing',
            'user_id' => $data['user_id'],
            'user_name' => $data['user_name'] ?? 'Utilisateur',
            'conversation_id' => $data['conversation_id']
        ], $data['user_id']);
    }
    
    private function handleTypingStop($from, $data) {
        $this->broadcastToConversation($data['conversation_id'], [
            'type' => 'typing_stop',
            'user_id' => $data['user_id'],
            'conversation_id' => $data['conversation_id']
        ], $data['user_id']);
    }
    
    private function broadcastToConversation($conversationId, $message, $excludeUserId = null) {
        // Récupérer les participants de la conversation
        $participants = $this->getConversationParticipants($conversationId);
        
        foreach ($participants as $userId) {
            if ($userId == $excludeUserId) continue;
            
            if (isset($this->users[$userId])) {
                $this->users[$userId]->send(json_encode($message));
            }
        }
    }
    
    private function broadcastUserStatus($userId, $isOnline) {
        $statusMessage = [
            'type' => $isOnline ? 'user_online' : 'user_offline',
            'user_id' => $userId
        ];
        
        foreach ($this->clients as $client) {
            $client->send(json_encode($statusMessage));
        }
    }
    
    private function saveMessageToDatabase($data) {
        // Implémenter la sauvegarde dans la base de données
        // Utiliser la classe Chat pour enregistrer le message
    }
    
    private function getConversationParticipants($conversationId) {
        // Récupérer les participants depuis la base de données
        // Retourner un tableau d'IDs utilisateur
        return [];
    }
}

// Démarrer le serveur
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ChatWebSocket()
        )
    ),
    8080
);

echo "Serveur WebSocket démarré sur le port 8080\n";
$server->run();