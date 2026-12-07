<div class="min-h-screen bg-[#faf8f5] text-slate-800 font-sans selection:bg-[#0e382c] selection:text-white flex flex-col justify-center items-center py-10 sm:py-16 px-4 sm:px-6 relative overflow-x-hidden">

    {{-- Subtle Ambient Glow --}}
    <div class="absolute -top-24 -left-24 w-80 h-80 bg-emerald-200/25 rounded-full blur-3xl pointer-events-none -z-0"></div>
    <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-amber-200/20 rounded-full blur-3xl pointer-events-none -z-0"></div>

    {{-- Main Container (Perfect Vertical Centering via my-auto) --}}
    <div class="w-full max-w-md my-auto relative z-10">

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-xl shadow-stone-900/5">

            @if($isClaimed && $successData)
                @php
                    $isNewMember = !empty($successData['is_new_customer']) 
                        || ($successData['balance_now'] == $successData['points_earned'])
                        || ($successData['customer']->pointHistories()->count() <= 1);
                    $displayName = !empty($successData['customer']->name) && $successData['customer']->name !== 'Pelanggan' 
                        ? $successData['customer']->name 
                        : null;
                @endphp

                @if($isNewMember)
                    {{-- 1A. WELCOME NEW MEMBER CELEBRATION --}}
                    <div class="text-center space-y-5">
                        {{-- Minimalist Verified Member Seal (No Emojis / No Cartoon) --}}
                        <div class="w-16 h-16 rounded-3xl bg-[#0e382c]/5 border border-[#0e382c]/15 text-[#0e382c] flex items-center justify-center mx-auto shadow-2xs">
                            <svg class="w-8 h-8 text-[#0e382c]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                        </div>

                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0e382c]/5 border border-[#0e382c]/10 text-[#0e382c] text-[10px] font-extrabold uppercase tracking-widest mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0e382c]"></span>
                                <span>Selamat Bergabung</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-heading">
                                Resmi Menjadi <span class="font-editorial italic font-normal text-[#0e382c]">Member Baru!</span>
                            </h2>
                            <p class="text-xs text-stone-500 mt-2 leading-relaxed max-w-sm mx-auto">
                                Halo <strong class="text-slate-900 font-bold">{{ $displayName ? $displayName : 'Kak' }}</strong>, akun member kamu sudah aktif dan saldo poin perdana telah berhasil ditambahkan.
                            </p>
                        </div>

                        {{-- Points Box --}}
                        <div class="bg-[#faf8f5] p-5 rounded-2xl border border-stone-200/90 text-center">
                            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Bonus Poin Perdana:</span>
                            <div class="text-4xl font-black text-[#0e382c] tracking-tight font-heading mt-1 flex items-center justify-center gap-2">
                                <svg class="w-8 h-8 text-amber-500 shrink-0 drop-shadow-xs" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                    <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                    <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                                </svg>
                                <span>+{{ $successData['points_earned'] }}</span>
                                <span class="text-base font-bold text-emerald-700">Poin</span>
                            </div>
                            <div class="mt-3.5 pt-3 border-t border-dashed border-stone-200 flex justify-between items-center text-xs">
                                <span class="text-stone-500 font-medium">Total Saldo Kamu:</span>
                                <span class="font-black text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                        <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                        <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                                    </svg>
                                    <span>{{ number_format($successData['balance_now']) }} Poin</span>
                                    <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/60 text-[11px]">(Rp {{ number_format(\App\Services\LoyaltyService::calculatePointValue($successData['balance_now'], $setting), 0, ',', '.') }})</span>
                                </span>
                            </div>
                        </div>

                        {{-- Welcome Tip Box --}}
                        <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 text-left text-xs text-stone-600 flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-[#0e382c]/10 text-[#0e382c] flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fas fa-info text-[10px]"></i>
                            </div>
                            <span class="leading-relaxed">
                                Cukup sebutkan nomor WhatsApp <strong class="text-slate-900 font-bold">{{ $successData['customer']->phone }}</strong> ke kasir saat pemesanan berikutnya untuk langsung menukarkan poin dengan diskon belanja.
                            </span>
                        </div>

                        <div class="pt-1 flex flex-col gap-2">
                            <a href="{{ route('customer.member') }}?phone={{ $successData['customer']->phone }}" 
                               class="w-full h-12 px-6 rounded-2xl bg-[#0e382c] hover:bg-[#134e3f] active:scale-[0.99] text-white font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-md shadow-[#0e382c]/15 group">
                                <i class="fas fa-id-card text-emerald-300 text-sm"></i>
                                <span>Buka Kartu Member Saya</span>
                                <i class="fas fa-arrow-right text-[11px] opacity-70 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <a href="{{ route('customer.landing') }}" 
                               class="inline-flex items-center justify-center gap-1.5 py-2 text-xs font-semibold text-stone-400 hover:text-stone-700 transition">
                                <i class="fas fa-arrow-left text-[10px]"></i>
                                <span>Kembali ke Beranda</span>
                            </a>
                        </div>
                    </div>

                @else
                    {{-- 1B. EXISTING MEMBER POINT TOP-UP CELEBRATION --}}
                    <div class="text-center space-y-5">
                        <div class="w-16 h-16 rounded-3xl bg-[#0e382c]/5 border border-[#0e382c]/15 text-[#0e382c] flex items-center justify-center mx-auto shadow-2xs">
                            <svg class="w-8 h-8 text-[#0e382c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>

                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0e382c]/5 border border-[#0e382c]/10 text-[#0e382c] text-[10px] font-extrabold uppercase tracking-widest mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0e382c]"></span>
                                <span>Klaim Berhasil</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-heading">
                                Poin Resmi <span class="font-editorial italic font-normal text-[#0e382c]">Ditambahkan!</span>
                            </h2>
                            <p class="text-xs text-stone-500 mt-1.5">
                                Halo kembali, <strong class="text-slate-900">{{ $displayName ? $displayName : 'Kak' }}</strong>! Poin belanja dari struk ini telah ditambahkan ke akun member kamu.
                            </p>
                        </div>

                        {{-- Points Box --}}
                        <div class="bg-[#faf8f5] p-5 rounded-2xl border border-stone-200/90 text-center">
                            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Poin Baru:</span>
                            <div class="text-4xl font-black text-[#0e382c] tracking-tight font-heading mt-1 flex items-center justify-center gap-2">
                                <svg class="w-8 h-8 text-amber-500 shrink-0 drop-shadow-xs" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                    <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                    <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                                </svg>
                                <span>+{{ $successData['points_earned'] }}</span>
                                <span class="text-base font-bold text-emerald-700">Poin</span>
                            </div>
                            <div class="mt-3.5 pt-3 border-t border-dashed border-stone-200 flex justify-between items-center text-xs">
                                <span class="text-stone-500 font-medium">Total Saldo:</span>
                                <span class="font-black text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                        <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                        <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                                    </svg>
                                    <span>{{ number_format($successData['balance_now']) }} Poin</span>
                                    <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/60 text-[11px]">(Rp {{ number_format(\App\Services\LoyaltyService::calculatePointValue($successData['balance_now'], $setting), 0, ',', '.') }})</span>
                                </span>
                            </div>
                        </div>

                        <div class="pt-1 flex flex-col gap-2">
                            <a href="{{ route('customer.member') }}?phone={{ $successData['customer']->phone }}" 
                               class="w-full h-12 px-6 rounded-2xl bg-[#0e382c] hover:bg-[#134e3f] active:scale-[0.99] text-white font-bold text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-md shadow-[#0e382c]/15 group">
                                <i class="fas fa-id-card text-emerald-300 text-sm"></i>
                                <span>Buka Kartu Member Saya</span>
                                <i class="fas fa-arrow-right text-[11px] opacity-70 group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                            <a href="{{ route('customer.landing') }}" 
                               class="inline-flex items-center justify-center gap-1.5 py-2 text-xs font-semibold text-stone-400 hover:text-stone-700 transition">
                                <i class="fas fa-arrow-left text-[10px]"></i>
                                <span>Kembali ke Beranda</span>
                            </a>
                        </div>
                    </div>
                @endif

            @elseif($errorMessage)
                {{-- 2. ERROR / ALREADY CLAIMED / EXPIRED STATE --}}
                @php
                    $isAlreadyClaimed = str_contains($errorMessage, 'sudah pernah diklaim');
                    $isExpired = str_contains($errorMessage, 'kedaluwarsa');
                @endphp

                <div class="text-center space-y-5">
                    <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center mx-auto text-2xl shadow-xs">
                        @if($isAlreadyClaimed)
                            <i class="fas fa-clock-rotate-left text-2xl text-amber-600"></i>
                        @elseif($isExpired)
                            <i class="fas fa-hourglass-end text-2xl text-amber-600"></i>
                        @else
                            <i class="fas fa-receipt text-2xl text-amber-600"></i>
                        @endif
                    </div>

                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-stone-500 block mb-1">
                            Status Struk Belanja
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-heading">
                            @if($isAlreadyClaimed)
                                Struk Sudah <span class="font-editorial italic font-normal text-stone-600">Diklaim.</span>
                            @elseif($isExpired)
                                Waktu Klaim <span class="font-editorial italic font-normal text-stone-600">Berakhir.</span>
                            @else
                                Informasi <span class="font-editorial italic font-normal text-stone-600">Struk.</span>
                            @endif
                        </h2>
                    </div>

                    {{-- Structured Message Box --}}
                    <div class="bg-[#faf8f5] p-5 rounded-2xl border border-stone-200/90 text-center space-y-2.5">
                        <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-medium">
                            {{ $errorMessage }}
                        </p>
                        @if($transaction)
                            <div class="pt-2.5 border-t border-dashed border-stone-200 flex justify-between items-center text-xs">
                                <span class="text-stone-400 font-medium">Nomor Struk:</span>
                                <span class="font-mono font-bold text-slate-800 bg-white px-2 py-0.5 rounded-lg border border-stone-200/70">
                                    {{ $transaction->invoice_number }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Friendly Hint --}}
                    <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/60 text-xs text-amber-950 flex items-start gap-2.5 text-left">
                        <i class="fas fa-circle-info text-amber-600 text-sm mt-0.5 shrink-0"></i>
                        <span class="leading-relaxed">
                            Setiap struk belanja hanya dapat diklaim <strong>1 kali</strong>. Silakan cek saldo untuk melihat total poin member kamu.
                        </span>
                    </div>

                    {{-- Actions --}}
                    <div class="pt-2 flex flex-col gap-2">
                        <a href="{{ route('customer.member') }}" 
                           class="w-full py-3.5 px-4 rounded-2xl bg-[#0e382c] hover:bg-[#134e3f] active:scale-[0.98] text-white font-black text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-md shadow-[#0e382c]/20">
                            <i class="fas fa-id-card text-emerald-300"></i>
                            <span>Buka Kartu Member Saya</span>
                        </a>
                        <a href="{{ route('customer.landing') }}" 
                           class="py-2.5 text-xs font-bold text-stone-500 hover:text-slate-800 transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>

            @elseif($transaction)
                {{-- 3. READY TO CLAIM (THE MAIN FLOW FROM RECEIPT QR SCAN) --}}
                
                {{-- Elegant Editorial Typography Header --}}
                <div class="mb-5">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#0e382c] block mb-1">
                        Klaim Poin Struk
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-heading">
                        Kumpulkan <span class="font-editorial italic font-normal text-[#0e382c]">Reward-mu.</span>
                    </h2>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">
                        Masukkan nomor WhatsApp untuk menyimpan poin dari struk belanja ini langsung ke akun member kamu.
                    </p>
                </div>

                {{-- Receipt Info Pass --}}
                <div class="bg-stone-50 rounded-2xl p-4 border border-stone-200/80 mb-5">
                    <div class="flex justify-between items-center text-xs pb-2 border-b border-stone-200/60">
                        <span class="text-stone-500">Nomor Struk:</span>
                        <span class="font-mono font-bold text-slate-900 bg-white px-2 py-0.5 rounded-lg border border-stone-200/60">{{ $transaction->invoice_number }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs py-2 border-b border-stone-200/60">
                        <span class="text-stone-500">Total Pembelian:</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 text-xs">
                        <span class="font-semibold text-emerald-800 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                            </svg>
                            <span>Poin Diperoleh:</span>
                        </span>
                        <span class="text-base font-black text-emerald-700 font-heading flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
                                <circle cx="12" cy="12" r="6.8" stroke="currentColor" stroke-width="1" stroke-dasharray="1.5 1.5" opacity="0.6" />
                                <path d="M12 7.2L13.3 10.5L16.5 11.7L13.3 12.9L12 16.2L10.7 12.9L7.5 11.7L10.7 10.5L12 7.2Z" fill="currentColor" />
                            </svg>
                            <span>+{{ $pointsToClaim }} Poin</span>
                        </span>
                    </div>
                </div>

                {{-- Form Inputs --}}
                <form wire:submit.prevent="submitClaim" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5 flex items-center justify-between">
                            <span>Nomor WhatsApp Aktif</span>
                            <span class="text-emerald-700 text-[10px] font-semibold">Wajib Diisi</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-600">
                                <i class="fab fa-whatsapp text-lg"></i>
                            </div>
                            <input type="tel" wire:model="phone" placeholder="0812 3456 7890" inputmode="numeric" autocomplete="tel"
                                   class="w-full pl-11 pr-4 py-3 text-base sm:text-sm font-semibold rounded-2xl border border-stone-200/90 bg-white text-slate-900 placeholder:text-stone-400 focus:outline-none focus:border-[#0e382c] focus:ring-4 focus:ring-[#0e382c]/10 transition-all shadow-2xs">
                        </div>
                        @error('phone') 
                            <span class="text-rose-500 text-[11px] font-medium block mt-1.5">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5 flex items-center justify-between">
                            <span>Nama Panggilan</span>
                            <span class="text-emerald-700 text-[10px] font-semibold">Wajib Diisi</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <input type="text" 
                                   wire:model="name" 
                                   wire:loading.attr="disabled"
                                   wire:target="submitClaim"
                                   placeholder="Nama panggilan kamu"
                                   autocomplete="name"
                                   class="w-full pl-10 pr-4 py-3 text-base sm:text-sm font-semibold rounded-2xl border border-stone-200/90 bg-white text-slate-900 placeholder:text-stone-400 focus:outline-none focus:border-[#0e382c] focus:ring-4 focus:ring-[#0e382c]/10 transition-all shadow-2xs disabled:opacity-70 disabled:cursor-not-allowed">
                        </div>
                        @error('name') 
                            <span class="text-rose-500 text-[11px] font-medium block mt-1.5">{{ $message }}</span> 
                        @enderror
                    </div>

                    <div class="flex items-start gap-2 text-[11px] text-stone-500 leading-relaxed pt-1">
                        <i class="fas fa-lock text-stone-400 text-xs mt-0.5 shrink-0"></i>
                        <span>Nomor WhatsApp ini otomatis menjadi ID akun member kamu tanpa perlu bikin password.</span>
                    </div>

                    <button type="submit" 
                            wire:loading.attr="disabled"
                            wire:target="submitClaim"
                            class="w-full h-12 px-6 bg-[#0e382c] hover:bg-[#134e3f] active:scale-[0.99] disabled:opacity-90 disabled:cursor-wait text-white rounded-2xl font-bold text-xs sm:text-sm shadow-md shadow-[#0e382c]/15 transition-all flex items-center justify-center relative overflow-hidden cursor-pointer mt-2 group">
                        
                        <div wire:loading wire:target="submitClaim" class="absolute inset-x-0 bottom-0 h-0.5 bg-gradient-to-r from-transparent via-emerald-400 to-transparent animate-pulse"></div>

                        <span wire:loading.remove wire:target="submitClaim" class="flex items-center justify-center gap-2">
                            <span>Klaim +{{ $pointsToClaim }} Poin Sekarang</span>
                            <i class="fas fa-arrow-right text-[11px] opacity-70 group-hover:translate-x-0.5 transition-transform"></i>
                        </span>

                        <span wire:loading.flex wire:target="submitClaim" class="items-center justify-center gap-2.5">
                            <svg class="animate-spin h-4 w-4 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="font-medium">Memproses Klaim Poin...</span>
                        </span>
                    </button>
                </form>

            @else
                {{-- 4. NO TOKEN / DIRECT VISIT TO /claim --}}
                <div class="text-center space-y-5">
                    <div class="w-16 h-16 rounded-3xl bg-stone-100 text-stone-600 flex items-center justify-center mx-auto text-2xl">
                        <i class="fas fa-qrcode text-3xl text-[#0e382c]"></i>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#0e382c] block mb-1">Klaim Poin Struk</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight font-heading">
                            Scan QR <span class="font-editorial italic font-normal text-[#0e382c]">Struk Belanja.</span>
                        </h2>
                        <p class="text-xs text-stone-500 mt-2 leading-relaxed">
                            Arahkan kamera smartphone ke <strong>QR Code di bagian bawah struk belanja kasir</strong> untuk klaim poin kamu secara otomatis.
                        </p>
                    </div>

                    <div class="pt-2 border-t border-stone-100">
                        <a href="{{ route('customer.member') }}" 
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0e382c] hover:text-[#134e3f] transition">
                            <span>Sudah punya member? Cek saldo poin di sini</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endif

        </div>

    </div>

    {{-- Clean Subtle Footer (shrink-0 at bottom) --}}
    <footer class="w-full text-center text-xs text-stone-400 font-medium pt-6 pb-2 relative z-10 shrink-0">
        &copy; {{ date('Y') }} {{ $setting->shop_name ?? 'Noli Coffee & Space' }}. Crafted with care.
    </footer>

</div>
