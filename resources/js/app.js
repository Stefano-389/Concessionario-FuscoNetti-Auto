import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// GALLERIA FOTOGRAFICA A SCHERMO INTERO

const photoModal = document.querySelector("#photoModal");

if (photoModal) {

    const photos = Array.from(
        document.querySelectorAll("#carGallery .carousel-item img")
    );

    const fullscreenPhoto = document.querySelector("#fullscreenPhoto");

    let currentIndex = 0;

    function showPhoto() {

        fullscreenPhoto.src = photos[currentIndex].src;
        fullscreenPhoto.alt = photos[currentIndex].alt;

    }

    photoModal.addEventListener("show.bs.modal", (event) => {

        const photo = event.relatedTarget.querySelector("img");

        currentIndex = photos.indexOf(photo);

        showPhoto();

    });

    if (photos.length > 1) {

        document.querySelector("#nextPhoto").addEventListener("click", () => {

            currentIndex++;

            if (currentIndex >= photos.length) {
                currentIndex = 0;
            }

            showPhoto();

        });

        document.querySelector("#prevPhoto").addEventListener("click", () => {

            currentIndex--;

            if (currentIndex < 0) {
                currentIndex = photos.length - 1;
            }

            showPhoto();

        });

    }

}