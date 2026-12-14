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
use Polymorphine\Dev\CSFixer\Fixer\AlignedMethodChainFixer;


class AlignedMethodChainFixerTest extends FixerTest
{
    public static function codeSamples(): iterable
    {
        yield 'Single line chain calls are not changed' => [<<<'PHP'
            <?php
            
            $someVar = $callable()->withSomething('string')->build();
            return $this->value->methodA()->methodB($foo === $bar)->baz($someVar);

            PHP];

        yield 'Line break chain calls are expanded and aligned' => [<<<'PHP'
            <?php
            
            $someVar = $callable()->withSomething('string')
                ->build();
            return $this->value->methodA()
                ->methodB($foo === $bar)->baz($someVar);
            
            PHP, <<<'PHP'
            <?php
            
            $someVar = $callable()->withSomething('string')
                                  ->build();
            return $this->value->methodA()
                               ->methodB($foo === $bar)
                               ->baz($someVar);
            
            PHP];

        yield 'Nested multiline chains are aligned' => [<<<'PHP'
            <?php
            
            $call->withSomething(function () {
                $this->doSomething()
                ->andMore();
            })
            ->build();
            
            PHP, <<<'PHP'
            <?php
            
            $call->withSomething(function () {
                     $this->doSomething()
                          ->andMore();
                 })
                 ->build();
            
            PHP, true];

        yield 'Code without object operator is skipped' => [<<<'PHP'
            <?php
            
            $someVar = function_call();
            
            PHP];
    }

    protected function fixer(): AlignedMethodChainFixer
    {
        return new AlignedMethodChainFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/aligned_method_chain', 'priority' => -40];
    }
}
