<?php

namespace App\Http\Controllers;

use App\Models\AquaDevice;
use App\Models\PilotRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    public function index(): View
    {
        $primaryDevice = null;

        try {
            $primaryDevice = AquaDevice::query()
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->first();
        } catch (Throwable) {
            // Gracefully fall back to presentation defaults if DB is offline
        }

        return view('welcome', [
            'device' => $primaryDevice,
        ]);
    }

    public function storeRequest(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:4', 'max:80'],
            'org' => ['required', 'string', 'in:school,home,investor'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Ismingizni kiriting.',
            'phone.required' => 'Telefon raqami yoki Telegram manzilingizni kiriting.',
        ]);

        $pilot = PilotRequest::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'organization_type' => $validated['org'],
            'note' => $validated['note'] ?? null,
            'status' => 'new',
        ]);

        $message = "Rahmat, {$pilot->name}! \"{$pilot->organizationLabel()}\" bo'yicha murojaatingiz bazaga saqlandi va admin panelga yuborildi.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'id' => $pilot->id,
            ], 201);
        }

        return redirect()->route('home')->with('pilot_status', $message);
    }
}
