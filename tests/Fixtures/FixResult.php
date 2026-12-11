<?php declare(strict_types=1);

/*
 * This file is part of Polymorphine/Dev package.
 *
 * (c) Shudd3r <q3.shudder@gmail.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Polymorphine\Dev\Tests\Fixtures;


class FixResult
{
    public string $fixedCode;
    public array  $appliedFixers;

    public function __construct(string $fixedCode, array $appliedFixers)
    {
        $this->fixedCode     = $fixedCode;
        $this->appliedFixers = $appliedFixers;
    }
}
