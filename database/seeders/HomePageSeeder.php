<?php
namespace Database\Seeders;
use App\Models\Page;
use Illuminate\Database\Seeder;
class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        Page::firstOrCreate(['slug' => 'home'], ['title' => 'Homepage', 'meta_title' => 'Gani Property Services | Balham Estate Agents', 'customizer_template' => 'page-customizer/templates/home.json', 'position' => 0, 'is_active' => true]);
    }
}
