<?php 
namespace App\Http\Requests\productInquiry;
use Illuminate\Foundation\Http\FormRequest;
class StoreProductInquiryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
  public function rules()
  {
      return [

          'product_id'=>'required|exists:products,id',

          'full_name'=>'required|max:150',

          'phone'=>'required|max:20',

          'note'=>'nullable|max:1000'

      ];
}
}