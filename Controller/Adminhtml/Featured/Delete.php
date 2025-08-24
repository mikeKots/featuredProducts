<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Controller\Adminhtml\Featured;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\Redirect;
use Mykhailo\FeaturedProductsHyva\Api\FeaturedProductRepositoryInterface;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'Mykhailo_FeaturedProductsHyva::manage';

    private FeaturedProductRepositoryInterface $repository;

    /**
     * @param Action\Context $context
     * @param FeaturedProductRepositoryInterface $repository
     */
    public function __construct(
        Action\Context $context,
        FeaturedProductRepositoryInterface $repository
    ) {
        parent::__construct($context);
        $this->repository = $repository;
    }

    /**
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $id = (int)$this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();
        try {
            $this->repository->deleteById($id);
            $this->messageManager->addSuccessMessage(__('Featured Product deleted.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $resultRedirect->setPath('*/*/index');
    }
}

