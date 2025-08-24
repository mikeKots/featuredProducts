<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class FeaturedProduct extends AbstractDb
{
    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('mykhailo_featured_product', 'entity_id');
    }
}

