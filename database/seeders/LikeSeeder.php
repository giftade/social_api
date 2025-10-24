<?php

namespace Database\Seeders;

use App\Models\Like;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        for ($i = 0; $i < 1500; $i++)
        {
            try
            {
                Like::factory()->create();
            }
            catch (\Illuminate\Database\QueryException $e)
            {
                // Skip when unique constraint fails
                continue;
            }
        }
    }
}
