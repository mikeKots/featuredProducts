<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\Cache\TypeListInterface;
use Mykhailo\FeaturedProductsHyva\Api\FeaturedProductRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\DataObject\IdentityInterface;

class Featured extends Template implements IdentityInterface
{
    private FeaturedProductRepositoryInterface $featuredRepo;
    private ProductRepositoryInterface $productRepo;
    private TypeListInterface $typeList;

    /**
     * @param Template\Context $context
     * @param FeaturedProductRepositoryInterface $featuredRepo
     * @param ProductRepositoryInterface $productRepo
     * @param TypeListInterface $typeList
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        FeaturedProductRepositoryInterface $featuredRepo,
        ProductRepositoryInterface $productRepo,
        TypeListInterface $typeList,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->featuredRepo = $featuredRepo;
        $this->productRepo = $productRepo;
        $this->typeList = $typeList;
    }

    /**
     * Hardcoded cache lifetime in seconds
     *
     * @return int
     */
    public function getCacheLifetime(): int
    {
        return 3600;
    }

    /**
     * Provide a tag for page cache / varnish invalidation
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        $items = $this->featuredRepo->getList();
        $tags = ['featured_product_list'];
        foreach ($items as $item) {
            $tags[] = 'featured_product_' . $item->getId();
        }
        return $tags;
    }

    /**
     * Return an array of products suitable for Hyvä/Alpine usage
     * [
     *   ['id'=>..., 'name'=>..., 'sku'=>..., 'url'=>..., 'image'=>..., 'price'=>...],
     *   ...
     * ]
     */
    public function getFeaturedProducts(): array
    {
        $items = $this->featuredRepo->getList();
        $result = [];
        foreach ($items as $feat) {
            try {
                $product = $this->productRepo->getById($feat->getProductId());
                $result[] = [
                    'id' => (int)$product->getId(),
                    'sku' => (string)$product->getSku(),
                    'name' => (string)$product->getName(),
                    'url' => $product->getProductUrl(),
                    'image' => $product->getData('small_image'),
                    'price' => (string)$product->getPrice(),
                    'position' => $feat->getPosition()
                ];
            } catch (\Exception $e) {
                // add logger here
            }
        }
        return $result;
    }
}

