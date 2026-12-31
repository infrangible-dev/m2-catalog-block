<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogBlock\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogBlock\Model\BlockId;
use Infrangible\Core\Helper\Registry;
use Magento\Framework\DataObject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests finding the selected CMS block.
 */
class BlockIdTest extends TestCase
{
    /**
     * Only a selected block has an ID.
     *
     * @param mixed $value
     * @param int $expected
     *
     * @dataProvider getValues
     * @return void
     */
    #[DataProvider('getValues')]
    public function testValue(mixed $value, int $expected): void
    {
        $registry = $this->createStub(Registry::class);
        $registry->method('registry')->willReturnMap(
            [['current_product', new DataObject(['landing_page' => $value])]]
        );

        $this->assertSame($expected, (new BlockId($registry, new Variables()))->get('product', 'landing_page'));
    }

    /**
     * Returns the values of the attribute.
     *
     * @return array<string, array{mixed, int}>
     */
    public static function getValues(): array
    {
        return ['selected' => ['12', 12], 'not set' => [null, 0], 'empty' => ['', 0], 'none' => ['0', 0]];
    }

    /**
     * Pages without a product have no block.
     *
     * @return void
     */
    public function testWithoutProduct(): void
    {
        $blockId = new BlockId($this->createStub(Registry::class), new Variables());

        $this->assertSame(0, $blockId->get('product', 'landing_page'));
    }
}
