<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Mykhailo\FeaturedProductsHyva\Api\FeaturedProductRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;

class FeaturedProductsResolver implements ResolverInterface
{
    private FeaturedProductRepositoryInterface $repository;
    private ProductRepositoryInterface $productRepository;

    /**
     * @param FeaturedProductRepositoryInterface $repository
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        FeaturedProductRepositoryInterface $repository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->repository = $repository;
        $this->productRepository = $productRepository;
    }

    /**
     * @param $field
     * @param $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     */
    public function resolve($field, $context, ResolveInfo $info, array $value = null, array $args = null): array
    {
        $list = $this->repository->getList();
        $result = [];
        foreach ($list as $item) {
            try {
                $product = $this->productRepository->getById($item->getProductId());
                $result[] = [
                    'entity_id' => $item->getId(),
                    'product_id' => $item->getProductId(),
                    'position' => $item->getPosition(),
                    'is_active' => $item->isActive(),
                    'name' => $product->getName(),
                    'sku' => $product->getSku(),
                    'url' => $product->getProductUrl(),
                    'image' => $product->getData('small_image'),
                    'price' => (string)$product->getPrice()
                ];
            } catch (\Exception $e) {
                // add logger here
            }
        }
        return $result;
    }
}

