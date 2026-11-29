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

use Polymorphine\Dev\CSFixer\FixerSetup;
use PhpCsFixer\Fixer\FixerInterface;
use PhpCsFixer\Tokenizer\Tokens;
use PhpCsFixer\FixerFactory;
use PhpCsFixer\RuleSet\RuleSet;
use PhpCsFixer\Runner\Runner;
use PhpCsFixer\WhitespacesFixerConfig;
use SplFileInfo;


class FixerTestRunner
{
    private static self $compoundRunner;

    public static function batch(): self
    {
        if (isset(self::$compoundRunner)) { return self::$compoundRunner; }

        FixerSetup::init(dirname(__DIR__, 2));
        $config = FixerSetup::config();

        $fixerFactory = new FixerFactory();
        $fixerFactory->registerBuiltInFixers();
        $fixerFactory->registerCustomFixers($config->getCustomFixers());

        $fixers = $fixerFactory
            ->useRuleSet(new RuleSet($config->getRules()))
            ->setWhitespacesConfig(new WhitespacesFixerConfig($config->getIndent(), $config->getLineEnding()))
            ->getFixers();

        return self::$compoundRunner = new self($fixers);
    }

    private array $fixers;

    /**
     * @param array<FixerInterface> $fixers
     */
    public function __construct(array $fixers)
    {
        $this->fixers = $fixers;
    }

    /** @see Runner::fixFile() */
    public function fix(string $sourceCode): FixResult
    {
        $file    = new SplFileInfo(__FILE__);
        $applied = [];
        $tokens  = Tokens::fromCode($sourceCode);
        foreach ($this->fixers as $fixer) {
            $this->applyFixer($tokens, $fixer, $file) && $applied[] = $fixer->getName();
        }
        return new FixResult($tokens->generateCode(), $applied);
    }

    private function applyFixer(Tokens $tokens, FixerInterface $fixer, SplFileInfo $file): bool
    {
        if (!$fixer->isCandidate($tokens)) { return false; }
        $fixer->fix($file, $tokens);
        if (!$tokens->isChanged()) { return false; }
        $tokens->clearEmptyTokens();
        $tokens->clearChanged();
        return true;
    }
}
