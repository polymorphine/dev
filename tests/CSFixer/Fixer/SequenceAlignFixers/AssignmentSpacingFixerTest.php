<?php declare(strict_types=1);

/*
 * This file is part of Polymorphine/Dev package.
 *
 * (c) Shudd3r <q3.shudder@gmail.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Polymorphine\Dev\Tests\CSFixer\Fixer\SequenceAlignFixers;

use Polymorphine\Dev\Tests\CSFixer\FixerTest;
use Polymorphine\Dev\CSFixer\Fixer\SequenceAlignFixers\AssignmentSpacingFixer;


class AssignmentSpacingFixerTest extends FixerTest
{
    public static function codeSamples(): iterable
    {
        yield 'Not groupped assignment operators are spaced with single space' => [<<<'PHP'
            <?php declare(strict_types = 1);
            
            $x['foo']=10;
            $bool                =       [
                'foo', 'bar', 'baz'
            ];
            $another[]     ='string';
            
            PHP, <<<'PHP'
            <?php declare(strict_types=1);
            
            $x['foo'] = 10;
            $bool = [
                'foo', 'bar', 'baz'
            ];
            $another[] = 'string';
            
            PHP];

        yield 'Misaligned variable assignments are aligned' => [<<<'PHP'
            <?php
            
            $x = 10;
            $bool = true;
            $another = 'string';
            
            PHP, <<<'PHP'
            <?php
            
            $x       = 10;
            $bool    = true;
            $another = 'string';
            
            PHP];

        yield 'Aligned variable assignments in wrong position are moved' => [<<<'PHP'
            <?php
            
            $x          = 10;
            $bool       = true;
            $another    = 'string';
            
            PHP, <<<'PHP'
            <?php
            
            $x       = 10;
            $bool    = true;
            $another = 'string';
            
            PHP];

        yield 'Aligned variable assignments remain unchanged' => [<<<'PHP'
            <?php
            
            $x       = 10;
            $bool    = true;
            $another = 'string';
            
            PHP];

        yield 'Mixed kind variable assignments are aligned separately' => [<<<'PHP'
            <?php
            
            $x = 10;
            $bool = true;
            $array['key_assoc'] = true;
            $this->thing = 'string';
            $this->foo = 'bar';
            SomeClass::$var = true;
            Another::$foo = 'bar';
            $array['key_assoc'] = true;
            $arrayWithKey['another'] = 'aligned';
            
            PHP, <<<'PHP'
            <?php
            
            $x    = 10;
            $bool = true;
            $array['key_assoc'] = true;
            $this->thing = 'string';
            $this->foo   = 'bar';
            SomeClass::$var = true;
            Another::$foo   = 'bar';
            $array['key_assoc']      = true;
            $arrayWithKey['another'] = 'aligned';
            
            PHP];

        yield 'Multiline assignments are aligned to preceeding siblings' => [<<<'PHP'
            <?php
            
            $x = 10;
            $func = function (int $val) {
                return $val + 1;
            };
            $another = 'string';
            
            PHP, <<<'PHP'
            <?php
            
            $x    = 10;
            $func = function (int $val) {
                return $val + 1;
            };
            $another = 'string';
            
            PHP];
    }

    protected function fixer(): AssignmentSpacingFixer
    {
        return new AssignmentSpacingFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/assignment_spacing', 'priority' => -40];
    }
}
