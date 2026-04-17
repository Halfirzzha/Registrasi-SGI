<?php

it('returns a successful response for landing page', function (): void {
    $this->get('/')->assertOk();
});
