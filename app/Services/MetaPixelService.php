<?php

namespace App\Services;

use App\Models\ConversionEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaPixelService
{
    private $pixelId;
    private $accessToken;
    private $apiVersion;

    public function __construct()
    {
        $this->pixelId = config('services.meta.pixel_id');
        $this->accessToken = config('services.meta.access_token');
        $this->apiVersion = config('services.meta.api_version', 'v18.0');
    }

    public function trackEvent($eventName, $userData = [], $customData = [], $request = null)
    {
        try {
            $eventId = uniqid();
            $eventTime = time();

            // Prepare user data
            $hashedUserData = $this->hashUserData($userData);

            // Prepare event data
            $eventData = [
                'event_name' => $eventName,
                'event_time' => $eventTime,
                'event_id' => $eventId,
                'action_source' => 'website',
                'user_data' => $hashedUserData,
                'custom_data' => $customData
            ];

            // Add source URL if request is available
            if ($request) {
                $eventData['event_source_url'] = $request->fullUrl();
                
                // Add client user agent and IP
                $eventData['user_data']['client_user_agent'] = $request->userAgent();
                $eventData['user_data']['client_ip_address'] = $request->ip();

                // Add Facebook browser and click IDs if available
                if ($request->cookie('_fbp')) {
                    $eventData['user_data']['fbp'] = $request->cookie('_fbp');
                }
                if ($request->get('fbclid')) {
                    $eventData['user_data']['fbc'] = 'fb.1.' . time() . '.' . $request->get('fbclid');
                }
            }

            // Store event locally
            $conversionEvent = ConversionEvent::create([
                'event_name' => $eventName,
                'event_id' => $eventId,
                'pixel_id' => $this->pixelId,
                'user_agent' => $request ? $request->userAgent() : null,
                'ip_address' => $request ? $request->ip() : null,
                'fbp' => $request ? $request->cookie('_fbp') : null,
                'fbc' => $request && $request->get('fbclid') ? 'fb.1.' . time() . '.' . $request->get('fbclid') : null,
                'user_data' => $userData,
                'custom_data' => $customData,
                'source_url' => $request ? $request->fullUrl() : null,
            ]);

            // Send to Meta Conversions API
            $response = $this->sendToMeta([$eventData]);

            // Update local record with Meta response
            $conversionEvent->update([
                'sent_to_meta' => true,
                'meta_response' => $response
            ]);

            return $conversionEvent;

        } catch (\Exception $e) {
            Log::error('Meta Pixel tracking error: ' . $e->getMessage());
            return false;
        }
    }

    private function sendToMeta($events)
    {
        $url = "https://graph.facebook.com/{$this->apiVersion}/{$this->pixelId}/events";

        $data = [
            'data' => $events,
            'access_token' => $this->accessToken,
            'test_event_code' => config('services.meta.test_event_code') // For testing
        ];

        $response = Http::post($url, $data);

        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception('Failed to send event to Meta: ' . $response->body());
    }

    private function hashUserData($userData)
    {
        $hashedData = [];

        // Hash email
        if (isset($userData['email'])) {
            $hashedData['em'] = hash('sha256', strtolower(trim($userData['email'])));
        }

        // Hash phone
        if (isset($userData['phone'])) {
            $phone = preg_replace('/[^0-9]/', '', $userData['phone']);
            $hashedData['ph'] = hash('sha256', $phone);
        }

        // Hash first name
        if (isset($userData['first_name'])) {
            $hashedData['fn'] = hash('sha256', strtolower(trim($userData['first_name'])));
        }

        // Hash last name
        if (isset($userData['last_name'])) {
            $hashedData['ln'] = hash('sha256', strtolower(trim($userData['last_name'])));
        }

        // Add other non-hashed data
        if (isset($userData['country'])) {
            $hashedData['country'] = strtolower($userData['country']);
        }

        if (isset($userData['city'])) {
            $hashedData['ct'] = hash('sha256', strtolower(trim($userData['city'])));
        }

        if (isset($userData['state'])) {
            $hashedData['st'] = hash('sha256', strtolower(trim($userData['state'])));
        }

        if (isset($userData['zip'])) {
            $hashedData['zp'] = hash('sha256', trim($userData['zip']));
        }

        return $hashedData;
    }

    public function trackPageView($request, $userData = [])
    {
        return $this->trackEvent('PageView', $userData, [], $request);
    }

    public function trackPurchase($request, $userData = [], $value = 0, $currency = 'USD', $contentIds = [])
    {
        $customData = [
            'value' => $value,
            'currency' => $currency,
            'content_ids' => $contentIds,
            'content_type' => 'product'
        ];

        return $this->trackEvent('Purchase', $userData, $customData, $request);
    }

    public function trackLead($request, $userData = [], $value = 0, $currency = 'USD')
    {
        $customData = [
            'value' => $value,
            'currency' => $currency
        ];

        return $this->trackEvent('Lead', $userData, $customData, $request);
    }

    public function trackContact($request, $userData = [])
    {
        return $this->trackEvent('Contact', $userData, [], $request);
    }
}