<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(AboutHighlightSeeder::class);
        $this->call(WhyChooseSeeder::class);
        $this->call(ProcessStepSeeder::class);
        $this->call(VpsProductSeeder::class);
        $this->call(VpsProjectSeeder::class);
        $this->call(FounderSeeder::class);
        $this->call(ReviewCusSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(HomeProgramServiceSeeder::class);
    }
}
