<?php
namespace App\Http\Requests\productInquiry;
use Illuminate\Foundation\Http\FormRequest;
class UpdateProductInquiryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
  public function rules()
  {
      return [

          'status'=>'required|in:pending,contacted'

      ];
  }
}