<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ZohoService
{
    private $clientId, $clientSecret, $refreshToken;
    private $owner = "demo7novazys";
    private $app = "punto-de-venta";

    public function __construct()
    {
        $this->clientId = env('ZOHO_CLIENT_ID');
        $this->clientSecret = env('ZOHO_CLIENT_SECRET');
        $this->refreshToken = env('ZOHO_REFRESH_TOKEN');
    }

    public function getAccessToken()
    {
        return Cache::remember('zoho_access_token', 3300, function () {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::asForm()->post("https://accounts.zoho.com/oauth/v2/token", [
                'refresh_token' => $this->refreshToken,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'grant_type' => 'refresh_token',
            ]);
            return $response->json()['access_token'] ?? null;
        });
    }

    // Método para CREAR (POST a Formulario)
    public function post($formName, $data)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->post("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/form/{$formName}", ['data' => $data]);

        return $response->json();
    }


    public function get($reportName)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->get("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/report/{$reportName}");

        return $response->json();
    }


    public function searchByField($reportName, $criteria)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->get("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/report/{$reportName}", [
                'criteria' => $criteria
            ]);

        return $response->json();
    }

    public function getRecord($reportName, $id)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->get("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/report/{$reportName}/{$id}");

        return $response->json();
    }

    // Método para ACTUALIZAR (PATCH a Reporte con ID)
    public function update($reportName, $id, $data)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->patch("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/report/{$reportName}/{$id}", ['data' => $data]);

        return $response->json();
    }

    // Método para ELIMINAR (DELETE a Reporte con ID)
    public function delete($reportName, $id)
    {
        /** @var \Illuminate\Http\Client\Response $response */
        $response = Http::withHeaders(['Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken()])
            ->delete("https://creator.zoho.com/api/v2/{$this->owner}/{$this->app}/report/{$reportName}/{$id}");

        return $response->json();
    }
}