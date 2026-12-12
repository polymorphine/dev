<?php declare(strict_types=1);

/*
 * This file is part of Polymorphine/Dev package.
 *
 * (c) Shudd3r <q3.shudder@gmail.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Polymorphine\Dev\Tests\CSFixer\Fixer;

use Polymorphine\Dev\Tests\CSFixer\FixerTest;
use Polymorphine\Dev\CSFixer\Fixer\AlignedArrayValuesFixer;


class AlignedArrayValuesFixerTest extends FixerTest
{
    public static function codeSamples(): iterable
    {
        yield 'Non associative arrays are not changed' => [<<<'PHP'
            <?php
            
            $x = [
                'a', 'abc',
                'def'
            ];
            
            PHP];

        yield 'Single line arrays are not changed' => [<<<'PHP'
            <?php
            
            $x = ['a' => 10, 'abc' => 20];
            
            PHP];

        yield 'Arrow operator spacings are fixed' => [<<<'PHP'
            <?php
            
            $x = ['a'=> 10, 'abc' =>20, 'c'=>30];
            
            $y = [
                'a'=>10,
                'b' => 20,
                'c' =>30
            ];
            
            PHP, <<<'PHP'
            <?php
            
            $x = ['a' => 10, 'abc' => 20, 'c' => 30];
            
            $y = [
                'a' => 10,
                'b' => 20,
                'c' => 30
            ];
            
            PHP];

        yield 'Multiline arrays are fixed' => [<<<'PHP'
            <?php
            
            $x = [
                'a'=> 10,
                'abc' => ['foo' =>$x, 'bar' => $y],
                'foo-bar' => 12,
                'baz' => ['one' => 1]
            ];
            
            PHP, <<<'PHP'
            <?php
            
            $x = [
                'a'       => 10,
                'abc'     => ['foo' => $x, 'bar' => $y],
                'foo-bar' => 12,
                'baz'     => ['one' => 1]
            ];
            
            PHP];

        yield 'Nested multiline arrays are aligned' => [<<<'PHP'
            <?php
            
            $x = [
                'a' => 10,
                'abc' => [
                    'foooooooo' => $x,
                    'bar' => $y
                ],
                'foo-bar'=> 12,
                'baz' => ['one' => 1]
            ];
            
            PHP, <<<'PHP'
            <?php
            
            $x = [
                'a'       => 10,
                'abc'     => [
                    'foooooooo' => $x,
                    'bar'       => $y
                ],
                'foo-bar' => 12,
                'baz'     => ['one' => 1]
            ];
            
            PHP];

        yield 'Multiline arrays with multiple elements per line are not changed' => [<<<'PHP'
            <?php
            
            $x = [
                'a' => ['foo' => $x, 'bar' => $y],
                'abc' => $x, 'bar' => $y,
                'foo-bar' => 12,
                'baz' => ['one' => 1]
            ];
            
            PHP];
    }

    protected function fixer(): AlignedArrayValuesFixer
    {
        return new AlignedArrayValuesFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/aligned_array_values', 'priority' => -40];
    }
}
