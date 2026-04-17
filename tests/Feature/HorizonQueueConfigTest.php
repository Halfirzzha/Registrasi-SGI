<?php

it('horizon supervises notifications queue by default', function (): void {
    $queues = config('horizon.defaults.supervisor-1.queue');

    expect($queues)
        ->toBeArray()
        ->toContain('default')
        ->toContain('notifications');
});