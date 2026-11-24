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
use Polymorphine\Dev\CSFixer\Fixer\SequenceAlignFixers\AlignedTypedPropertiesFixer;


class AlignedTypedPropertiesFixerTest extends FixerTest
{
    public function test_Properties_AreAligned()
    {
        $code = <<<'CODE'
            <?php
            
            class ExampleClass
            {
                protected static TypedProperty $x;
                protected static ShortType $longVariable;
                protected static Foo $var1;
                protected static ?FooX $var2;
            
                public Closure $test;
                public ?object $object;
                public SomeTypeLongest $varTyped;
                public int $number    = 1000;
                public array $another = ['a', 'b'];
            
                public int $same       = 11;
                public array $notChanged = [];
                public Typed $variable;
            
                private Foo\Bar $foo;
                private Typed $bar;
                private SomeInterface $baz;
            
                private $var;
            
                /** Main Constructor */
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
                }
            }
            
            CODE;

        $expected = <<<'CODE'
            <?php
            
            class ExampleClass
            {
                protected static TypedProperty $x;
                protected static ShortType     $longVariable;
                protected static Foo           $var1;
                protected static ?FooX         $var2;
            
                public Closure         $test;
                public ?object         $object;
                public SomeTypeLongest $varTyped;
                public int             $number    = 1000;
                public array           $another = ['a', 'b'];
            
                public int   $same       = 11;
                public array $notChanged = [];
                public Typed $variable;
            
                private Foo\Bar       $foo;
                private Typed         $bar;
                private SomeInterface $baz;
            
                private $var;
            
                /** Main Constructor */
                public function __construct(ExampleClass $self)
                {
                    $this->self = $self;
                }
            }
            
            CODE;

        $this->assertFixed($code, $expected);
    }

    protected function fixer(): AlignedTypedPropertiesFixer
    {
        return new AlignedTypedPropertiesFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/aligned_typed_properties', 'priority' => -39];
    }
}
