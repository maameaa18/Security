<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * The security checks every upload must pass before we keep it.
 */
class StoreScanRequest extends FormRequest
{
    const MAX_FILES = 10;
    const MAX_KILOBYTES = 1024; // 1 MB per file

    public function authorize(): bool
    {
        // The "auth" middleware on the route already requires a login.
        return true;
    }

    public function rules(): array
    {
        return [
            'files' => ['required', 'array', 'min:1', 'max:'.self::MAX_FILES],
            'files.*' => [
                'required',
                'file',
                'max:'.self::MAX_KILOBYTES,
                // The name must end in .php
                'extensions:php',
                // The real content (not just the name) must be PHP source.
                $this->looksLikePhpSource(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'files.required' => 'Choose at least one PHP file to scan.',
            'files.max' => 'You can upload up to '.self::MAX_FILES.' files per scan.',
            'files.*.max' => 'Each file must be 1 MB or smaller.',
            'files.*.extensions' => 'Only .php files can be scanned.',
        ];
    }

    /**
     * Check what the file really contains, because a file name can lie.
     * The file must be plain text, hold no binary data, and contain a
     * PHP opening tag.
     *
     * (Laravel's built-in "mimes" and "mimetypes" rules refuse every .php
     * upload on purpose, as a safety default. Accepting PHP source is the
     * whole point of this app, so we do the content check ourselves.)
     */
    private function looksLikePhpSource(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            if (! $value instanceof UploadedFile || ! $value->isValid()) {
                return;
            }

            // Ask the server what kind of file this is, based on its content.
            $type = (string) $value->getMimeType();
            $isText = str_starts_with($type, 'text/')
                || in_array($type, ['application/x-php', 'application/x-httpd-php'], true);

            if (! $isText) {
                $fail('That file does not look like PHP source code.');

                return;
            }

            $content = (string) file_get_contents($value->getRealPath());

            if (str_contains($content, "\0")) {
                $fail('That file contains binary data and cannot be scanned.');

                return;
            }

            if (! str_contains($content, '<?php') && ! str_contains($content, '<?=')) {
                $fail('That file does not contain any PHP code.');
            }
        };
    }
}
