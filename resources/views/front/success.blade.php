@extends('layouts.app')

@section('title', 'Booking Success - CarWash')

@section('content')
    <div class="flex flex-col items-center gap-[50px] max-w-[330px] m-auto h-fit w-full py-6">
      <div class="w-[120px] h-[120px] flex shrink-0">
        <img src="{{ asset('assets/images/icons/illustration1.svg') }}" class="w-full h-full object-contain" alt="icon">
      </div>
      <div class="flex flex-col gap-1 text-center">
        <h1 class="font-bold text-2xl leading-[36px]">Yeay! Good Job</h1>
        <p class="text-center px-5 leading-[28px] text-sm text-[#909DBF]">Booking anda sedang kami proses silahkan periksa secara berkala</p>
      </div>
      <div class="w-full rounded-2xl border border-[#E9E8ED] p-4 flex flex-col gap-2 bg-white shadow-sm">
        <p class="font-semibold text-sm">Your Booking ID</p>
        <div class="flex items-center gap-[10px]">
          <div class="w-[60px] h-[60px] flex shrink-0">
            <img src="{{ asset('assets/images/icons/illustration6.svg') }}" alt="icon">
          </div>
          <div class="flex flex-col">
            <div class="flex items-center gap-1">
              <p class="font-bold text-lg text-[#270738]">{{ $booking->trx_id }}</p>
              <div class="w-[18px] h-[18px] flex shrink-0">
                <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
              </div>
            </div>
            <div class="flex items-center gap-[2px]">
              <p class="text-xs leading-[18px] text-[#909DBF]">Protect your booking ID</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-col w-full gap-[12px]">
        <a href="{{ $booking->getWhatsappUrl() }}" target="_blank" class="w-full rounded-full p-[12px_20px] bg-[#41BE64] hover:bg-[#38a958] font-bold text-white text-center transition-all flex items-center justify-center gap-2 shadow-sm text-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="icon-wa" style="width: 20px; height: 20px;">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
          </svg>
          <span>Konfirmasi ke WhatsApp CS</span>
        </a>
        <a href="{{ route('front.index') }}" class="w-full rounded-full p-[12px_20px] bg-[#FF8E62] font-bold text-white text-center hover:bg-[#ff7b47] transition-colors">Book More</a>
        <a href="{{ route('front.check_booking') }}" class="w-full rounded-full border border-[#E9E8ED] p-[12px_20px] bg-white text-center font-bold transition-all duration-300 hover:ring-2 hover:ring-[#FF8E62]">Check My Booking</a>
      </div>
    </div>
@endsection
