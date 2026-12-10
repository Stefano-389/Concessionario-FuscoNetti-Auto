@props(['car'])

@php
    $ranges = $car->price_rating_ranges ?? [];

    $price = (float) $car->price;

    $comparisonPrice = round($price);

    $labels = [
        'Super prezzo',
        'Ottimo prezzo',
        'Buon prezzo',
        '',
        ''
    ];

    $colors = [
        '#328c29',
        '#51af43',
        '#86c879',
        '#d5d5d5',
        '#d5d5d5'
    ];

    $activeBand = null;

    if (count($ranges) === 6) {

        for ($i = 0; $i < 5; $i++) {

            $minimum = $i === 0
                ? $ranges[0]
                : $ranges[$i] + 1;

            $maximum = $ranges[$i + 1];

            if ($comparisonPrice >= $minimum &&
                $comparisonPrice <= $maximum) {

                $activeBand = $i;
                break;

            }
        }
    }
@endphp

@if ($car->price_rating_visible && $activeBand !== null)

    <div class="card shadow-sm p-4 mt-4">

        <h4 class="fw-bold mb-3">
            <i class="fa-solid fa-money-bill-wave me-2"></i>
            Valutazione del prezzo
        </h4>

        <p class="text-secondary">
            Valutazione indicativa della concessionaria basata
            sul confronto con offerte di mercato di vetture
            dalle caratteristiche simili.
        </p>

        <div class="mx-auto my-4 w-100"
            style="max-width: 650px;">

            @for ($i = 0; $i < 5; $i++)

                <div class="row g-0 align-items-stretch"
                    style="min-height: 85px;">

                    {{-- INDICATORE DEL PREZZO --}}
                    <div class="col-5 d-flex align-items-center justify-content-end">

                        @if ($activeBand === $i)

                            <div class="text-center">

                                <small>Questa offerta</small>

                                <div class="fw-bold px-2 py-1"
                                    style="border: 2px solid {{ $colors[$i] }};
                                    font-size: clamp(0.9rem, 3vw, 1.6rem);">

                                    € {{ number_format($price, $price == floor($price) ? 0 : 2, ',', '.') }}

                                </div>

                            </div>

                            <div style="width: 20px;
                                height: 2px;
                                background: {{ $colors[$i] }};">
                            </div>

                        @endif

                    </div>

                    {{-- BARRA COLORATA --}}
                    <div class="col-1"
                        style="background: {{ $colors[$i] }};
                        border-bottom: 1px solid white;">
                    </div>

                    {{-- FASCIA DI PREZZO --}}
                    <div class="col-6 ps-3 d-flex flex-column justify-content-center">

                        <span class="fw-semibold">
                            {{ $labels[$i] }}
                        </span>

                        <span class="small">

                            € {{ number_format($i === 0 ? $ranges[0] : $ranges[$i] + 1, 0, ',', '.') }}

                            -

                            € {{ number_format($ranges[$i + 1], 0, ',', '.') }}

                        </span>

                    </div>

                </div>

            @endfor

        </div>

    </div>

@endif