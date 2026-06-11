<?php

namespace App\Helpers;

use Exception;
use Illuminate\Support\Facades\Log;

class CryptoHelper
{
    /**
     * Encrypt data using AES-256-CBC
     *
     * @param mixed $data
     * @return string
     */
    public static function encrypt($data): string
    {
        $secret = config('app.crypto_secret', 'WALAOE-DRAMA');
        $jsonData = json_encode($data);
        
        // Generate a random IV
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        
        // Encrypt the data
        $encrypted = openssl_encrypt(
            $jsonData,
            'aes-256-cbc',
            hash('sha256', $secret, true),
            0,
            $iv
        );
        
        // Combine IV and encrypted data, then base64 encode
        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt data using AES-256-CBC
     *
     * @param string $encryptedData
     * @return mixed
     */
    public static function decrypt(string $encryptedData)
    {
        try {
            $secret = config('app.crypto_secret', 'WALAOE-DRAMA');
            
            // Decode the base64 data
            $data = base64_decode($encryptedData);
            
            // Extract IV and encrypted data
            $ivLength = openssl_cipher_iv_length('aes-256-cbc');
            $iv = substr($data, 0, $ivLength);
            $encrypted = substr($data, $ivLength);
            
            // Decrypt the data
            $decrypted = openssl_decrypt(
                $encrypted,
                'aes-256-cbc',
                hash('sha256', $secret, true),
                0,
                $iv
            );
            
            return json_decode($decrypted, true);
        } catch (Exception $e) {
            Log::error('Decryption failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create an encrypted JSON response
     *
     * @param mixed $data
     * @param int $status
     * @return \Illuminate\Http\JsonResponse
     */
    public static function encryptedResponse($data, int $status = 200)
    {
        return response()->json([
            'encrypted' => true,
            'data' => self::encrypt($data)
        ], $status);
    }
}
