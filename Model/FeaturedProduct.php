<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Model;

use Magento\Framework\Model\AbstractModel;
use Mykhailo\FeaturedProductsHyva\Api\Data\FeaturedProductInterface;
use Magento\Framework\DataObject\IdentityInterface;

class FeaturedProduct extends AbstractModel implements FeaturedProductInterface, IdentityInterface
{
    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(\Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct::class);
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        $id = $this->getData(self::ENTITY_ID);
        return $id !== null ? (int)$id : null;
    }

    /**
     * @param int $id
     * @return FeaturedProductInterface
     */
    public function setId(int $id): FeaturedProductInterface
    {
        return $this->setData(self::ENTITY_ID, $id);
    }

    /**
     * @return int
     */
    public function getProductId(): int
    {
        return (int)$this->getData(self::PRODUCT_ID);
    }

    /**
     * @param int $productId
     * @return FeaturedProductInterface
     */
    public function setProductId(int $productId): FeaturedProductInterface
    {
        return $this->setData(self::PRODUCT_ID, $productId);
    }

    /**
     * @return int
     */
    public function getPosition(): int
    {
        return (int)$this->getData(self::POSITION);
    }

    /**
     * @param int $position
     * @return FeaturedProductInterface
     */
    public function setPosition(int $position): FeaturedProductInterface
    {
        return $this->setData(self::POSITION, $position);
    }

    /**
     * @return bool
     */
    public function isActive(): bool
    {
        return (bool)$this->getData(self::IS_ACTIVE);
    }

    /**
     * @param bool $isActive
     * @return FeaturedProductInterface
     */
    public function setIsActive(bool $isActive): FeaturedProductInterface
    {
        return $this->setData(self::IS_ACTIVE, $isActive);
    }

    /**
     * @return array|string[]
     */
    public function getIdentities(): array
    {
        $id = $this->getId();
        if ($id) {
            return ['featured_product_' . $id];
        }
        return [];
    }
}

