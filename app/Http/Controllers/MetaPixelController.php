<?php

namespace App\Http\Controllers;

use App\Models\ConversionEvent;
use App\Services\MetaPixelService;
use Illuminate\Http\Request;

class MetaPixelController extends Controller
{
    protected $metaPixelService;

    public function __construct(MetaPixelService $metaPixelService)
    {
        $this->metaPixelService = $metaPixelService;
    }

    public function trackPageView(Request $request)
    {
        $userData = $this->extractUserData($request);
        $eventName = $request->input('event_name', 'PageView');
        
        $event = $this->metaPixelService->trackEvent($eventName, $userData, [], $request);
        
        return response()->json([
            'success' => $event ? true : false,
            'event_id' => $event ? $event->event_id : null
        ]);
    }

    public function trackPurchase(Request $request)
    {
        $request->validate([
            'value' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'content_ids' => 'array'
        ]);

        $userData = $this->extractUserData($request);
        
        $event = $this->metaPixelService->trackPurchase(
            $request,
            $userData,
            $request->value,
            $request->currency,
            $request->content_ids ?? []
        );
        
        return response()->json([
            'success' => $event ? true : false,
            'event_id' => $event ? $event->event_id : null
        ]);
    }

    public function trackLead(Request $request)
    {
        $userData = $this->extractUserData($request);
        
        $event = $this->metaPixelService->trackLead(
            $request,
            $userData,
            $request->value ?? 0,
            $request->currency ?? 'USD'
        );
        
        return response()->json([
            'success' => $event ? true : false,
            'event_id' => $event ? $event->event_id : null
        ]);
    }

    public function trackContact(Request $request)
    {
        $userData = $this->extractUserData($request);
        
        $event = $this->metaPixelService->trackContact($request, $userData);
        
        return response()->json([
            'success' => $event ? true : false,
            'event_id' => $event ? $event->event_id : null
        ]);
    }

    public function getConversions(Request $request)
    {
        $perPage = $request->get('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;
        
        $conversions = ConversionEvent::select(['id', 'event_name', 'event_id', 'source_url', 'sent_to_meta', 'custom_data', 'created_at'])
            ->latest()
            ->when($request->event_name, function ($query, $eventName) {
                return $query->where('event_name', $eventName);
            })
            ->when($request->date_from, function ($query, $dateFrom) {
                return $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                return $query->whereDate('created_at', '<=', $dateTo);
            })
            ->paginate($perPage);

        return view('admin.conversions.index', compact('conversions'));
    }



    private function extractUserData(Request $request)
    {
        $userData = [];

        if ($request->email) {
            $userData['email'] = $request->email;
        }

        if ($request->phone) {
            $userData['phone'] = $request->phone;
        }

        if ($request->first_name) {
            $userData['first_name'] = $request->first_name;
        }

        if ($request->last_name) {
            $userData['last_name'] = $request->last_name;
        }

        if ($request->country) {
            $userData['country'] = $request->country;
        }

        if ($request->city) {
            $userData['city'] = $request->city;
        }

        if ($request->state) {
            $userData['state'] = $request->state;
        }

        if ($request->zip) {
            $userData['zip'] = $request->zip;
        }

        return $userData;
    }

    public function destroy(ConversionEvent $conversion)
    {
        $conversion->delete();
        return redirect()->route('admin.conversions.index')->with('success', 'Conversion event deleted successfully!');
    }
}
