<?php
declare(strict_types=1);

namespace Mykhailo\FeaturedProductsHyva\Test\Unit\Model;

use PHPUnit\Framework\TestCase;
use Mykhailo\FeaturedProductsHyva\Model\FeaturedProductRepository;
use Mykhailo\FeaturedProductsHyva\Model\FeaturedProductFactory;
use Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct as FeaturedProductResource;
use Mykhailo\FeaturedProductsHyva\Model\ResourceModel\FeaturedProduct\CollectionFactory;
use Magento\Framework\Event\ManagerInterface;
use Mykhailo\FeaturedProductsHyva\Model\FeaturedProduct;
use Magento\Framework\Exception\NoSuchEntityException;

class FeaturedProductRepositoryTest extends TestCase
{
    public function testGetByIdThrowsExceptionWhenNotFound(): void
    {
        $resource = $this->createMock(FeaturedProductResource::class);
        $factory  = $this->createMock(FeaturedProductFactory::class);
        $collectionFactory = $this->createMock(CollectionFactory::class);
        $eventManager = $this->createMock(ManagerInterface::class);

        $model = $this->createMock(FeaturedProduct::class);
        $model->method('getId')->willReturn(null);

        $factory->method('create')->willReturn($model);

        $resource->expects($this->once())->method('load')->with($model, 1);

        $repo = new FeaturedProductRepository($resource, $factory, $collectionFactory, $eventManager);

        $this->expectException(NoSuchEntityException::class);
        $repo->getById(1);
    }
}

