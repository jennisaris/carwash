@extends('layouts.app')

@section('title', $service->name . ' di ' . $city->name . ' - CarWash')

@section('content')
    <div id="Top-nav" class="flex items-center justify-between px-4 pt-5">
      <a href="{{ route('front.index') }}">
        <div class="w-10 h-10 flex shrink-0">
          <img src="{{ asset('assets/images/icons/back.svg') }}" alt="icon">
        </div>
      </a>
      <div class="flex flex-col w-fit text-center">
        <h1 class="font-semibold text-lg leading-[27px]">{{ $service->name }}</h1>
        <p class="text-sm leading-[21px] text-[#909DBF]">Kota {{ $city->name }}, {{ $stores->count() }} Stores</p>
      </div>
      <div class="w-10 h-10 flex shrink-0"></div>
    </div>

    <!-- Search Bar in Store List -->
    <div class="px-4 mt-5">
      <form action="{{ route('front.search.stores') }}" method="GET" class="rounded-full flex items-center p-[12px_16px] bg-white ring-1 ring-[#E9E8ED] w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62] shadow-sm">
        <input type="hidden" name="city_id" value="{{ $city->id }}">
        <input type="hidden" name="service_id" value="{{ $service->id }}">
        <div class="w-5 h-5 flex shrink-0 mr-[8px] text-[#909DBF]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
          </svg>
        </div>
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama bengkel atau alamat..." class="bg-transparent font-['Poppins'] font-semibold text-[#270738] text-sm w-full outline-none placeholder:font-normal placeholder:text-[#909DBF]">
        @if(!empty($search))
          <a href="{{ route('front.search.stores', ['city_id' => $city->id, 'service_id' => $service->id]) }}" class="text-xs text-[#909DBF] hover:text-red-500 font-semibold ml-2 shrink-0">Reset</a>
        @endif
      </form>
    </div>

    <section id="Store-list" class="flex flex-col gap-6 px-4 mt-6">
      @forelse($stores as $store)
        <a href="{{ route('front.details', ['carStore' => $store->slug, 'service_id' => $service->id]) }}" class="card">
          <div class="flex flex-col gap-4 rounded-[20px] ring-1 ring-[#E9E8ED] pb-4 bg-white overflow-hidden transition-all duration-300 hover:ring-2 hover:ring-[#FF8E62]">
            <div class="w-full h-[120px] flex shrink-0 overflow-hidden relative">
              @if($store->thumbnail)
                <img src="{{ Storage::url($store->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $store->name }}">
              @else
                <img src="{{ asset('assets/images/thumbnails/th-details-1.png') }}" class="w-full h-full object-cover" alt="{{ $store->name }}">
              @endif

              @if(!$store->is_open)
                <p class="rounded-full p-[6px_10px] bg-[#F12B3E] w-fit h-fit font-bold text-[10px] leading-[15px] text-white absolute top-4 right-4">CLOSED</p>
              @elseif($store->is_full)
                <p class="rounded-full p-[6px_10px] bg-[#F12B3E] w-fit h-fit font-bold text-[10px] leading-[15px] text-white absolute top-4 right-4">FULL BOOKED</p>
              @else
                <p class="rounded-full p-[6px_10px] bg-[#41BE64] w-fit h-fit font-bold text-[10px] leading-[15px] text-white absolute top-4 right-4">OPEN NOW</p>
              @endif
            </div>
            
            <div class="flex items-center justify-between gap-4 px-4">
              <div class="title flex flex-col gap-[6px]">
                <div class="flex items-center gap-1">
                  <h2 class="font-semibold w-fit text-base">{{ $store->name }}</h2>
                  <div class="w-[18px] h-[18px] flex shrink-0">
                    <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
                  </div>
                </div>
                <div class="flex items-center gap-[2px]">
                  <div class="w-4 h-4 flex shrink-0">
                    <img src="{{ asset('assets/images/icons/location.svg') }}" alt="icon">
                  </div>
                  <p class="text-sm leading-[21px] text-[#909DBF] line-clamp-1">{{ $store->address }}</p>
                </div>
              </div>
              <div class="rating flex flex-col gap-[6px] shrink-0">
                <div class="flex items-center justify-end text-right gap-[6px]">
                  <div class="w-[18px] h-[18px] flex shrink-0">
                    <img src="{{ asset('assets/images/icons/Star 1.svg') }}" alt="rating">
                  </div>
                  <p class="font-semibold w-fit">4.8</p>
                </div>
                <div class="flex items-center justify-end text-right gap-[2px]">
                  <p class="text-sm leading-[21px] text-[#909DBF]">145 Reviews</p>
                </div>
              </div>
            </div>
          </div>
        </a>
      @empty
        <div class="bg-white rounded-2xl p-6 text-center text-[#909DBF]">
          Belum ada bengkel/store yang melayani {{ $service->name }} di {{ $city->name }}.
        </div>
      @endforelse
    </section>
@endsection
