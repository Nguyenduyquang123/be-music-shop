<?php
namespace App\Repositories;

use App\Models\SiteSetting;
use App\Models\AboutContent;
use App\Models\ContactContent;
use App\Repositories\Interfaces\ContentRepositoryInterface;

class ContentRepository implements ContentRepositoryInterface
{
    public function getSetting(string $key): mixed
    {
        $setting = SiteSetting::find($key);
        return $setting?->value;
    }

    public function setSetting(string $key, mixed $value): void
    {
        SiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : $value]
        );
    }

   public function getAbout(): AboutContent
    {
        return AboutContent::firstOrCreate(
            ['id' => 1],
            [
                'hero_title' => '',
                'hero_subtitle' => '',
                'story_title' => '',
                'story_content' => '',
                'founded_year' => '',
                'location' => '',
                'stats' => [],
                'features' => [],
                'team' => [],
            ]
        );
    }

    public function updateAbout(array $data): AboutContent
    {
        $about = $this->getAbout();

        $about->fill($data);

        $about->save();

        return $about->fresh();
    }

    public function getContact(): ContactContent
    {
        return ContactContent::firstOrCreate(
            ['id' => 1],
            [
                'address' => '',
                'phone' => '',
                'email' => '',
                'working_hours' => '',
                'zalo_link' => '',
                'facebook_link' => '',
                'youtube_link' => '',
                'map_embed' => '',
            ]
        );
    }

    public function updateContact(array $data): ContactContent
    {
        $contact = $this->getContact();

        $contact->fill($data);

        $contact->save();

        return $contact->fresh();
    }
    
}