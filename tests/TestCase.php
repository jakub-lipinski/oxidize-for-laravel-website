<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Every page renders the menu, which asks GitHub for the star count.
        Http::preventStrayRequests();
        Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => 107])]);
    }
}
