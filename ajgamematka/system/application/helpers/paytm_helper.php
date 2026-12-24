<?php
function generateSignature($body, $key) {
    return base64_encode(hash_hmac('sha256', $body, $key, true));
}

function verifySignature($body, $key, $signature) {
    return generateSignature($body, $key) === $signature;
}
