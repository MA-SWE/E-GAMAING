<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Game;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    
{
    // 1. إضافة المستخدم فقط إذا لم يكن موجوداً (لتجنب Duplicate Entry)
    \App\Models\User::firstOrCreate(
        ['email' => 'test@example.com'],
        [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]
    );

    // 2. إضافة اللعبة الأولى (أكشن)
    \App\Models\Game::firstOrCreate(
        ['title' => 'War  '],
        [
            'description' => 'لعبة أكشن استراتيجية حماسية جداً بنمط مظلم وتصميم فخم.',
            'price' => 150.00,
            'category' => 'أكشن',
            'image' => 'images/games/war-tank-dark-style.jpg',
            'stock' => 10,
        ]
    );

    // 3. إضافة اللعبة الثانية (مغامرات)
    \App\Models\Game::firstOrCreate(
        ['title' => 'dreamworks-all-star-kart-racing'],
        [
            'description' => '   مجموعة مميزة من شخصيات دريم ووركس المفضلة لديك تُضفي المرح والفكاهة على سباقات الكارت عالية السرعة كما لم يحدث من قبل! تسابق على 20 حلبة مختلفة مستوحاة من عالم دريم ووركس، بما في ذلك مستنقع شريك، وحديقة حيوانات مدينة نيويورك من مدغشقر، وجزيرة بيرك، وغيرها الكثير! 20 من أشهر شخصيات دريم ووركس: شريك   .',
            'price' => 140.00,
            'category' => 'مغامرات',
            'image' => 'images/games/dreamworks-all-star-kart-racing-5k-cj.jpg',
            'stock' => 12,
        ]
    );

 \App\Models\Game::firstOrCreate(
        ['title' => 'crash-bandicoot-pictures'],
        [
            'description' => 'كراش بانديكوت هو حيوان بانديكوت برتقالي اللون، ذو ملامح بشرية، وهو البطل الرئيسي لسلسلة ألعاب المنصات التي ابتكرتها شركة نوتي دوغ عام 1996. بعد أن خضع لتحسينات جينية على يد الشرير الدكتور نيو كورتكس، يهرب كراش باستمرار، ويلعب دور حامي جزر وومبا المرح برفقة أخته كوكو وقناع أكو أكو',
            'price' => 150.00,
            'category' => 'مغامرات',
            'image' => 'images/games/crash.jpg',
            'stock' => 12,
        ]
    );

 \App\Models\Game::firstOrCreate(
        ['title' => 'Black ops1'],
        [
            'description' => 'لعبة تصويب من منظور الشخص الأول تدور أحداثها خلال الحرب الباردة، وتركز على عمليات النخبة السرية في جميع أنحاء العالم. يتحكم اللاعبون بشكل أساسي بعميل وكالة المخابرات المركزية أليكس ماسون، ويتنقلون بين ذكريات الماضي لكشف موقع محطة بث تابعة لعميل سوفيتي نائم. تشتهر اللعبة بقصتها السينمائية المليئة بنظريات المؤامرة، والتي تضم شخصيات أيقونية مثل فرانك وودز وفيكتور ريزنوف.',
            'price' => 200.00,
            'category' => 'اكشن',
            'image' => 'images/games/black.jpg',
            'stock' => 12,
        ]
    );













}


}    
