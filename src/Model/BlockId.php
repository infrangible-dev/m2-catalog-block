<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogBlock\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Registry;
use Magento\Framework\DataObject;

/**
 * Finds the CMS blocks that are selected in the product or category of the page.
 */
class BlockId
{
    /**
     * @param Registry $registryHelper
     * @param Variables $variables
     */
    public function __construct(protected Registry $registryHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the ID of the CMS block, or 0 if none is selected.
     *
     * @param string $entity "product" or "category"
     * @param string $attributeCode
     *
     * @return int
     */
    public function get(string $entity, string $attributeCode): int
    {
        $object = $this->registryHelper->registry('current_' . $entity);

        $blockId = $object instanceof DataObject ? $object->getData($attributeCode) : null;

        return is_numeric($blockId) ? $this->variables->intValue($blockId) : 0;
    }
}
