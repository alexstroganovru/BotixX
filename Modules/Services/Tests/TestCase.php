<?php

namespace Modules\Services\Tests;

use AllowDynamicProperties;
use Tests\TestCase as BaseTestCase;

#[AllowDynamicProperties]
abstract class TestCase extends BaseTestCase
{
    // use RefreshDatabase;
}
