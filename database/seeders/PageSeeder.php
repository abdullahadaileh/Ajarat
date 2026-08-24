<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'about'], // بندور على الصفحة اللي الـ slug تبعها about
            [
                'title' => 'من نحن',
                'content' => "أهلاً بك في منصة أجارات، المنصة الأولى والأكثر احترافية لإدارة وحجز القاعات والمساحات في المنطقة.

نحن نهدف إلى تسهيل عملية البحث عن المساحة المثالية لمناسباتك، سواء كانت حفلات زفاف، اجتماعات عمل، مساحات عمل مشتركة، أو ورش تدريبية. 

رؤيتنا:
نسعى لتوفير بيئة رقمية آمنة وموثوقة تربط بين أصحاب القاعات والعملاء بكل سهولة وشفافية، مع ضمان أفضل الأسعار وأرقى الخدمات.

لماذا نحن؟
- خيارات متعددة تناسب جميع الميزانيات.
- تواصل مباشر وسريع.
- نظام حجز آمن وموثوق."
            ]
        );
    }
}