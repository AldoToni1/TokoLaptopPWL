<?php

namespace App\Services;

class RajaOngkirService
{
    protected $client;
    protected $apiKey;
    protected $baseUrl;
    protected $origin;

    public function __construct()
    {
        $this->client = \Config\Services::curlrequest();
        $this->apiKey = env('rajaongkir.apiKey');
        $this->baseUrl = env('rajaongkir.baseUrl', 'https://rajaongkir.komerce.id/api/v1');
        $this->origin = env('rajaongkir.origin', '64999');
    }

    public function getDestination(string $keyword, int $limit = 50): array
    {
        $response = $this->client->get($this->baseUrl . '/destination/domestic-destination', [
            'headers' => [
                'Accept' => 'application/json',
                'key' => $this->apiKey,
            ],
            'query' => [
                'search' => $keyword,
                'limit' => $limit,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function getCost(string $destination, int $weight, string $courier = 'jne'): array
    {
        $response = $this->client->post($this->baseUrl . '/calculate/domestic-cost', [
            'headers' => [
                'Accept' => 'application/json',
                'key' => $this->apiKey,
            ],
            'form_params' => [
                'origin' => $this->origin,
                'destination' => $destination,
                'weight' => $weight,
                'courier' => $courier,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }
}
