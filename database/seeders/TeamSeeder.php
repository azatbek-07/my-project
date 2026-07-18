<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $team = [
            [
                'name' => 'Alisher Karimov',
                'position' => 'Bosh trener',
                'experience' => '8 yillik tajriba',
                'image' => 'https://images.unsplash.com/photo-1567013127542-490d757e51fc?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80',
            ],
            [
                'name' => 'Sevara Rahimova',
                'position' => 'Yoga instruktori',
                'experience' => '5 yillik tajriba',
                'image' => 'https://images.unsplash.com/photo-1549060279-7e168fcee0c2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'name' => 'Jasur Usmonov',
                'position' => 'Fitnes trener',
                'experience' => '6 yillik tajriba',
                'image' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'name' => 'Dilnoza Akbarova',
                'position' => 'Dietolog',
                'experience' => '7 yillik tajriba',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
        ];

        foreach ($team as $t) {
            Team::create($t);
        }
    }
}
