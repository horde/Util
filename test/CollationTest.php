<?php

declare(strict_types=1);

namespace Horde\Util\Test;

use Horde\Util\Collation;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Collator;

#[CoversClass(Collation::class)]
class CollationTest extends TestCase
{
    protected function tearDown(): void
    {
        Collation::disableIntl(false);
        Collation::setLocale(null);
    }

    public function testCompareUsesLocaleRules(): void
    {
        if (!class_exists(Collator::class)) {
            $this->markTestSkipped('ext-intl not available');
        }
        // Byte-wise, "Ä" (0xC3 0x84) sorts after "Z"; German rules put it next to "A".
        $this->assertLessThan(0, Collation::compare('Ärger', 'Zebra', 'de_DE'));
        $this->assertGreaterThan(0, Collation::compare('Ärger', 'Zebra', 'sv_SE'));
    }

    public function testSortAndAsort(): void
    {
        if (!class_exists(Collator::class)) {
            $this->markTestSkipped('ext-intl not available');
        }
        $list = ['z' => 'Zebra', 'a' => 'Ärger', 'b' => 'Apfel'];

        $sorted = $list;
        $this->assertTrue(Collation::asort($sorted, 'de_DE'));
        $this->assertSame(['b', 'a', 'z'], array_keys($sorted));

        $sorted = $list;
        $this->assertTrue(Collation::sort($sorted, 'de_DE'));
        $this->assertSame(['Apfel', 'Ärger', 'Zebra'], $sorted);
    }

    public function testFallbackIsBytewise(): void
    {
        Collation::disableIntl(true);
        $this->assertGreaterThan(0, Collation::compare('Ärger', 'Zebra', 'de_DE'));
        $this->assertSame(0, Collation::compare('a', 'a'));

        $list = ['z' => 'Zebra', 'a' => 'Ärger', 'b' => 'Apfel'];
        Collation::asort($list);
        $this->assertSame(['b', 'z', 'a'], array_keys($list));
        Collation::sort($list);
        $this->assertSame(['Apfel', 'Zebra', 'Ärger'], $list);
    }
}
