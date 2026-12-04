<?php

namespace App\Services;

use App\Models\VehicleType;
use App\Repositories\VehicleTypeRepository;

class VehicleTypeService
{
    public function __construct(
        protected VehicleTypeRepository $repository,
        protected ActivityLogService $activityLog
    ) {}

    /**
     * @param  array{name: string, max_pax?: int|null, max_luggage?: int|null}  $data
     */
    public function create(array $data): VehicleType
    {
        $vehicleType = $this->repository->create([...$data, 'is_active' => true]);

        $this->activityLog->log('created', "created vehicle type \"{$vehicleType->name}\"", $vehicleType);

        return $vehicleType;
    }

    /**
     * @param  array{max_pax?: int|null, max_luggage?: int|null}  $data
     */
    public function updateCapacity(VehicleType $vehicleType, array $data): VehicleType
    {
        $vehicleType = $this->repository->update($vehicleType, $data);

        $this->activityLog->log('updated', "updated passenger and luggage limits for vehicle type \"{$vehicleType->name}\"", $vehicleType);

        return $vehicleType;
    }
}
