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
    public static function codeSamples(): iterable
    {
        yield 'Separated property declarations are not aligned' => [<<<'PHP'
            <?php
            
            class ExampleClass
            {
                public Closure $test;
            
                public ?object $object;
            
                public int $number = 1000;
            
                private Foo\Bar $foo;
            
                private SomeTypeLongest $varTyped;
            }
            
            PHP];

        yield 'Mixed visibility property types are not aligned' => [<<<'PHP'
            <?php
            
            class ExampleClass
            {
                public Closure $test;
                protected Foo $var1;
                public ?object $object;
                protected ?FooX $var2;
                public int $number    = 1000;
                private Foo\Bar $foo;
                public SomeTypeLongest $varTyped;
                protected static ShortType $longVariable;
                public array $another = ['a', 'b'];
            }
            
            PHP, null, true];

        yield 'Properties without types are not aligned' => [<<<'PHP'
            <?php
            
            class ExampleClass
            {
                public callable $test;
                public $resource;
                public int $number    = 1000;
                private Foo\Bar $foo;
                private $varNotTyped;
                private array $another = ['a', 'b'];
            }
            
            PHP];

        yield 'Matching property declarations are aligned' => [<<<'PHP'
            <?php
            
            class ExampleClass
            {
                protected static TypedProperty $x;
                protected static ShortType $longVariable;
                public ?Closure $test;
                public object $object;
                private Typed $bar;
                private SomeInterface $baz;
                private $var;
                protected int $same       = 11;
                protected array $notChanged = [];
                public SomeTypeLongest $varTyped;
                protected static Foo $var1;
                protected static ?FooX $var2;
                public int $number    = 1000;
                public array $another = ['a', 'b'];
                protected Typed $variable;
                private Foo\Bar $foo;
            }
            
            PHP, <<<'PHP'
            <?php
            
            class ExampleClass
            {
                protected static TypedProperty $x;
                protected static ShortType     $longVariable;
                public ?Closure $test;
                public object   $object;
                private Typed         $bar;
                private SomeInterface $baz;
                private $var;
                protected int   $same       = 11;
                protected array $notChanged = [];
                public SomeTypeLongest $varTyped;
                protected static Foo   $var1;
                protected static ?FooX $var2;
                public int   $number    = 1000;
                public array $another = ['a', 'b'];
                protected Typed $variable;
                private Foo\Bar $foo;
            }
            
            PHP, true];

        yield 'Matching property declarations are aligned (fixed order)' => [<<<'PHP'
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
                protected int $same       = 11;
                protected array $notChanged = [];
                protected Typed $variable;
                private Foo\Bar $foo;
                private Typed $bar;
                private SomeInterface $baz;
                private $var;
            }
            
            PHP, <<<'PHP'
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
                protected int   $same       = 11;
                protected array $notChanged = [];
                protected Typed $variable;
                private Foo\Bar       $foo;
                private Typed         $bar;
                private SomeInterface $baz;
                private $var;
            }
            
            PHP];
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
