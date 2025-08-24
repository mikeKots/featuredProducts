<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Api\Data;

interface FeaturedProductInterface
{
    public const ENTITY_ID  = 'entity_id';
    public const PRODUCT_ID = 'product_id';
    public const POSITION   = 'position';
    public const IS_ACTIVE  = 'is_active';

    /**
     * @return int|null
     */
    public function getId(): ?int;

    /**
     * @param int $id
     * @return self
     */
    public function setId(int $id): self;

    /**
     * @return int
     */
    public function getProductId(): int;

    /**
     * @param int $productId
     * @return self
     */
    public function setProductId(int $productId): self;

    /**
     * @return int
     */
    public function getPosition(): int;

    /**
     * @param int $position
     * @return self
     */
    public function setPosition(int $position): self;

    /**
     * @return bool
     */
    public function isActive(): bool;

    /**
     * @param bool $isActive
     * @return self
     */
    public function setIsActive(bool $isActive): self;
}

