<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CustomerSeeders extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 100; $i++) {
            DB::table('customers')->insert([
                'name'        => $faker->name,
                'email'       => $faker->email,
                'address'     => $faker->country,
                'phoneNumber' => $faker->phoneNumber,
                'gender'      => $faker->randomElement(['M', 'F']),
                'birthday'    => $faker->date,
            ]);
        }
    }
}
