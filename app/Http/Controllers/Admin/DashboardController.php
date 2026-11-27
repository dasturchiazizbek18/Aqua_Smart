<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AquaDevice;
use App\Models\PilotRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $devices = AquaDevice::query()
            ->orderByDesc('is_primary')
            ->orderBy('id')
            ->get();

        $selectedId = (int) $request->query('device', 0);
        $activeDevice = $devices->firstWhere('id', $selectedId) ?? $devices->first();

        $search = trim((string) $request->query('q', ''));
        $statusFilter = (string) $request->query('status', 'all');

        $requestsQuery = PilotRequest::query()->latest();
        if ($search !== '') {
            $requestsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%");
            });
        }
        if (in_array($statusFilter, ['new', 'contacted', 'approved'], true)) {
            $requestsQuery->where('status', $statusFilter);
        }

        $pilotRequests = $requestsQuery->get();

        $stats = [
            'device_count' => $devices->count(),
            'online_count' => $devices->where('wifi_status', 'ulangan')->count(),
            'avg_efficiency' => $devices->count() ? (int) round($devices->avg('filter_efficiency')) : 0,
            'total_liters' => (int) $devices->sum('reclaimed_liters'),
            'leak_alerts' => $devices->where('pipe_status', 'leak')->count(),
            'new_requests' => PilotRequest::where('status', 'new')->count(),
            'total_requests' => PilotRequest::count(),
        ];

        return view('dashboard', [
            'devices' => $devices,
            'activeDevice' => $activeDevice,
            'pilotRequests' => $pilotRequests,
            'stats' => $stats,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function storeDevice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:aqua_devices,code'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'location_type' => ['required', 'in:school,home,lab'],
            'water_level' => ['required', 'integer', 'min:0', 'max:100'],
            'filter_efficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'reclaimed_liters' => ['nullable', 'integer', 'min:0', 'max:10000000'],
        ], [
            'code.unique' => 'Bu qurilma kodi allaqachon mavjud.',
        ]);

        $device = AquaDevice::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'location_type' => $validated['location_type'],
            'water_level' => (int) $validated['water_level'],
            'filter_efficiency' => (int) $validated['filter_efficiency'],
            'pipe_status' => 'stable',
            'ultrasonic_status' => 'sinovda',
            'moisture_status' => 'faol',
            'filter_module_status' => 'tayyor',
            'wifi_status' => 'ulangan',
            'reclaimed_liters' => (int) ($validated['reclaimed_liters'] ?? 0),
            'last_filter_changed_at' => now()->toDateString(),
            'is_primary' => AquaDevice::count() === 0,
        ]);

        return redirect()
            ->route('dashboard', ['device' => $device->id])
            ->with('admin_status', "Yangi qurilma ({$device->code} — {$device->name}) muvaffaqiyatli qo'shildi.");
    }

    public function updateDevice(Request $request, AquaDevice $device): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'location_type' => ['required', 'in:school,home,lab'],
            'water_level' => ['required', 'integer', 'min:0', 'max:100'],
            'filter_efficiency' => ['required', 'integer', 'min:0', 'max:100'],
            'pipe_status' => ['required', 'in:stable,leak'],
            'ultrasonic_status' => ['required', 'in:sinovda,faol,o\'chiq'],
            'moisture_status' => ['required', 'in:faol,ogohlantirish,o\'chiq'],
            'filter_module_status' => ['required', 'in:tayyor,almashtirish_kerak'],
            'wifi_status' => ['required', 'in:ulangan,uzilgan'],
            'reclaimed_liters' => ['required', 'integer', 'min:0', 'max:10000000'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $makePrimary = $request->boolean('is_primary');
        if ($makePrimary) {
            AquaDevice::where('id', '!=', $device->id)->update(['is_primary' => false]);
        }

        // Automatically sync moisture sensor alert state when pipe leak is triggered
        $moistureStatus = $validated['pipe_status'] === 'leak'
            ? 'ogohlantirish'
            : ($validated['moisture_status'] === 'ogohlantirish' ? 'faol' : $validated['moisture_status']);

        $device->update([
            'name' => trim($validated['name']),
            'location_type' => $validated['location_type'],
            'water_level' => (int) $validated['water_level'],
            'filter_efficiency' => (int) $validated['filter_efficiency'],
            'pipe_status' => $validated['pipe_status'],
            'ultrasonic_status' => $validated['ultrasonic_status'],
            'moisture_status' => $moistureStatus,
            'filter_module_status' => $validated['filter_module_status'],
            'wifi_status' => $validated['wifi_status'],
            'reclaimed_liters' => (int) $validated['reclaimed_liters'],
            'is_primary' => $makePrimary ? true : $device->is_primary,
        ]);

        return redirect()
            ->route('dashboard', ['device' => $device->id])
            ->with('admin_status', "{$device->code} ko'rsatkichlari yangilandi. Bosh sahifadagi jonli panel sinxronlandi.");
    }

    public function refreshFilter(AquaDevice $device): RedirectResponse
    {
        $device->update([
            'filter_efficiency' => 99,
            'filter_module_status' => 'tayyor',
            'pipe_status' => 'stable',
            'moisture_status' => 'faol',
            'last_filter_changed_at' => now()->toDateString(),
        ]);

        return redirect()
            ->route('dashboard', ['device' => $device->id])
            ->with('admin_status', "{$device->code} filtr qatlamlari (tosh, qum, paxta) yangilandi — samaradorlik 99%.");
    }

    public function destroyDevice(AquaDevice $device): RedirectResponse
    {
        if ($device->is_primary) {
            return redirect()
                ->route('dashboard')
                ->with('admin_error', "Asosiy taqdimot qurilmasini o'chirib bo'lmaydi. Avval boshqa qurilmani asosiy qiling.");
        }

        $code = $device->code;
        $device->delete();

        return redirect()
            ->route('dashboard')
            ->with('admin_status', "{$code} qurilmasi ro'yxatdan o'chirildi.");
    }

    public function updateRequestStatus(Request $request, PilotRequest $pilotRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,approved'],
        ]);

        $pilotRequest->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('dashboard', array_filter([
                'q' => $request->input('q'),
                'status' => $request->input('filter_status'),
            ]))
            ->with('admin_status', "{$pilotRequest->name} murojaati holati \"{$pilotRequest->statusLabel()}\" etib belgilandi.");
    }

    public function destroyRequest(PilotRequest $pilotRequest): RedirectResponse
    {
        $name = $pilotRequest->name;
        $pilotRequest->delete();

        return redirect()
            ->route('dashboard')
            ->with('admin_status', "{$name} murojaati o'chirildi.");
    }
}
