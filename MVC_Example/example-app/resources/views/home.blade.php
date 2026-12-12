@extends('layouts.app')

@section('content')

<div class="video-container">
    <video autoplay loop muted playsinline>
        <source src="{{ asset('assets/background.webm') }}" type="video/webm">
        Your browser does not support the video tag.
    </video>
</div>

<div class="overlay"></div>

<div class="welcome-footer text-center">
    <h1 class="display-2 fw-bold">Bienvenue au Manoir IV</h1>
   
    @auth
        <div class="d-flex gap-3 mt-4 justify-content-center">
            <a href="{{ route('rooms.index') }}" class="btn-70">Parcourir le Manoir</a>
            <a href="{{ route('places.index') }}" class="btn-70">Voir les alentours</a>
        </div>
    @else
        <a href="{{ route('login') }}" class="btn-70 mt-4">Se connecter</a>
    @endauth
</div>


@endsection
<style>
.welcome-footer {
    position: absolute;
    bottom: 40px;
    left: 40px;
    text-align: left;    
    font-family: "Times New Roman", Times, serif;
    color: white;
    text-shadow: 0 2px 6px rgba(0,0,0,0.7);
}

.welcome-title {
    font-size: 4rem;       /* bigger size */
    font-weight: 900;      /* extra bold */
    margin-bottom: 1rem;   /* spacing below title */
    
}

/* btn-70 styles */
.btn-70,
.btn-70 *,
.btn-70 :after,
.btn-70 :before,
.btn-70:after,
.btn-70:before {
  border: 0 solid;
  box-sizing: border-box;
}
.btn-70 {
  -webkit-tap-highlight-color: transparent;
  -webkit-appearance: button;
  background-color: #000;
  background-image: none;
  color: #fff;
  cursor: pointer;
  font-family: "Times New Roman", Times, serif;
  font-size: 100%;
  line-height: 1.5;
  margin: 0;
  padding: 0;
}
.btn-70:disabled { cursor: default; }
.btn-70:-moz-focusring { outline: auto; }
.btn-70 svg { display: block; vertical-align: middle; }
.btn-70 [hidden] { display: none; }
.btn-70 {
  box-shadow: inset 0 0 0 2px #fff;
  display: block;
  font-weight: 900;
  padding: 1.2rem 3rem;
  position: relative;
  text-transform: uppercase;
  transition: color 0.1s linear;
}
.btn-70:after,
.btn-70:before { content: ""; position: absolute; }
.btn-70:before {
  border-bottom: var(--border);
  border-top: var(--border);
  height: 100%;
  left: 50%;
  top: 0;
  transform: translateX(-50%);
}
.btn-70:hover:before {
  --border: 4px solid #000;
  animation: border-top-and-bottom 1s forwards;
}
.btn-70:after {
  border-left: var(--border);
  border-right: var(--border);
  bottom: 50%;
  right: 0;
  transform: translateY(50%);
  width: 100%;
  z-index: -1;
}
.btn-70:hover:after {
  --border: 4px solid #000;
  animation: border-right-and-left 1s forwards;
}
@keyframes border-top-and-bottom { 0% { width: 0; } to { width: 100%; } }
@keyframes border-right-and-left { 0% { height: 0; } to { height: 100%; } }


</style>