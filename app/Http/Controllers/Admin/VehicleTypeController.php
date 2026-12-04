<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreVehicleTypeRequest;
use App\Http\Requests\Admin\UpdateVehicleTypeRequest;
use App\Models\VehicleType;
use App\Services\VehicleTypeService;
use Illuminate\Http\JsonResponse;

class VehicleTypeController extends AdminController
{
    public function __construct(
        protected VehicleTypeService $service
    ) {}

    public function store(StoreVehicleTypeRequest $request): JsonResponse
    {
        return $this->vehicleTypeResponse($this->service->create($request->validated()));
    }

    public function update(UpdateVehicleTypeRequest $request, VehicleType $vehicleType): JsonResponse
    {
        return $this->vehicleTypeResponse($this->service->updateCapacity($vehicleType, $request->validated()));
    }

    private function vehicleTypeResponse(VehicleType $vehicleType): JsonResponse
    {
        return response()->json([
            'success' => true,
            'vehicle_type' => $vehicleType->only(['id', 'name', 'max_pax', 'max_luggage']),
        ]);
    }
}
