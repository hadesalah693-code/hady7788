<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * One-time demo content seed (diagnostic + approved demo data).
 *
 * Insert-only and idempotent: every write uses insertOrIgnore, so re-running
 * changes nothing and no existing row is ever updated. Demo properties are
 * marked in their description and use slugs with the "demo-" prefix, so they
 * can be removed with a single command:
 *
 *   DELETE FROM property_images WHERE property_id IN (SELECT id FROM properties WHERE slug LIKE 'demo-%');
 *   DELETE FROM properties WHERE slug LIKE 'demo-%';
 *
 * Images reference existing local SVG placeholders in public/images/demo/.
 */
return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        foreach (['governorates', 'cities', 'districts', 'property_types', 'properties', 'property_images'] as $table) {
            if (! Schema::hasTable($table)) {
                return; // Schema not ready; do nothing rather than break boot.
            }
        }

        $now = now();

        // --- governorates ---
        $governorates = [
            ['cairo', 'القاهرة', 'Cairo'],
            ['giza', 'الجيزة', 'Giza'],
            ['alexandria', 'الإسكندرية', 'Alexandria'],
            ['matrouh', 'مطروح', 'Matrouh'],
        ];
        foreach ($governorates as [$slug, $ar, $en]) {
            DB::table('governorates')->insertOrIgnore([
                'slug' => $slug, 'name_ar' => $ar, 'name_en' => $en,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // --- cities ---
        $cities = [
            ['cairo', 'cairo', 'القاهرة', 'Cairo'],
            ['giza', 'giza', 'الجيزة', 'Giza'],
            ['giza', '6th-of-october', '6 أكتوبر', '6th of October'],
            ['giza', 'sheikh-zayed', 'الشيخ زايد', 'Sheikh Zayed'],
            ['alexandria', 'alexandria', 'الإسكندرية', 'Alexandria'],
            ['matrouh', 'marsa-matrouh', 'مرسى مطروح', 'Marsa Matrouh'],
            ['matrouh', 'el-alamein', 'العلمين', 'El Alamein'],
        ];
        foreach ($cities as [$gov, $slug, $ar, $en]) {
            $govId = DB::table('governorates')->where('slug', $gov)->value('id');
            if (! $govId) {
                continue;
            }
            DB::table('cities')->insertOrIgnore([
                'governorate_id' => $govId, 'slug' => $slug, 'name_ar' => $ar, 'name_en' => $en,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // --- districts ---
        $districts = [
            ['cairo', 'nasr-city', 'مدينة نصر'],
            ['cairo', 'maadi', 'المعادي'],
            ['cairo', 'fifth-settlement', 'التجمع الخامس'],
            ['cairo', 'downtown', 'وسط البلد'],
            ['cairo', 'mokattam', 'المقطم'],
            ['giza', 'mohandessin', 'المهندسين'],
            ['sheikh-zayed', 'sheikh-zayed-city', 'الشيخ زايد'],
            ['6th-of-october', 'october-gardens', 'حدائق أكتوبر'],
            ['alexandria', 'smouha', 'سموحة'],
            ['alexandria', 'sidi-gaber', 'سيدي جابر'],
            ['alexandria', 'moharam-bek', 'محرم بك'],
            ['marsa-matrouh', 'corniche', 'الكورنيش'],
        ];
        foreach ($districts as [$citySlug, $slug, $ar]) {
            $cityId = DB::table('cities')->where('slug', $citySlug)->orderBy('id')->value('id');
            if (! $cityId) {
                continue;
            }
            DB::table('districts')->insertOrIgnore([
                'city_id' => $cityId, 'slug' => $slug, 'name_ar' => $ar,
                'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // --- property types ---
        $types = [
            ['apartment', 'شقة', 'Apartment'],
            ['villa', 'فيلا', 'Villa'],
            ['townhouse', 'تاون هاوس', 'Townhouse'],
            ['land', 'أرض', 'Land'],
            ['shop', 'محل تجاري', 'Shop'],
            ['office', 'مكتب', 'Office'],
            ['chalet', 'شاليه', 'Chalet'],
            ['building', 'عمارة', 'Building'],
        ];
        foreach ($types as $i => [$slug, $ar, $en]) {
            DB::table('property_types')->insertOrIgnore([
                'slug' => $slug, 'name_ar' => $ar, 'name_en' => $en, 'icon' => $slug,
                'sort_order' => $i, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // --- demo properties ---
        $demoNote = ' (بيانات تجريبية للعرض)';
        $properties = [
            ['demo-apartment-nasr-city-sale', 'شقة ٣ غرف للبيع في مدينة نصر', 'apartment', 'sale', 'cairo', 'cairo', 'nasr-city', 3200000, 145, 3, 2, 4, 'شارع عباس العقاد، مدينة نصر', 'شقة واسعة بتشطيب حديث في قلب مدينة نصر، قريبة من المترو والخدمات. ثلاث غرف نوم وصالة كبيرة ومطبخ مجهز وحمامين، وتهوية طبيعية ممتازة.', true, 2, 820, ['apartment-1.svg', 'apartment-2.svg', 'apartment-3.svg']],
            ['demo-apartment-maadi-rent', 'شقة مفروشة للإيجار في المعادي', 'apartment', 'rent', 'cairo', 'cairo', 'maadi', 18000, 120, 2, 2, 2, 'شارع ٩، المعادي', 'شقة مفروشة بالكامل للإيجار في المعادي، هادئة وقريبة من المدارس والمراكز التجارية. غرفتين نوم وصالة ومطبخ وحمامين، جاهزة للسكن الفوري.', true, 4, 610, ['apartment-2.svg', 'apartment-1.svg']],
            ['demo-villa-fifth-settlement-sale', 'فيلا مستقلة للبيع في التجمع الخامس', 'villa', 'sale', 'cairo', 'cairo', 'fifth-settlement', 12500000, 320, 5, 4, null, 'الحي الأول، التجمع الخامس', 'فيلا مستقلة بحديقة خاصة في التجمع الخامس، خمس غرف نوم ماستر وصالة استقبال واسعة ومطبخ أمريكي وروف. تشطيب سوبر لوكس ومكان هادئ داخل كمبوند محروس.', true, 1, 1240, ['villa-1.svg', 'villa-2.svg', 'apartment-3.svg']],
            ['demo-office-downtown-rent', 'مكتب ٩٠ متر للإيجار في وسط البلد', 'office', 'rent', 'cairo', 'cairo', 'downtown', 35000, 90, null, 1, 3, 'شارع طلعت حرب، وسط البلد', 'مكتب مجهز للإيجار في وسط البلد، على بعد دقائق من المترو. مساحة مفتوحة وحمام ومطبخ صغير، مناسب لشركة صغيرة أو استوديو تصميم.', false, 6, 340, ['office-1.svg']],
            ['demo-apartment-sheikh-zayed-sale', 'شقة ١٨٠ متر للبيع في الشيخ زايد', 'apartment', 'sale', 'giza', 'sheikh-zayed', 'sheikh-zayed-city', 4800000, 180, 3, 2, 1, 'الحي الثالث، الشيخ زايد', 'شقة بحديقة خاصة في كمبوند بالشيخ زايد، ثلاث غرف نوم وصالة واسعة ومطبخ مجهز. مدخل خاص وجراج، وقريبة من المولات والجامعات.', true, 3, 705, ['apartment-3.svg', 'apartment-1.svg']],
            ['demo-townhouse-october-sale', 'تاون هاوس للبيع في حدائق أكتوبر', 'townhouse', 'sale', 'giza', '6th-of-october', 'october-gardens', 7200000, 240, 4, 3, null, 'حدائق أكتوبر، 6 أكتوبر', 'تاون هاوس بحديقة أمامية في كومبوند بحدائق أكتوبر. أربع غرف نوم وغرفة معيشة كبيرة ومطبخ وثلاث حمامات، والتسليم فوري.', false, 8, 455, ['townhouse-1.svg', 'villa-2.svg']],
            ['demo-apartment-mohandessin-rent', 'شقة ٣ غرف للإيجار في المهندسين', 'apartment', 'rent', 'giza', 'giza', 'mohandessin', 22000, 140, 3, 2, 5, 'شارع جامعة الدول العربية، المهندسين', 'شقة غير مفروشة للإيجار في المهندسين، ثلاث غرف نوم وصالة كبيرة ومطبخ. الدور الخامس بأسانسير وإطلالة مفتوحة، وقريبة من كل الخدمات.', false, 5, 520, ['apartment-2.svg', 'apartment-3.svg']],
            ['demo-apartment-smouha-sale', 'شقة ١٦٥ متر للبيع في سموحة', 'apartment', 'sale', 'alexandria', 'alexandria', 'smouha', 3600000, 165, 3, 2, 3, 'شارع فوزي معاذ، سموحة', 'شقة بتشطيب ممتاز في سموحة، ثلاث غرف نوم وصالة استقبال ومطبخ كبير. المنطقة راقية وهادئة وقريبة من المدارس والمواصلات.', true, 2, 640, ['apartment-1.svg', 'apartment-3.svg']],
            ['demo-apartment-sidi-gaber-rent', 'شقة مفروشة للإيجار في سيدي جابر', 'apartment', 'rent', 'alexandria', 'alexandria', 'sidi-gaber', 12000, 110, 2, 1, 2, 'شارع مصطفى كامل، سيدي جابر', 'شقة مفروشة للإيجار في سيدي جابر، غرفتين نوم وصالة ومطبخ وحمام. قريبة من محطة القطار والجامعة، مناسبة لأسرة صغيرة أو طالب دراسات.', false, 7, 290, ['apartment-2.svg']],
            ['demo-shop-moharam-bek-rent', 'محل تجاري ٦٠ متر للإيجار في محرم بك', 'shop', 'rent', 'alexandria', 'alexandria', 'moharam-bek', 15000, 60, null, 1, null, 'شارع محرم بك الرئيسي', 'محل تجاري على شارع رئيسي بحركة عالية في محرم بك، واجهة زجاجية واسعة وحمام. مناسب لسوبر ماركت أو صيدلية أو محل ملابس.', false, 9, 310, ['shop-1.svg']],
            ['demo-chalet-matrouh-sale', 'شاليه غرفتين للبيع في مرسى مطروح', 'chalet', 'sale', 'matrouh', 'marsa-matrouh', 'corniche', 2400000, 95, 2, 1, 1, 'طريق الكورنيش، مرسى مطروح', 'شاليه بقرب البحر في مرسى مطروح، غرفتين نوم وصالة ومطبخ وحمام. تشطيب حديث ومسبح مشترك داخل القرية، وقريب من الشاطئ.', true, 3, 980, ['chalet-1.svg', 'apartment-3.svg']],
            ['demo-land-matrouh-sale', 'أرض ٦٠٠ متر للبيع في مطروح', 'land', 'sale', 'matrouh', 'el-alamein', null, 1800000, 600, null, null, null, 'منطقة العلمين الجديدة', 'قطعة أرض ٦٠٠ متر في منطقة العلمين الجديدة، على بعد دقائق من الساحل. رخصة بناء سكني ومرافق قريبة، مناسبة لبناء فيلا أو مشروع استثماري.', false, 10, 400, ['land-1.svg']],
        ];

        foreach ($properties as [$slug, $title, $type, $purpose, $gov, $city, $district, $price, $area, $beds, $baths, $floor, $address, $desc, $featured, $daysAgo, $views, $images]) {
            $govId = DB::table('governorates')->where('slug', $gov)->value('id');
            $cityId = DB::table('cities')->where('slug', $city)->orderBy('id')->value('id');
            $typeId = DB::table('property_types')->where('slug', $type)->value('id');
            if (! $govId || ! $typeId) {
                continue;
            }
            $districtId = null;
            if ($district && $cityId) {
                $districtId = DB::table('districts')->where('city_id', $cityId)->where('slug', $district)->value('id');
            }

            $inserted = DB::table('properties')->insertOrIgnore([
                'user_id' => null,
                'governorate_id' => $govId,
                'city_id' => $cityId,
                'district_id' => $districtId,
                'property_type_id' => $typeId,
                'purpose' => $purpose,
                'status' => 'published',
                'title' => $title,
                'slug' => $slug,
                'description' => $desc.$demoNote,
                'price' => $price,
                'area' => $area,
                'bedrooms' => $beds,
                'bathrooms' => $baths,
                'floor' => $floor,
                'address' => $address,
                'is_featured' => $featured,
                'published_at' => now()->subDays($daysAgo),
                'views_count' => $views,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($inserted) {
                $propertyId = DB::table('properties')->where('slug', $slug)->value('id');
                foreach ($images as $idx => $img) {
                    DB::table('property_images')->insert([
                        'property_id' => $propertyId,
                        'path' => 'images/demo/'.$img,
                        'disk' => 'public',
                        'alt' => $title.' - صورة '.($idx + 1),
                        'sort_order' => $idx,
                        'is_cover' => $idx === 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally empty: one-time data bootstrap. Demo rows are removed
        // with the documented DELETE one-liner (slug LIKE 'demo-%').
    }
};
