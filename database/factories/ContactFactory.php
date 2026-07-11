<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id'=>Category::factory(),
            'first_name'=>$this->faker->lastname(),
            'last_name'=>$this->faker->firstname(),
            'gender'=>$this->faker->numberBetween(1,3),
            'email'=>$this->faker->unique()->safeEmail(),
            'tel'=>$this->faker->numerify('0##########'),
            'address'=>$this->faker->streetaddress(),
            'building'=>$this->faker->optional()->secondaryaddress(),
            'detail'=>$this->faker->text(60),            
        ];
    }
}
