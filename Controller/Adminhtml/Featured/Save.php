<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Controller\Adminhtml\Featured;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\Result\Redirect;
use Mykhailo\FeaturedProductsHyva\Api\FeaturedProductRepositoryInterface;
use Mykhailo\FeaturedProductsHyva\Model\FeaturedProductFactory;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'Mykhailo_FeaturedProductsHyva::manage';

    private FeaturedProductRepositoryInterface $repository;
    private FeaturedProductFactory $factory;

    /**
     * @param Action\Context $context
     * @param FeaturedProductRepositoryInterface $repository
     * @param FeaturedProductFactory $factory
     */
    public function __construct(
        Action\Context $context,
        FeaturedProductRepositoryInterface $repository,
        FeaturedProductFactory $factory
    ) {
        parent::__construct($context);
        $this->repository = $repository;
        $this->factory = $factory;
    }

    /**
     * @return Redirect
     */
    public function execute(): Redirect
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();
        if (!$data) {
            return $resultRedirect->setPath('*/*/index');
        }
        try {
            $id = isset($data['entity_id']) ? (int)$data['entity_id'] : null;
            $model = $id ? $this->repository->getById($id) : $this->factory->create();
            $model->setProductId((int)$data['product_id'])
                ->setPosition((int)$data['position'])
                ->setIsActive((bool)$data['is_active']);
            $this->repository->save($model);
            $this->messageManager->addSuccessMessage(__('Featured Product saved.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $resultRedirect->setPath('*/*/index');
    }
}

