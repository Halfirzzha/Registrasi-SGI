<?php

namespace App\Events;

use App\Models\MasterVendor;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VendorRegistered
{
    use Dispatchable;
    use SerializesModels;

    public MasterVendor $vendor;

    public function __construct(MasterVendor $vendor)
    {
        $this->vendor = $vendor;
    }
}
