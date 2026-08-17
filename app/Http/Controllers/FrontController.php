<?php

namespace App\Http\Controllers;

use App\Models\CarService;
use App\Models\CarStore;
use App\Models\City;
use App\Models\Coupon;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $cities = City::all();
        $services = CarService::withCount('carStores')->get();

        return view('front.index', compact('cities', 'services'));
    }

    public function searchStores(Request $request)
    {
        $cityId = $request->query('city_id');
        $serviceId = $request->query('service_id');
        $search = $request->query('search');

        $city = $cityId ? City::find($cityId) : City::first();
        $service = $serviceId ? CarService::find($serviceId) : CarService::first();

        if (!$city) {
            $city = City::first();
        }
        if (!$service) {
            $service = CarService::first();
        }

        $query = CarStore::query();

        if ($city) {
            $query->where('city_id', $city->id);
        }

        if ($service) {
            $query->whereHas('carServices', function ($q) use ($service) {
                $q->where('car_service_id', $service->id);
            });
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        $stores = $query->with(['city', 'photos'])->get();

        return view('front.stores', compact('city', 'service', 'stores', 'search'));
    }

    public function details(CarStore $carStore, Request $request)
    {
        $carStore->load(['city', 'photos', 'carServices']);

        $serviceId = $request->query('service_id');
        $service = $serviceId 
            ? CarService::findOrFail($serviceId) 
            : $carStore->carServices->first();

        if (!$service && $carStore->carServices->isNotEmpty()) {
            $service = $carStore->carServices->first();
        }

        return view('front.details', compact('carStore', 'service'));
    }

    public function coupons()
    {
        $dbCoupons = Coupon::where('is_active', true)->get();

        if ($dbCoupons->isEmpty()) {
            $coupons = [
                [
                    'code' => 'KILAUHEMAT50',
                    'title' => 'Diskon Kilau Hebat',
                    'discount' => '50% OFF',
                    'min_trans' => 'Min. transaksi Rp 100.000',
                    'valid_until' => '31 Des 2026',
                    'badge' => 'POPULAR',
                    'badge_color' => 'bg-[#FF8E62]',
                    'desc' => 'Dapatkan potongan langsung 50% untuk layanan Gold Wash & Exteriors di seluruh cabang.'
                ],
                [
                    'code' => 'WEEKENDWASH',
                    'title' => 'Spesial Akhir Pekan',
                    'discount' => 'Rp 30.000 OFF',
                    'min_trans' => 'Min. transaksi Rp 150.000',
                    'valid_until' => 'Setiap Sabtu & Minggu',
                    'badge' => 'WEEKEND',
                    'badge_color' => 'bg-[#5B86EF]',
                    'desc' => 'Potongan harga spesial untuk pemesanan cuci mobil di hari Sabtu dan Minggu.'
                ],
                [
                    'code' => 'COATINGPRO',
                    'title' => 'Premium 3D Coating',
                    'discount' => 'Rp 200.000 OFF',
                    'min_trans' => 'Khusus Layanan 3D Coating',
                    'valid_until' => '30 Nov 2026',
                    'badge' => 'PREMIUM',
                    'badge_color' => 'bg-[#DFB3E6] text-[#270738]',
                    'desc' => 'Voucher potongan spesial untuk perlindungan nano ceramic coating mobil Anda.'
                ],
                [
                    'code' => 'NEWUSERCARE',
                    'title' => 'Voucher Pengguna Baru',
                    'discount' => 'Rp 25.000 OFF',
                    'min_trans' => 'Semua layanan tanpa minimum',
                    'valid_until' => 'Berlaku 1x pakai',
                    'badge' => 'NEW',
                    'badge_color' => 'bg-[#41BE64]',
                    'desc' => 'Nikmati pengalaman pertama cuci mobil berkualitas dengan potongan instan.'
                ],
            ];
        } else {
            $coupons = $dbCoupons->map(function ($c) {
                $discountText = $c->discount_type === 'percentage' 
                    ? $c->discount_value . '% OFF' 
                    : 'Rp ' . number_format($c->discount_value, 0, ',', '.') . ' OFF';
                
                $badge = 'PROMO';
                $badgeColor = 'bg-[#FF8E62]';
                if ($c->discount_type === 'percentage') {
                    $badge = 'POPULAR';
                    $badgeColor = 'bg-[#FF8E62]';
                } elseif ($c->discount_value >= 100000) {
                    $badge = 'PREMIUM';
                    $badgeColor = 'bg-[#DFB3E6] text-[#270738]';
                }

                return [
                    'code' => $c->code,
                    'title' => $c->name,
                    'discount' => $discountText,
                    'min_trans' => 'Min. transaksi Rp ' . number_format($c->min_transaction, 0, ',', '.'),
                    'valid_until' => '31 Des 2026',
                    'badge' => $badge,
                    'badge_color' => $badgeColor,
                    'desc' => $c->description ?? 'Gunakan kupon ini saat checkout untuk mendapatkan potongan harga.',
                ];
            })->toArray();
        }

        return view('front.coupons', compact('coupons'));
    }

    public function help()
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara melakukan booking cuci mobil di CarWash?',
                'answer' => 'Pilih kota lokasi Anda di halaman utama, pilih jenis layanan yang diinginkan, tentukan cabang bengkel terdekat, lalu isi tanggal/jam booking serta data diri Anda.'
            ],
            [
                'question' => 'Bagaimana cara mengecek status pesanan saya?',
                'answer' => 'Buka menu "Orders" pada navigasi bawah, lalu masukkan Booking ID unik Anda (contoh: CWA19829) dan nomor telepon yang digunakan saat booking.'
            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer' => 'Saat ini kami menerima transfer bank (BCA & Bank Mandiri). Cukup lakukan transfer sesuai nominal total dan upload bukti transfer di halaman pembayaran.'
            ],
            [
                'question' => 'Berapa lama waktu proses konfirmasi pembayaran?',
                'answer' => 'Admin kami akan memverifikasi bukti pembayaran maksimal dalam 10-15 menit setelah Anda mengunggah bukti transfer.'
            ],
            [
                'question' => 'Apakah saya bisa mengubah jadwal atau membatalkan booking?',
                'answer' => 'Perubahan jadwal dapat dilakukan dengan menghubungi Customer Service cabang terkait melalui nomor telepon yang tertera pada detail booking Anda.'
            ],
        ];

        return view('front.help', compact('faqs'));
    }
}
