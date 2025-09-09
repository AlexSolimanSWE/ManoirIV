@extends('layouts.app')

@section('content')

<div class="video-container">
     <video autoplay loop muted playsinline>
        <source src="{{ asset('assets/alentours_bg_h264.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>



    <h1 class="text-center overlay-container">Découvrez les alentours du Manoir!</h1>

    <section id="carousel-section">
        <div id="carousel-wrapper">
            <button id="scrollLeft" class="carousel-arrow">←</button>

            <div id="carousel" class="position-relative h-100">
                @foreach ($places as $index => $place)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('assets/places/' . $place->path) }}" alt="{{ $place->name }}">
                        <div class="carousel-text">
                            <h2>{{ ucfirst($place->name) }}</h2>
                            <p>{{ $place->description }}</p>
                            <p><small>{{ $place->address }}</small></p>
                        </div>
                    </div>
                @endforeach
            </div>

            <button id="scrollRight" class="carousel-arrow">→</button>
        </div>
    </section>

    @auth
    @if(auth()->user()->role == 'admin')
    <section class="form-section overlay-container">
        <h3>Ajouter un nouveau lieu</h3>
        <form action="{{ route('places.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nom du lieu</label>
                <input type="text" class="form-control" name="name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" required></textarea>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Adresse</label>
                <input type="text" class="form-control" name="address" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image (.png)</label>
                <input type="file" class="form-control" name="image" accept="image/png" required>
            </div>

            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </section>
    @endif
    @endauth
@endsection

@push('styles')
    <style>
        
        #carousel-section {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 3rem;
        }
        html, body {
    height: auto;
    min-height: 100%;
    overflow-x: hidden;
    overflow-y: auto;
}

        #carousel-wrapper {
            position: relative;
            width: 90vw;
            max-width: 1000px;
            max-height: 80vh;
           
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        .carousel-item {
    width: 100%;
    height: 500px;
    opacity: 0;
    transition: opacity 0.5s ease;
    display: none;
    position: relative;
    z-index: 0;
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

.carousel-item.active {
    display: block;
    animation: fadeIn 0.5s ease-in-out;
    opacity: 1;
    z-index: 1;
}

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-text {
            position: absolute;
            bottom: 0;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 1rem;
            text-align: center;
        }

        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2rem;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            cursor: pointer;
            z-index: 2;
        }

        #scrollLeft {
            left: 0;
        }

        #scrollRight {
            right: 0;
        }

        .form-section {
            padding: 0 5vw;
        }
        .overlay-container {
    max-width: 650px;
    margin: 3rem auto;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.9); /* strong semi-transparent white */
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    
    /* Optional blur of background animation */
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);

    /* Ensure text is dark enough */
    color: #222;
}
.overlay-container h3 {
    text-align: center;
    margin-bottom: 1.5rem;
}
.video-container video {
    filter: brightness(0.5); /* 1 = normal, lower = darker */
}
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            
            const items = document.querySelectorAll('.carousel-item');
            let currentIndex = 0;

          

            function showSlide(index) {
                items.forEach((item, i) => {
                    item.classList.toggle('active', i === index);
                });
            }

            document.getElementById('scrollLeft').addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                showSlide(currentIndex);
            });

            document.getElementById('scrollRight').addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % items.length;
                showSlide(currentIndex);
            });

            showSlide(currentIndex);
        });
    </script>
@endpush
