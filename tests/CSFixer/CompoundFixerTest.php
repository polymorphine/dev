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
use Polymorphine\Dev\CSFixer\FixerSetup;
use Polymorphine\Dev\Tests\Fixtures;


/** @group integrated */
class CompoundFixerTest extends TestCase
{
    private static Fixtures\FixerTestRunner $runner;

    public static function setUpBeforeClass(): void
    {
        FixerSetup::init(dirname(__DIR__, 2));
        self::$runner = Fixtures\FixerTestRunner::withConfig(FixerSetup::config());
    }

    /** @dataProvider fileList */
    public function test_FixedFiles_MatchExpectations(string $fileExpected, string $fileGiven)
    {
        $givenCode    = file_get_contents($fileGiven);
        $expectedCode = file_get_contents($fileExpected);
        $this->assertSame($expectedCode, self::$runner->fix($givenCode)->fixedCode);
    }

    public static function fileList(): iterable
    {
        $files = [];
        foreach (array_diff(scandir(dirname(__DIR__) . '/Fixtures/code-samples/Fixer'), ['..', '.']) as $file) {
            [$type, $index] = explode('-', $file, 2) + [false, false];
            $id = ($type === 'expected') ? 0 : 1;
            isset($files[$index]) or $files[$index] = [];
            $files[$index][$id] = dirname(__DIR__) . '/Fixtures/code-samples/Fixer/' . $file;
        }

        return $files;
    }
}
