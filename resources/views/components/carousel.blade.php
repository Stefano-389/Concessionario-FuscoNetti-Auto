<div id="autoCarousel" class="carousel slide"
     data-bs-ride="carousel">

    <div class="carousel-inner">

        {{-- PRIMA IMMAGINE --}}
        <div class="carousel-item active">
            <img src="{{ asset('media/carousel/slide1.png') }}"
                 class="d-block w-100 carousel-img"
                 alt="Sportività ed eleganza">
        </div>

        {{-- SECONDA IMMAGINE --}}
        <div class="carousel-item">
            <img src="{{ asset('media/carousel/slide2.png') }}"
                 class="d-block w-100 carousel-img"
                 alt="Showroom automobilistico">
        </div>

        {{-- TERZA IMMAGINE --}}
        <div class="carousel-item">
            <img src="{{ asset('media/carousel/slide3.png') }}"
                 class="d-block w-100 carousel-img"
                 alt="Qualità e comfort">
        </div>

    </div>

    {{-- FRECCIA SINISTRA --}}
    <button class="carousel-control-prev" type="button"
            data-bs-target="#autoCarousel"
            data-bs-slide="prev">

        <span class="carousel-control-prev-icon"
              aria-hidden="true"></span>

        <span class="visually-hidden">Precedente</span>

    </button>

    {{-- FRECCIA DESTRA --}}
    <button class="carousel-control-next" type="button"
            data-bs-target="#autoCarousel"
            data-bs-slide="next">

        <span class="carousel-control-next-icon"
              aria-hidden="true"></span>

        <span class="visually-hidden">Successiva</span>

    </button>

</div>