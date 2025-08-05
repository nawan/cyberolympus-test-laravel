<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agent;
use App\Models\Customer;
use App\Models\User;
use Faker\Factory as Faker;

class TopAgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create();

        // Ambil semua agent yang sudah ada di database
        $existingAgents = Agent::all();

        // Pastikan ada agent yang tersedia untuk menjadi referral
        if ($existingAgents->isEmpty()) {
            $this->command->info('Tidak ada agent yang ditemukan. Silakan jalankan seeder agent terlebih dahulu.');
            return;
        }

        // Buat 150 user customer dan customer, referral_id ke agent random dari yang sudah ada
        for ($i = 1; $i <= 150; $i++) {
            $user = User::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'email' => $faker->unique()->safeEmail,
                'password' => bcrypt('password'),
                // Isi field lain yang wajib diisi di tabel users jika ada
                'phone' => $faker->phoneNumber,
                'account_type' => 1, // Contoh: isi default jika wajib
                'account_role' => 'customer', // Contoh: isi default jika wajib
            ]);

            Customer::create([
                'id' => $user->id, // id customer = id user yang baru dibuat
                'referral_id' => $existingAgents->random()->id, // referral_id dari agent yang sudah ada
                // Isi field lain yang wajib diisi di tabel customer jika ada
                'address' => $faker->address,
                'kelurahan' => $faker->city,
                'kecamatan' => $faker->city,
                'kota' => $faker->city,
                'provinsi' => $faker->state,
                'kode_pos' => $faker->postcode,
                'latitude' => $faker->latitude,
                'longitude' => $faker->longitude,
            ]);
        }

        $this->command->info('Berhasil membuat 150 user customer dan customer baru.');
    }
}
