# Infrangible Catalog Block

Shows CMS blocks on product and category pages, selected directly in the product or category: a size guide below
all shoes, a campaign above a new product or a longer text below the products of a category.

## Usage

Magento can only show a CMS block above the products of a category. This module adds three more places:

| Place                     | Field                        | Where to find it            |
|---------------------------|------------------------------|-----------------------------|
| Above the product         | CMS Block Above the Product  | product, section "Content"  |
| Below the product details | CMS Block Below the Product  | product, section "Content"  |
| Below the product list    | CMS Block Below the Products | category, section "Content" |

- All fields can have different values per store view. The product fields can also be changed for many products at once
  with the action "Update attributes" in the product grid.
- Disabled blocks and blocks of other store views are not shown.
- Pages in the full page cache are renewed when a selected block changes.
- The blocks have the CSS classes `product-cms-block-top`, `product-cms-block-bottom` and `category-cms-block-bottom`.

The attributes have the codes `landing_page` and `landing_page_footer`. If they already exist, they are used as they
are.

## Hyvä

Hyvä themes are supported without another module.

The styles are part of the styles of the theme, which have to be generated again after the installation:

```bash
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
```

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-block
bin/magento module:enable Infrangible_CatalogBlock
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Block is licensed under the MIT License - see the LICENSE file for details.
