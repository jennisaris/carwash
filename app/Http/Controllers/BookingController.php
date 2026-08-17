<?php

namespace App\Http\Controllers;

use App\Models\BookingTransaction;
use App\Models\CarService;
use App\Models\CarStore;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function booking(CarStore $carStore, Request $request)
    {
        $serviceId = $request->query('service_id');
        $service = $serviceId 
            ? CarService::findOrFail($serviceId) 
            : $carStore->carServices->first();

        if (!$service) {
            return redirect()->route('front.index')->with('error', 'Silahkan pilih layanan terlebih dahulu.');
        }

        $carStore->load('city');

        // Check booked slots for dynamic availability
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $bookedSlotsToday = BookingTransaction::where('car_store_id', $carStore->id)
            ->where('started_at', $today)
            ->pluck('time_at')
            ->map(fn($t) => Carbon::parse($t)->format('H:i'))
            ->toArray();

        $bookedSlotsTomorrow = BookingTransaction::where('car_store_id', $carStore->id)
            ->where('started_at', $tomorrow)
            ->pluck('time_at')
            ->map(fn($t) => Carbon::parse($t)->format('H:i'))
            ->toArray();

        return view('front.booking', compact(
            'carStore',
            'service',
            'bookedSlotsToday',
            'bookedSlotsTomorrow'
        ));
    }

    public function bookingSave(Request $request, CarStore $carStore)
    {
        $request->validate([
            'service_id' => 'required|exists:car_services,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'day' => 'required|in:today,tomorrow',
            'time_at' => 'required|string',
        ]);

        $startedAt = $request->day === 'tomorrow' 
            ? Carbon::tomorrow()->toDateString() 
            : Carbon::today()->toDateString();

        // Server-side check for anti-overbooking
        $isSlotBooked = BookingTransaction::where('car_store_id', $carStore->id)
            ->where('started_at', $startedAt)
            ->where('time_at', 'like', $request->time_at . '%')
            ->exists();

        if ($isSlotBooked) {
            return back()->withErrors([
                'time_at' => "Mohon maaf, slot jam {$request->time_at} pada tanggal tersebut sudah terisi penuh. Silahkan pilih jam atau tanggal lain.",
            ])->withInput();
        }

        session()->put('booking_data', [
            'car_store_id' => $carStore->id,
            'car_service_id' => $request->service_id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'started_at' => $startedAt,
            'time_at' => $request->time_at,
        ]);

        return redirect()->route('front.payment', [
            'carStore' => $carStore->slug,
            'service_id' => $request->service_id,
        ]);
    }

    public function payment(CarStore $carStore, Request $request)
    {
        $bookingData = session('booking_data');

        if (!$bookingData || $bookingData['car_store_id'] != $carStore->id) {
            return redirect()->route('front.booking', [
                'carStore' => $carStore->slug,
                'service_id' => $request->query('service_id'),
            ]);
        }

        $service = CarService::findOrFail($bookingData['car_service_id']);
        $carStore->load('city');

        $price = $service->price;
        $bookingFee = 25000;

        // Apply discount if coupon exists in session
        $appliedCoupon = session('applied_coupon');
        $discountAmount = $appliedCoupon['discount_amount'] ?? 0;

        $subtotalAfterDiscount = max(0, $price - $discountAmount);
        $taxableAmount = $subtotalAfterDiscount + $bookingFee;
        $ppn = (int) round($taxableAmount * 0.11);
        $grandTotal = $taxableAmount + $ppn;

        return view('front.payment', compact(
            'carStore',
            'service',
            'bookingData',
            'price',
            'bookingFee',
            'discountAmount',
            'appliedCoupon',
            'ppn',
            'grandTotal'
        ));
    }

    public function applyCoupon(Request $request, CarStore $carStore)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $bookingData = session('booking_data');
        if (!$bookingData) {
            return back()->with('coupon_error', 'Sesi pemesanan tidak ditemukan.');
        }

        $service = CarService::findOrFail($bookingData['car_service_id']);
        $code = strtoupper(trim($request->coupon_code));

        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();

        if (!$coupon) {
            return back()->with('coupon_error', 'Kode kupon tidak valid atau sudah tidak berlaku.');
        }

        if ($service->price < $coupon->min_transaction) {
            return back()->with('coupon_error', 'Minimum transaksi untuk kupon ini adalah Rp ' . number_format($coupon->min_transaction, 0, ',', '.'));
        }

        $discount = $coupon->calculateDiscount($service->price);

        session()->put('applied_coupon', [
            'code' => $coupon->code,
            'name' => $coupon->name,
            'discount_amount' => $discount,
        ]);

        return back()->with('coupon_success', "Kupon {$coupon->code} berhasil diterapkan! Hemat Rp " . number_format($discount, 0, ',', '.'));
    }

    public function removeCoupon(CarStore $carStore)
    {
        session()->forget('applied_coupon');

        return back()->with('coupon_info', 'Kupon berhasil dihapus.');
    }

    public function paymentStore(Request $request, CarStore $carStore)
    {
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $bookingData = session('booking_data');

        if (!$bookingData || $bookingData['car_store_id'] != $carStore->id) {
            return redirect()->route('front.index')->with('error', 'Sesi booking telah berakhir. Silahkan ulangi.');
        }

        $service = CarService::findOrFail($bookingData['car_service_id']);
        $price = $service->price;
        $bookingFee = 25000;

        $appliedCoupon = session('applied_coupon');
        $discountAmount = $appliedCoupon['discount_amount'] ?? 0;
        $couponCode = $appliedCoupon['code'] ?? null;

        $subtotalAfterDiscount = max(0, $price - $discountAmount);
        $taxableAmount = $subtotalAfterDiscount + $bookingFee;
        $ppn = (int) round($taxableAmount * 0.11);
        $grandTotal = $taxableAmount + $ppn;

        $proofPath = $request->file('proof')->store('proofs', 'public');

        $booking = DB::transaction(function () use ($bookingData, $carStore, $proofPath, $grandTotal, $couponCode, $discountAmount) {
            return BookingTransaction::create([
                'name' => $bookingData['name'],
                'trx_id' => BookingTransaction::generateUniqueTrxId(),
                'phone_number' => $bookingData['phone_number'],
                'is_paid' => false,
                'proof' => $proofPath,
                'coupon_code' => $couponCode,
                'discount_amount' => $discountAmount,
                'total_amount' => $grandTotal,
                'car_store_id' => $carStore->id,
                'car_service_id' => $bookingData['car_service_id'],
                'started_at' => $bookingData['started_at'],
                'time_at' => $bookingData['time_at'],
            ]);
        });

        session()->forget(['booking_data', 'applied_coupon']);

        return redirect()->route('front.success', $booking->trx_id);
    }

    public function success(string $trx_id)
    {
        $booking = BookingTransaction::where('trx_id', $trx_id)
            ->with(['carStore', 'carService'])
            ->firstOrFail();

        return view('front.success', compact('booking'));
    }

    public function checkBooking()
    {
        return view('front.check_booking');
    }

    public function checkBookingDetails(Request $request)
    {
        $request->validate([
            'trx_id' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $booking = BookingTransaction::where('trx_id', strtoupper(trim($request->trx_id)))
            ->where('phone_number', trim($request->phone_number))
            ->with(['carStore.city', 'carService'])
            ->first();

        if (!$booking) {
            return back()->withErrors([
                'not_found' => 'Pesanan tidak ditemukan! Mohon periksa kembali Booking ID dan No. Telepon Anda.',
            ])->withInput();
        }

        return view('front.booking_details', compact('booking'));
    }
}
