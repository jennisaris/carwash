<?php

namespace Database\Seeders;

use App\Models\BookingTransaction;
use App\Models\CarService;
use App\Models\CarStore;
use App\Models\City;
use App\Models\StorePhoto;
use App\Models\StoreService;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Prepare Storage Directories & Copy Sample Assets
        $storagePaths = [
            storage_path('app/public/car_services'),
            storage_path('app/public/car_stores'),
            storage_path('app/public/car_stores/gallery'),
            storage_path('app/public/proofs'),
        ];

        foreach ($storagePaths as $path) {
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
        }

        // Copy service icons to storage
        $serviceIcons = [
            'gold-wash.svg' => 'assets/images/icons/illustration.svg',
            'fix-paints.svg' => 'assets/images/icons/illustration1.svg',
            'interiors.svg' => 'assets/images/icons/illustration2.svg',
            'exteriors.svg' => 'assets/images/icons/illustration3.svg',
            '3d-coating.svg' => 'assets/images/icons/illustration4.svg',
            'kaca-film.svg' => 'assets/images/icons/illustration5.svg',
        ];

        foreach ($serviceIcons as $dest => $src) {
            $srcPath = public_path($src);
            $destPath = storage_path('app/public/car_services/' . $dest);
            if (File::exists($srcPath)) {
                File::copy($srcPath, $destPath);
            }
        }

        // Copy store thumbnails & gallery to storage
        $thumbnails = ['th-details-1.png', 'th-details-2.png', 'th-details-3.png', 'th-modal.png'];
        foreach ($thumbnails as $thumb) {
            $srcPath = public_path('assets/images/thumbnails/' . $thumb);
            if (File::exists($srcPath)) {
                File::copy($srcPath, storage_path('app/public/car_stores/' . $thumb));
                File::copy($srcPath, storage_path('app/public/car_stores/gallery/' . $thumb));
            }
        }

        // 2. Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@carwash.com'],
            [
                'name' => 'Admin CarWash',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Seed Cities
        $citiesData = [
            ['name' => 'Jakarta'],
            ['name' => 'Bekasi'],
            ['name' => 'Tangerang'],
            ['name' => 'Bogor'],
            ['name' => 'Bandung'],
            ['name' => 'Surabaya'],
        ];

        $cities = [];
        foreach ($citiesData as $data) {
            $cities[$data['name']] = City::firstOrCreate(['name' => $data['name']]);
        }

        // 4. Seed Car Services
        $servicesData = [
            [
                'name' => 'Gold Wash',
                'price' => 150000,
                'duration_in_hour' => 2,
                'photo' => 'car_services/gold-wash.svg',
                'about' => 'Menggunakan metode golden touch maka pencucian mobil akan lebih cepat, bersih, dan tidak mudah kotor kembali.',
            ],
            [
                'name' => 'Fix Paints',
                'price' => 550000,
                'duration_in_hour' => 4,
                'photo' => 'car_services/fix-paints.svg',
                'about' => 'Perbaikan cat baret halus dan swirl mark mengembalikan kilau asli cat mobil Anda secara menyeluruh.',
            ],
            [
                'name' => 'Interiors',
                'price' => 350000,
                'duration_in_hour' => 3,
                'photo' => 'car_services/interiors.svg',
                'about' => 'Pembersihan interior menyeluruh mulai dari jok, plafon, karpet, dasbor hingga disinfektan AC anti kuman.',
            ],
            [
                'name' => 'Exteriors',
                'price' => 250000,
                'duration_in_hour' => 2,
                'photo' => 'car_services/exteriors.svg',
                'about' => 'Perawatan bodi luar, velg, ban, dan kaca agar bebas jamur air dan debu jalanan yang membandel.',
            ],
            [
                'name' => '3D Coating',
                'price' => 1500000,
                'duration_in_hour' => 6,
                'photo' => 'car_services/3d-coating.svg',
                'about' => 'Lapisan perlindungan nano ceramic coating tingkat tinggi untuk efek hydrophobic dan proteksi cat tahan lama.',
            ],
            [
                'name' => 'Kaca Film',
                'price' => 850000,
                'duration_in_hour' => 3,
                'photo' => 'car_services/kaca-film.svg',
                'about' => 'Pemasangan kaca film tolak panas kualitas premium untuk kenyamanan dan privasi berkendara.',
            ],
        ];

        $services = [];
        foreach ($servicesData as $data) {
            $services[$data['name']] = CarService::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        // 5. Seed Car Stores
        $storesData = [
            [
                'name' => 'Shayna Xtra Wash',
                'city_id' => $cities['Jakarta']->id,
                'address' => 'Nayapati Circle Club No. 10, Jakarta Pusat',
                'phone_number' => '081298394829',
                'cs_name' => 'Jason Mirna',
                'is_open' => true,
                'is_full' => false,
                'thumbnail' => 'car_stores/th-details-1.png',
                'photos' => [
                    'car_stores/gallery/th-details-1.png',
                    'car_stores/gallery/th-details-2.png',
                    'car_stores/gallery/th-details-3.png',
                ],
                'services' => ['Gold Wash', 'Fix Paints', 'Interiors', 'Exteriors', '3D Coating', 'Kaca Film'],
            ],
            [
                'name' => 'Night Fast Wash',
                'city_id' => $cities['Jakarta']->id,
                'address' => 'Jalan Tendean Pusat No. 129, Jakarta Selatan',
                'phone_number' => '081387654321',
                'cs_name' => 'Rian Pratama',
                'is_open' => false,
                'is_full' => false,
                'thumbnail' => 'car_stores/th-details-2.png',
                'photos' => [
                    'car_stores/gallery/th-details-2.png',
                    'car_stores/gallery/th-details-3.png',
                ],
                'services' => ['Gold Wash', 'Fix Paints', 'Interiors', 'Exteriors'],
            ],
            [
                'name' => 'Apex Auto Detailing',
                'city_id' => $cities['Jakarta']->id,
                'address' => 'Kuningan City Boulevard No. 45, Jakarta Selatan',
                'phone_number' => '081198765432',
                'cs_name' => 'Budi Santoso',
                'is_open' => true,
                'is_full' => true,
                'thumbnail' => 'car_stores/th-details-3.png',
                'photos' => [
                    'car_stores/gallery/th-details-3.png',
                    'car_stores/gallery/th-details-1.png',
                ],
                'services' => ['Gold Wash', '3D Coating', 'Interiors', 'Kaca Film'],
            ],
            [
                'name' => 'Gleam Spa Bekasi',
                'city_id' => $cities['Bekasi']->id,
                'address' => 'Jl. Ahmad Yani No. 88, Bekasi Barat',
                'phone_number' => '085612345678',
                'cs_name' => 'Siti Rahma',
                'is_open' => true,
                'is_full' => false,
                'thumbnail' => 'car_stores/th-details-1.png',
                'photos' => [
                    'car_stores/gallery/th-details-1.png',
                    'car_stores/gallery/th-details-2.png',
                ],
                'services' => ['Gold Wash', 'Fix Paints', 'Interiors', 'Exteriors', 'Kaca Film'],
            ],
            [
                'name' => 'Tangerang Car Spa',
                'city_id' => $cities['Tangerang']->id,
                'address' => 'Gading Serpong Boulevard Blok AA No. 12, Tangerang',
                'phone_number' => '087799887766',
                'cs_name' => 'Andre Wijaya',
                'is_open' => true,
                'is_full' => false,
                'thumbnail' => 'car_stores/th-details-2.png',
                'photos' => [
                    'car_stores/gallery/th-details-2.png',
                    'car_stores/gallery/th-details-3.png',
                ],
                'services' => ['Gold Wash', '3D Coating', 'Interiors', 'Exteriors'],
            ],
            [
                'name' => 'Bogor Rain CarWash',
                'city_id' => $cities['Bogor']->id,
                'address' => 'Jl. Pajajaran No. 34, Bogor Tengah',
                'phone_number' => '081822334455',
                'cs_name' => 'Dewi Lestari',
                'is_open' => true,
                'is_full' => false,
                'thumbnail' => 'car_stores/th-details-3.png',
                'photos' => [
                    'car_stores/gallery/th-details-3.png',
                    'car_stores/gallery/th-details-1.png',
                ],
                'services' => ['Gold Wash', 'Interiors', 'Exteriors'],
            ],
        ];

        $stores = [];
        foreach ($storesData as $sData) {
            $photos = $sData['photos'];
            $serviceNames = $sData['services'];
            unset($sData['photos'], $sData['services']);

            $store = CarStore::updateOrCreate(
                ['name' => $sData['name']],
                $sData
            );

            // Sync photos
            $store->photos()->delete();
            foreach ($photos as $photoPath) {
                StorePhoto::create([
                    'car_store_id' => $store->id,
                    'photo' => $photoPath,
                ]);
            }

            // Sync services
            $serviceIds = [];
            foreach ($serviceNames as $name) {
                if (isset($services[$name])) {
                    $serviceIds[] = $services[$name]->id;
                }
            }
            $store->carServices()->sync($serviceIds);

            $stores[$store->name] = $store;
        }

        // 6. Seed Coupons
        $couponsData = [
            [
                'code' => 'KILAUHEMAT50',
                'name' => 'Diskon Kilau Hebat',
                'discount_type' => 'percentage',
                'discount_value' => 50,
                'min_transaction' => 100000,
                'max_discount' => 100000,
                'is_active' => true,
                'description' => 'Dapatkan potongan langsung 50% untuk layanan Gold Wash & Exteriors di seluruh cabang.',
            ],
            [
                'code' => 'WEEKENDWASH',
                'name' => 'Spesial Akhir Pekan',
                'discount_type' => 'fixed',
                'discount_value' => 30000,
                'min_transaction' => 150000,
                'max_discount' => null,
                'is_active' => true,
                'description' => 'Potongan harga spesial untuk pemesanan cuci mobil di hari Sabtu dan Minggu.',
            ],
            [
                'code' => 'COATINGPRO',
                'name' => 'Premium 3D Coating',
                'discount_type' => 'fixed',
                'discount_value' => 200000,
                'min_transaction' => 1000000,
                'max_discount' => null,
                'is_active' => true,
                'description' => 'Voucher potongan spesial untuk perlindungan nano ceramic coating mobil Anda.',
            ],
            [
                'code' => 'NEWUSERCARE',
                'name' => 'Voucher Pengguna Baru',
                'discount_type' => 'fixed',
                'discount_value' => 25000,
                'min_transaction' => 50000,
                'max_discount' => null,
                'is_active' => true,
                'description' => 'Nikmati pengalaman pertama cuci mobil berkualitas dengan potongan instan.',
            ],
        ];

        foreach ($couponsData as $cData) {
            \App\Models\Coupon::updateOrCreate(
                ['code' => $cData['code']],
                $cData
            );
        }

        // 7. Seed Sample Booking Transactions
        if (isset($stores['Shayna Xtra Wash']) && isset($services['Gold Wash'])) {
            $store = $stores['Shayna Xtra Wash'];
            $service = $services['Gold Wash'];
            $price = $service->price;
            $bookingFee = 25000;
            $ppn = (int) round(($price + $bookingFee) * 0.11);
            $totalAmount = $price + $bookingFee + $ppn;

            BookingTransaction::updateOrCreate(
                ['trx_id' => 'CWA19829'],
                [
                    'name' => 'Arief Kamardy',
                    'phone_number' => '081234567890',
                    'is_paid' => true,
                    'proof' => 'car_stores/th-details-1.png',
                    'total_amount' => $totalAmount,
                    'car_store_id' => $store->id,
                    'car_service_id' => $service->id,
                    'started_at' => Carbon::today()->toDateString(),
                    'time_at' => '14:00:00',
                ]
            );

            BookingTransaction::updateOrCreate(
                ['trx_id' => 'CWA55432'],
                [
                    'name' => 'Budi Hartono',
                    'phone_number' => '089876543210',
                    'is_paid' => false,
                    'proof' => 'car_stores/th-details-2.png',
                    'total_amount' => $totalAmount,
                    'car_store_id' => $store->id,
                    'car_service_id' => $service->id,
                    'started_at' => Carbon::tomorrow()->toDateString(),
                    'time_at' => '10:00:00',
                ]
            );
        }
    }
}
