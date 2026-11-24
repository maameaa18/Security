<?php

namespace App\Http\Controllers;

use App\Models\HomepageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class BrandingController extends Controller
{
    public function edit(): View
    {
        return view('branding.edit', [
            'content' => HomepageContent::query()->firstOrCreate(['id' => 1])->refresh(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => ['nullable', 'required_without:remove_logo', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
            'remove_logo' => ['sometimes', 'accepted'],
        ], [
            'logo.required_without' => 'Choose a logo to upload, or select Remove current logo.',
            'logo.mimes' => 'Use a PNG, JPG, or WebP image.',
            'logo.max' => 'The logo must be 2 MB or smaller.',
        ]);

        $content = HomepageContent::query()->firstOrCreate(['id' => 1])->refresh();
        $previous = $content->logo_path;
        $path = null;
        if (!$request->boolean('remove_logo') && $request->hasFile('logo')) {
            $path = $request->file('logo')->store('branding', 'public');
            if (!$path) {
                throw ValidationException::withMessages(['logo' => 'The logo could not be saved. Please try again.']);
            }
        }

        try {
            if ($path) {
                $source = imagecreatefromstring($request->file('logo')->get());
                $icon = imagecreatetruecolor(64, 64);
                imagealphablending($icon, false);
                imagesavealpha($icon, true);
                imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));
                $scale = min(60 / imagesx($source), 60 / imagesy($source));
                $width = max(1, (int) round(imagesx($source) * $scale));
                $height = max(1, (int) round(imagesy($source) * $scale));
                imagecopyresampled($icon, $source, (int) ((64 - $width) / 2), (int) ((64 - $height) / 2), 0, 0, $width, $height, imagesx($source), imagesy($source));
                ob_start();
                imagepng($icon);
                $png = ob_get_clean();
                imagedestroy($source);
                imagedestroy($icon);
                if (!Storage::disk('public')->put(HomepageContent::faviconPath($path), $png)) {
                    throw ValidationException::withMessages(['logo' => 'The favicon could not be saved. Please try again.']);
                }
            }
            $content->update(['logo_path' => $path]);
        } catch (\Throwable $error) {
            if ($path) {
                Storage::disk('public')->delete($path);
                Storage::disk('public')->delete(HomepageContent::faviconPath($path));
            }
            throw $error;
        }

        if ($previous && str_starts_with($previous, 'branding/')) {
            Storage::disk('public')->delete($previous);
            Storage::disk('public')->delete(HomepageContent::faviconPath($previous));
        }

        return back()->with('status', $path ? 'System logo updated.' : 'Default logo restored.');
    }

    public function updateLoginImage(Request $request): RedirectResponse
    {
        $request->validate([
            'login_image' => ['nullable', 'required_without:remove_login_image', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
            'remove_login_image' => ['sometimes', 'accepted'],
        ], [
            'login_image.required_without' => 'Choose a login image, or select Restore default image.',
            'login_image.max' => 'The login image must be 5 MB or smaller.',
        ]);
        $content = HomepageContent::query()->firstOrCreate(['id' => 1])->refresh();
        $previous = $content->login_image_path;
        $path = null;
        if (!$request->boolean('remove_login_image')) {
            $path = $request->file('login_image')->store('login-images', 'public');
            if (!$path) {
                throw ValidationException::withMessages(['login_image' => 'The image could not be saved. Please try again.']);
            }
        }
        try {
            $content->update(['login_image_path' => $path]);
        } catch (\Throwable $error) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $error;
        }
        if ($previous && str_starts_with($previous, 'login-images/')) {
            Storage::disk('public')->delete($previous);
        }
        return redirect()->to(route('branding.edit').'#login-appearance')
            ->with('status', $path ? 'Login image updated.' : 'Default login image restored.');
    }
}
