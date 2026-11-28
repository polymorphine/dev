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


class AppliedFixersTest extends TestCase
{
    private const HEADER = <<<'CODE'
        /*
         * This file is part of Polymorphine/Dev package.
         *
         * (c) Shudd3r <q3.shudder@gmail.com>
         *
         * This source file is subject to the MIT license that is bundled
         * with this source code in the file LICENSE.
         */
        CODE;

    private static Fixtures\FixerTestRunner $runner;

    public static function setUpBeforeClass(): void
    {
        FixerSetup::init(dirname(__DIR__, 2));
        self::$runner = Fixtures\FixerTestRunner::withConfig(FixerSetup::config());
    }

    public function test_HeaderCommentFix()
    {
        $code = <<<'CODE'
            <?php

            /*
             * This source file is subject to the MIT license that is bundled
             * with this source code in the file LICENSE.
             */
            
            CODE;

        $this->assertAppliedFixers(['header_comment'], $code);
    }

    public function test_OpeningTagLineSpacing()
    {
        $header = self::HEADER;
        $code   = <<<CODE
            <?php
            declare(strict_types=1);

            {$header}
            
            CODE;

        $this->assertAppliedFixers(['Polymorphine/opening_tag_line_spacing'], $code);
    }

    private function assertAppliedFixers(array $fixers, string $code): void
    {
        $this->assertEquals($fixers, self::$runner->fix($code)->appliedFixers);
    }
}
