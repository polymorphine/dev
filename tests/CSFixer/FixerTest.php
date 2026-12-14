<?php declare(strict_types=1);

/*
 * This file is part of Polymorphine/Dev package.
 *
 * (c) Shudd3r <q3.shudder@gmail.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Polymorphine\Dev\Tests\CSFixer;

use PHPUnit\Framework\TestCase;
use Polymorphine\Dev\Tests\Fixtures\FixerTestRunner;
use PhpCsFixer\Fixer\FixerInterface;
use PhpCsFixer\FixerDefinition;
use SplFileInfo;


abstract class FixerTest extends TestCase
{
    public function test_Properties()
    {
        $fixer = $this->fixer();
        $this->assertFalse($fixer->isRisky());
        $this->assertTrue($fixer->supports(new SplFileInfo(__FILE__)));
        $this->assertInstanceOf(FixerDefinition\FixerDefinitionInterface::class, $fixer->getDefinition());

        $properties = $this->properties();
        $this->assertSame($properties['name'], $fixer->getName());
        $this->assertSame($properties['priority'], $fixer->getPriority());
    }

    /** @dataProvider codeSamples */
    public function test_CodeFixes(string $given, ?string $expected = null, bool $ignoreDoubleFix = false)
    {
        $this->assertSame($expected ?? $given, $this->fixerTestRunner()->fix($given)->fixedCode);
        $ignoreDoubleFix || $this->checkDoubleFix($expected ?? $given);
    }

    public function checkDoubleFix(string $expected): void
    {
        $batchFixers = FixerTestRunner::batch()->fix($expected)->appliedFixers;
        $doubleFix   = in_array($this->properties()['name'], $batchFixers, true);
        if (!$doubleFix) { return; }

        $message = 'Double Fix detected with:' . PHP_EOL . '- %s';
        $this->markTestIncomplete(sprintf($message, implode(PHP_EOL . '- ', $batchFixers)));
    }

    /**
     * Data provider for `self::test_CodeFixes` method.
     *
     * @see self::test_CodeFixes();
     *
     * @return iterable<string, array{given: string, expected: null|string, checkDoubleFix: null|bool}>
     */
    abstract public static function codeSamples(): iterable;

    abstract protected function fixer(): FixerInterface;

    abstract protected function properties(): array;

    private function fixerTestRunner(): FixerTestRunner
    {
        return new FixerTestRunner([$this->fixer()]);
    }
}
