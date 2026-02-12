<?php
class NotificationSender {
    
    private $appId = "e6ccf1c3-e869-4e5a-8a56-d9378c52bfd3"; // 🔴 Mets ton App ID
    private $apiKey = "os_v2_app_43gpdq7infhfvcsw3e3yyuv72n5pd5cboofuk7ua5i3cnm4jk7wwr5uxkqopatpfxrthvanvxn5ovafmcskw3zmvcwsf2om7owabgta"; // 🔴 Mets ta clé API
    
    /**
     * Envoie une notif à un utilisateur précis
     * @param string $userId L'ID de l'utilisateur (ex: 1, 35)
     * @param string $message Le texte de la notif
     * @param string $url (Optionnel) Lien vers lequel rediriger au clic
     */
    public function sendToUser($userId, $message, $heading = "StudyBuddy", $url = null) {
        $content = array(
            "en" => $message
        );
        
        $headings = array(
            "en" => $heading
        );

        $fields = array(
            'app_id' => $this->appId,
            'include_external_user_ids' => array((string)$userId), // On vise l'ID utilisateur de ta BDD
            'channel_for_external_user_ids' => 'push',
            'data' => array("foo" => "bar"),
            'contents' => $content,
            'headings' => $headings
        );
        
        if ($url) {
            $fields['url'] = $url;
        }

        $fields = json_encode($fields);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ' . $this->apiKey
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
}
?>