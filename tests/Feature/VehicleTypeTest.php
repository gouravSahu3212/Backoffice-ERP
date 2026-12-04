<?php

use App\Models\AirportTransferRate;
use App\Models\CityTransferRate;
use App\Models\FullDayTransferRate;
use App\Models\User;
use App\Models\VehicleType;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'Agent', 'guard_name' => 'web']);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Super Admin');

    $this->agent = User::factory()->create();
    $this->agent->assignRole('Agent');
});

it('creates a vehicle type with passenger and luggage limits', function () {
    $this->actingAs($this->admin)
        ->postJson(route('admin.transfers.vehicle-types.store'), [
            'name' => 'Coach',
            'max_pax' => 50,
            'max_luggage' => 40,
        ])
        ->assertOk()
        ->assertJsonPath('vehicle_type.max_pax', 50)
        ->assertJsonPath('vehicle_type.max_luggage', 40);

    $this->assertDatabaseHas('vehicle_types', ['name' => 'Coach', 'max_pax' => 50, 'max_luggage' => 40, 'is_active' => true]);
});

it('updates the limits of an existing vehicle type without renaming it', function () {
    $vehicleType = VehicleType::factory()->create(['name' => 'Bus', 'max_pax' => null, 'max_luggage' => null]);

    $this->actingAs($this->admin)
        ->putJson(route('admin.transfers.vehicle-types.update', $vehicleType), [
            'name' => 'Renamed',
            'max_pax' => 30,
            'max_luggage' => 0,
        ])
        ->assertOk()
        ->assertJsonPath('vehicle_type.max_pax', 30)
        ->assertJsonPath('vehicle_type.max_luggage', 0);

    expect($vehicleType->fresh())->name->toBe('Bus')->max_pax->toBe(30)->max_luggage->toBe(0);
});

it('rejects invalid limits', function () {
    $this->actingAs($this->admin)
        ->putJson(route('admin.transfers.vehicle-types.update', VehicleType::factory()->create()), [
            'max_pax' => 0,
            'max_luggage' => -1,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['max_pax', 'max_luggage']);
});

it('does not let agents change vehicle types', function () {
    $vehicleType = VehicleType::factory()->create(['max_pax' => 3]);

    $this->actingAs($this->agent)
        ->putJson(route('admin.transfers.vehicle-types.update', $vehicleType), ['max_pax' => 9])
        ->assertForbidden();

    expect($vehicleType->fresh()->max_pax)->toBe(3);
});

it('shows the saved limits to agents on every transfer tab', function (string $tab, string $rateModel) {
    $vehicleType = VehicleType::factory()->create(['name' => 'Bus', 'max_pax' => 50, 'max_luggage' => 40]);
    $rateModel::factory()->create(['vehicle_type_id' => $vehicleType->id, 'is_active' => true]);

    $this->actingAs($this->agent)
        ->getJson(route('agent.transfers.search', ['tab' => $tab]))
        ->assertOk()
        ->assertJsonPath('transfers.0.pax', 50)
        ->assertJsonPath('transfers.0.luggage', 40);
})->with([
    'city' => ['city', CityTransferRate::class],
    'airport' => ['airport', AirportTransferRate::class],
    'full day' => ['fullday', FullDayTransferRate::class],
]);

it('does not guess limits that have not been set', function () {
    $vehicleType = VehicleType::factory()->create(['name' => 'Bus', 'max_pax' => null, 'max_luggage' => null]);
    CityTransferRate::factory()->create(['vehicle_type_id' => $vehicleType->id, 'is_active' => true]);

    $this->actingAs($this->agent)
        ->getJson(route('agent.transfers.search', ['tab' => 'city']))
        ->assertOk()
        ->assertJsonPath('transfers.0.pax', null)
        ->assertJsonPath('transfers.0.luggage', null);
});
