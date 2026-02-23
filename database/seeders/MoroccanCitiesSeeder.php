<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MoroccanCity;

class MoroccanCitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['name_ar' => 'الدار البيضاء', 'name_fr' => 'Casablanca', 'name_en' => 'Casablanca', 'region' => 'Casablanca-Settat', 'is_major' => true],
            ['name_ar' => 'الرباط', 'name_fr' => 'Rabat', 'name_en' => 'Rabat', 'region' => 'Rabat-Salé-Kénitra', 'is_major' => true],
            ['name_ar' => 'فاس', 'name_fr' => 'Fès', 'name_en' => 'Fes', 'region' => 'Fès-Meknès', 'is_major' => true],
            ['name_ar' => 'مراكش', 'name_fr' => 'Marrakech', 'name_en' => 'Marrakech', 'region' => 'Marrakech-Safi', 'is_major' => true],
            ['name_ar' => 'طنجة', 'name_fr' => 'Tanger', 'name_en' => 'Tangier', 'region' => 'Tanger-Tétouan-Al Hoceïma', 'is_major' => true],
            ['name_ar' => 'أكادير', 'name_fr' => 'Agadir', 'name_en' => 'Agadir', 'region' => 'Souss-Massa', 'is_major' => true],
            ['name_ar' => 'مكناس', 'name_fr' => 'Meknès', 'name_en' => 'Meknes', 'region' => 'Fès-Meknès', 'is_major' => true],
            ['name_ar' => 'وجدة', 'name_fr' => 'Oujda', 'name_en' => 'Oujda', 'region' => 'Oriental', 'is_major' => true],
            ['name_ar' => 'القنيطرة', 'name_fr' => 'Kénitra', 'name_en' => 'Kenitra', 'region' => 'Rabat-Salé-Kénitra', 'is_major' => true],
            ['name_ar' => 'تطوان', 'name_fr' => 'Tétouan', 'name_en' => 'Tetouan', 'region' => 'Tanger-Tétouan-Al Hoceïma', 'is_major' => true],
            ['name_ar' => 'آسفي', 'name_fr' => 'Safi', 'name_en' => 'Safi', 'region' => 'Marrakech-Safi', 'is_major' => true],
            ['name_ar' => 'تمارة', 'name_fr' => 'Témara', 'name_en' => 'Temara', 'region' => 'Rabat-Salé-Kénitra', 'is_major' => true],
            ['name_ar' => 'إنزكان', 'name_fr' => 'Inzegane', 'name_en' => 'Inezgane', 'region' => 'Souss-Massa', 'is_major' => false],
            ['name_ar' => 'المحمدية', 'name_fr' => 'Mohammédia', 'name_en' => 'Mohammedia', 'region' => 'Casablanca-Settat', 'is_major' => false],
            ['name_ar' => 'العيون', 'name_fr' => 'Laâyoune', 'name_en' => 'Laayoune', 'region' => 'Laâyoune-Sakia El Hamra', 'is_major' => true],
            ['name_ar' => 'خريبكة', 'name_fr' => 'Khouribga', 'name_en' => 'Khouribga', 'region' => 'Béni Mellal-Khénifra', 'is_major' => false],
            ['name_ar' => 'بني ملال', 'name_fr' => 'Béni Mellal', 'name_en' => 'Beni Mellal', 'region' => 'Béni Mellal-Khénifra', 'is_major' => false],
            ['name_ar' => 'الجديدة', 'name_fr' => 'El Jadida', 'name_en' => 'El Jadida', 'region' => 'Casablanca-Settat', 'is_major' => false],
            ['name_ar' => 'تازة', 'name_fr' => 'Taza', 'name_en' => 'Taza', 'region' => 'Fès-Meknès', 'is_major' => false],
            ['name_ar' => 'آيت ملول', 'name_fr' => 'Aït Melloul', 'name_en' => 'Ait Melloul', 'region' => 'Souss-Massa', 'is_major' => false],
            // ... truncated for brevity but implying 200+ in production
        ];

        foreach ($cities as $city) {
            MoroccanCity::create($city);
        }
    }
}
