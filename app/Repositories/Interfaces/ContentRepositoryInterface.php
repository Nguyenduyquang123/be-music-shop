<?php
namespace App\Repositories\Interfaces;
use App\Models\AboutContent;
use App\Models\ContactContent;

interface ContentRepositoryInterface
{
    public function getSetting(string $key): mixed;

    public function setSetting(string $key, mixed $value): void;

    public function getAbout(): AboutContent;

    public function updateAbout(array $data): AboutContent;

    public function getContact(): ContactContent;

    public function updateContact(array $data): ContactContent;
}