<?php
namespace App\Services;
use App\Models\AboutContent;
use App\Models\ContactContent;

use App\Repositories\Interfaces\ContentRepositoryInterface;

class ContentService
{
    public function __construct(private ContentRepositoryInterface $repo) {}

   public function getAbout(): AboutContent
{
    return $this->repo->getAbout();
}

public function updateAbout(array $data): AboutContent
{
    return $this->repo->updateAbout($data);
}

public function getContact(): ContactContent
{
    return $this->repo->getContact();
}

public function updateContact(array $data): ContactContent
{
    return $this->repo->updateContact($data);
}
    public function getSetting(string $key): mixed
  {
      return $this->repo->getSetting($key);
  }

  public function setSetting(string $key, mixed $value): void
  {
      $this->repo->setSetting($key, $value);
  }
}