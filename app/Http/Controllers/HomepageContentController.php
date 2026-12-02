<?php

namespace App\Http\Controllers;

use App\Models\HomepageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HomepageContentController extends Controller
{
    public function edit(): View
    {
        return view('homepage.edit', ['content' => $this->content()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'eyebrow' => ['required', 'string', 'max:100'],
            'hero_title' => ['required', 'string', 'max:100'],
            'hero_accent' => ['required', 'string', 'max:100'],
            'hero_body' => ['required', 'string', 'max:500'],
            'primary_cta' => ['required', 'string', 'max:60'],
            'secondary_cta' => ['required', 'string', 'max:60'],
            'about_eyebrow' => ['required', 'string', 'max:100'],
            'about_title' => ['required', 'string', 'max:160'],
            'about_body' => ['required', 'string', 'max:500'],
            'feature_one_title' => ['required', 'string', 'max:100'],
            'feature_one_body' => ['required', 'string', 'max:300'],
            'feature_two_title' => ['required', 'string', 'max:100'],
            'feature_two_body' => ['required', 'string', 'max:300'],
            'feature_three_title' => ['required', 'string', 'max:100'],
            'feature_three_body' => ['required', 'string', 'max:300'],
            'hero_image' => ['nullable', 'url:http,https', 'max:500'],
            'hero_background' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
            'remove_hero_background' => ['sometimes', 'accepted'],
        ];
        $extra = [];
        foreach (config('homepage.groups') as $group) {
            foreach ($group['fields'] as $key => $field) {
                if (isset($field[3])) {
                    $rules[$key] = ['sometimes', 'required', 'string', 'max:'.$field[1]];
                    $extra[] = $key;
                }
            }
        }
        $data = $request->validate($rules);
        $content = $this->content();
        $sections = $content->sections ?? [];
        foreach ($extra as $key) {
            if (array_key_exists($key, $data)) {
                $sections[$key] = $data[$key];
                unset($data[$key]);
            }
        }
        $data['sections'] = $sections;
        unset($data['hero_background'], $data['remove_hero_background']);
        $previous = $content->hero_background_path;
        $newPath = null;
        if ($request->boolean('remove_hero_background')) {
            $data['hero_background_path'] = null;
        } elseif ($request->hasFile('hero_background')) {
            $newPath = $request->file('hero_background')->store('homepage-images', 'public');
            if (!$newPath) {
                throw ValidationException::withMessages(['hero_background' => 'The hero image could not be saved. Please try again.']);
            }
            $data['hero_background_path'] = $newPath;
        }
        try {
            $content->update($data);
        } catch (\Throwable $error) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $error;
        }
        if (array_key_exists('hero_background_path', $data) && $previous && str_starts_with($previous, 'homepage-images/')) {
            Storage::disk('public')->delete($previous);
        }

        return back()->with('status', 'Homepage content updated.');
    }

    private function content(): HomepageContent
    {
        return HomepageContent::query()->firstOrCreate(['id' => 1])->refresh();
    }
}
