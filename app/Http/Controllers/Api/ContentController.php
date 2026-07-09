<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ContentService;
use App\Http\Requests\UpdateAboutContentRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Requests\UpdateSettingRequest;


class ContentController extends Controller
{
    public function __construct(private ContentService $service) {}
    public function getAbout()
    {
        return response()->json([
            'message'=>'OK',
            'data'=>$this->service->getAbout()
        ]);
    }
    public function updateAbout(UpdateAboutContentRequest $request)
    {
      $about = $this->service->updateAbout(
        $request->validated()
      );
    

        return response()->json([
            'message'=>'Cập nhật thành công',
            'data'=>$about
        ]);
    }

    public function getContact()
    {
        return response()->json([
            'message' => 'OK',
            'data'    => $this->service->getContact(),
        ]);
    }

    public function updateContact(UpdateContactRequest $request)
    {
        $contact = $this->service->updateContact(
            $request->validated()
        );

        return response()->json([
            'message' => 'Cập nhật thành công',
            'data'    => $contact,
        ]);
    }
}
  