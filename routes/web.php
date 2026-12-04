<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\AirportTransferRateController;
use App\Http\Controllers\Admin\CityTransferRateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\FullDayTransferRateController;
use App\Http\Controllers\Admin\HotelBookingController as AdminHotelBookingController;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\HotelRoomSlotController as AdminHotelRoomSlotController;
use App\Http\Controllers\Admin\TourBookingController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Admin\TourRequestController as AdminTourRequestController;
use App\Http\Controllers\Admin\TransferBookingController;
use App\Http\Controllers\Admin\TransferController;
use App\Http\Controllers\Admin\TransferRequestController as AdminTransferRequestController;
use App\Http\Controllers\Admin\VehicleTypeController;
use App\Http\Controllers\Agent\ActivityLogController as AgentActivityLogController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboard;
use App\Http\Controllers\Agent\HotelBookingController as AgentHotelBookingController;
use App\Http\Controllers\Agent\HotelController as AgentHotelController;
use App\Http\Controllers\Agent\TourController as AgentTourController;
use App\Http\Controllers\Agent\TourRequestController as AgentTourRequestController;
use App\Http\Controllers\Agent\TransferController as AgentTransferController;
use App\Http\Controllers\Agent\TransferRequestController as AgentTransferRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    Route::middleware('role:Super Admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
            Route::resource('agents', AgentController::class);
            Route::patch('agents/{agent}/toggle-status', [AgentController::class, 'toggleStatus'])->name('agents.toggle-status');
            Route::resource('tours', TourController::class)->except(['create', 'edit', 'show']);
            Route::patch('tours/{tour}/toggle-status', [TourController::class, 'toggleStatus'])->name('tours.toggle-status');

            // Transfers
            Route::get('transfers', [TransferController::class, 'index'])->name('transfers.index');
            Route::get('transfers/requests', [AdminTransferRequestController::class, 'index'])->name('transfer-requests.index');
            Route::patch('transfers/requests/{transferRequest}/status', [AdminTransferRequestController::class, 'updateStatus'])->name('transfer-requests.update-status');
            Route::resource('transfers/bookings', TransferBookingController::class)
                ->only(['index', 'show'])
                ->names('transfers.bookings');

            // Tours
            Route::get('tours', [TourController::class, 'index'])->name('tours.index');
            Route::resource('tours/bookings', TourBookingController::class)
                ->only(['index', 'show'])
                ->names('tours.bookings');

            Route::get('tours/requests', [AdminTourRequestController::class, 'index'])->name('tour-requests.index');
            Route::patch('tours/requests/{tourRequest}/status', [AdminTourRequestController::class, 'updateStatus'])->name('tour-requests.update-status');

            Route::post('transfers/city-rates', [CityTransferRateController::class, 'store'])->name('transfers.city-rates.store');
            Route::put('transfers/city-rates/{rate}', [CityTransferRateController::class, 'update'])->name('transfers.city-rates.update');
            Route::patch('transfers/city-rates/{rate}/toggle-status', [CityTransferRateController::class, 'toggleStatus'])->name('transfers.city-rates.toggle-status');
            Route::delete('transfers/city-rates/{rate}', [CityTransferRateController::class, 'destroy'])->name('transfers.city-rates.destroy');
            Route::post('transfers/locations', [CityTransferRateController::class, 'storeLocation'])->name('transfers.locations.store');
            Route::post('transfers/vehicle-types', [VehicleTypeController::class, 'store'])->name('transfers.vehicle-types.store');
            Route::put('transfers/vehicle-types/{vehicleType}', [VehicleTypeController::class, 'update'])->name('transfers.vehicle-types.update');

            // Airport Transfer Rates
            Route::post('transfers/airport-rates', [AirportTransferRateController::class, 'store'])->name('transfers.airport-rates.store');
            Route::put('transfers/airport-rates/{rate}', [AirportTransferRateController::class, 'update'])->name('transfers.airport-rates.update');
            Route::patch('transfers/airport-rates/{rate}/toggle-status', [AirportTransferRateController::class, 'toggleStatus'])->name('transfers.airport-rates.toggle-status');
            Route::delete('transfers/airport-rates/{rate}', [AirportTransferRateController::class, 'destroy'])->name('transfers.airport-rates.destroy');
            Route::post('transfers/zones', [AirportTransferRateController::class, 'storeZone'])->name('transfers.zones.store');

            // Full-day Rates
            Route::post('transfers/full-day-rates', [FullDayTransferRateController::class, 'store'])->name('transfers.full-day-rates.store');
            Route::put('transfers/full-day-rates/{rate}', [FullDayTransferRateController::class, 'update'])->name('transfers.full-day-rates.update');
            Route::patch('transfers/full-day-rates/{rate}/toggle-status', [FullDayTransferRateController::class, 'toggleStatus'])->name('transfers.full-day-rates.toggle-status');
            Route::delete('transfers/full-day-rates/{rate}', [FullDayTransferRateController::class, 'destroy'])->name('transfers.full-day-rates.destroy');
            Route::post('transfers/vehicle-models', [FullDayTransferRateController::class, 'storeVehicleModel'])->name('transfers.vehicle-models.store');

            // Hotels & Slots
            Route::get('hotels', [AdminHotelController::class, 'index'])->name('hotels.index');
            Route::post('hotels', [AdminHotelController::class, 'store'])->name('hotels.store');
            Route::put('hotels/{hotel}', [AdminHotelController::class, 'update'])->name('hotels.update');
            Route::patch('hotels/{hotel}/toggle-status', [AdminHotelController::class, 'toggleStatus'])->name('hotels.toggle-status');
            Route::delete('hotels/{hotel}', [AdminHotelController::class, 'destroy'])->name('hotels.destroy');
            Route::post('hotels/locations', [AdminHotelController::class, 'storeLocation'])->name('hotels.locations.store');
            Route::post('hotels/amenities', [AdminHotelController::class, 'storeAmenity'])->name('hotels.amenities.store');
            Route::post('hotels/{hotel}/slots', [AdminHotelRoomSlotController::class, 'store'])->name('hotels.slots.store');
            Route::put('hotels/slots/{slot}', [AdminHotelRoomSlotController::class, 'update'])->name('hotels.slots.update');
            Route::patch('hotels/slots/{slot}/toggle-status', [AdminHotelRoomSlotController::class, 'toggleStatus'])->name('hotels.slots.toggle-status');
            Route::delete('hotels/slots/{slot}', [AdminHotelRoomSlotController::class, 'destroy'])->name('hotels.slots.destroy');

            // Hotel Bookings
            Route::get('hotel-bookings', [AdminHotelBookingController::class, 'index'])->name('hotel-bookings.index');
            Route::get('hotels/bookings', [AdminHotelBookingController::class, 'index'])->name('hotels.bookings.index');
            Route::get('hotels/bookings/{hotelBooking}', [AdminHotelBookingController::class, 'show'])->name('hotels.bookings.show');
            Route::patch('hotels/bookings/{hotelBooking}/status', [AdminHotelBookingController::class, 'updateStatus'])->name('hotels.bookings.update-status');
            Route::get('hotels/bookings/{hotelBooking}/print', [AdminHotelBookingController::class, 'print'])->name('hotels.bookings.print');

            // Activity Logs
            Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        });

    Route::middleware('role:Agent')
        ->prefix('agent')
        ->name('agent.')
        ->group(function () {
            Route::get('/dashboard', AgentDashboard::class)->name('dashboard');

            // Hotels & Room Availability
            Route::get('hotels', [AgentHotelController::class, 'index'])->name('hotels.index');
            Route::post('hotels/book', [AgentHotelController::class, 'book'])->name('hotels.book');
            Route::get('hotel-bookings', [AgentHotelBookingController::class, 'index'])->name('hotel-bookings.index');
            Route::patch('hotel-bookings/{hotelBooking}/cancel', [AgentHotelBookingController::class, 'cancel'])->name('hotel-bookings.cancel');

            Route::get('transfers', [AgentTransferController::class, 'index'])->name('transfers.index');
            Route::get('transfers/search', [AgentTransferController::class, 'search'])->name('transfers.search');
            Route::post('transfers/enquire', [AgentTransferController::class, 'enquire'])->name('transfers.enquire');
            Route::get('transfer-requests', [AgentTransferRequestController::class, 'index'])->name('transfer-requests.index');
            Route::get('tours', [AgentTourController::class, 'index'])->name('tours.index');
            Route::get('tours/search', [AgentTourController::class, 'search'])->name('tours.search');
            Route::get('tours/{tour}', [AgentTourController::class, 'show'])->name('tours.show');
            Route::get('tours/{tour}/availability', [AgentTourController::class, 'availability'])->name('tours.availability');
            Route::post('tours/{tour}/enquire', [AgentTourController::class, 'enquire'])->name('tours.enquire');
            Route::get('tour-requests', [AgentTourRequestController::class, 'index'])->name('tour-requests.index');
            Route::get('activity-logs', [AgentActivityLogController::class, 'index'])->name('activity-logs.index');
        });

});

Route::middleware('auth')->get('/dashboard', function () {

    $user = auth()->user();

    if ($user->hasRole('Super Admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('Agent')) {
        return redirect()->route('agent.dashboard');
    }

    abort(403);

})->name('dashboard');

require __DIR__.'/auth.php';
