<?php
/**
 * Tests for AutoCoderLearningPath
 */

use PHPUnit\Framework\TestCase;
use Autocoderlearningpath\Autocoderlearningpath;

class AutocoderlearningpathTest extends TestCase {
    private Autocoderlearningpath $instance;

    protected function setUp(): void {
        $this->instance = new Autocoderlearningpath(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Autocoderlearningpath::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
