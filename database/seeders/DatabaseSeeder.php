<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@innovation.test'], [
            'name' => 'مدير المنصة', 'password' => 'password', 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'reviewer@innovation.test'], [
            'name' => 'المقيّم', 'password' => 'password', 'role' => 'reviewer',
        ]);
        User::updateOrCreate(['email' => 'innovator@innovation.test'], [
            'name' => 'مبتكر تجريبي', 'password' => 'password', 'role' => 'innovator',
        ]);

        $categories = [
            ['الطاقة والبيئة', 'Energy & Environment'],
            ['الصحة والعلوم الحيوية', 'Health & Life Sciences'],
            ['الزراعة والغذاء', 'Agriculture & Food'],
            ['الهندسة والصناعة', 'Engineering & Industry'],
            ['التقنيات الرقمية والذكاء الاصطناعي', 'Digital Technology & AI'],
            ['التعليم والمجتمع', 'Education & Society'],
        ];
        foreach ($categories as [$ar, $en]) {
            Category::firstOrCreate(['name_en' => $en], ['name_ar' => $ar]);
        }

        Partner::firstOrCreate(['name' => 'غرفة صناعة حلب'], [
            'type' => 'industry', 'contact_email' => 'info@example.com', 'status' => 'active',
            'description' => 'شريك صناعي لاحتضان المشاريع الابتكارية.',
        ]);
        Partner::firstOrCreate(['name' => 'جامعة حلب'], [
            'type' => 'academic', 'status' => 'active',
            'description' => 'الشريك الأكاديمي والبحثي.',
        ]);

        Event::firstOrCreate(['title_en' => 'Innovation Open Day'], [
            'title_ar' => 'يوم الابتكار المفتوح',
            'description_ar' => 'عرض أفكار الطلاب والباحثين أمام الشركاء.',
            'description_en' => 'Students and researchers pitch ideas to partners.',
            'location' => 'جامعة حلب',
            'starts_at' => now()->addWeeks(3),
            'capacity' => 100,
        ]);
    }
}
