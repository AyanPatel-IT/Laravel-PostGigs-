<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Listing;
use App\Models\Roles;
use App\Models\User;
use App\Models\UserPost;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // \App\Models\User::factory(2)->create();
    $user = User::factory()->create([
      'name' => 'Tim Cook',
      'email' => 'Tim@gmail.com'
    ]);

    Listing::factory(5)->create([
      'user_id' => $user->id
    ]);

    Roles::insert([[
      'role' => 'admin'
    ], ['role' => 'editor'], ['role' => 'viewer']]);

    UserPost::insert([
      ['role_id' => 1, 'name' => 'Ayan', 'email' => 'ayan@gmail.com', 'password' => bcrypt('Admin@123')],
      ['role_id' => 2, 'name' => 'John', 'email' => 'john@gmail.com', 'password' => bcrypt('Editor@123')],
      ['role_id' => 3, 'name' => 'Tim', 'email' => 'tim@gmail.com', 'password' => bcrypt('Viewer@123')],
    ]);
    //         Listing::create([
    //       'title' => 'Laravel Senior Developer', 
    //       'tags' => 'laravel, javascript',
    //       'company' => 'Acme Corp',
    //       'location' => 'Boston, MA',
    //       'email' => 'email1@email.com',
    //       'website' => 'https://www.acme.com',
    //       'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam minima et illo reprehenderit quas possimus voluptas repudiandae cum expedita, eveniet aliquid, quam illum quaerat consequatur! Expedita ab consectetur tenetur delensiti?'
    //   ]);

    //     Listing::create([
    //     'title' => 'Full-Stack Engineer',
    //     'tags' => 'laravel, backend ,api',
    //     'company' => 'Stark Industries',
    //     'location' => 'New York, NY',
    //     'email' => 'email2@email.com',
    //     'website' => 'https://www.starkindustries.com',
    //     'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam minima et illo reprehenderit quas possimus voluptas repudiandae cum expedita, eveniet aliquid, quam illum quaerat consequatur! Expedita ab consectetur tenetur delensiti?'
    //   ]);

    // \App\Models\User::factory()->create([
    //     'name' => 'Test User',
    //     'email' => 'test@example.com',
    // ]);
  }
}
