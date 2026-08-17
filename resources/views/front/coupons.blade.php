@extends('layouts.app')

@section('title', 'Vouchers & Coupons - CarWash')

@section('content')
    <div class="bg-[#270738] bg-header-purple absolute top-0 max-w-[640px] w-full mx-auto rounded-b-[50px] h-[200px]" style="background-color: #270738; height: 200px;"></div>

    <header class="flex flex-col gap-2 items-center text-center pt-8 px-4 relative z-10">
      <h1 class="font-bold text-2xl leading-[36px] text-white">Promo & Kupon</h1>
      <p class="text-sm leading-[21px] text-white/90">Gunakan kode kupon untuk hemat perawatan mobil Anda</p>
    </header>

    <section id="Coupons-list" class="flex flex-col gap-4 px-4 mt-8 relative z-10">
      @foreach($coupons as $coupon)
        <div class="rounded-2xl border border-[#E9E8ED] p-4 flex flex-col gap-3 bg-white shadow-sm transition-all duration-300 hover:ring-2 hover:ring-[#FF8E62]">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center p-1.5">
                <img src="{{ asset('assets/images/icons/ticket-discount.svg') }}" class="w-full h-full" alt="coupon">
              </div>
              <p class="font-bold text-base text-[#270738]">{{ $coupon['title'] }}</p>
            </div>
            <span class="rounded-full px-2.5 py-1 text-xs font-bold text-white {{ $coupon['badge_color'] }}">
              {{ $coupon['badge'] }}
            </span>
          </div>

          <p class="text-sm text-[#909DBF] leading-[22px]">{{ $coupon['desc'] }}</p>

          <div class="flex items-center justify-between pt-2 border-t border-dashed border-[#E9E8ED]">
            <div class="flex flex-col">
              <p class="text-xs text-[#909DBF]">{{ $coupon['min_trans'] }}</p>
              <p class="text-xs font-semibold text-[#FF8E62]">Berlaku s/d {{ $coupon['valid_until'] }}</p>
            </div>
            
            <button type="button" onclick="copyCouponCode('{{ $coupon['code'] }}', this)" class="rounded-full px-4 py-2 bg-[#F3F4F8] hover:bg-[#FF8E62] hover:text-white text-[#270738] font-bold text-xs transition-all flex items-center gap-1.5">
              <span class="code-text">{{ $coupon['code'] }}</span>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
              </svg>
            </button>
          </div>
        </div>
      @endforeach
    </section>

    <!-- Toast Notification (Hidden by default, only shown on click) -->
    <div id="copy-toast" style="display: none;" class="fixed top-6 left-1/2 -translate-x-1/2 bg-[#270738] text-white px-4 py-2.5 rounded-full text-sm font-medium shadow-xl z-50 items-center gap-2 border border-white/20 whitespace-nowrap">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" class="shrink-0 text-[#41BE64]" style="width: 18px; height: 18px; min-width: 18px;">
        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
      </svg>
      <span>Kode kupon berhasil disalin!</span>
    </div>

    <nav id="Bottom-nav" class="fixed bottom-0 w-full max-w-[640px] mx-auto border-t border-[#E9E8ED] p-[20px_24px] bg-white z-20">
      <ul class="flex items-center justify-evenly">
        <li>
          <a href="{{ route('front.index') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/element-equal-grey.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#BABEC7]">Home</p>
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
              <img src="{{ asset('assets/images/icons/ticket-discount.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#FF8969]">Coupons</p>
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
  function copyCouponCode(code, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(code).then(() => {
        showCopyFeedback(btn);
      }).catch(() => {
        fallbackCopy(code, btn);
      });
    } else {
      fallbackCopy(code, btn);
    }
  }

  function fallbackCopy(code, btn) {
    const tempInput = document.createElement('input');
    tempInput.value = code;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    showCopyFeedback(btn);
  }

  let toastTimeout = null;
  function showCopyFeedback(btn) {
    const toast = document.getElementById('copy-toast');
    if (toast) {
      toast.style.display = 'flex';
      if (toastTimeout) clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.style.display = 'none';
      }, 2500);
    }

    if (btn) {
      const codeSpan = btn.querySelector('.code-text');
      if (codeSpan) {
        const originalText = codeSpan.getAttribute('data-orig') || codeSpan.innerText;
        codeSpan.setAttribute('data-orig', originalText);
        codeSpan.innerText = 'Tersalin ✓';
        btn.classList.add('bg-[#41BE64]', 'text-white');
        
        setTimeout(() => {
          codeSpan.innerText = originalText;
          btn.classList.remove('bg-[#41BE64]', 'text-white');
        }, 2000);
      }
    }
  }
</script>
@endpush
