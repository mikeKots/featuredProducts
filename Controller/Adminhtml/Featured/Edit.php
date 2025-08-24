<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Controller\Adminhtml\Featured;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'Mykhailo_FeaturedProductsHyva::manage';

    private PageFactory $pageFactory;

    /**
     * @param Action\Context $context
     * @param PageFactory $pageFactory
     */
    public function __construct(
        Action\Context $context,
        PageFactory $pageFactory
    ) {
        parent::__construct($context);
        $this->pageFactory = $pageFactory;
    }

    /**
     * @return mixed
     */
    public function execute(): mixed
    {
        $page = $this->pageFactory->create();
        $page->getConfig()->getTitle()->prepend(__('Edit Featured Product'));
        return $page;
    }
}

