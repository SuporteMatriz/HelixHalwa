<?php
/**
 * Tests for HelixHalwa
 */

use PHPUnit\Framework\TestCase;
use Helixhalwa\Helixhalwa;

class HelixhalwaTest extends TestCase {
    private Helixhalwa $instance;

    protected function setUp(): void {
        $this->instance = new Helixhalwa(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Helixhalwa::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
