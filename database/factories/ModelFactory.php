<?php
/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\User::class, function (Faker\Generator $faker) {
    static $password;
    return [
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'password' => $password ?: $password = bcrypt('secret'),
        'remember_token' => str_random(10),
        'role' => 'user',
    ];
});
$factory->define(App\RestaurantLocation::class, function (Faker\Generator $faker) {
    return [
        'shortname' => $faker->firstName,
        'fullname' => $faker->name,
        'email' => $faker->unique()->safeEmail,
    ];
});
$factory->define(App\Statement::class, function (Faker\Generator $faker) {
  static $date;
  static $restaurant_id;
  $restaurants = App\RestaurantLocation::all()->pluck('id')->toArray();
    return [
        'date' => $date ?: $date = $faker->date(),
        'restaurant_id' => $restaurant_id ?: $restaurant_id = $faker->randomElement($restaurants),
        'providers' => '[]',
        'o_wb' => round($faker->randomFloat(2, 0, 200000),2),
        'o_total' => round($faker->randomFloat(2, 0, 200000),2),
        'c_sd' => round($faker->randomFloat(2, 0, 200000),2),
        'c_wb' => round($faker->randomFloat(2, 0, 200000),2),
        'c_pos' => round($faker->randomFloat(2, 0, 200000),2),
        'c_total' => round($faker->randomFloat(2, 0, 200000),2),
        'f_db' => round($faker->randomFloat(2, 0, 200000),2),
        'f_dt' => round($faker->randomFloat(2, 0, 200000),2),
        'f_ex' => round($faker->randomFloat(2, 0, 200000),2),
        'f_ec' => round($faker->randomFloat(2, 0, 200000),2),
        'f_total' => round($faker->randomFloat(2, 0, 200000),2),
        't_cit' => round($faker->randomFloat(2, 0, 200000),2),
        't_short' => round($faker->randomFloat(2, 0, 200000),2),
        't_actual' => round($faker->randomFloat(2, 0, 200000),2),
    ];
});
$factory->define(App\Vendor::class, function (Faker\Generator $faker) {
  return [
    'name' => $faker->name,
    'phone' => $faker->phoneNumber,
    'email' => $faker->safeEmail,
    'address' => $faker->address,
  ];
});
