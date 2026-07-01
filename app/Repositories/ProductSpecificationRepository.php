<?php
namespace App\Repositories;
use App\Models\ProductSpecification;
use App\Repositories\Interfaces\ProductSpecificationRepositoryInterface;

class ProductSpecificationRepository extends BaseRepository implements ProductSpecificationRepositoryInterface
{
    public function __construct(ProductSpecification $model)
    {
        parent::__construct($model);
    }

      public function createMany(int $productId, array $specifications)
      {
          foreach ($specifications as $index => $spec) {

              $this->create([
                  'product_id' => $productId,
                  'name' => $spec['name'],  
                  'value' => $spec['value'], 
                  'sort_order' => $index + 1
              ]);
          }
      }

    public function deleteByProduct(int $productId)
    {
        $this->model
            ->where('product_id',$productId)
            ->delete();
    }
}