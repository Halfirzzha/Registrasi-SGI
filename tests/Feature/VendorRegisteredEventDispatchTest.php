<?php

use App\Events\VendorRegistered;
use App\Jobs\ProcessVendorRegisteredSideEffects;
use App\Models\MasterVendor;
use Illuminate\Support\Facades\Bus;

it('dispatches async side-effects job when vendor registered event is fired', function (): void {
    Bus::fake();

    $vendor = new MasterVendor;
    $vendor->id = 123;

    event(new VendorRegistered($vendor));

    Bus::assertDispatched(ProcessVendorRegisteredSideEffects::class, function (ProcessVendorRegisteredSideEffects $job): bool {
        return $job->vendorId === 123;
    });
});