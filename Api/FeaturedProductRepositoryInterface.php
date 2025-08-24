<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Api;

use Mykhailo\FeaturedProductsHyva\Api\Data\FeaturedProductInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * @api
 */
interface FeaturedProductRepositoryInterface
{
    /**
     * @throws NoSuchEntityException
     */
    public function getById(int $id): FeaturedProductInterface;

    /**
     * @param FeaturedProductInterface $entity
     * @return FeaturedProductInterface
     */
    public function save(FeaturedProductInterface $entity): FeaturedProductInterface;

    /**
     * @param FeaturedProductInterface $entity
     * @return bool
     */
    public function delete(FeaturedProductInterface $entity): bool;

    /**
     * @param int $id
     * @return bool
     */
    public function deleteById(int $id): bool;

    /**
     * @return FeaturedProductInterface[]
     */
    public function getList(): array;
}

