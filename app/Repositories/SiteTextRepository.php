<?php
namespace App\Repositories;

use App\Models\SiteText;
use App\Repositories\Interfaces\SiteTextRepositoryInterface;

class SiteTextRepository implements SiteTextRepositoryInterface
{
    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return SiteText::orderBy('group')->orderBy('id')->get();
    }

    public function findOrFail(int $id)
    {
        return SiteText::findOrFail($id);
    }

    public function update($siteText, string $value)
    {
        $siteText->update(['value' => $value]);
        return $siteText->fresh();
    }
}