<?php

declare(strict_types=1);

/*
 * This file is part of the "typo3_backend_themes" TYPO3 CMS extension.
 *
 * (c) 2026 Konrad Michalik <hej@konradmichalik.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KonradMichalik\Typo3BackendThemes\Tests\Unit\Configuration;

use PHPUnit\Framework\Attributes\{CoversNothing, Test};
use PHPUnit\Framework\TestCase;

use function dirname;

/**
 * RequestMiddlewaresTest.
 *
 * @author Konrad Michalik <hej@konradmichalik.dev>
 * @license GPL-2.0-or-later
 */
#[CoversNothing]
final class RequestMiddlewaresTest extends TestCase
{
    /**
     * TYPO3 silently ignores unknown identifiers, so a renamed core middleware goes unnoticed.
     */
    #[Test]
    public function orderingReferencesOnlyExistingMiddlewares(): void
    {
        $root = dirname(__DIR__, 3);
        $own = (require $root.'/Configuration/RequestMiddlewares.php')['backend'];
        $core = (require $root.'/vendor/typo3/cms-backend/Configuration/RequestMiddlewares.php')['backend'];

        $references = [];
        foreach ($own as $middleware) {
            $references = [...$references, ...$middleware['before'] ?? [], ...$middleware['after'] ?? []];
        }

        self::assertSame([], array_values(array_diff($references, array_keys($core + $own))));
    }
}
