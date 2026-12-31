<?php /** @noinspection PhpDeprecationInspection the replacement only finds blocks by identifier, not by ID */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogBlock\Block;

use FeWeDev\Base\Variables;
use Infrangible\CatalogBlock\Model\BlockId;
use Magento\Cms\Block\Block;
use Magento\Cms\Model\Block as BlockModel;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;

/**
 * Shows the CMS block that is selected in an attribute of the product or category of the page.
 */
class SelectedBlock extends AbstractBlock implements IdentityInterface
{
    /**
     * @param Context $context
     * @param BlockId $blockId
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected BlockId $blockId,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the content of the CMS block. Magento leaves out disabled blocks and those of other store views.
     *
     * @return string
     * @throws LocalizedException
     */
    protected function _toHtml(): string
    {
        $blockId = $this->getSelectedId();

        if ($blockId === 0) {
            return '';
        }

        $html = $this->getLayout()->createBlock(Block::class, '', ['data' => ['block_id' => $blockId]])->toHtml();

        return trim($html) === '' ? '' : sprintf(
            '<div class="%s">%s</div>',
            $this->_escaper->escapeHtmlAttr($this->variables->stringValueOrDefault($this->getData('css_class'))),
            $html
        );
    }

    /**
     * Returns the cache tag of the CMS block, so that the page is renewed when the block changes.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        $blockId = $this->getSelectedId();

        return $blockId === 0 ? [] : [BlockModel::CACHE_TAG . '_' . $blockId];
    }

    /**
     * Returns the ID of the selected CMS block, or 0.
     *
     * @return int
     */
    private function getSelectedId(): int
    {
        return $this->blockId->get(
            $this->variables->stringValueOrDefault($this->getData('entity')),
            $this->variables->stringValueOrDefault($this->getData('attribute_code'))
        );
    }
}
