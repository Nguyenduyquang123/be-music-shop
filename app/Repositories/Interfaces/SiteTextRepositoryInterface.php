<?php
namespace App\Repositories\Interfaces;

interface SiteTextRepositoryInterface
{
    public function getAll(): \Illuminate\Database\Eloquent\Collection;
    public function findOrFail(int $id);
    public function update($siteText, string $value);
}