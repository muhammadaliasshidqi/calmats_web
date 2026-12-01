<?php

namespace Database\Seeders;

use App\Models\CommunityPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CommunityPostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@calmats.test')->first();
        $member = User::where('email', 'member@calmats.test')->first();

        if (! $admin || ! $member || CommunityPost::exists()) {
            return;
        }

        $sources = [
            1 => 'public/images/calmats/collection-01/community-work-01.jpg',
            2 => 'public/images/calmats/collection-01/community-work-02.jpg',
            3 => 'public/images/calmats/collection-01/community-stairs.jpg',
            4 => 'public/images/calmats/collection-01/community-group.jpg',
            5 => 'public/images/calmats/collection-01/night-ride.jpg',
            6 => 'public/images/calmats/collection-01/flatlay-02.jpg',
        ];

        foreach ($sources as $index => $sourceRel) {
            $source = base_path($sourceRel);
            $dest = "community/seed-{$index}.jpg";
            if (File::exists($source) && Storage::disk('public')->missing($dest)) {
                Storage::disk('public')->put($dest, File::get($source));
            }
        }

        CommunityPost::factory()->count(4)->approved($admin)->create(['user_id' => $member->id]);
        CommunityPost::factory()->count(2)->create(['user_id' => $member->id]);
        CommunityPost::factory()->count(1)->rejected($admin)->create(['user_id' => $member->id]);
    }
}
