@extends('layouts.app')

@section('content')

    {{-- Vidéo d’arrière-plan --}}
    <div class="video-container" aria-hidden="true">
        <video autoplay loop muted playsinline>
            <source src="{{ asset('assets/alentours_bg_h264.mp4') }}" type="video/mp4">
            Votre navigateur ne prend pas en charge la vidéo.
        </video>
    </div>

    <main class="page-content">
        <h1 class="text-center overlay-container">
            Découvrez les alentours du Manoir!
        </h1>

        <section id="carousel-section">
            <div id="carousel-wrapper">
                <button
                    id="scrollLeft"
                    class="carousel-arrow"
                    type="button"
                    aria-label="Lieu précédent"
                >
                    ←
                </button>

                <div id="carousel">
                    @forelse ($places as $index => $place)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <img
                                src="{{ asset('assets/places/' . $place->path) }}"
                                alt="{{ $place->name }}"
                            >

                            <div class="carousel-text">
                                <h2>{{ ucfirst($place->name) }}</h2>
                                <p>{{ $place->description }}</p>
                                <p class="address">
                                    <small>{{ $place->address }}</small>
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="empty-carousel">
                            Aucun lieu n’a encore été ajouté.
                        </div>
                    @endforelse
                </div>

                @if ($places->count() > 1)
                    <button
                        id="scrollRight"
                        class="carousel-arrow"
                        type="button"
                        aria-label="Lieu suivant"
                    >
                        →
                    </button>
                @endif
            </div>
        </section>

        @auth
            @if (auth()->user()->role === 'admin')
                <section class="form-section overlay-container">
                    <h3>Ajouter un nouveau lieu</h3>

                    <form
                        action="{{ route('places.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nom du lieu
                            </label>

                            <input
                                id="name"
                                type="text"
                                class="form-control"
                                name="name"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea
                                id="description"
                                class="form-control"
                                name="description"
                                required
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">
                                Adresse
                            </label>

                            <input
                                id="address"
                                type="text"
                                class="form-control"
                                name="address"
                                value="{{ old('address') }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                Image (.png)
                            </label>

                            <input
                                id="image"
                                type="file"
                                class="form-control"
                                name="image"
                                accept="image/png"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Ajouter
                        </button>
                    </form>
                </section>
            @endif
        @endauth
    </main>

@endsection

@push('styles')
    <style>
        html,
        body {
            min-height: 100%;
            margin: 0;
            overflow-x: hidden;
            background: transparent;
        }

        /*
         * La vidéo est retirée du flux normal de la page.
         * Elle reste derrière tout le contenu.
         */
        .video-container {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
            background-color: #111;
        }

        .video-container video {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            filter: brightness(0.5);
        }

        /*
         * Tout le contenu est placé devant la vidéo.
         */
        .page-content {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            padding: 1px 0 3rem;
        }

        .overlay-container {
            width: min(90%, 650px);
            margin: 3rem auto;
            padding: 2rem;
            color: #222;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        h1.overlay-container {
            font-size: clamp(1.7rem, 4vw, 2.5rem);
        }

        #carousel-section {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 3rem;
            padding: 0 1rem;
        }

        #carousel-wrapper {
            position: relative;
            width: min(90vw, 1000px);
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.35);
            background: #111;
        }

        #carousel {
            position: relative;
            width: 100%;
            height: 500px;
        }

        .carousel-item {
            position: absolute;
            inset: 0;
            display: none;
            width: 100%;
            height: 100%;
            opacity: 0;
            z-index: 0;
        }

        .carousel-item.active {
            display: block;
            opacity: 1;
            z-index: 1;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(1.02);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }

        .carousel-text {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 1rem 4rem;
            color: #fff;
            text-align: center;
            background: rgba(0, 0, 0, 0.65);
        }

        .carousel-text h2 {
            margin: 0 0 0.5rem;
        }

        .carousel-text p {
            margin: 0.25rem 0;
        }

        .carousel-text .address {
            margin-top: 0.75rem;
        }

        .carousel-arrow {
            position: absolute;
            top: 50%;
            z-index: 3;
            transform: translateY(-50%);
            padding: 0.5rem 1rem;
            color: #fff;
            font-size: 2rem;
            line-height: 1;
            cursor: pointer;
            border: none;
            background: rgba(0, 0, 0, 0.55);
            transition:
                background-color 0.2s ease,
                transform 0.2s ease;
        }

        .carousel-arrow:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .carousel-arrow:focus-visible {
            outline: 3px solid #fff;
            outline-offset: -3px;
        }

        #scrollLeft {
            left: 0;
        }

        #scrollRight {
            right: 0;
        }

        .empty-carousel {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            padding: 2rem;
            color: #fff;
            text-align: center;
        }

        .form-section h3 {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            #carousel {
                height: 420px;
            }

            .carousel-text {
                padding: 1rem 3.5rem;
            }

            .carousel-text h2 {
                font-size: 1.35rem;
            }

            .carousel-arrow {
                padding: 0.4rem 0.75rem;
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            #carousel {
                height: 380px;
            }

            .overlay-container {
                padding: 1.25rem;
            }

            .carousel-text {
                padding: 0.75rem 3rem;
                font-size: 0.85rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .video-container video {
                display: none;
            }

            .carousel-item.active {
                animation: none;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const items = document.querySelectorAll('.carousel-item');
            const leftButton = document.getElementById('scrollLeft');
            const rightButton = document.getElementById('scrollRight');

            if (items.length === 0) {
                if (leftButton) {
                    leftButton.style.display = 'none';
                }

                if (rightButton) {
                    rightButton.style.display = 'none';
                }

                return;
            }

            let currentIndex = 0;

            function showSlide(index) {
                items.forEach(function (item, itemIndex) {
                    item.classList.toggle('active', itemIndex === index);
                });
            }

            if (items.length <= 1) {
                if (leftButton) {
                    leftButton.style.display = 'none';
                }

                if (rightButton) {
                    rightButton.style.display = 'none';
                }
            }

            if (leftButton) {
                leftButton.addEventListener('click', function () {
                    currentIndex =
                        (currentIndex - 1 + items.length) % items.length;

                    showSlide(currentIndex);
                });
            }

            if (rightButton) {
                rightButton.addEventListener('click', function () {
                    currentIndex = (currentIndex + 1) % items.length;

                    showSlide(currentIndex);
                });
            }

            showSlide(currentIndex);
        });
    </script>
@endpush