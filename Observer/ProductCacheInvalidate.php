<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Cache\FrontendInterface;
use Magento\Framework\App\Cache\Frontend\Pool as FrontendPool;

class ProductCacheInvalidate implements ObserverInterface
{
    private TypeListInterface $typeList;
    private FrontendPool $cacheFrontendPool;

    /**
     * @param TypeListInterface $typeList
     * @param FrontendPool $cacheFrontendPool
     */
    public function __construct(TypeListInterface $typeList, FrontendPool $cacheFrontendPool)
    {
        $this->typeList = $typeList;
        $this->cacheFrontendPool = $cacheFrontendPool;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        // Invalidate full_page cache so Varnish receives ban for tags.
        $this->typeList->cleanType('full_page');

        // Additionally, clean our custom cache frontends if any
        foreach ($this->cacheFrontendPool as $cacheFrontend) {
            try {
                $cacheFrontend->getBackend()->clean();
            } catch (\Exception $e) {
                // add logger here
            }
        }
    }
}

