{{-- Ortak alt bar: nötr, kurumsal görünüm --}}
<div class="fixed left-0 right-0 bottom-0 z-50 px-3 pb-[max(0.5rem,env(safe-area-inset-bottom))] bg-white/90 backdrop-blur-md border-t border-slate-200/80">
    <div class="max-w-md mx-auto grid grid-cols-5 items-end">
        <a
            href="{{ route('profile') }}"
            class="col-span-1 justify-self-center relative -top-2 flex flex-col items-center opacity-50 hover:opacity-80 transition-opacity no-underline"
        >
            <div class="w-9 h-9 flex items-center justify-center">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <span class="text-[10px] font-semibold text-slate-600 mt-0.5">Profil</span>
        </a>

        <a
            href="{{ route('dashboard') }}"
            class="col-start-3 justify-self-center relative -top-4 flex flex-col items-center no-underline"
        >
            <div class="w-14 h-14 rounded-full flex items-center justify-center bg-slate-700 text-white shadow-lg shadow-slate-900/15 ring-2 ring-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
        </a>

        <a
            href="{{ route('profile') }}"
            class="col-start-5 justify-self-center relative -top-2 flex flex-col items-center opacity-50 hover:opacity-80 transition-opacity no-underline"
        >
            <div class="w-9 h-9 flex items-center justify-center">
                <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span class="text-[10px] font-semibold text-slate-600 mt-0.5">Ayarlar</span>
        </a>
    </div>
</div>
