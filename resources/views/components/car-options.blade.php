@props(['car'])

@php
    $equipment = $car->options
        ->where('category', '!=', 'In evidenza')
        ->sortBy('name')
        ->groupBy('category');
@endphp

@if ($equipment->isNotEmpty())

    <div class="card shadow-sm p-4 mt-4">

        <h4 class="fw-bold mb-4">
            Equipaggiamento della vettura
        </h4>

        @foreach ($equipment as $category => $options)

            <h5 class="fw-semibold">
                {{ $category }}
            </h5>

            <div class="row mb-4">

                @foreach ($options as $option)

                    <div class="col-12 col-md-6 mb-2">

                        <i class="fa-solid fa-check text-success me-2"></i>

                        {{ $option->name }}

                    </div>

                @endforeach

            </div>

        @endforeach

    </div>

@endif