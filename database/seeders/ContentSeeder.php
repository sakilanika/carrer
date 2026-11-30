<?php

namespace Database\Seeders;

use App\Support\SiteContent;
use Illuminate\Database\Seeder;

/** Copies resources/content/defaults.json into the sections table. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteContent::defaults() as $key => $data) {
            SiteContent::put($key, $data);
        }
    }
}
