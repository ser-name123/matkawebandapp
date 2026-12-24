<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['paytm'] = [
    'MID' => 'UROjOb73952701106983',
    'MERCHANT_KEY' => 'UROjOb73952701106983',
    'CALLBACK_URL' => 'https://krishnamatka.shop/api/paytm/callback',
    'WEBSITE'   => 'DEFAULT',
    'INIT_URL'  => 'https://securegw.paytm.in/theia/api/v1/initiateTransaction',
    'STATUS_URL'=> 'https://securegw.paytm.in/v3/order/status',
    
];

