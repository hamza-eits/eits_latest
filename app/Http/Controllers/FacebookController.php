<?php

namespace App\Http\Controllers;

use Facebook\Facebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Facebook\Exceptions\FacebookSDKException;
use Facebook\Exceptions\FacebookResponseException;

class FacebookController extends Controller
{
    public function getUser()
    {
        // $fb = new Facebook([
        //     'app_id' => env('FACEBOOK_APP_ID'),
        //     'app_secret' => env('FACEBOOK_APP_SECRET'),
        //     'default_graph_version' => 'v22.0',
        // ]);

        try {
            // Fetch the user's profile details
            $response = Http::get( "https://graph.facebook.com/v22.0/me/accounts?access_token=EAAPZA8uG2nZBkBOym8NnN6JQZBvN4J6yjl3Uyw4SkA6QlQizTl8g790Da0Bn21M4BmIC6DISZCPZCWdEh1mZCVaqEYPPzMssXqQ6hENsz2kNn7uZALpBAZCbVAFtJeH5FyR5siXsmDZC35Lnu3LszRobi7X1wjsWolcEMR3BrZAr0G5zEYLjsP1XAJzkUXHVc0OwBx4bxZCNaWbgbxCA0UZD"
            , [
                'access_token' => env('FACEBOOK_ACCESS_TOKEN'),
                'limit' => 50
            ]);   
            // $response = Http::get( "https://graph.facebook.com/100642196419340/subscribed_apps?access_token=EAANZCTWqx6iwBO9BWrFfUWLv4u0l15qmMo3Fp8UsXPHnHCfGlZBwtA58ZBr1FNqKzd8r3V2CwGBiBddSZC0LdZAKqtFQTWAjJaU3358zLZAGi8SD9Nvidfnzw5c78ZBSnEQw3hH9Umu7lxfu8bx6H9tFhULPPlNUXMyd5c6lZApqZAyYVDpNS5Kerd6nuDkcEIxN6UT5zS3WA6yNRTWAZD"
            // , [
            //     'limit' => 50
            // ]);   
            dd($response->json());         
          

        } catch (FacebookResponseException $e) {
            Log::error('Graph returned an error: ' . $e->getMessage());
            dd($e);
            return response()->json(['error' => 'Graph returned an error: ' . $e->getMessage()], 500);
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK returned an error: ' . $e->getMessage());
            return response()->json(['error' => 'Facebook SDK returned an error: ' . $e->getMessage()], 500);
        }
    }

}


