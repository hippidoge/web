<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $admin=User::firstOrCreate(['email'=>'admin@example.com'],['name'=>'Администратор','password'=>'password','is_admin'=>true]);
  $admin->is_admin = true;
  $admin->save();
  $user=User::firstOrCreate(['email'=>'user@example.com'],['name'=>'Пользователь','password'=>'password']);
  $this->call(TurtleSeeder::class);
  \App\Models\Turtle::whereNull('user_id')->update(['user_id'=>$admin->id]);
 }
}
