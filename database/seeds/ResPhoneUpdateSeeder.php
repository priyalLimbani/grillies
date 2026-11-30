<?php

use Illuminate\Database\Seeder;
use App\RestaurantLocation;

class ResPhoneUpdateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RestaurantLocation::where('shortname','Bayview')->Update([
            'phone' => '647-748-1235'
        ]);

        RestaurantLocation::where('shortname','Bloor')->Update([
            'phone' => '416-603-1232'
        ]);

        RestaurantLocation::where('shortname','Danforth')->Update([
            'phone' => '647-748-1235'
        ]);

        RestaurantLocation::where('shortname','Dundas')->Update([
            'phone' => '416-603-1232'
        ]);

    }
}
