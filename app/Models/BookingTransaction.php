<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'trx_id',
        'phone_number',
        'is_paid',
        'proof',
        'coupon_code',
        'discount_amount',
        'total_amount',
        'car_store_id',
        'car_service_id',
        'started_at',
        'time_at',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'total_amount' => 'integer',
        'discount_amount' => 'integer',
        'started_at' => 'date',
    ];

    public static function generateUniqueTrxId(): string
    {
        $prefix = 'CWA';
        do {
            $randomString = $prefix . mt_rand(10000, 99999);
        } while (self::where('trx_id', $randomString)->exists());

        return $randomString;
    }

    public function carStore(): BelongsTo
    {
        return $this->belongsTo(CarStore::class);
    }

    public function carService(): BelongsTo
    {
        return $this->belongsTo(CarService::class);
    }

    public function getWhatsappUrl(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->carStore->phone_number ?? '6281298394829');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $formattedDate = Carbon::parse($this->started_at)->translatedFormat('d F Y');
        $formattedTime = Carbon::parse($this->time_at)->format('H:i') . ' WIB';
        $formattedTotal = 'Rp ' . number_format($this->total_amount, 0, ',', '.');
        $storeName = $this->carStore->name ?? 'CarWash';
        $serviceName = $this->carService->name ?? 'Service';

        $message = "Halo Admin {$storeName},\n\n"
            . "Saya ingin konfirmasi pemesanan cuci mobil:\n"
            . "📋 *No. Pesanan (TRX ID):* {$this->trx_id}\n"
            . "👤 *Nama Pelanggan:* {$this->name}\n"
            . "📞 *No. Telepon:* {$this->phone_number}\n"
            . "✨ *Layanan:* {$serviceName}\n"
            . "📅 *Jadwal:* {$formattedDate} ({$formattedTime})\n"
            . "💰 *Total Pembayaran:* {$formattedTotal}\n\n"
            . "Bukti transfer pembayaran telah saya upload melalui website. Mohon untuk diverifikasi. Terima kasih!";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }
}
