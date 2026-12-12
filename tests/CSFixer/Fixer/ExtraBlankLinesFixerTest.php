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
use Polymorphine\Dev\CSFixer\Fixer\ExtraBlankLinesFixer;


class ExtraBlankLinesFixerTest extends FixerTest
{
    public static function codeSamples(): iterable
    {
        yield 'Whitespace before class definition is expanded into two empty lines' => [<<<'PHP'
            <?php
            
            namespace Some\Package;
            /**
             * class description
             */
            
            final class ExampleClass
            {
                private ExampleClass $self;
            
            
            
                private int $idx;
            
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
            
            
                    $this->idx = 100;
                }
            }
            
            PHP, <<<'PHP'
            <?php
            
            namespace Some\Package;
            
            
            /**
             * class description
             */
            final class ExampleClass
            {
                private ExampleClass $self;
            
                private int $idx;
            
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
            
                    $this->idx = 100;
                }
            }
            
            PHP];

        yield 'Two empty lines before class definition are insterted' => [<<<'PHP'
            <?php
            
            
            namespace Some\Package;
            interface ExampleInterface
            {
                private function doSomething(): void;
            }
            
            PHP, <<<'PHP'
            <?php
            
            namespace Some\Package;
            
            
            interface ExampleInterface
            {
                private function doSomething(): void;
            }
            
            PHP];
    }

    protected function fixer(): ExtraBlankLinesFixer
    {
        return new ExtraBlankLinesFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/extra_blank_lines', 'priority' => -40];
    }
}
