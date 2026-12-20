<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\WhatsappClick;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function trackWhatsappClick(Request $request): Response
    {
        $payload = $request->all();

        if ($payload === []) {
            $decoded = json_decode((string) $request->getContent(), true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        $validator = Validator::make($payload, [
            'cta_slot' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'page_path' => ['required', 'string', 'max:180', 'starts_with:/'],
            'service_slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9\-]*$/'],
            'area_slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9\-\/]*$/'],
        ]);

        if ($validator->fails()) {
            return response('', 422);
        }

        $data = $validator->validated();

        WhatsappClick::create([
            'cta_slot' => $data['cta_slot'],
            'page_path' => $data['page_path'],
            'service_slug' => filled($data['service_slug'] ?? null) ? $data['service_slug'] : null,
            'area_slug' => filled($data['area_slug'] ?? null) ? $data['area_slug'] : null,
            'clicked_at' => now(),
        ]);

        return response()->noContent();
    }
}
