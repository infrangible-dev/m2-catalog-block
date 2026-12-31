<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogBlock\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Category\Attribute\Source\Page;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Catalog\Setup\Patch\Data\InstallDefaultCategories;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Validator\ValidateException;

/**
 * Adds the attributes with the CMS blocks to products and categories.
 */
class BlockAttributes implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param CategorySetupFactory $categorySetupFactory
     */
    public function __construct(
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected CategorySetupFactory $categorySetupFactory
    ) {
    }

    /**
     * Adds the missing attributes. The codes are the ones of the former module, so its values are kept.
     *
     * @return static
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function apply(): static
    {
        $categorySetup = $this->categorySetupFactory->create(['setup' => $this->moduleDataSetup]);

        $attributes = [
            [Product::ENTITY, 'landing_page', 'CMS Block Above the Product', 'Content', 200],
            [Product::ENTITY, 'landing_page_footer', 'CMS Block Below the Product', 'Content', 210],
            [Category::ENTITY, 'landing_page_footer', 'CMS Block Below the Products', 'Display Settings', 61]
        ];

        foreach ($attributes as [$entityType, $code, $label, $group, $sortOrder]) {
            if (! $categorySetup->getAttributeId($entityType, $code)) {
                $categorySetup->addAttribute(
                    $entityType,
                    $code,
                    [
                        'type'         => 'int',
                        'label'        => $label,
                        'input'        => 'select',
                        'source'       => Page::class,
                        'global'       => ScopedAttributeInterface::SCOPE_STORE,
                        'required'     => false,
                        'user_defined' => true,
                        'group'        => $group,
                        'sort_order'   => $sortOrder
                    ]
                );
            }
        }

        return $this;
    }

    /**
     * The attribute sets have to exist, also if the module is installed together with Magento.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [InstallDefaultCategories::class];
    }

    /**
     * There are no former names of this patch.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
