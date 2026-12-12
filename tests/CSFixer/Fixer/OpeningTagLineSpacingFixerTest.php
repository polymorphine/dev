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
use Polymorphine\Dev\CSFixer\Fixer\OpeningTagLineSpacingFixer;


class OpeningTagLineSpacingFixerTest extends FixerTest
{
    public static function codeSamples(): iterable
    {
        yield 'Code without declare is unchanged' => [<<<'PHP'
            <?php
            
            echo 'declare';
            
            PHP];

        yield 'Declare in first line stays unchanged' => [<<<'PHP'
            <?php declare(strict_types=1);
            
            echo 'strict_types=1';
            
            PHP];

        yield 'Different declare directive is ignored' => [<<<'PHP'
            <?php
            
            declare(ticks=1);
            echo 'strict_types=1';
            
            PHP];

        yield 'Declare is moved to first line' => [<<<'PHP'
            <?php
            
            declare(strict_types=1);
            echo 'declare';
            
            PHP, <<<'PHP'
            <?php declare(strict_types=1);
            
            echo 'declare';
            
            PHP];

        yield 'Declare is moved with following whitespace' => [<<<'PHP'
            <?php echo 'First line, huh?';
            
            /* Comment */
            declare(strict_types=1);
            
            echo 'declare';
            
            PHP, <<<'PHP'
            <?php declare(strict_types=1);
            
            echo 'First line, huh?';
            
            /* Comment */
            echo 'declare';
            
            PHP];
    }

    protected function fixer(): OpeningTagLineSpacingFixer
    {
        return new OpeningTagLineSpacingFixer();
    }

    protected function properties(): array
    {
        return ['name' => 'Polymorphine/opening_tag_line_spacing', 'priority' => -39];
    }
}
