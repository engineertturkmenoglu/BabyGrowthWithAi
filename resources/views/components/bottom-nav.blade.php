{{-- Ortak alt bar: Dashboard ve Bildirimler sayfalarında aynı yapı --}}
<div
    style="position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; padding: 0 12px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-top: 1px solid rgba(0, 0, 0, 0.05);"
>
    <div style="max-width: 28rem; margin: 0 auto; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); align-items: end;">
        {{-- Sol: Profil --}}
        <a
            href="{{ route('profile') }}"
            style="grid-column: 1; justify-self: center; position: relative; top: -8px; display: flex; flex-direction: column; align-items: center; opacity: .4; text-decoration: none;"
        >
            <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: #4b5563;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <span style="font-size: 10px; line-height: 1; font-weight: 800; color: #4b5563; margin-top: 2px;">Profil</span>
        </a>

        {{-- Orta: Ana Sayfa --}}
        <a
            href="{{ route('dashboard') }}"
            style="grid-column: 3; justify-self: center; position: relative; top: -16px; display: flex; flex-direction: column; align-items: center; text-decoration: none;"
        >
            <div
                style="width: 56px; height: 56px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 15px -3px rgba(139, 92, 246, 0.25); border: 2px solid #fff; background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);"
            >
                <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
        </a>

        {{-- Sağ: Ayarlar --}}
        <a
            href="{{ route('profile') }}"
            style="grid-column: 5; justify-self: center; position: relative; top: -8px; display: flex; flex-direction: column; align-items: center; opacity: .4; text-decoration: none;"
        >
            <div style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                <svg style="width: 24px; height: 24px; color: #4b5563;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <span style="font-size: 10px; line-height: 1; font-weight: 800; color: #4b5563; margin-top: 2px;">Ayarlar</span>
        </a>
    </div>
</div>
