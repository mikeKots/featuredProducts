<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Model;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Mykhailo\FeaturedProductsHyva\Api\FeaturedProductRepositoryInterface;
use Mykhailo\FeaturedProductsHyva\Api\Data\FeaturedProductInterface;
use Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct as FeaturedResource;
use Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct\CollectionFactory;

class FeaturedProductRepository implements FeaturedProductRepositoryInterface
{
    private FeaturedResource $resource;
    private FeaturedProductFactory $factory;
    private CollectionFactory $collectionFactory;
    private EventManager $eventManager;

    /**
     * @param FeaturedResource $resource
     * @param FeaturedProductFactory $factory
     * @param CollectionFactory $collectionFactory
     * @param EventManager $eventManager
     */
    public function __construct(
        FeaturedResource $resource,
        FeaturedProductFactory $factory,
        CollectionFactory $collectionFactory,
        EventManager $eventManager
    ) {
        $this->resource = $resource;
        $this->factory = $factory;
        $this->collectionFactory = $collectionFactory;
        $this->eventManager = $eventManager;
    }

    /**
     * @param int $id
     * @return FeaturedProductInterface
     */
    public function getById(int $id): FeaturedProductInterface
    {
        $model = $this->factory->create();
        $this->resource->load($model, $id);
        if (!$model->getId()) {
            throw new NoSuchEntityException(__('Featured Product with id "%1" does not exist.', $id));
        }
        return $model;
    }

    /**
     * @param FeaturedProductInterface $entity
     * @return FeaturedProductInterface
     */
    public function save(FeaturedProductInterface $entity): FeaturedProductInterface
    {
        $this->resource->save($entity);
        $this->eventManager->dispatch('mykhailo_featured_save_after', ['entity' => $entity]);
        return $entity;
    }

    /**
     * @param FeaturedProductInterface $entity
     * @return bool
     */
    public function delete(FeaturedProductInterface $entity): bool
    {
        $this->resource->delete($entity);
        $this->eventManager->dispatch('mykhailo_featured_delete_after', ['entity' => $entity]);
        return true;
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deleteById(int $id): bool
    {
        $entity = $this->getById($id);
        return $this->delete($entity);
    }

    /**
     * @return array|FeaturedProductInterface[]
     */
    public function getList(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('is_active', 1);
        $collection->setOrder('position', 'ASC');
        return array_values($collection->getItems());
    }
}

