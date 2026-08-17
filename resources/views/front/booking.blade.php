@extends('layouts.app')

@section('title', 'Booking - ' . $carStore->name)

@push('after-styles')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
@endpush

@section('content')
    <div id="Top-nav" class="flex items-center justify-between px-4 pt-5">
      <a href="{{ route('front.details', ['carStore' => $carStore->slug, 'service_id' => $service->id]) }}">
        <div class="w-10 h-10 flex shrink-0">
          <img src="{{ asset('assets/images/icons/back.svg') }}" alt="icon">
        </div>
      </a>
      <div class="flex flex-col w-fit text-center">
        <h1 class="font-semibold text-lg leading-[27px]">Booking</h1>
        <p class="text-sm leading-[21px] text-[#909DBF]">Treat Your Car Nicely</p>
      </div>
      <div class="w-10 h-10 flex shrink-0"></div>
    </div>

    <div id="Location" class="flex flex-col gap-2 px-4 mt-[30px]">
      <h2 class="font-semibold">Workshop At</h2>
      <div class="flex items-center w-full rounded-2xl border border-[#E9E8ED] p-4 gap-[10px] bg-white">
        <div class="w-[80px] h-[60px] flex shrink-0 rounded-xl overflow-hidden">
          @if($carStore->thumbnail)
            <img src="{{ Storage::url($carStore->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $carStore->name }}">
          @else
            <img src="{{ asset('assets/images/thumbnails/th-details-1.png') }}" class="w-full h-full object-cover" alt="{{ $carStore->name }}">
          @endif
        </div>
        <div class="flex flex-col">
          <div class="flex items-center gap-1">
            <h1 class="font-semibold w-fit text-base">{{ $carStore->name }}</h1>
            <div class="w-[18px] h-[18px] flex shrink-0">
              <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
            </div>
          </div>
          <div class="flex items-center gap-[2px]">
            <p class="text-sm leading-[21px] text-[#909DBF] line-clamp-1">{{ $carStore->address }}</p>
          </div>
        </div>
      </div>
    </div>

    <div id="Service" class="flex flex-col gap-2 px-4 mt-5">
      <h2 class="font-semibold">Your Service</h2>
      <div class="rounded-2xl border border-[#E9E8ED] flex items-center justify-between p-4 bg-white">
        <div class="flex items-center gap-[10px]">
          <div class="w-[60px] h-[60px] flex shrink-0">
            @if($service->photo)
              <img src="{{ Storage::url($service->photo) }}" class="w-full h-full object-contain" alt="{{ $service->name }}">
            @else
              <img src="{{ asset('assets/images/icons/illustration.svg') }}" alt="{{ $service->name }}">
            @endif
          </div>
          <div class="flex flex-col h-fit">
            <p class="font-semibold">{{ $service->name }}</p>
            <p class="text-sm leading-[21px] text-[#909DBF]">Top Rated Service</p>
          </div>
        </div>
        <p class="rounded-full p-[6px_10px] bg-[#DFB3E6] w-fit font-bold text-xs leading-[18px]">POPULAR</p>
      </div>
    </div>

    @if($errors->any())
      <div class="px-4 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-2xl text-sm">
          <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <div class="flex h-full flex-1 mt-5">
      <form action="{{ route('front.booking.save', $carStore->slug) }}" method="POST" class="w-full flex flex-col rounded-t-[30px] p-5 pt-[30px] gap-[26px] bg-white overflow-x-hidden mb-0 mt-auto shadow-[0_-4px_20px_0_rgba(0,0,0,0.05)]">
        @csrf
        <input type="hidden" name="service_id" value="{{ $service->id }}">

        <div class="flex flex-col gap-2">
          <h2 class="font-semibold">Choose Day</h2>
          <div class="flex items-center gap-2">
            <label class="!w-fit group relative cursor-pointer">
              <input type="radio" name="day" value="today" id="day-today" class="day-radio hidden" onchange="updateAvailableTimes()" checked>
              <div class="day-btn rounded-full !w-fit border border-[#E9E8ED] p-[12px_20px] font-semibold transition-all duration-300 bg-white hover:bg-slate-50">
                Today
              </div>
            </label>
            <label class="!w-fit group relative cursor-pointer">
              <input type="radio" name="day" value="tomorrow" id="day-tomorrow" class="day-radio hidden" onchange="updateAvailableTimes()">
              <div class="day-btn rounded-full !w-fit border border-[#E9E8ED] p-[12px_20px] font-semibold transition-all duration-300 bg-white hover:bg-slate-50">
                Tomorrow
              </div>
            </label>
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <div class="flex items-center justify-between">
            <h2 class="font-semibold">Choose Time</h2>
            <span id="slot-hint" class="text-xs text-[#909DBF]"></span>
          </div>
          <div class="swiper2 h-fit">
            <div class="swiper-wrapper w-full h-fit">
              @php
                $times = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
              @endphp
              @foreach($times as $index => $time)
                <label class="swiper-slide !w-fit group relative cursor-pointer time-slot-label" data-time="{{ $time }}">
                  <input type="radio" name="time_at" value="{{ $time }}" class="time-slot-input hidden" required>
                  <div class="time-slot-btn rounded-full !w-fit border border-[#E9E8ED] p-[12px_20px] font-semibold transition-all duration-300 bg-white hover:bg-slate-50">
                    <span class="time-text font-semibold">{{ $time }}</span>
                    <span class="booked-tag hidden text-[10px] ml-1 text-red-500 font-normal">(Penuh)</span>
                  </div>
                </label>
              @endforeach
            </div>
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <label for="Name" class="font-semibold">Your Name</label>
          <div class="rounded-full flex items-center ring-1 ring-[#E9E8ED] p-[12px_16px] bg-white w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62]">
            <div class="w-6 h-6 flex shrink-0 mr-[10px]">
              <img src="{{ asset('assets/images/icons/profile-circle.svg') }}" alt="icon">
            </div>
            <input type="text" name="name" id="Name" value="{{ old('name') }}" class="appearance-none outline-none w-full font-semibold placeholder:font-normal placeholder:text-[#909DBF]" placeholder="Write your real name" required>
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <label for="Phone" class="font-semibold">Phone Number</label>
          <div class="rounded-full flex items-center ring-1 ring-[#E9E8ED] p-[12px_16px] bg-white w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62]">
            <div class="w-6 h-6 flex shrink-0 mr-[10px]">
              <img src="{{ asset('assets/images/icons/call.svg') }}" alt="icon">
            </div>
            <input type="tel" name="phone_number" id="Phone" value="{{ old('phone_number') }}" class="appearance-none outline-none w-full font-semibold placeholder:font-normal placeholder:text-[#909DBF]" placeholder="What is your phone number" required>
          </div>
        </div>

        <hr class="border-[#E9E8ED]">

        <div id="CTA" class="w-full flex items-center justify-between bg-white">
          <div class="flex flex-col gap-[2px]">
            <p class="font-bold text-xl leading-[30px]">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
            <p class="text-sm leading-[21px] text-[#909DBF]">{{ $service->duration_in_hour }} Hours</p>
          </div>
          <button type="submit" class="rounded-full p-[12px_20px] bg-[#FF8E62] font-bold text-white hover:bg-[#ff7b47] transition-colors">Checkout Now</button>
        </div>
      </form>
    </div>
