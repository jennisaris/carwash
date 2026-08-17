@extends('layouts.app')

@section('title', 'Make a Payment - CarWash')

@section('content')
    <div id="Top-nav" class="flex items-center justify-between px-4 pt-5">
      <a href="{{ route('front.booking', ['carStore' => $carStore->slug, 'service_id' => $service->id]) }}">
        <div class="w-10 h-10 flex shrink-0">
          <img src="{{ asset('assets/images/icons/back.svg') }}" alt="icon">
        </div>
      </a>
      <div class="flex flex-col w-fit text-center">
        <h1 class="font-semibold text-lg leading-[27px]">Make a Payment</h1>
        <p class="text-sm leading-[21px] text-[#909DBF]">Treat Your Car Nicely</p>
      </div>
      <div class="w-10 h-10 flex shrink-0"></div>
    </div>

    <div id="Order-details" class="flex flex-col gap-2 px-4 mt-[30px]">
      <h2 class="font-semibold">Order Details</h2>
      <div class="flex flex-col w-full rounded-2xl border border-[#E9E8ED] p-4 gap-4 bg-white">
        <div id="Location" class="flex flex-col gap-2">
          <h3 class="font-semibold text-sm">Workshop At</h3>
          <div class="flex items-center w-full gap-[10px] bg-white">
            <div class="w-[80px] h-[60px] flex shrink-0 rounded-xl overflow-hidden">
              @if($carStore->thumbnail)
                <img src="{{ Storage::url($carStore->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $carStore->name }}">
              @else
                <img src="{{ asset('assets/images/thumbnails/th-details-1.png') }}" class="w-full h-full object-cover" alt="{{ $carStore->name }}">
              @endif
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-1">
                <p class="font-semibold w-fit">{{ $carStore->name }}</p>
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

        <hr class="border-[#E9E8ED]">

        <div id="Service" class="flex flex-col gap-2">
          <h3 class="font-semibold text-sm">Your Service</h3>
          <div class="flex items-center w-full gap-[10px] bg-white justify-between">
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

        <hr class="border-[#E9E8ED]">

        <!-- Coupon Code Form Section -->
        <div id="Coupon-section" class="flex flex-col gap-2">
          <h3 class="font-semibold text-sm">Kode Promo / Kupon</h3>
          
          @if(session('coupon_success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-3 py-2 rounded-xl text-xs flex items-center gap-1.5">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-green-600">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
              </svg>
              <span>{{ session('coupon_success') }}</span>
            </div>
          @endif

          @if(session('coupon_error'))
            <div class="bg-red-100 border border-red-300 text-red-700 px-3 py-2 rounded-xl text-xs">
              {{ session('coupon_error') }}
            </div>
          @endif

          @if(session('coupon_info'))
            <div class="bg-blue-100 border border-blue-300 text-blue-700 px-3 py-2 rounded-xl text-xs">
              {{ session('coupon_info') }}
            </div>
          @endif

          @if(!empty($appliedCoupon))
            <div class="flex items-center justify-between p-3 rounded-2xl bg-green-50 border border-green-200">
              <div class="flex items-center gap-2">
                <div class="w-6 h-6 flex shrink-0">
                  <img src="{{ asset('assets/images/icons/ticket-discount.svg') }}" alt="icon">
                </div>
                <div>
                  <p class="font-bold text-xs text-[#270738]">{{ $appliedCoupon['code'] }}</p>
                  <p class="text-[11px] text-green-600 font-semibold">Hemat Rp {{ number_format($discountAmount, 0, ',', '.') }}</p>
                </div>
              </div>
              <form action="{{ route('front.payment.coupon.remove', $carStore->slug) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold underline">Hapus</button>
              </form>
            </div>
          @else
            <form action="{{ route('front.payment.coupon', $carStore->slug) }}" method="POST" class="flex gap-2">
              @csrf
              <div class="rounded-full flex items-center ring-1 ring-[#E9E8ED] px-4 py-2 bg-white flex-1 transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62]">
                <input type="text" name="coupon_code" placeholder="Masukkan kode promo..." class="outline-none w-full font-semibold uppercase text-xs placeholder:normal-case placeholder:font-normal placeholder:text-[#909DBF]" required>
              </div>
              <button type="submit" class="rounded-full px-4 py-2 bg-[#5B86EF] hover:bg-blue-600 text-white font-bold text-xs transition-colors shrink-0">Terapkan</button>
            </form>
          @endif
        </div>

        <hr class="border-[#E9E8ED]">

        <div id="Price-details" class="flex flex-col gap-[10px]">
          <div class="flex items-center justify-between">
            <p class="text-sm leading-[21px]">{{ $service->name }} Price</p>
            <p class="font-semibold">Rp {{ number_format($price, 0, ',', '.') }}</p>
          </div>
          @if($discountAmount > 0)
            <div class="flex items-center justify-between text-green-600">
              <p class="text-sm leading-[21px]">Diskon Kupon ({{ $appliedCoupon['code'] ?? '' }})</p>
              <p class="font-semibold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</p>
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
            <p class="font-bold text-xl leading-[30px] text-[#FF8E62]">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
          </div>
        </div>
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
      <form action="{{ route('front.payment.store', $carStore->slug) }}" method="POST" enctype="multipart/form-data" class="w-full flex flex-col rounded-t-[30px] p-5 pt-[30px] gap-[26px] bg-white overflow-x-hidden mb-0 mt-auto shadow-[0_-4px_20px_0_rgba(0,0,0,0.05)]">
        @csrf
        <div id="Payment-info" class="flex flex-col gap-4">
          <h2 class="font-semibold">Send Payment</h2>
          
          <div class="flex items-center w-full gap-[10px] bg-white border border-[#E9E8ED] p-3 rounded-2xl">
            <div class="w-[71px] h-[50px] flex shrink-0 rounded-xl overflow-hidden bg-slate-50 items-center justify-center p-1">
              <img src="{{ asset('assets/images/logos/bca.svg') }}" class="w-full h-full object-contain" alt="BCA">
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-1">
                <p class="font-semibold w-fit">CarCare Indonesia</p>
                <div class="w-[18px] h-[18px] flex shrink-0">
                  <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
                </div>
              </div>
              <div class="flex items-center gap-[2px]">
                <p class="text-sm leading-[21px] text-[#909DBF]">8008129839</p>
              </div>
            </div>
          </div>

          <div class="flex items-center w-full gap-[10px] bg-white border border-[#E9E8ED] p-3 rounded-2xl">
            <div class="w-[71px] h-[50px] flex shrink-0 rounded-xl overflow-hidden bg-slate-50 items-center justify-center p-1">
              <img src="{{ asset('assets/images/logos/mandiri.svg') }}" class="w-full h-full object-contain" alt="Mandiri">
            </div>
            <div class="flex flex-col">
              <div class="flex items-center gap-1">
                <p class="font-semibold w-fit">CarCare Indonesia</p>
                <div class="w-[18px] h-[18px] flex shrink-0">
                  <img src="{{ asset('assets/images/icons/verify.svg') }}" alt="verified">
                </div>
              </div>
              <div class="flex items-center gap-[2px]">
                <p class="text-sm leading-[21px] text-[#909DBF]">12379834983281</p>
              </div>
            </div>
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <label for="Proof" class="font-semibold">Proof of Payment</label>
          <div class="rounded-full flex items-center ring-1 ring-[#E9E8ED] p-[12px_16px] bg-white w-full transition-all duration-300 focus-within:ring-2 focus-within:ring-[#FF8E62] relative">
            <div class="w-6 h-6 flex shrink-0 mr-[10px]">
              <img src="{{ asset('assets/images/icons/gallery.svg') }}" alt="icon">
            </div>
            <button type="button" id="Upload-btn" class="appearance-none outline-none text-[#909DBF] w-full text-left" onclick="document.getElementById('Proof').click()">
              Add an attachments
            </button>
            <input type="file" name="proof" id="Proof" class="hidden" accept="image/*" required>
          </div>
        </div>

        <hr class="border-[#E9E8ED]">
        <button type="submit" class="w-full rounded-full p-[12px_20px] bg-[#FF8E62] font-bold text-white hover:bg-[#ff7b47] transition-colors">Confirm Payment</button>
      </form>
    </div>
@endsection

@push('after-scripts')
  <script src="{{ asset('js/front/payment.js') }}"></script>
@endpush
