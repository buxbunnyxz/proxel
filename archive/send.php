<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);
    try {
        // --- SMTP CONFIGURATION ---
        $mail->isSMTP();
        $mail->Host       = 'send.one.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'forms@proxel.ca';
        $mail->Password   = '08800208##';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        
        // --- ENCODING FIX ---
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        // --- RECIPIENTS ---
        $mail->setFrom('forms@proxel.ca', 'Proxel Service');
        $mail->addAddress('service@proxel.ca'); // Updated primary recipient
        $mail->addReplyTo($_POST['email'], $_POST['name']);

        $brand = ($_POST['brand'] === 'Autres') ? $_POST['brand_other'] : $_POST['brand'];

        $mail->isHTML(true);
        $mail->Subject = 'Nouveau formulaire de service - Proxel';
        
        $body = "
            <h3>Contact</h3>
            <b>Nom :</b> " . htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') . "<br>
            <b>Email :</b> " . htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') . "<br>
            <b>Tél :</b> " . htmlspecialchars($_POST['phone'], ENT_QUOTES, 'UTF-8') . "<br>
            <b>Adresse :</b> " . htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8') . "<hr>
            <h3>Produit</h3>
            <b>Marque :</b> " . htmlspecialchars($brand, ENT_QUOTES, 'UTF-8') . "<br>
            <b>Modèle :</b> " . htmlspecialchars($_POST['model_num'], ENT_QUOTES, 'UTF-8') . "<br>
            <b>Série :</b> " . htmlspecialchars($_POST['serial_num'], ENT_QUOTES, 'UTF-8') . "<br>
            <b>Problème :</b><br>" . nl2br(htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8'));

        $mail->Body = $body;

        $mail->send();
        echo json_encode(['status' => 'success', 'message_fr' => 'Envoyé!', 'message_en' => 'Sent!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'danger', 'message_fr' => 'Erreur.', 'message_en' => 'Error.']);
    }
}