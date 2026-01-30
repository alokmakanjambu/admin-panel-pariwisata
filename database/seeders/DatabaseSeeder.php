<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $superAdmin = Role::create(['name' => 'super-admin']);
        $admin = Role::create(['name' => 'admin']);
        $moderator = Role::create(['name' => 'moderator']);

        // Create Permissions
        $permissions = [
            'manage-users',
            'manage-destinations',
            'manage-categories',
            'manage-facilities',
            'manage-reviews',
            'manage-galleries',
            'view-dashboard',
            'export-data',
            'import-data',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $superAdmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo([
            'manage-destinations',
            'manage-categories',
            'manage-facilities',
            'manage-reviews',
            'manage-galleries',
            'view-dashboard',
            'export-data',
        ]);
        $moderator->givePermissionTo([
            'manage-reviews',
            'view-dashboard',
        ]);

        // Create Super Admin User
        $superAdminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@pariwisata.com',
            'password' => Hash::make('password'),
        ]);
        $superAdminUser->assignRole('super-admin');

        // Create Admin User
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@pariwisata.com',
            'password' => Hash::make('password'),
        ]);
        $adminUser->assignRole('admin');

        // Create Categories
        $categories = [
            ['name' => 'Pantai', 'icon' => 'fa-umbrella-beach', 'color' => '#3B82F6', 'description' => 'Wisata pantai dan laut'],
            ['name' => 'Gunung', 'icon' => 'fa-mountain', 'color' => '#10B981', 'description' => 'Wisata pegunungan dan alam'],
            ['name' => 'Budaya', 'icon' => 'fa-landmark', 'color' => '#F59E0B', 'description' => 'Wisata budaya dan sejarah'],
            ['name' => 'Kuliner', 'icon' => 'fa-utensils', 'color' => '#EF4444', 'description' => 'Wisata kuliner dan makanan'],
            ['name' => 'Taman', 'icon' => 'fa-tree', 'color' => '#8B5CF6', 'description' => 'Wisata taman dan rekreasi'],
            ['name' => 'Air Terjun', 'icon' => 'fa-water', 'color' => '#06B6D4', 'description' => 'Wisata air terjun'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Facilities
        $facilities = [
            ['name' => 'Parkir', 'icon' => 'fa-parking', 'category' => 'Transportasi'],
            ['name' => 'Toilet', 'icon' => 'fa-restroom', 'category' => 'Fasilitas Umum'],
            ['name' => 'Musholla', 'icon' => 'fa-mosque', 'category' => 'Fasilitas Umum'],
            ['name' => 'Restoran', 'icon' => 'fa-utensils', 'category' => 'F&B'],
            ['name' => 'Wifi', 'icon' => 'fa-wifi', 'category' => 'Fasilitas Umum'],
            ['name' => 'Penginapan', 'icon' => 'fa-bed', 'category' => 'Akomodasi'],
            ['name' => 'Toko Souvenir', 'icon' => 'fa-store', 'category' => 'Belanja'],
            ['name' => 'Pemandu Wisata', 'icon' => 'fa-user-tie', 'category' => 'Layanan'],
            ['name' => 'ATM', 'icon' => 'fa-credit-card', 'category' => 'Layanan'],
            ['name' => 'P3K', 'icon' => 'fa-first-aid', 'category' => 'Keamanan'],
        ];

        foreach ($facilities as $fac) {
            Facility::create($fac);
        }

        // Create Sample Destinations
        $destinations = [
            [
                'name' => 'Pantai Kuta',
                'description' => 'Pantai Kuta adalah salah satu destinasi wisata paling terkenal di Bali. Terkenal dengan pasir putihnya yang lembut dan ombak yang cocok untuk surfing.',
                'address' => 'Kuta, Badung, Bali',
                'latitude' => -8.7220,
                'longitude' => 115.1694,
                'price' => 0,
                'category_id' => 1,
                'status' => 'active',
                'views_count' => 1520,
                'rating_average' => 4.5,
                'created_by' => 1,
                'operating_hours' => ['open' => '06:00', 'close' => '18:00'],
                'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            ],
            [
                'name' => 'Gunung Bromo',
                'description' => 'Gunung Bromo adalah gunung berapi aktif yang terkenal dengan pemandangan sunrise yang spektakuler.',
                'address' => 'Probolinggo, Jawa Timur',
                'latitude' => -7.9425,
                'longitude' => 112.9530,
                'price' => 320000,
                'category_id' => 2,
                'status' => 'active',
                'views_count' => 2350,
                'rating_average' => 4.8,
                'created_by' => 1,
                'operating_hours' => ['open' => '03:00', 'close' => '17:00'],
                'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            ],
            [
                'name' => 'Candi Borobudur',
                'description' => 'Candi Buddha terbesar di dunia, merupakan situs warisan dunia UNESCO.',
                'address' => 'Magelang, Jawa Tengah',
                'latitude' => -7.6079,
                'longitude' => 110.2038,
                'price' => 50000,
                'category_id' => 3,
                'status' => 'active',
                'views_count' => 3100,
                'rating_average' => 4.9,
                'created_by' => 1,
                'operating_hours' => ['open' => '06:00', 'close' => '17:00'],
                'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            ],
            [
                'name' => 'Malioboro',
                'description' => 'Jalan legendaris di Yogyakarta yang terkenal dengan kuliner dan belanjanya.',
                'address' => 'Malioboro, Yogyakarta',
                'latitude' => -7.7929,
                'longitude' => 110.3656,
                'price' => 0,
                'category_id' => 4,
                'status' => 'active',
                'views_count' => 1890,
                'rating_average' => 4.3,
                'created_by' => 1,
                'operating_hours' => ['open' => '00:00', 'close' => '23:59'],
                'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            ],
            [
                'name' => 'Taman Mini Indonesia Indah',
                'description' => 'Taman rekreasi yang menampilkan kebudayaan Indonesia dari berbagai provinsi.',
                'address' => 'Jakarta Timur, DKI Jakarta',
                'latitude' => -6.3024,
                'longitude' => 106.8951,
                'price' => 25000,
                'category_id' => 5,
                'status' => 'active',
                'views_count' => 980,
                'rating_average' => 4.2,
                'created_by' => 1,
                'operating_hours' => ['open' => '07:00', 'close' => '22:00'],
                'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            ],
        ];

        foreach ($destinations as $dest) {
            $destination = Destination::create($dest);
            
            // Attach random facilities
            $destination->facilities()->attach(
                Facility::inRandomOrder()->limit(rand(3, 6))->pluck('id')->toArray()
            );
        }

        // Create sample visitors data (last 6 months)
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            foreach (Destination::all() as $destination) {
                for ($day = 1; $day <= 28; $day++) {
                    if (rand(0, 1)) {
                        Visitor::create([
                            'destination_id' => $destination->id,
                            'visit_date' => $date->copy()->day($day),
                            'count' => rand(10, 100),
                        ]);
                    }
                }
            }
        }

        // Create sample reviews
        $comments = [
            'Tempat yang sangat indah! Sangat direkomendasikan.',
            'Pemandangannya luar biasa, sayang waktu berkunjung terlalu singkat.',
            'Fasilitasnya lengkap dan bersih. Akan kembali lagi.',
            'Harga tiket terjangkau untuk pemandangan sebagus ini.',
            'Staff ramah dan helpful. Pengalaman yang menyenangkan.',
        ];

        foreach (Destination::all() as $destination) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Review::create([
                    'destination_id' => $destination->id,
                    'user_id' => rand(1, 2),
                    'rating' => rand(3, 5),
                    'comment' => $comments[array_rand($comments)],
                    'status' => ['pending', 'approved', 'approved'][rand(0, 2)],
                ]);
            }
        }
    }
}
