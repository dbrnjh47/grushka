<?php
ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// https://api.telegram.org/botXXXXXXXXXXXXXXXXXXXXXXX/getUpdates
define('TOKEN', '6276508264:AAGnHGwf8P_-wxeBOFFK7l7aEfhVt3PMwTo');
define('CHAT_ID', '-1001950094463');

$method = 'sendMessage';
if(!isset($_POST['phone']))
{
 return;
}

$data =  array(
    'Телефон: ' => $_POST['phone'],
);

if (isset($_POST['name'])) {
    $data["Имя: "] = $_POST['name'];
}


$txt = "Уведомление! %0A%0A";

if (isset($_POST['title'])) {
    $txt = $_POST['title']."%0A%0A";
}
foreach ($data as $key => $value) {
    $txt .= "<b>" . $key . "</b> " . $value . "%0A";
};

$sendToTelegram = fopen("https://api.telegram.org/bot".TOKEN."/sendMessage?chat_id=".CHAT_ID."&parse_mode=html&text={$txt}","r");

// $ch = curl_init('https://api.telegram.org/bot' . TOKEN . '/' . $method);
// curl_setopt($ch, CURLOPT_POST, 1);
// curl_setopt($ch, CURLOPT_HEADER, 0);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
// curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

// $resukt = curl_exec($ch);
// curl_close($ch);
