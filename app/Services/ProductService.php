<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Repositories\Interfaces\ProductImageRepositoryInterface;

use App\Repositories\Interfaces\ProductSpecificationRepositoryInterface;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private ProductImageRepositoryInterface $imageRepository,
        private ProductSpecificationRepositoryInterface $specRepository
    ){}

    public function index(array $filters=[])
    {
        return $this->productRepository
            ->getList($filters);
    }

    public function show($id)
    {
        $product=$this->productRepository
            ->findProduct($id);

        if(!$product){
            abort(404,'Product not found.');
        }

        return $product;
    }

    public function store(array $data)
    {
        return DB::transaction(function() use($data){

            if(isset($data['thumbnail'])){
                $data['thumbnail']=$data['thumbnail']
                    ->store('products','public');
            }

            $data['slug']=Str::slug($data['name']);

            $product=$this->productRepository
                ->createProduct($data);

            $this->saveImages($product->id,$data);

            $this->saveSpecifications($product->id,$data);

            return $this->productRepository
                ->findProduct($product->id);

        });
    }

    public function update($id,array $data)
    {
        return DB::transaction(function() use($id,$data){

            $product=$this->productRepository
                ->findProduct($id);

            if(!$product){
                abort(404);
            }

            if(isset($data['thumbnail'])){

                if($product->thumbnail){
                    Storage::disk('public')->delete($product->thumbnail);
                }

                $data['thumbnail']=$data['thumbnail']
                    ->store('products','public');
            }

            $data['slug']=Str::slug($data['name']);

            $this->productRepository
                ->updateProduct($product,$data);

            if(isset($data['images'])){

                foreach($product->images as $image){
                    Storage::disk('public')->delete($image->image);
                }

                $this->imageRepository
                    ->deleteByProduct($product->id);

                $this->saveImages($product->id,$data);
            }

            if(isset($data['specifications'])){

                $this->specRepository
                    ->deleteByProduct($product->id);

                $this->saveSpecifications($product->id,$data);
            }

            return $this->productRepository
                ->findProduct($product->id);

        });
    }

    public function destroy($id)
    {
        return DB::transaction(function() use($id){

            $product=$this->productRepository
                ->findProduct($id);

            if(!$product){
                abort(404);
            }

            if($product->thumbnail){
                Storage::disk('public')->delete($product->thumbnail);
            }

            foreach($product->images as $image){
                Storage::disk('public')->delete($image->image);
            }

            $this->imageRepository
                ->deleteByProduct($product->id);

            $this->specRepository
                ->deleteByProduct($product->id);

            $this->productRepository
                ->deleteProduct($product);

        });
    }

    public function increaseView($id)
    {
        $product=$this->productRepository
            ->findProduct($id);

        if(!$product){
            abort(404);
        }

        $this->productRepository
            ->incrementViewCount($product);
    }

    private function saveImages($productId,array $data)
    {
        if(empty($data['images'])){
            return;
        }

        $images=[];

        foreach($data['images'] as $image){
            $images[]=$image
                ->store('products','public');
        }

        $this->imageRepository
            ->createMany($productId,$images);
    }

    private function saveSpecifications($productId,array $data)
    {
        if(empty($data['specifications'])){
            return;
        }

        $this->specRepository
            ->createMany(
                $productId,
                $data['specifications']
            );
    }
    public function getRelatedProducts(int $productId, int $limit = 4)
{
    return $this->productRepository->getRelatedProducts($productId, $limit);
}
}