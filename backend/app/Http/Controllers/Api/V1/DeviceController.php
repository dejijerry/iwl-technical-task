<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DeviceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeviceController extends Controller
{
    public function __construct(private DeviceService $deviceService) {}

    /**
     * GET /api/v1/devices/{id}/status
     */
    public function status(Request $request, int $id): JsonResponse
    {
        try {
            // In a real app this comes from the authenticated user's tenant
            // For this task we accept tenant_id as a header for demo purposes
            $tenantId = (int) $request->header('X-Tenant-ID', 1);

            $data = $this->deviceService->getDeviceStatus($id, $tenantId);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);

        } catch (ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied.',
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
            ], 500);
        }
    }

    /**
     * GET /api/v1/devices
     */
    public function allDevices(): JsonResponse
    {
        try {
            $devices = $this->deviceService->getAllDevices();
            return response()->json([
                'success' => true,
                'data'    => $devices,
            ]);

        } catch (ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied.',
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred.',
            ], 500);
        }
    }

    /**
     * POST /api/v1/devices/{id}/telemetry
     */
    public function telemetry(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'battery_percentage'         => 'required|integer|min:0|max:100',
            'battery_days_remaining'     => 'required|integer|min:0',
            'sensor_lifespan_percentage' => 'required|integer|min:0|max:100',
            'sensor_days_remaining'      => 'required|integer|min:0',
            'temperature'                => 'nullable|numeric',
            'humidity'                   => 'nullable|numeric',
        ]);

        try {
            $tenantId  = (int) $request->header('X-Tenant-ID', 1);
            $telemetry = $this->deviceService->updateTelemetry($id, $tenantId, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Telemetry updated successfully.',
                'data'    => $telemetry,
            ], 201);

        } catch (ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found or access denied.',
            ], 404);
        }
    }
}