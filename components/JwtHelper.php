<?php
namespace app\components;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    private static $key = 'your_secret_key';

    public static function encode($payload)
    {
        // include expiry
        $payload['exp'] = time() + 3600; 
        return JWT::encode($payload, self::$key, 'HS256');
    }

    public static function decode($jwt)
    {
        // clean Bearer prefix
        if (str_starts_with($jwt, 'Bearer ')) {
            $jwt = trim(str_replace('Bearer ', '', $jwt));
        }

        // handle empty token
        if (empty($jwt)) {
            throw new \Exception('Missing token');
        }

        return JWT::decode($jwt, new Key(self::$key, 'HS256'));
    }
}
