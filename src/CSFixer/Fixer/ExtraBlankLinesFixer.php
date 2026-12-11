<?php declare(strict_types=1);

/*
 * This file is part of Polymorphine/Dev package.
 *
 * (c) Shudd3r <q3.shudder@gmail.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Polymorphine\Dev\CSFixer\Fixer;

use PhpCsFixer\Fixer\FixerInterface;
use PhpCsFixer\FixerDefinition\FixerDefinition;
use PhpCsFixer\Tokenizer\Token;
use PhpCsFixer\Tokenizer\Tokens;
use SplFileInfo;


final class ExtraBlankLinesFixer implements FixerInterface
{
    public function getName(): string
    {
        return 'Polymorphine/extra_blank_lines';
    }

    public function getDefinition(): FixerDefinition
    {
        return new FixerDefinition('Two blank lines before class definition and at least one after namespace.', []);
    }

    public function isCandidate(Tokens $tokens): bool
    {
        return true;
    }

    public function isRisky(): bool
    {
        return false;
    }

    public function supports(SplFileInfo $file): bool
    {
        return true;
    }

    public function getPriority(): int
    {
        return -40;
    }

    public function fix(SplFileInfo $file, Tokens $tokens): void
    {
        $idx = $tokens->getSize() - 1;

        $classSpacingIdx = null;
        while ($idx = $tokens->getPrevTokenOfKind($idx, [[T_WHITESPACE]])) {
            if (!$this->hasLineBreak($tokens[$idx])) { continue; }
            if ($this->isClassDef($idx + 1, $tokens)) {
                $def = $idx + 1;
                $idx = $tokens->getPrevMeaningfulToken($idx);

                $classSpacingIdx = $this->twoLinesBeforeClass($idx, $def, $tokens);
                continue;
            }

            if ($tokens[$idx + 1]->isGivenKind(T_NAMESPACE)) {
                $this->oneLineAfterNamespace($idx, $tokens, $classSpacingIdx);
            }

            $content = $tokens[$idx]->getContent();
            $parts   = explode("\n", $content);
            $max     = $this->isTagLineBreak($tokens[$idx - 1]) ? 1 : 2;
            $lines   = count($parts) - 1;

            $correctLinebreaks = $lines <= $max && substr($content, 0, $lines) === str_repeat("\n", $lines);
            if ($correctLinebreaks) { continue; }

            $tokens[$idx] = new Token([T_WHITESPACE, str_repeat("\n", min($lines, $max)) . $parts[$lines]]);
        }
    }

    private function isClassDef(int $idx, Tokens $tokens): bool
    {
        $isClass = static fn (int $idx): bool => $tokens[$idx]->isGivenKind([T_TRAIT, T_INTERFACE, T_CLASS]);
        return $isClass($idx) || $tokens[$idx]->isGivenKind([T_FINAL, T_ABSTRACT]) && $isClass($idx + 2);
    }

    private function twoLinesBeforeClass(int $idx, int $def, Tokens $tokens): ?int
    {
        $fixed = null;
        while ($idx++ < $def) {
            if (!$this->hasLineBreak($tokens[$idx])) { continue; }
            $tokens[$idx] = new Token([T_WHITESPACE, "\n\n\n"]);
            $fixed = $idx;
            break;
        }

        while ($idx++ < $def) {
            $spacingWhitespace = $tokens[$idx]->isWhitespace() && $tokens[$idx]->getContent() !== "\n";
            if (!$spacingWhitespace) { continue; }
            $tokens[$idx] = new Token([T_WHITESPACE, "\n"]);
        }

        return $fixed;
    }

    private function oneLineAfterNamespace(int $idx, Tokens $tokens, ?int $classSpacingIdx): void
    {
        $next = $tokens->getNextTokenOfKind($idx + 1, [';', '{', [T_CLOSE_TAG]]);
        if (!$tokens[$next]->equals(';')) { return; }

        do {
            $next++;
        } while (!$this->hasLineBreak($tokens[$next]));

        if ($next === $classSpacingIdx) { return; }
        $tokens->ensureWhitespaceAtIndex($next, 0, "\n\n");
    }

    private function hasLineBreak(Token $token): bool
    {
        return $token->isWhitespace() && strpos($token->getContent(), "\n") !== false;
    }

    private function isTagLineBreak(Token $token): bool
    {
        return $token->isGivenKind(T_OPEN_TAG) && substr($token->getContent(), -1) === "\n";
    }
}
