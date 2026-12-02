<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageContent extends Model
{
    protected $fillable = [
        'eyebrow',
        'hero_title',
        'hero_accent',
        'hero_body',
        'primary_cta',
        'secondary_cta',
        'about_eyebrow',
        'about_title',
        'about_body',
        'feature_one_title',
        'feature_one_body',
        'feature_two_title',
        'feature_two_body',
        'feature_three_title',
        'feature_three_body',
        'hero_image',
        'sections',
        'logo_path',
        'login_image_path',
        'hero_background_path',
    ];

    protected function casts(): array
    {
        return ['sections' => 'array'];
    }

    public static function faviconPath(string $logoPath): string
    {
        return preg_replace('/\.[^.]+$/', '-favicon.png', $logoPath);
    }

    public function copy(string $key): string
    {
        foreach (config('homepage.groups') as $group) {
            if (isset($group['fields'][$key])) {
                $field = $group['fields'][$key];
                return (string) (isset($field[3])
                    ? ($this->sections[$key] ?? $field[3])
                    : $this->getAttribute($key));
            }
        }

        return '';
    }
}
