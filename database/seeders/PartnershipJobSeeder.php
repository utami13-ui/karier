<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PartnershipJob;

class PartnershipJobSeeder extends Seeder
{
    public function run()
    {
        PartnershipJob::create([
            'title' => 'Web Developer, Software Developer, ',
            'company' => 'PT Teknologi Nusantara',
            'location' => 'Denpasar, Bali',
            'category_id' => 1, // Teknologi
            'description' => 'Membuat aplikasi web. Membantu tim IT dalam pengembangan sistem.',
            'contact_info' => '+6283119587745',
            'is_active' => true,
        ]);
        // tambahkan data lainnya sesuai kebutuhan
    }
}
