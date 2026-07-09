<?php
namespace App\Services;
use App\Repositories\Interfaces\ProductInquiryInterface;

class ProductInquiryService 
{
  public function __construct(private ProductInquiryInterface $repository)
  {}
  public function getList(array $filters)
  {
      return $this->repository->getList($filters);
  }

  public function findById($id)
  {
      return $this->repository->findById($id);
  }

  public function create(array $data)
  {
      return $this->repository->create($data);
  }

  public function update($id,array $data)
  {
      if(
          isset($data['status']) &&
          $data['status']!=="contacted"
      ){
          $data['contacted_at']=now();;
      }

      return $this->repository->update($id,$data);
  }

  public function delete($id)
  {
      return $this->repository->delete($id);
  }
}