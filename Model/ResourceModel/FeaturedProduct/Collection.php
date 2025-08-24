<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Mykhailo\FeaturedProductsHyva\Model\FeaturedProduct as Model;
use Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct as ResourceModel;

class Collection extends AbstractCollection
{
    protected string $_idFieldName = 'entity_id';

    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}

