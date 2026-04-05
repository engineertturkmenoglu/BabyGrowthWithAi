<div x-data="whiteNoisePlayer()" @white-noise-play="handlePlay($event.detail)" @white-noise-stop="stop()" @white-noise-pause="pause()" @white-noise-resume="resume()" @white-noise-volume="setVolume(normalizeVolumeDetail($event.detail))">
    <div class="max-w-4xl">

        <!-- Info Banner -->
        <div class="mb-6 p-5 bg-slate-50 dark:bg-slate-800/40 rounded-2xl border border-slate-200 dark:border-slate-700">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600 dark:text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100">Beyaz gürültü bebekleri sakinleştirir</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Anne karnındaki seslere benzer frekanslarda ses üreterek bebeğin rahatlamasını sağlar. Ses seviyesini 50-60 dB'de tutun.</p>
                </div>
            </div>
        </div>

        <!-- Now Playing Bar -->
        @if($currentTrack)
        <div class="mb-6 p-5 bg-slate-800 dark:bg-slate-900 rounded-2xl text-white shadow-lg border border-slate-700">
            <div class="flex items-center gap-4">
                <button wire:click="togglePlay" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20 hover:bg-white/30 transition-colors">
                    @if($isPlaying)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    @endif
                </button>
                <div class="flex-1 min-w-0">
                    <p class="text-lg font-semibold truncate">{{ __('messages.now_playing') }}</p>
                    <p class="text-sm text-slate-300">{{ $currentTrack->name }}</p>
                </div>
                <button wire:click="stop" class="p-2 text-white/70 hover:text-white hover:bg-white/10 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 6h12v12H6z"/>
                    </svg>
                </button>
            </div>

            <!-- Volume -->
            <div class="flex items-center gap-3 mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                </svg>
                <input type="range" wire:change="setVolume($event.target.value)" value="{{ $volume }}" min="0" max="100" class="flex-1 h-2 rounded-full appearance-none bg-white/30 accent-white">
                <span class="text-sm text-white/70 w-8 text-right">{{ $volume }}%</span>
            </div>

            <!-- Timer -->
            <div class="flex items-center gap-2 mt-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-xs text-white/70">{{ __('messages.timer') }}:</span>
                <div class="flex gap-1.5">
                    @foreach([0, 15, 30, 45, 60] as $min)
                        <button @click="setTimer({{ $min }})"
                                class="px-2.5 py-1 text-xs font-medium rounded-lg transition-colors"
                                :class="timerMinutes === {{ $min }} ? 'bg-white text-slate-800' : 'bg-white/20 text-white hover:bg-white/30'">
                            {{ $min === 0 ? __('messages.timer_off') : $min . 'dk' }}
                        </button>
                    @endforeach
                </div>
                <span x-show="timerMinutes > 0 && timerRemaining > 0" class="ml-auto text-xs text-white/70">
                    <span x-text="Math.floor(timerRemaining / 60)"></span>:<span x-text="String(timerRemaining % 60).padStart(2, '0')"></span>
                </span>
            </div>
        </div>
        @endif

        <!-- Tracks Grid -->
        <div class="space-y-4">
            <!-- Free Sounds -->
            <div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-stone-400 uppercase tracking-wider mb-3">{{ __('messages.free_sounds') }}</h3>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($tracks->where('is_premium', false) as $track)
                        <div class="relative p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm hover:shadow-md transition-all cursor-pointer group {{ $currentTrackId === $track->id ? 'ring-2 ring-slate-500 border-slate-300 dark:border-slate-600' : '' }}"
                             wire:click="play({{ $track->id }})">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-stone-100 dark:bg-stone-800/55 group-hover:bg-slate-200 dark:group-hover:bg-slate-700 transition-colors {{ $currentTrackId === $track->id ? '!bg-slate-200 dark:!bg-slate-700' : '' }}">
                                    @switch($track->icon)
                                        @case('cloud-rain')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-500 dark:text-stone-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 {{ $currentTrackId === $track->id ? '!text-slate-800 dark:!text-slate-100' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" /></svg>
                                            @break
                                        @case('wind')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-500 dark:text-stone-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 {{ $currentTrackId === $track->id ? '!text-slate-800 dark:!text-slate-100' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" /></svg>
                                            @break
                                        @case('heart-pulse')
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-500 dark:text-stone-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 {{ $currentTrackId === $track->id ? '!text-slate-800 dark:!text-slate-100' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                                            @break
                                        @default
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-500 dark:text-stone-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 {{ $currentTrackId === $track->id ? '!text-slate-800 dark:!text-slate-100' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                                    @endswitch
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ $track->name }}</p>
                                    @if($currentTrackId === $track->id && $isPlaying)
                                        <div class="flex items-center gap-0.5 mt-1">
                                            <div class="w-1 h-3 bg-slate-600 rounded-full animate-pulse"></div>
                                            <div class="w-1 h-4 bg-slate-600 rounded-full animate-pulse" style="animation-delay: 150ms"></div>
                                            <div class="w-1 h-2 bg-slate-600 rounded-full animate-pulse" style="animation-delay: 300ms"></div>
                                            <div class="w-1 h-5 bg-slate-600 rounded-full animate-pulse" style="animation-delay: 100ms"></div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Premium Sounds -->
            @if($tracks->where('is_premium', true)->count() > 0)
            <div>
                <h3 class="text-sm font-semibold text-slate-500 dark:text-stone-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    {{ __('messages.premium_sounds') }}
                    <span class="px-2 py-0.5 text-xs font-semibold bg-slate-700 text-white rounded-full border border-slate-600">PRO</span>
                </h3>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($tracks->where('is_premium', true) as $track)
                        <div class="relative p-4 bg-white dark:bg-stone-800/80 rounded-2xl border border-stone-200/90 dark:border-stone-700/75 shadow-sm hover:shadow-md transition-all cursor-pointer group opacity-75 hover:opacity-100 {{ $currentTrackId === $track->id ? 'ring-2 ring-slate-500' : '' }}"
                             wire:click="play({{ $track->id }})">
                            <div class="absolute top-3 right-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1l3.22 6.636 7.28 1.056-5.25 5.18 1.24 7.328L12 17.77l-6.49 3.43 1.24-7.328-5.25-5.18 7.28-1.056z"/></svg>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-stone-100 dark:bg-stone-800/55">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-slate-400 dark:text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-stone-50">{{ $track->name }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('whiteNoisePlayer', () => ({
        audio: null,
        synth: null,
        timerMinutes: 0,
        timerRemaining: 0,
        timerInterval: null,

        normalizeVolumeDetail(detail) {
            if (detail == null) return 0.7;
            if (typeof detail === 'number') return detail;
            if (typeof detail === 'object' && 'volume' in detail) return detail.volume;
            return 0.7;
        },

        handlePlay(detail) {
            const filePath = detail && typeof detail === 'object' ? detail.filePath : detail;
            const slug = detail && typeof detail === 'object' ? (detail.slug || 'noise') : 'noise';
            this.play(filePath, slug);
        },

        play(filePath, slug = 'noise') {
            this.stopSynth();
            if (this.audio) {
                this.audio.pause();
                this.audio = null;
            }
            const vol = @this.volume / 100;
            this.audio = new Audio(filePath);
            this.audio.loop = true;
            this.audio.volume = vol;
            this.audio.addEventListener('error', () => {
                if (!this.audio) return;
                this.audio.pause();
                this.audio = null;
                this.startSynthetic(slug, vol);
            }, { once: true });
            this.audio.play().catch(() => {
                this.startSynthetic(slug, vol);
            });
        },

        stopSynth() {
            if (this.synth?.stopLfo) {
                try { this.synth.stopLfo(); } catch (e) {}
            }
            if (this.synth?.src) {
                try { this.synth.src.stop(); } catch (e) {}
            }
            if (this.synth?.ctx) {
                try { this.synth.ctx.close(); } catch (e) {}
            }
            this.synth = null;
        },

        startSynthetic(slug, vol) {
            this.stopSynth();
            const AC = window.AudioContext || window.webkitAudioContext;
            if (!AC) return;
            const ctx = new AC();
            const rate = ctx.sampleRate;
            const len = Math.floor(rate * 2);
            const buffer = ctx.createBuffer(1, len, rate);
            const data = buffer.getChannelData(0);
            let b0 = 0, b1 = 0, b2 = 0, b3 = 0, b4 = 0, b5 = 0, b6 = 0;
            for (let i = 0; i < len; i++) {
                const white = Math.random() * 2 - 1;
                b0 = 0.99886 * b0 + white * 0.0555179;
                b1 = 0.99332 * b1 + white * 0.0750759;
                b2 = 0.96900 * b2 + white * 0.1538520;
                b3 = 0.86650 * b3 + white * 0.3104856;
                b4 = 0.55000 * b4 + white * 0.5329522;
                b5 = -0.7616 * b5 - white * 0.0168980;
                data[i] = b0 + b1 + b2 + b3 + b4 + b5 + b6 + white * 0.5362;
                data[i] *= 0.08;
                b6 = white * 0.115926;
            }
            const src = ctx.createBufferSource();
            src.buffer = buffer;
            src.loop = true;
            const gain = ctx.createGain();
            gain.gain.value = Math.min(0.45, Math.max(0.05, vol * 0.55));
            let stopLfo = null;
            let lastNode = gain;
            if (slug === 'rain') {
                const f = ctx.createBiquadFilter();
                f.type = 'bandpass';
                f.frequency.value = 1400;
                f.Q.value = 0.7;
                gain.connect(f);
                lastNode = f;
            } else if (slug === 'fan') {
                const f = ctx.createBiquadFilter();
                f.type = 'lowpass';
                f.frequency.value = 380;
                f.Q.value = 0.7;
                gain.connect(f);
                lastNode = f;
            } else if (slug === 'ocean-waves' || slug === 'ocean') {
                const f = ctx.createBiquadFilter();
                f.type = 'lowpass';
                f.frequency.value = 900;
                gain.connect(f);
                const lfo = ctx.createOscillator();
                lfo.type = 'sine';
                lfo.frequency.value = 0.12;
                const lfoGain = ctx.createGain();
                lfoGain.gain.value = gain.gain.value * 0.85;
                lfo.connect(lfoGain);
                lfoGain.connect(gain.gain);
                lfo.start();
                stopLfo = () => { try { lfo.stop(); } catch (e) {} };
                lastNode = f;
            } else if (slug === 'heartbeat') {
                const f = ctx.createBiquadFilter();
                f.type = 'bandpass';
                f.frequency.value = 220;
                f.Q.value = 1.1;
                gain.connect(f);
                const lfo = ctx.createOscillator();
                lfo.type = 'sine';
                lfo.frequency.value = 1.15;
                const lfoGain = ctx.createGain();
                lfoGain.gain.value = gain.gain.value * 0.95;
                lfo.connect(lfoGain);
                lfoGain.connect(gain.gain);
                lfo.start();
                stopLfo = () => { try { lfo.stop(); } catch (e) {} };
                lastNode = f;
            }
            lastNode.connect(ctx.destination);
            src.connect(gain);
            src.start();
            this.synth = { ctx, src, gain, stopLfo };
            if (ctx.state === 'suspended') ctx.resume().catch(() => {});
        },

        stop() {
            if (this.audio) {
                this.audio.pause();
                this.audio.currentTime = 0;
                this.audio = null;
            }
            this.stopSynth();
            this.clearTimer();
        },

        pause() {
            if (this.audio) this.audio.pause();
            if (this.synth?.ctx) this.synth.ctx.suspend().catch(() => {});
        },

        resume() {
            if (this.audio) this.audio.play().catch(() => {});
            if (this.synth?.ctx) this.synth.ctx.resume().catch(() => {});
        },

        setVolume(vol) {
            const v = typeof vol === 'number' ? vol : 0.7;
            if (this.audio) this.audio.volume = v;
            if (this.synth?.gain) {
                this.synth.gain.gain.value = Math.min(0.45, Math.max(0.05, v * 0.55));
            }
        },

        setTimer(minutes) {
            this.clearTimer();
            this.timerMinutes = minutes;
            if (minutes > 0) {
                this.timerRemaining = minutes * 60;
                this.timerInterval = setInterval(() => {
                    this.timerRemaining--;
                    if (this.timerRemaining <= 0) {
                        this.clearTimer();
                        @this.call('stop');
                    }
                }, 1000);
            }
        },

        clearTimer() {
            if (this.timerInterval) {
                clearInterval(this.timerInterval);
                this.timerInterval = null;
            }
            this.timerMinutes = 0;
            this.timerRemaining = 0;
        }
    }));
</script>
@endscript
