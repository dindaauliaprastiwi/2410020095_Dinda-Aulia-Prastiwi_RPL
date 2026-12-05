<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BasicTest extends TestCase
{
    #[Test]
    public function login_page_is_available(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
    }
}
