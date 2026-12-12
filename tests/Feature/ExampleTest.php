<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns a successful response for the homepage', function () {
    $this->get('/')->assertOk();
});
