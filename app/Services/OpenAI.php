<?php

// app/Services/OpenAI.php

namespace App\Services;

use GuzzleHttp\Client;

class OpenAI
{
    
    // protected $client;
    // protected $apiKey;

    // public function __construct($apiKey)
    // {
    //     $this->client = new Client([
    //         'base_uri' => 'https://api.openai.com',
    //     ]);
    //     $this->apiKey = $apiKey;
    // }

    // public function searchBusinesses($businesses, $query)
    // {
    //     $results = [];

    //     foreach ($businesses as $business) {
    //         // Prepare input for OpenAI
    //         $input = "Search for businesses related to '{$query}' in {$business['search_keyword']} and {$business['services'][0]['service_description']}";

    //         // Call OpenAI API
    //         $response = $this->client->post('/v1/completions', [
    //             'headers' => [
    //                 'Authorization' => 'Bearer ' . $this->apiKey,
    //                 'Content-Type' => 'application/json',
    //             ],
    //             'json' => [
    //                 'model' => 'gpt-3.5-turbo',
    //                 'prompt' => $input,
    //                 'max_tokens' => 50,
    //             ],
    //         ]);

    //         // $data = Http::withHeaders([
    //         //     'Content-Type' => 'application/json',
    //         //     'Authorization' => 'Bearer ' . $key,  //env('OPEN_API_KEY')
    //         // ])
    //         // ->post('https://api.openai.com/v1/chat/completions' , [
    //         //     'model' => "gpt-3.5-turbo",
    //         //     'messages' => [
    //         //         ['role' => 'user', 'content' => 'Get all the locations if given, days if given, all related_categories in singular atleast 10-12 in an array format, the text is: ' . $search],
    //         //     ],
    //         //     'temperature' => 0.5,
    //         //     'max_tokens' => 600,
    //         //     'top_p' => 1.0,
    //         //     'frequency_penalty' => 0.52,
    //         //     'presence_penalty' => 0.5,
    //         //     'stop' => ['11.'],
    //         // ])->json();

    //         // dd($response);

    //         $responseBody = json_decode($response->getBody(), true);
    //         $completion = $responseBody['choices'][0]['text'] ?? '';

    //         // Check if business_name exists in the completion
    //         if (strpos(strtolower($completion), strtolower($business['business_name'])) !== false) {
    //             $results[] = $business['business_name'];
    //         }
    //     }

    //     // Remove duplicate results
    //     $results = array_unique($results);

    //     return $results;
    // }


}
