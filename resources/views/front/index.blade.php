@extends('layouts.app')

@section('title', 'CarWash - Premium Wash & Car Detailing')

@section('content')
    <div class="bg-[#270738] bg-header-purple absolute top-0 max-w-[640px] w-full mx-auto rounded-b-[50px] h-[390px]" style="background-color: #270738; height: 390px;"></div>
    
    <header class="flex flex-col gap-2.5 items-center text-center pt-12 relative z-10">
      <a href="{{ route('front.index') }}" class="flex shrink-0 justify-center items-center">
        <img src="{{ asset('assets/images/logos/logo.svg') }}" class="h-9 w-auto" alt="CarWash Logo">
      </a>
      <p class="text-sm leading-[21px] text-white font-medium">Premium Wash & Car Detailing</p>
    </header>

    @if(session('error'))
      <div class="px-4 mt-4 relative z-10">
        <div class="bg-red-500 text-white text-sm p-3 rounded-xl">
          {{ session('error') }}
        </div>
      </div>
    @endif

    <form id="Search-form" action="{{ route('front.search.stores') }}" method="GET" class="flex flex-col gap-4 mt-5 relative z-10">
      <input type="hidden" name="service_id" id="SelectedServiceId" value="{{ $services->first()?->id }}">

      <div class="flex flex-col gap-2 px-4">
        <label for="Search-input" class="font-semibold text-white text-sm">Cari Bengkel</label>
        <div class="rounded-full flex items-center p-[12px_16px] bg-white w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62] shadow-sm">
          <div class="w-5 h-5 flex shrink-0 mr-[8px] text-[#909DBF]">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
          </div>
          <input type="text" name="search" id="Search-input" placeholder="Cari nama bengkel atau alamat..." class="bg-white font-['Poppins'] font-semibold text-[#270738] text-sm w-full outline-none placeholder:font-normal placeholder:text-[#909DBF]">
        </div>
      </div>

      <div class="flex flex-col gap-2 px-4">
        <label for="Location" class="font-semibold text-white text-sm">Lokasi Kota</label>
        <div class="rounded-full flex items-center p-[12px_16px] bg-white w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62] shadow-sm">
          <div class="w-6 h-6 flex shrink-0 mr-[6px]">
            <img src="{{ asset('assets/images/icons/location-normal.svg') }}" alt="icon">
          </div>
          <select name="city_id" id="Location" class="bg-white font-['Poppins'] font-semibold text-[#270738] text-sm w-full outline-none cursor-pointer" required>
            @forelse($cities as $city)
              <option value="{{ $city->id }}" class="font-['Poppins'] text-[#270738]">{{ $city->name }}</option>
            @empty
              <option value="" class="font-['Poppins'] text-[#909DBF]">Belum ada data kota</option>
            @endforelse
          </select>
        </div>
      </div>

      <section id="Services" class="flex flex-col gap-3 px-4 mt-2">
        <h2 class="font-bold text-base text-[#270738]">Our Great Services</h2>
        <div class="grid grid-cols-3 gap-4">
          @forelse($services as $service)
            <button type="button" onclick="selectService('{{ $service->id }}')" class="card-services text-left">
              <div class="rounded-[20px] border border-[#E9E8ED] py-4 flex flex-col items-center text-center gap-4 bg-white transition-all duration-300 hover:ring-2 hover:ring-[#FF8E62] shadow-sm">
                <div class="w-[50px] h-[50px] flex shrink-0">
                  @if($service->photo)
                    <img src="{{ Storage::url($service->photo) }}" class="w-full h-full object-contain" alt="{{ $service->name }}">
                  @else
                    <img src="{{ asset('assets/images/icons/illustration.svg') }}" alt="{{ $service->name }}">
                  @endif
                </div>
                <div class="flex flex-col">
                  <p class="font-semibold text-sm leading-[21px]">{{ $service->name }}</p>
                  <p class="text-xs leading-[18px] text-[#909DBF]">{{ $service->car_stores_count }} Stores</p>
                </div>
              </div>
            </button>
          @empty
            <p class="text-sm text-[#909DBF] col-span-3 text-center">Belum ada layanan tersedia</p>
          @endforelse
        </div>
      </section>
    </form>

    <section id="Promo" class="flex flex-col gap-3 px-4 mt-6 relative z-10">
      <h2 class="font-bold text-base text-[#270738]">Special Offers</h2>
      <a href="{{ route('front.coupons') }}">
        <div class="w-full aspect-[360/120] flex shrink-0 rounded-[20px] overflow-hidden shadow-sm hover:ring-2 hover:ring-[#FF8E62] transition-all">
          <img src="{{ asset('assets/images/thumbnails/banner.png') }}" class="object-cover w-full h-full" alt="promo banner">
        </div>
      </a>
    </section>

    <nav id="Bottom-nav" class="fixed bottom-0 w-full max-w-[640px] mx-auto border-t border-[#E9E8ED] p-[20px_24px] bg-white z-20">
      <ul class="flex items-center justify-evenly">
        <li>
          <a href="{{ route('front.index') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/element-equal.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#FF8969]">Home</p>
          </a>
        </li>
        <li>
          <a href="{{ route('front.check_booking') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/note-favorite-grey.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#BABEC7]">Orders</p>
          </a>
        </li>
        <li>
          <a href="{{ route('front.coupons') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/ticket-discount-grey.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#BABEC7]">Coupons</p>
          </a>
        </li>
        <li>
          <a href="{{ route('front.help') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/message-question-grey.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#BABEC7]">Help</p>
          </a>
        </li>
      </ul>
    </nav>
@endsection

@push('after-scripts')
<script>
  function selectService(serviceId) {
    document.getElementById('SelectedServiceId').value = serviceId;
    document.getElementById('Search-form').submit();
  }
</script>
@endpush
