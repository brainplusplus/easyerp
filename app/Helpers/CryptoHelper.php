<?php

namespace App\Helpers;

class CryptoHelper
{
    const CIPHER = 'AES-256-CBC';

    public static function encrypt(string $plaintext): string
    {
        $key = self::getKey();
        $iv = random_bytes(openssl_cipher_iv_length(self::CIPHER));
        $ciphertext = openssl_encrypt($plaintext, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);

        return base64_encode($iv . $ciphertext);
    }

    public static function decrypt(string $base64): string
    {
        $key = self::getKey();
        $data = base64_decode($base64);

        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = substr($data, 0, $ivLength);
        $ciphertext = substr($data, $ivLength);

        return openssl_decrypt($ciphertext, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
    }

    protected static function getKey(): string
    {
        $base64Key = config('app.key');

        if (str_starts_with($base64Key, 'base64:')) {
            return base64_decode(substr($base64Key, 7));
        }

        return $base64Key;
    }
}
