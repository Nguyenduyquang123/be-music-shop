<?php
namespace App\Services;

use App\Repositories\Interfaces\SiteTextRepositoryInterface;

class SiteTextService
{
    public function __construct(
        private SiteTextRepositoryInterface $repo
    ) {}

    public function getAll()
    {
        return $this->repo->getAll();
    }

    public function update(int $id, string $value)
    {
        $siteText = $this->repo->findOrFail($id);
        return $this->repo->update($siteText, $value);
    }
}