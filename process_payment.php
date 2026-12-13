<?php
// Include Composer's autoloader (this automatically loads all required classes)
require 'vendor/autoload.php';

// Now you can use PayPal classes in your code
// Example: Set up PayPal API context with your credentials
$clientId = 'AQWxeqsu4zQWDHwEWPR1YSw3BKMO8IZg3u_WYtVWriz2Rnp0dXKfM6sUf3KTbhqHYYnulRyKIgf_3FO2';
$secretKey = 'ELo0cFGIMhVWkuqE7HtKGe5PBi0QPOnxlHphLVbmM5dfxUJKU272lZhm9NQlCqDUoW9a9p40hLCWQCJR';

$apiContext = new \PayPal\Rest\ApiContext(
    new \PayPal\Auth\OAuthTokenCredential(
        $clientId,
        $secretKey
    )
);

$apiContext->setConfig(
    array(
        'mode' => 'sandbox', // Use 'live' in production
        'http.ConnectionTimeOut' => 30,
        'log.LogEnabled' => true,
        'log.FileName' => 'payPal.log',
        'log.LogLevel' => 'INFO'
    )
);
?>
