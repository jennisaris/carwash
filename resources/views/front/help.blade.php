@extends('layouts.app')

@section('title', 'Help & FAQ - CarWash')

@section('content')
    <div class="bg-[#270738] bg-header-purple absolute top-0 max-w-[640px] w-full mx-auto rounded-b-[50px] h-[200px]" style="background-color: #270738; height: 200px;"></div>

    <header class="flex flex-col gap-2 items-center text-center pt-8 px-4 relative z-10">
      <h1 class="font-bold text-2xl leading-[36px] text-white">Pusat Bantuan</h1>
      <p class="text-sm leading-[21px] text-white/90">Solusi cepat dan jawaban seputar pemesanan CarWash</p>
    </header>

    <!-- Quick Contact Cards -->
    <section id="Quick-contact" class="flex flex-col gap-3 px-4 mt-8 relative z-10">
      <div class="grid grid-cols-2 gap-3">
        <a href="https://wa.me/6281298394829" target="_blank" class="rounded-2xl border border-[#E9E8ED] p-4 flex flex-col items-center text-center gap-2 bg-white shadow-sm transition-all hover:ring-2 hover:ring-[#41BE64]">
          <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center p-2">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#41BE64" class="w-6 h-6">
              <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
          </div>
          <p class="font-bold text-sm text-[#270738]">WhatsApp CS</p>
          <p class="text-xs text-[#909DBF]">Chat langsung 24/7</p>
        </a>

        <a href="tel:081298394829" class="rounded-2xl border border-[#E9E8ED] p-4 flex flex-col items-center text-center gap-2 bg-white shadow-sm transition-all hover:ring-2 hover:ring-[#5B86EF]">
          <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center p-2">
            <img src="{{ asset('assets/images/icons/call.svg') }}" class="w-5 h-5" alt="call">
          </div>
          <p class="font-bold text-sm text-[#270738]">Hotline Bebas Pulsa</p>
          <p class="text-xs text-[#909DBF]">0812-9839-4829</p>
        </a>
      </div>
    </section>

    <!-- FAQ Accordion -->
    <section id="FAQ-Section" class="flex flex-col gap-3 px-4 mt-6 mb-8 relative z-10">
      <h2 class="font-bold text-base text-[#270738]">Pertanyaan Sering Diajukan (FAQ)</h2>
      
      <div class="flex flex-col gap-3">
        @foreach($faqs as $index => $faq)
          <details class="group rounded-2xl border border-[#E9E8ED] bg-white overflow-hidden transition-all duration-300 open:ring-1 open:ring-[#FF8E62]">
            <summary class="flex items-center justify-between p-4 cursor-pointer font-semibold text-sm text-[#270738] list-none select-none">
              <span>{{ $faq['question'] }}</span>
              <span class="transition-transform duration-300 group-open:rotate-180 text-[#909DBF]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
              </span>
            </summary>
            <div class="px-4 pb-4 pt-1 text-sm text-[#909DBF] leading-[24px] border-t border-slate-50">
              {{ $faq['answer'] }}
            </div>
          </details>
        @endforeach
      </div>
    </section>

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
              <img src="{{ asset('assets/images/icons/ticket-discount-grey.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#BABEC7]">Coupons</p>
          </a>
        </li>
        <li>
          <a href="{{ route('front.help') }}" class="flex flex-col items-center text-center gap-1">
            <div class="w-6 h-6 flex shrink-0">
              <img src="{{ asset('assets/images/icons/message-question.svg') }}" alt="icon">
            </div>
            <p class="font-semibold text-xs leading-[18px] text-[#FF8969]">Help</p>
          </a>
        </li>
      </ul>
    </nav>
@endsection
