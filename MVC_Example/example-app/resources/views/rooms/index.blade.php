@extends('layouts.app')

@section('content')
<div class="rooms-container">
    @foreach($rooms as $room)
        <div class="room-card">
            <h2>{{ $room->title }}</h2>
            <p>{{ $room->description }}</p>

            <div class="video-wrapper">
                <video 
                    src="{{ asset('storage/' . $room->image) }}" 
                    muted 
                    loop 
                    preload="metadata"
                    poster="{{ asset('assets/video_placeholder.jpg') }}" 
                ></video>
            </div>
        </div>
    @endforeach
</div>
@endsection
<style>
.rooms-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    padding: 20px;
}

.room-card {
    background: #111;
    color: #eee;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
}

.video-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
}

video {
    width: 100%;
    height: auto;
    border-radius: 12px;
    display: block;
    object-fit: cover;
    pointer-events: none; /* Prevent accidental clicks */
}

video:hover {
    pointer-events: auto;
}

/* Play on hover */
video {
    transition: opacity 0.3s ease;
}
video:not(:hover) {
    opacity: 0.85;
}
video:hover {
    opacity: 1;
}
</style>
<script>
document.querySelectorAll("video").forEach(video => {
    video.addEventListener("mouseenter", () => {
        video.play();
    });
    video.addEventListener("mouseleave", () => {
        video.pause();
        video.currentTime = 0; // Reset to first frame
    });
});
</script>
