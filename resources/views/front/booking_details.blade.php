@extends('layouts.app')

@section('title', 'Booking Details - ' . $booking->trx_id)

@section('content')
    <div class="bg-[#270738] bg-header-purple absolute top-0 max-w-[640px] w-full mx-auto rounded-b-[50px] h-[472px]" style="background-color: #270738; height: 472px;"></div>
    
    <div id="Top-nav" class="flex items-center justify-between px-8 pt-5 relative z-10">
      <a href="{{ route('front.check_booking') }}">
        <div class="w-10 h-10 flex shrink-0">
          <img src="{{ asset('assets/images/icons/back.svg') }}" alt="icon">
        </div>
      </a>
      <div class="flex flex-col w-fit text-center">
        <h1 class="font-semibold text-lg leading-[27px] text-white">Booking Details</h1>
        <p class="text-sm leading-[21px] text-white">Treat Your Car Nicely</p>
      </div>
      <div class="w-10 h-10 flex shrink-0"></div>
    </div>

    <div id="Status-details" class="flex flex-col gap-2 px-8 mt-[30px] relative z-10">
      <div class="flex flex-col w-full rounded-2xl border border-[#E9E8ED] p-4 gap-4 bg-white shadow-sm">
        <div id="Service" class="flex flex-col gap-2">
          <div class="flex items-center w-full gap-[10px] bg-white justify-between">
            <div class="flex items-center gap-[10px]">
              <div class="w-[60px] h-[60px] flex shrink-0">
                <img src="{{ asset('assets/images/icons/illustration6.svg') }}" alt="icon">
              </div>
              <div class="flex flex-col h-fit">
                <div class="flex items-center gap-1">
                  <p class="font-semibold w-fit text-lg">{{ $booking->trx_id }}</p>
                  <div class="w-[18px] h-[18px] flex shrink-0">
                    <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
                  </div>
                </div>
                <p class="text-xs text-[#909DBF]">Atas Nama: {{ $booking->name }}</p>
              </div>
            </div>

            @if($booking->is_paid)
              <p class="rounded-full p-[6px_10px] bg-[#41BE64] w-fit font-bold text-xs leading-[18px] text-white">PAID</p>
            @else
              <p class="rounded-full p-[6px_10px] bg-[#FFCE51] w-fit font-bold text-xs leading-[18px] text-[#270738]">PENDING</p>
            @endif
          </div>
        </div>
      </div>
    </div>

    <div id="Order-details" class="flex flex-col gap-2 px-8 mt-[18px] relative z-10">
      <div class="flex flex-col w-full rounded-2xl border border-[#E9E8ED] p-4 gap-4 bg-white shadow-sm">
        <div id="Location" class="flex flex-col gap-2">
          <h2 class="font-semibold text-sm">Workshop At</h2>
          <div class="flex items-center w-full gap-[10px] bg-white">
            <div class="w-[80px] h-[60px] flex shrink-0 rounded-xl overflow-hidden">
              @if($booking->carStore->thumbnail)
                <img src="{{ Storage::url($booking->carStore->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $booking->carStore->name }}">
              @else
                <img src="{{ asset('assets/images/thumbnails/th-details-1.png') }}" class="w-full h-full object-cover" alt="{{ $booking->carStore->name }}">
              @endif
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-1">
                <p class="font-semibold w-fit">{{ $booking->carStore->name }}</p>
                <div class="w-[18px] h-[18px] flex shrink-0">
                  <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
                </div>
              </div>
              <div class="flex items-center gap-[2px]">
                <p class="text-sm leading-[21px] text-[#909DBF] line-clamp-1">{{ $booking->carStore->address }}</p>
              </div>
            </div>
          </div>
        </div>

        <hr class="border-[#E9E8ED]">

        <div id="Service" class="flex flex-col gap-2">
          <h2 class="font-semibold text-sm">Your Service</h2>
          <div class="flex items-center w-full gap-[10px] bg-white justify-between">
            <div class="flex items-center gap-[10px]">
              <div class="w-[60px] h-[60px] flex shrink-0">
                @if($booking->carService->photo)
                  <img src="{{ Storage::url($booking->carService->photo) }}" class="w-full h-full object-contain" alt="{{ $booking->carService->name }}">
                @else
                  <img src="{{ asset('assets/images/icons/illustration.svg') }}" alt="{{ $booking->carService->name }}">
                @endif
              </div>
              <div class="flex flex-col h-fit">
                <p class="font-semibold">{{ $booking->carService->name }}</p>
                <p class="text-sm leading-[21px] text-[#909DBF]">Top Rated Service</p>
              </div>
            </div>
            <p class="rounded-full p-[6px_10px] bg-[#DFB3E6] w-fit font-bold text-xs leading-[18px]">POPULAR</p>
          </div>
        </div>

        <hr class="border-[#E9E8ED]">

        <div id="Time-details" class="flex flex-col gap-[10px]">
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">Time At</p>
            <p class="font-semibold">{{ \Carbon\Carbon::parse($booking->time_at)->format('H:i') }} WIB</p>
          </div>
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">Date At</p>
            <p class="font-semibold">{{ \Carbon\Carbon::parse($booking->started_at)->translatedFormat('d M Y') }}</p>
          </div>
        </div>

        <hr class="border-[#E9E8ED]">

        @php
          $servicePrice = $booking->carService->price;
          $discount = $booking->discount_amount ?? 0;
          $bookingFee = 25000;
          $taxable = max(0, $servicePrice - $discount + $bookingFee);
          $ppn = (int) round($taxable * 0.11);
        @endphp

        <div id="Price-details" class="flex flex-col gap-[10px]">
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">{{ $booking->carService->name }} Price</p>
            <p class="font-semibold">Rp {{ number_format($servicePrice, 0, ',', '.') }}</p>
          </div>
          @if($discount > 0)
            <div class="flex items-center justify-between text-green-600">
              <p class="text-sm leading-[21px]">Diskon Kupon ({{ $booking->coupon_code }})</p>
              <p class="font-semibold">- Rp {{ number_format($discount, 0, ',', '.') }}</p>
            </div>
          @endif
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">Booking Fee</p>
            <p class="font-semibold">Rp {{ number_format($bookingFee, 0, ',', '.') }}</p>
          </div>
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">PPN 11%</p>
            <p class="font-semibold">Rp {{ number_format($ppn, 0, ',', '.') }}</p>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-[#E9E8ED]">
            <p class="text-sm leading-[21px] font-bold">Grand Total</p>
            <p class="font-bold text-xl leading-[30px] text-[#FF8E62]">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
          </div>
        </div>
      </div>
    </div>

    <div class="px-8 mt-[24px] mb-10 flex flex-col gap-3">
      <a href="{{ $booking->getWhatsappUrl() }}" target="_blank" class="w-full rounded-full p-[12px_20px] bg-[#41BE64] hover:bg-[#38a958] font-bold text-white text-center transition-all flex items-center justify-center gap-2 shadow-sm text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="icon-wa" style="width: 20px; height: 20px;">
          <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
        </svg>
        <span>Hubungi CS via WhatsApp</span>
      </a>
      <a href="tel:{{ $booking->carStore->phone_number }}" class="w-full rounded-full p-[12px_20px] bg-white border border-[#E9E8ED] font-bold text-[#270738] text-center hover:bg-slate-50 transition-colors shadow-sm">Telepon Bengkel</a>
    </div>
@endsection
