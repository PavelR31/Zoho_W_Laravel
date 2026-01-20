<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

use App\Http\Controllers\ZohoCreatorController;


Route::get('/zoho/connect', function () {
    $clientId = trim(env('ZOHO_CLIENT_ID'));
    $redirect = trim(env('ZOHO_REDIRECT_URI'));


    if (empty($clientId) || empty($redirect)) {
        return "ERROR: Faltan el CLIENT_ID o la REDIRECT_URI en tu archivo .env";
    }


    $scopes = 'ZohoCreator.report.READ ZohoCreator.report.CREATE ZohoCreator.report.UPDATE ZohoCreator.report.DELETE ZohoCreator.form.CREATE ZohoCreator.form.READ';


    $url = "https://accounts.zoho.com/oauth/v2/auth?" .
        "client_id=" . $clientId .
        "&redirect_uri=" . urlencode($redirect) .
        "&scope=" . urlencode($scopes) .
        "&response_type=code" .
        "&access_type=offline" .
        "&prompt=consent";



    return redirect($url);
});
Route::get('/zoho/callback', function (Request $request) {

    if (!$request->has('code')) {
        return response()->json(['error' => 'No se recibio el codigo', 'full_response' => $request->all()]);
    }


    /** @var \Illuminate\Http\Client\Response $response */
    $response = Http::asForm()->post('https://accounts.zoho.com/oauth/v2/token', [
        'code' => $request->query('code'),
        'client_id' => trim(env('ZOHO_CLIENT_ID')),
        'client_secret' => trim(env('ZOHO_CLIENT_SECRET')),
        'redirect_uri' => trim(env('ZOHO_REDIRECT_URI')),
        'grant_type' => 'authorization_code',
    ]);


    return $response->json();
});

