# Mykhailo_FeaturedProductsHyva

Production-ready Magento 2 module demonstrating:
- Admin CRUD (UI Components) for "Featured Product" entities
- Hyvä-compatible frontend template (Alpine.js server-side bootstrapped)
- Varnish-friendly caching via cache tags / full_page invalidation
- REST and GraphQL endpoints
- PHPUnit unit test

## Installation

1. Copy the module to Magento `app/code`:
   ```bash
   mkdir -p app/code/Mykhailo/FeaturedProductsHyva
   cp -r <module-folder>/* app/code/Mykhailo/FeaturedProductsHyva/
   ```

2. Enable module and update DB:
   ```bash
   bin/magento module:enable Mykhailo_FeaturedProductsHyva
   bin/magento setup:upgrade
   bin/magento setup:di:compile
   bin/magento cache:flush
   ```

3. Hyvä theme:
   - Hyvä is a commercial theme. Purchase and install according to Hyvä docs:
     ```
     composer config repositories.hyva composer https://repo.hyva.io
     composer require hyva-themes/magento2-default-theme
     ```
   - Deploy static content and set theme in Admin: `Content → Design → Configuration`.

4. Varnish:
   - Configure Magento to use Varnish: `Stores → Configuration → Advanced → System → Full Page Cache`.
   - Ensure Varnish is running and Magento's vcl is imported.
   - This module relies on cache tags. On save/delete Product or Featured entity the module invalidates `full_page` cache which triggers Varnish bans.

## How it works 

- Admin: `Catalog → Featured Products (Hyva)` - CRUD entries.
- Frontend: open `/featured` — page renders Hyvä template `featured.phtml`.
  - Server renders initial products JSON into the DOM.
  - Alpine.js uses that JSON for interactivity.
- Cache:
  - Block sets identities (cache tags) such as `featured_product_list` and `featured_product_{id}`.
  - On save/delete, observer cleans `full_page` cache so Varnish receives ban by those tags.
- GraphQL:
  - Query `featuredProducts { entity_id product_id name sku url image price }`

## Running tests

From Magento root:
```bash
vendor/bin/phpunit -c app/code/Mykhailo/FeaturedProductsHyva/phpunit.xml.dist
```


