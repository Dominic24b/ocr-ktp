<?php
namespace App\Service;

class OcrService
{
    private $apiKey;
    private $apiUrl = 'https://api.ocr.space/parse/image';

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function processImage(string $filePath): array
    {
        $cfile = curl_file_create($filePath);
        $postFields = [
            'apikey' => $this->apiKey,
            'isOverlayRequired' => 'false',
            'file' => $cfile,
            'language' => 'ind' // Set language to Indonesian
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_POSTFIELDS => $postFields,
        ]);

        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            throw new \Exception('Curl error: ' . $error);
        }

        $result = json_decode($response, true);
        if (isset($result['ParsedResults'][0]['ParsedText'])) {
            return [
                'success' => true,
                'text' => $result['ParsedResults'][0]['ParsedText']
            ];
        }

        return [
            'success' => false,
            'message' => 'No text found or an error occurred.'
        ];
    }
}