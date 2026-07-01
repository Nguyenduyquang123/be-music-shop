<?php 
namespace App\Repositories;
use App\Models\ProductImage;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;

class ProductImageRepository extends BaseRepository implements ProductImageRepositoryInterface
{
    public function __construct(ProductImage $model)
    {
        parent::__construct($model);
    }

    public function createMany(int $productId,array $images)
    {
        foreach($images as $index=>$image){

            $this->create([
                'product_id'=>$productId,
                'image'=>$image,
                'sort_order'=>$index+1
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