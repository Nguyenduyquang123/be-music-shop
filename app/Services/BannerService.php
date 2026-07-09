<?php
namespace App\Services;

use App\Repositories\Interfaces\BannerRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BannerService
{
    public function __construct(
        private BannerRepositoryInterface $repo
    ) {}

    public function getAll()
    {
        return $this->repo->getAll();
    }

    public function create(array $data, ?UploadedFile $image = null)
    {
        if ($image) {
            $data['image'] = $image->store('banners', 'public');
        }
        return $this->repo->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $image = null)
    {
        $banner = $this->repo->findOrFail($id);

        if ($image) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $image->store('banners', 'public');
        }

        return $this->repo->update($banner, $data);
    }

    public function delete(int $id): void
    {
        $banner = $this->repo->findOrFail($id);
        if ($banner->image) {
            Storage::disk('public')->delete($banner->image);
        }
        $this->repo->delete($banner);
    }
}