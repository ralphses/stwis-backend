<?php

namespace App\Listeners;

use App\Events\ProductCategoryDeletedEvent;
use App\Services\ProductCategoryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProductCategoryDeletedEventListener
{
    protected ProductCategoryService $productCategoryService;
    /**
     * Create the event listener.
     */
    public function __construct(ProductCategoryService $productCategoryService)
    {
        $this->productCategoryService = $productCategoryService;
    }

    /**
     * Handle the event.
     */
    public function handle(ProductCategoryDeletedEvent $event): void
    {
        $references = $event->getReferences();
        $isMain = $event->isMain();

        $this->productCategoryService->moveProductsToOthers($references, $isMain);

    }
}
