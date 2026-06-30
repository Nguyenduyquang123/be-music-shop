<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {
    }

    public function index()
    {
        return UserResource::collection(
            $this->userService->index()
        );
    }

    public function show($id)
    {
        return new UserResource(
            $this->userService->show($id)
        );
    }

    public function store(StoreUserRequest $request)
    {
        return response()->json([
            'message' => 'Thêm thành công',
            'data' => new UserResource(
                $this->userService->store(
                    $request->validated()
                )
            )
        ], 201);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        return response()->json([
            'message' => 'Cập nhật thành công',
            'data' => new UserResource(
                $this->userService->update(
                    $id,
                    $request->validated()
                )
            )
        ]);
    }

    public function destroy($id)
    {
        $this->userService->destroy($id);

        return response()->json([
            'message' => 'Xóa thành công'
        ]);
    }
}