<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'mime', 'size', 'hash', 'data'])]
#[Hidden(['data'])]
class Media extends Model
{
    protected $table = 'media';

    /** Store raw image bytes; de-duplicates identical uploads. */
    public static function fromBytes(string $bytes, string $mime, string $name): self
    {
        $hash = hash('sha256', $bytes);

        return self::firstOrCreate(['hash' => $hash], [
            'name' => Str::limit(Str::slug(pathinfo($name, PATHINFO_FILENAME)) ?: 'image', 60, ''),
            'mime' => $mime,
            'size' => strlen($bytes),
            'data' => base64_encode($bytes),
        ]);
    }

    public function url(): string
    {
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$this->mime] ?? 'img';

        return "/media/{$this->id}/{$this->name}.{$ext}";
    }
}
