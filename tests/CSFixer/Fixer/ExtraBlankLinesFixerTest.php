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
        yield 'Multiple blank lines are reduced to single line' => [<<<'PHP'
            <?php
            
            
            namespace Polymorphine;
            
            
            $x = 0;
            
            
            if (is_even($x)) {
            
            
            
                doSomething();
                
                
                return false;
            }
            
            
            // end of file

            PHP, <<<'PHP'
            <?php
            
            namespace Polymorphine;
            
            $x = 0;
            
            if (is_even($x)) {
            
                doSomething();
            
                return false;
            }
            
            // end of file

            PHP];

        yield 'Blank line after namespace is added' => [<<<'PHP'
            <?php
            namespace Polymorphine;
            $x = 0;

            PHP, <<<'PHP'
            <?php
            namespace Polymorphine;
            
            $x = 0;

            PHP];

        yield 'Two blank lines before class are added' => [<<<'PHP'
            <?php declare(strict_types=1);
            namespace Polymorphine;
            
            class TestMe {}

            PHP, <<<'PHP'
            <?php declare(strict_types=1);
            namespace Polymorphine;
            
            
            class TestMe {}

            PHP];

        yield 'Two blank lines before class are added (after opening tag)' => [<<<'PHP'
            <?php
            class TestMe {}

            PHP, <<<'PHP'
            <?php
            
            
            class TestMe {}

            PHP, true];

        yield 'Two blank lines before class with comment are added before comment' => [<<<'PHP'
            <?php
            namespace Some\Package;
            /**
             * class description
             */
            final class ExampleClass {}
            
            PHP, <<<'PHP'
            <?php
            namespace Some\Package;
            
            
            /**
             * class description
             */
            final class ExampleClass {}
            
            PHP];

        yield 'Blank lines after comment before class are removed' => [<<<'PHP'
            <?php
            
            namespace Some\Package;
            
            
            /** class description */
            
            
            final class ExampleClass {}
            
            PHP, <<<'PHP'
            <?php
            
            namespace Some\Package;
            
            
            /** class description */
            final class ExampleClass {}
            
            PHP];

        yield 'Namaspace and class spacing' => [<<<'PHP'
            <?php
            
            namespace Some\Package;
            use PHPUnit\Framework\TestCase;
            /** interface description */
            interface ExampleInterface
            {
                private function doSomething(TestCase $test): void;
            }
            
            PHP, <<<'PHP'
            <?php
            
            namespace Some\Package;
            
            use PHPUnit\Framework\TestCase;
            
            
            /** interface description */
            interface ExampleInterface
            {
                private function doSomething(TestCase $test): void;
            }
            
            PHP];

        yield 'Namespace & class with extra lines within class' => [<<<'PHP'
            <?php
            
            namespace Some\Package;
            use ExampleClass;
            /**
             * class description
             */
            
            final class ExampleClass
            {
                private ExampleClass $self;
            
            
            
                private callable $hello;
            
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
            
            
                    $this->hello = function (string $name): string {
                        $welcome = 'Hello ' . $name;
                        
                        
                        return $welcome;
                    };
                }
            }
            
            PHP, <<<'PHP'
            <?php
            
            namespace Some\Package;
            
            use ExampleClass;
            
            
            /**
             * class description
             */
            final class ExampleClass
            {
                private ExampleClass $self;
            
                private callable $hello;
            
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
            
                    $this->hello = function (string $name): string {
                        $welcome = 'Hello ' . $name;
            
                        return $welcome;
                    };
                }
            }
            
            PHP];

        yield 'Anonymous classes are ignored' => [<<<'PHP'
            <?php
            
            namespace Some\Package;
            
            $x = new class('test') {};
            $y = new class {};
            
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