@endsection

@push('after-scripts')
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="{{ asset('js/front/booking.js') }}"></script>
  <script>
    const bookedToday = @json($bookedSlotsToday ?? []);
    const bookedTomorrow = @json($bookedSlotsTomorrow ?? []);

    function updateAvailableTimes() {
      const isTomorrow = document.getElementById('day-tomorrow').checked;
      const bookedList = isTomorrow ? bookedTomorrow : bookedToday;
      const slotLabels = document.querySelectorAll('.time-slot-label');
      let firstAvailableChecked = false;

      slotLabels.forEach(label => {
        const time = label.getAttribute('data-time');
        const input = label.querySelector('.time-slot-input');
        const btn = label.querySelector('.time-slot-btn');
        const bookedTag = label.querySelector('.booked-tag');
        const isBooked = bookedList.some(b => b.startsWith(time));

        if (isBooked) {
          input.disabled = true;
          input.checked = false;
          label.classList.add('cursor-not-allowed', 'opacity-50');
          label.classList.remove('cursor-pointer');
          btn.classList.add('bg-gray-100', 'text-gray-400', 'border-gray-200');
          btn.classList.remove('hover:bg-slate-50');
          if (bookedTag) bookedTag.classList.remove('hidden');
        } else {
          input.disabled = false;
          label.classList.remove('cursor-not-allowed', 'opacity-50');
          label.classList.add('cursor-pointer');
          btn.classList.remove('bg-gray-100', 'text-gray-400', 'border-gray-200');
          btn.classList.add('hover:bg-slate-50');
          if (bookedTag) bookedTag.classList.add('hidden');

          if (!firstAvailableChecked) {
            input.checked = true;
            firstAvailableChecked = true;
          }
        }
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateAvailableTimes();
    });
  </script>
@endpush
