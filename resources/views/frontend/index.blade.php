@extends('layouts.frontend')

@section('content')
    <section class="mb-5 p-5 md:p-7">
        <h1 class="font-['Sora',sans-serif] text-[clamp(1.36rem,2.8vw,2rem)] font-extrabold leading-tight text-[#ab021c]">
            Portal Event Teknokrat University
        </h1>
        <p class="mt-2 max-w-3xl text-sm font-medium text-[#ab021c]/85 md:text-base">
            Hot Slider berisi event terdekat yang akan datang. Di bawahnya ada list event 2 kolom, 8 kartu per halaman, lengkap dengan pagination.
        </p>
    </section>

    <div class="grid gap-5">
        <section class="p-5 md:p-6" id="hot-slider">
            <div class="mb-3 text-center">
                <h2 class="font-['Sora',sans-serif] text-[clamp(1.3rem,2.8vw,2.55rem)] font-extrabold uppercase tracking-[1.2px] text-[#ab021c]">
                    Event Terdekat
                </h2>
            </div>

            @if($hotEvents->isEmpty())
                <div class="rounded-2xl bg-[#ab021c]/5 p-5 text-center text-sm font-semibold text-[#ab021c]">
                    Belum ada data event untuk ditampilkan di Hot Slider.
                </div>
            @else
                <div class="relative">
                    @if($hotEvents->count() > 1)
                        <button
                            type="button"
                            class="absolute left-0 top-[40%] z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white text-xl font-extrabold text-[#ab021c] shadow-sm transition hover:bg-[#ab021c] hover:text-white md:left-[1%] md:top-1/2 md:h-14 md:w-14 md:text-3xl"
                            id="hotPrev"
                            aria-label="Geser kiri"
                        >
                            &#8249;
                        </button>
                    @endif

                    <div
                        class="grid grid-flow-col auto-cols-[90%] gap-0 overflow-hidden px-[5%] py-2 select-none md:auto-cols-[70%] md:gap-4 md:px-[15%]"
                        id="hotSlider"
                    >
                        @foreach($hotEvents as $event)
                            @php
                                $thumb = $event->thumbnail;
                                if ($thumb && !\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://'])) {
                                    $thumb = asset($thumb);
                                }

                                $isUpcoming = $event->tanggal_pelaksanaan && $event->tanggal_pelaksanaan >= now()->toDateString();
                            @endphp
                            <article
                                class="slide overflow-hidden rounded-3xl bg-white shadow-sm opacity-45 scale-90 transition-all duration-500 ease-out will-change-transform {{ $loop->first ? 'opacity-100 scale-100' : '' }}"
                                data-slide-index="{{ $loop->index }}"
                            >
                                <img
                                    src="{{ $thumb ?: 'https://placehold.co/640x360/ffffff/ab021c?text=Event+Teknokrat+University' }}"
                                    alt="{{ $event->nama_event }}"
                                    class="h-[clamp(180px,30vw,430px)] w-full object-cover"
                                >
                                <div class="grid gap-2 p-4 md:p-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full bg-[#ab021c] px-3 py-1 text-[11px] font-bold text-white">
                                            {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                                        </span>
                                        <small class="text-xs font-semibold text-[#ab021c]/85">
                                            {{ $event->tanggal_pelaksanaan ? \Carbon\Carbon::parse($event->tanggal_pelaksanaan)->format('d M Y') : '-' }}
                                        </small>
                                    </div>
                                    <h3 class="text-lg font-extrabold leading-tight text-[#ab021c] md:text-[1.35rem]">
                                        {{ $event->nama_event }}
                                    </h3>
                                    <p class="text-sm font-semibold text-[#ab021c]/85">
                                        {{ $event->tempat_pelaksanaan ?: 'Lokasi belum tersedia' }}
                                    </p>
                                    <div>
                                        <a
                                            href="{{ route('frontend.events.show', $event->slug ?: $event->id) }}"
                                            class="inline-flex rounded-lg bg-[#ab021c]/10 px-3 py-1.5 text-xs font-bold text-[#ab021c] transition hover:bg-[#ab021c] hover:text-white"
                                        >
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($hotEvents->count() > 1)
                        <button
                            type="button"
                            class="absolute right-0 top-[40%] z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white text-xl font-extrabold text-[#ab021c] shadow-sm transition hover:bg-[#ab021c] hover:text-white md:right-[1%] md:top-1/2 md:h-14 md:w-14 md:text-3xl"
                            id="hotNext"
                            aria-label="Geser kanan"
                        >
                            &#8250;
                        </button>
                    @endif
                </div>

                @if($hotEvents->count() > 1)
                    <div class="mt-4 flex justify-center gap-2" id="hotDots">
                        @foreach($hotEvents as $event)
                            <button
                                type="button"
                                class="hot-dot h-[10px] rounded-full bg-[#ab021c] transition-all duration-200 {{ $loop->first ? 'w-7 opacity-100' : 'w-[10px] opacity-35' }}"
                                data-index="{{ $loop->index }}"
                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Slide {{ $loop->iteration }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            @endif
        </section>

        <section class="p-5 md:p-6" id="event-list">
            <div class="mb-4">
                <h2 class="font-['Sora',sans-serif] text-[clamp(1.3rem,2.4vw,2.1rem)] font-extrabold uppercase tracking-[1px] text-[#ab021c]">
                    Jelajahi Event
                </h2>
                
            </div>

            @if($events->isEmpty())
                <div class="rounded-2xl bg-[#ab021c]/5 p-5 text-center text-sm font-semibold text-[#ab021c]">
                    Belum ada event untuk ditampilkan.
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach($events as $event)
                        @php
                            $thumb = $event->thumbnail;
                            if ($thumb && !\Illuminate\Support\Str::startsWith($thumb, ['http://', 'https://'])) {
                                $thumb = asset($thumb);
                            }
                            $dateLabel = $event->tanggal_pelaksanaan
                                ? \Carbon\Carbon::parse($event->tanggal_pelaksanaan)->format('d M Y')
                                : '-';
                            $placeLabel = \Illuminate\Support\Str::limit($event->tempat_pelaksanaan ?: 'Lokasi', 14, '...');
                        @endphp
                        <a
                            href="{{ route('frontend.events.show', $event->slug ?: $event->id) }}"
                            class="relative block aspect-[16/11] overflow-hidden rounded-2xl bg-white shadow-sm"
                        >
                            <img
                                src="{{ $thumb ?: 'https://placehold.co/640x360/ffffff/ab021c?text=Event+Teknokrat+University' }}"
                                alt="{{ $event->nama_event }}"
                                class="absolute inset-0 h-full w-full object-cover"
                            >

                            <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(123,15,21,0.96)_0%,rgba(123,15,21,0.9)_16%,rgba(123,15,21,0.0)_30%)]"></div>

                            <div class="absolute left-3 top-3 inline-flex rounded-full bg-[#7b0f15] px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                                {{ $dateLabel }}
                            </div>
                            <div class="absolute right-3 top-3 inline-flex rounded-full bg-[#7b0f15] px-4 py-1.5 text-xs font-bold uppercase tracking-wide text-white shadow-sm">
                                {{ $placeLabel }}
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-4 text-justify">
                                <h3 class="text-[clamp(0.86rem,1.1vw,1rem)] font-semibold leading-snug text-white drop-shadow-[0_2px_2px_rgba(0,0,0,0.7)]">
                                    {{ $event->nama_event }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-5 flex justify-center">
                    @include('frontend.partials.pager', ['paginator' => $events])
                </div>
            @endif
        </section>

        <section class="p-5 md:p-6" id="event-gallery">
            <div class="mb-4">
                <h2 class="font-['Sora',sans-serif] text-[clamp(1.2rem,2.2vw,1.95rem)] font-extrabold uppercase tracking-[1px] text-[#ab021c]">
                    Dokumentasi Galeri
                </h2>
                <p class="mt-1 text-sm font-medium text-[#ab021c]/80">
                    Klik thumbnail event untuk melihat semua foto dokumentasi kegiatan event tersebut.
                </p>
            </div>

            @if($galleryEvents->isEmpty())
                <div class="rounded-2xl bg-[#ab021c]/5 p-5 text-center text-sm font-semibold text-[#ab021c]">
                    Belum ada dokumentasi galeri untuk ditampilkan.
                </div>
            @else
                @php
                    $galleryEventItems = $galleryEvents->map(function ($event) {
                        $photos = $event->documentations->map(function ($doc) use ($event) {
                            $docImage = $doc->file_path;
                            if ($docImage && !\Illuminate\Support\Str::startsWith($docImage, ['http://', 'https://'])) {
                                $docImage = asset($docImage);
                            }
                            $docImage = $docImage ?: 'https://placehold.co/900x600/ffffff/ab021c?text=Dokumentasi+Event';

                            $captionLabel = $doc->caption ?: $event->nama_event;

                            return [
                                'src' => $docImage,
                                'alt' => $captionLabel,
                                'caption' => $captionLabel,
                            ];
                        })->values();

                        return [
                            'event_id' => $event->id,
                            'event_name' => $event->nama_event,
                            'event_date' => $event->tanggal_pelaksanaan
                                ? \Carbon\Carbon::parse($event->tanggal_pelaksanaan)->format('d M Y')
                                : '-',
                            'cover' => $photos->first()['src'] ?? 'https://placehold.co/900x600/ffffff/ab021c?text=Dokumentasi+Event',
                            'total_photos' => $photos->count(),
                            'photos' => $photos,
                        ];
                    })->filter(function ($item) {
                        return $item['total_photos'] > 0;
                    })->values();
                @endphp

                @if($galleryEventItems->isEmpty())
                    <div class="rounded-2xl bg-[#ab021c]/5 p-5 text-center text-sm font-semibold text-[#ab021c]">
                        Belum ada dokumentasi gambar untuk ditampilkan.
                    </div>
                @else
                    <div class="grid gap-3 grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                        @foreach($galleryEventItems as $galleryEvent)
                            <button
                                type="button"
                                class="gallery-item group relative block aspect-[4/3] overflow-hidden rounded-2xl bg-[#ab021c]/10 text-left"
                                data-gallery-event-index="{{ $loop->index }}"
                            >
                                <img
                                    src="{{ $galleryEvent['cover'] }}"
                                    alt="{{ $galleryEvent['event_name'] }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    loading="lazy"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-transparent"></div>
                                <div class="absolute left-2 top-2 rounded-full bg-black/55 px-2 py-1 text-[11px] font-bold text-white">
                                    {{ $galleryEvent['total_photos'] }} Foto
                                </div>
                                <div class="absolute inset-x-0 bottom-0 px-3 pb-2 pt-4 text-white">
                                    <p class="text-xs font-semibold text-white/80">{{ $galleryEvent['event_date'] }}</p>
                                    <p class="text-xs font-bold leading-snug">
                                        {{ \Illuminate\Support\Str::limit($galleryEvent['event_name'], 44) }}
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <script type="application/json" id="galleryEventsData">
                        @json($galleryEventItems)
                    </script>

                    <div
                        id="galleryLightbox"
                        class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/90 p-4"
                        role="dialog"
                        aria-modal="true"
                        aria-hidden="true"
                    >
                        <button
                            type="button"
                            id="galleryClose"
                            class="absolute right-3 top-3 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-3xl font-bold text-white transition hover:bg-white/20"
                            aria-label="Tutup galeri"
                        >
                            &times;
                        </button>

                        <button
                            type="button"
                            id="galleryPrev"
                            class="absolute left-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-3xl font-bold text-white transition hover:bg-white/20 md:left-5 md:h-12 md:w-12"
                            aria-label="Foto sebelumnya"
                        >
                            &#8249;
                        </button>

                        <div id="galleryViewport" class="relative w-full max-w-5xl">
                            <img
                                id="galleryImage"
                                src=""
                                alt=""
                                class="max-h-[78vh] w-full rounded-2xl object-contain"
                            >
                            <p
                                id="galleryMeta"
                                class="mt-3 text-center text-sm font-bold text-white"
                            ></p>
                            <p
                                id="galleryCaption"
                                class="mt-1 text-center text-sm font-semibold text-white/85"
                            ></p>
                        </div>

                        <button
                            type="button"
                            id="galleryNext"
                            class="absolute right-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-3xl font-bold text-white transition hover:bg-white/20 md:right-5 md:h-12 md:w-12"
                            aria-label="Foto berikutnya"
                        >
                            &#8250;
                        </button>
                    </div>
                @endif
            @endif
        </section>

        <section class="p-5 md:p-6" id="sponsor-logos">
            <div class="mb-4">
                <h2 class="font-['Sora',sans-serif] text-[clamp(1.2rem,2.2vw,1.95rem)] font-extrabold uppercase tracking-[1px] text-[#ab021c]">
                    Logo Sponsor
                </h2>
                <p class="mt-1 text-sm font-medium text-[#ab021c]/80">
                    Logo sponsor bergerak otomatis ke kanan secara linear dengan loop tanpa henti.
                </p>
            </div>

            @php
                $sponsors = [
                    [
                        'name' => 'Teknokrat University',
                        'logo' => asset('logo_full.png'),
                        'url' => '#',
                    ],
                    [
                        'name' => 'Teknokrat',
                        'logo' => asset('logo.png'),
                        'url' => '#',
                    ],
                    [
                        'name' => 'Partner A',
                        'logo' => 'https://placehold.co/360x150/ffffff/ab021c?text=Partner+A',
                        'url' => '#',
                    ],
                    [
                        'name' => 'Partner B',
                        'logo' => 'https://placehold.co/360x150/ffffff/ab021c?text=Partner+B',
                        'url' => '#',
                    ],
                    [
                        'name' => 'Partner C',
                        'logo' => 'https://placehold.co/360x150/ffffff/ab021c?text=Partner+C',
                        'url' => '#',
                    ],
                    [
                        'name' => 'Partner D',
                        'logo' => 'https://placehold.co/360x150/ffffff/ab021c?text=Partner+D',
                        'url' => '#',
                    ],
                ];
            @endphp

            <style>
                #sponsor-logos .sponsor-marquee {
                    position: relative;
                    overflow: hidden;
                }

                #sponsor-logos .sponsor-track {
                    display: flex;
                    width: max-content;
                    align-items: center;
                    gap: clamp(2rem, 4.2vw, 4.5rem);
                    animation: sponsor-scroll-right 32s linear infinite;
                }

                #sponsor-logos .sponsor-item {
                    flex: 0 0 auto;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                #sponsor-logos .sponsor-item img {
                    height: clamp(44px, 5.2vw, 70px);
                    width: auto;
                    max-width: clamp(110px, 12vw, 180px);
                    object-fit: contain;
                    opacity: 0.92;
                    transition: opacity 180ms ease;
                }

                #sponsor-logos .sponsor-item img:hover {
                    opacity: 1;
                }

                @keyframes sponsor-scroll-right {
                    from { transform: translateX(-50%); }
                    to { transform: translateX(0); }
                }

                @media (prefers-reduced-motion: reduce) {
                    #sponsor-logos .sponsor-track {
                        animation: none;
                        width: 100%;
                        justify-content: center;
                        flex-wrap: wrap;
                        gap: 1rem 1.25rem;
                    }
                }
            </style>

            <div class="sponsor-marquee py-2">
                <div class="sponsor-track" aria-label="Logo sponsor berjalan otomatis">
                    @foreach($sponsors as $sponsor)
                        <div class="sponsor-item" title="{{ $sponsor['name'] }}">
                            <img
                                src="{{ $sponsor['logo'] }}"
                                alt="{{ $sponsor['name'] }}"
                                loading="lazy"
                            >
                        </div>
                    @endforeach

                    @foreach($sponsors as $sponsor)
                        <div class="sponsor-item" title="{{ $sponsor['name'] }}" aria-hidden="true">
                            <img
                                src="{{ $sponsor['logo'] }}"
                                alt="{{ $sponsor['name'] }}"
                                loading="lazy"
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const slider = document.getElementById('hotSlider');
        const prev = document.getElementById('hotPrev');
        const next = document.getElementById('hotNext');
        const initialSlides = slider ? Array.from(slider.querySelectorAll('.slide')) : [];
        const dots = Array.from(document.querySelectorAll('#hotDots .hot-dot'));
        let slides = initialSlides;
        let currentSlideIndex = 0;
        let autoplayTimer = null;
        let isAnimating = false;
        let touchStartX = 0;
        let touchDeltaX = 0;

        if (!slider || initialSlides.length === 0) {
            return;
        }

        const realCount = initialSlides.length;
        const cloneBuffer = Math.min(realCount, 2);
        const transitionMs = 700;
        const autoplayDelayMs = 4500;

        if (realCount > 1) {
            const prependSources = initialSlides.slice(-cloneBuffer);
            const appendSources = initialSlides.slice(0, cloneBuffer);

            prependSources.slice().reverse().forEach(function (source) {
                const clone = source.cloneNode(true);
                clone.dataset.clone = 'true';
                slider.insertBefore(clone, slider.firstChild);
            });

            appendSources.forEach(function (source) {
                const clone = source.cloneNode(true);
                clone.dataset.clone = 'true';
                slider.appendChild(clone);
            });

            slides = Array.from(slider.querySelectorAll('.slide'));
        }

        function clampSlideIndex(slideIndex) {
            return Math.max(0, Math.min(slideIndex, slides.length - 1));
        }

        function getRealIndexBySlideIndex(slideIndex) {
            const raw = slides[slideIndex]?.dataset.slideIndex ?? '0';
            const parsed = Number(raw);
            return Number.isNaN(parsed) ? 0 : parsed;
        }

        function setActive(activeSlideIndex) {
            const activeRealIndex = getRealIndexBySlideIndex(activeSlideIndex);

            slides.forEach(function (slide, slideIndex) {
                const isActive = slideIndex === activeSlideIndex;
                slide.classList.toggle('opacity-100', isActive);
                slide.classList.toggle('scale-100', isActive);
                slide.classList.toggle('opacity-45', !isActive);
                slide.classList.toggle('scale-90', !isActive);
            });

            dots.forEach(function (dot, dotIndex) {
                const isActive = dotIndex === activeRealIndex;
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('opacity-100', isActive);
                dot.classList.toggle('w-[10px]', !isActive);
                dot.classList.toggle('opacity-35', !isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        }

        function getTargetLeft(target) {
            return target.offsetLeft - ((slider.clientWidth - target.offsetWidth) / 2);
        }

        function getSlideLeft(slideIndex) {
            const target = slides[slideIndex];
            if (!target) {
                return 0;
            }

            return Math.max(0, getTargetLeft(target));
        }

        function jumpTo(slideIndex) {
            const safeIndex = clampSlideIndex(slideIndex);
            slider.scrollLeft = getSlideLeft(safeIndex);
            currentSlideIndex = safeIndex;
            setActive(safeIndex);
        }

        function normalizeClonePosition(slideIndex) {
            if (realCount <= 1) {
                return slideIndex;
            }

            const minRealIndex = cloneBuffer;
            const maxRealIndex = cloneBuffer + realCount - 1;

            if (slideIndex < minRealIndex) {
                return slideIndex + realCount;
            }

            if (slideIndex > maxRealIndex) {
                return slideIndex - realCount;
            }

            return slideIndex;
        }

        function easeInOutCubic(t) {
            return t < 0.5
                ? 4 * t * t * t
                : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }

        function moveTo(slideIndex) {
            const safeIndex = clampSlideIndex(slideIndex);
            if (isAnimating) {
                return;
            }

            const startLeft = slider.scrollLeft;
            const endLeft = getSlideLeft(safeIndex);
            const distance = endLeft - startLeft;

            if (Math.abs(distance) < 1) {
                currentSlideIndex = safeIndex;
                setActive(safeIndex);
                return;
            }

            isAnimating = true;
            currentSlideIndex = safeIndex;
            setActive(safeIndex);

            const startAt = performance.now();
            function animate(now) {
                const elapsed = now - startAt;
                const progress = Math.min(elapsed / transitionMs, 1);
                slider.scrollLeft = startLeft + (distance * easeInOutCubic(progress));

                if (progress < 1) {
                    requestAnimationFrame(animate);
                    return;
                }

                isAnimating = false;
                const normalizedIndex = normalizeClonePosition(currentSlideIndex);
                if (normalizedIndex !== currentSlideIndex) {
                    jumpTo(normalizedIndex);
                }
            }

            requestAnimationFrame(animate);
        }

        function stopAutoplay() {
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        function startAutoplay() {
            if (realCount <= 1) {
                return;
            }

            stopAutoplay();
            autoplayTimer = setInterval(function () {
                moveTo(currentSlideIndex + 1);
            }, autoplayDelayMs);
        }

        function restartAutoplay() {
            stopAutoplay();
            startAutoplay();
        }

        if (prev) {
            prev.addEventListener('click', function () {
                moveTo(currentSlideIndex - 1);
                restartAutoplay();
            });
        }

        if (next) {
            next.addEventListener('click', function () {
                moveTo(currentSlideIndex + 1);
                restartAutoplay();
            });
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const realIndex = Number(dot.dataset.index || 0);
                if (Number.isNaN(realIndex)) {
                    return;
                }

                const targetSlideIndex = realCount > 1 ? realIndex + cloneBuffer : realIndex;
                moveTo(targetSlideIndex);
                restartAutoplay();
            });
        });

        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);
        slider.addEventListener('touchstart', function (event) {
            stopAutoplay();
            touchStartX = event.touches[0]?.clientX || 0;
            touchDeltaX = 0;
        }, { passive: true });

        slider.addEventListener('touchmove', function (event) {
            const x = event.touches[0]?.clientX || 0;
            touchDeltaX = x - touchStartX;
        }, { passive: true });

        slider.addEventListener('touchend', function () {
            if (Math.abs(touchDeltaX) > 40) {
                if (touchDeltaX < 0) {
                    moveTo(currentSlideIndex + 1);
                } else {
                    moveTo(currentSlideIndex - 1);
                }
            }
            startAutoplay();
        }, { passive: true });

        function getInitialRealIndex() {
            const isDesktop = window.matchMedia('(min-width: 768px)').matches;
            if (isDesktop && realCount >= 3) {
                return 1;
            }

            return 0;
        }

        window.addEventListener('resize', function () {
            const normalized = normalizeClonePosition(currentSlideIndex);
            jumpTo(normalized);
            setActive(normalized);
        });

        const initialRealIndex = getInitialRealIndex();
        const initialSlideIndex = realCount > 1 ? initialRealIndex + cloneBuffer : initialRealIndex;
        jumpTo(initialSlideIndex);
        setActive(initialSlideIndex);
        startAutoplay();
    })();

    (function () {
        const items = Array.from(document.querySelectorAll('.gallery-item'));
        const dataElement = document.getElementById('galleryEventsData');
        const lightbox = document.getElementById('galleryLightbox');
        const image = document.getElementById('galleryImage');
        const meta = document.getElementById('galleryMeta');
        const caption = document.getElementById('galleryCaption');
        const closeButton = document.getElementById('galleryClose');
        const prevButton = document.getElementById('galleryPrev');
        const nextButton = document.getElementById('galleryNext');
        const viewport = document.getElementById('galleryViewport');

        if (!items.length || !dataElement || !lightbox || !image || !meta || !caption || !closeButton) {
            return;
        }

        let events = [];
        try {
            events = JSON.parse(dataElement.textContent || '[]');
        } catch (error) {
            events = [];
        }

        if (!events.length) {
            return;
        }

        let activeEventIndex = 0;
        let activePhotoIndex = 0;
        let touchStartX = 0;
        let touchDeltaX = 0;

        function normalizeEventIndex(index) {
            const total = events.length;
            if (!total) {
                return 0;
            }

            return (index + total) % total;
        }

        function currentPhotos() {
            return events[activeEventIndex]?.photos || [];
        }

        function normalizePhotoIndex(index) {
            const photos = currentPhotos();
            if (!photos.length) {
                return 0;
            }

            return (index + photos.length) % photos.length;
        }

        function updateNavigationState() {
            const hasMultiplePhotos = currentPhotos().length > 1;
            if (prevButton) {
                prevButton.classList.toggle('hidden', !hasMultiplePhotos);
            }

            if (nextButton) {
                nextButton.classList.toggle('hidden', !hasMultiplePhotos);
            }
        }

        function render(photoIndex) {
            const photos = currentPhotos();
            if (!photos.length) {
                return;
            }

            activePhotoIndex = normalizePhotoIndex(photoIndex);
            const activeSlide = photos[activePhotoIndex];
            const currentEvent = events[activeEventIndex];
            image.src = activeSlide.src;
            image.alt = activeSlide.alt;
            caption.textContent = activeSlide.caption;
            meta.textContent = currentEvent.event_name + ' (' + (activePhotoIndex + 1) + '/' + photos.length + ')';
            updateNavigationState();
        }

        function open(eventIndex) {
            activeEventIndex = normalizeEventIndex(eventIndex);
            activePhotoIndex = 0;
            render(activePhotoIndex);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function close() {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        }

        function showNext() {
            if (currentPhotos().length < 2) {
                return;
            }

            render(activePhotoIndex + 1);
        }

        function showPrev() {
            if (currentPhotos().length < 2) {
                return;
            }

            render(activePhotoIndex - 1);
        }

        items.forEach(function (item, index) {
            item.addEventListener('click', function () {
                const clickedEventIndex = Number(item.dataset.galleryEventIndex ?? index);
                open(Number.isNaN(clickedEventIndex) ? index : clickedEventIndex);
            });
        });

        closeButton.addEventListener('click', close);

        if (nextButton) {
            nextButton.addEventListener('click', showNext);
        }

        if (prevButton) {
            prevButton.addEventListener('click', showPrev);
        }

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                close();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (lightbox.classList.contains('hidden')) {
                return;
            }

            if (event.key === 'Escape') {
                close();
            } else if (event.key === 'ArrowRight') {
                showNext();
            } else if (event.key === 'ArrowLeft') {
                showPrev();
            }
        });

        if (viewport) {
            viewport.addEventListener('touchstart', function (event) {
                touchStartX = event.touches[0]?.clientX || 0;
                touchDeltaX = 0;
            }, { passive: true });

            viewport.addEventListener('touchmove', function (event) {
                const currentX = event.touches[0]?.clientX || 0;
                touchDeltaX = currentX - touchStartX;
            }, { passive: true });

            viewport.addEventListener('touchend', function () {
                if (Math.abs(touchDeltaX) < 45) {
                    return;
                }

                if (touchDeltaX < 0) {
                    showNext();
                } else {
                    showPrev();
                }
            }, { passive: true });
        }
    })();
</script>
@endpush
