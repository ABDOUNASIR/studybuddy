<?php
// test_notif.php
require_once 'model/NotificationSender.php';

// 1. Instancier
$notif = new NotificationSender();

// 2. Envoyer à TOUT LE MONDE (Segments) pour tester
// Cela contourne le problème des IDs utilisateurs pour l'instant
$fields = array(
    'app_id' => "e6ccf1c3-e869-4e5a-8a56-d9378c52bfd3",
    'included_segments' => array('All'), // Envoi à tous les abonnés
    'contents' => array("en" => "Ceci est un test PHP !"),
    'headings' => array("en" => "Test StudyBuddy")
);

$fields = json_encode($fields);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json; charset=utf-8',
    'Authorization: Basic os_v2_app_43gpdq7infhfvcsw3e3yyuv72n5pd5cboofuk7ua5i3cnm4jk7wwr5uxkqopatpfxrthvanvxn5ovafmcskw3zmvcwsf2om7owabgta' // 🔴 REMETTRE LA CLÉ ICI POUR TESTER
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_POST, TRUE);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

$response = curl_exec($ch);
curl_close($ch);

echo "Réponse de OneSignal : <br>";
echo $response;
?>
