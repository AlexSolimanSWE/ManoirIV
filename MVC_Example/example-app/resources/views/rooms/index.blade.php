@extends('layouts.app')

@section('content')
<div class="rooms-container">
    @foreach($rooms as $room)
        <div class="room-card">
            <div class="video-wrapper">
                <video 
                    src="{{ asset('assets/rooms/' . $room->image) }}" 
                    muted 
                    loop 
                    preload="metadata"
                    playsinline
                ></video>
                <div class="video-overlay">
                    <h2>{{ $room->title }}</h2>
                    <p>{{ $room->description }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

<style>

body {
    margin: 0;
    padding: 0;
    background: url('{{ asset("assets/manoir2.png") }}') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
}

.rooms-container {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    padding: 40px 0;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
}

.room-card {
    position: relative;
    width: 80%;
    max-width: 900px;
    border-radius: 12px;
    overflow: hidden;
    background: rgba(0,0,0,0.6);
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
}

.video-wrapper {
    position: relative;
    width: 100%;
    height: auto;
    overflow: hidden;
}

video {
    display: block;
    width: 100%;
    height: auto;
    object-fit: cover;
}

.video-overlay {
    position: absolute;
    bottom: 15px;
    color: #fff;
    background: rgba(0, 0, 0, 0.4);
    padding: 10px 14px;
    border-radius: 6px;
}


.room-card .video-overlay {
    left: 15px;
    right: auto;
    text-align: left;
}

.room-card:nth-child(even) .video-overlay {
    right: 15px;
    left: auto;
    text-align: right;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("video").forEach(video => {
        video.addEventListener("mouseenter", () => video.play());
        video.addEventListener("mouseleave", () => video.pause());
    });
});
</script>
