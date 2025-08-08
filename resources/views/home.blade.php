@extends('layout')

@section('title', 'Creative Developer Portfolio')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Navigation -->
<nav class="navbar">
  <div class="nav-container">
    <div class="nav-menu">
      <a href="#hero" class="nav-link">About</a>
      <a href="#about" class="nav-link">Tools</a>
      <a href="#projects" class="nav-link">Projects</a>
      <a href="#contact" class="nav-link">Contact</a>
    </div>
    <!-- Brightness Control (Top Right Corner) -->
    {{-- <div class="theme-toggle" style="position: fixed; top: 10px; right: 10px; z-index: 999; background: rgba(0,0,0,0.5); padding: 6px 10px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
        <span style="color: #fff;">🌙</span>
        <input type="range" id="brightnessSlider" min="0" max="100" value="0" style="width: 100px;">
        <span style="color: #fff;">☀</span>
        <button id="resetTheme" style="background: none; border: none; color: white; cursor: pointer;">
        <i class="fas fa-undo-alt"></i>
        </button>
    </div> --}}
  </div>
</nav>


<!-- Hero Section -->
<section id="hero" class="hero">
  {{-- <div class="hero-background">
    <div class="stars"></div>
  </div> --}}

  <div class="hero-background">
  <video autoplay muted loop playsinline class="background-video">
    <source src="{{ asset('videos/hero-bg.mp4') }}" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>


  <div class="hero-content">
    <h1 class="hero-title">
        <div class="about-content-grid">
            <div class="about-photo">
                <img src="{{ asset('images/profile.jpg') }}" alt="Isha Savaliya" />
            </div>

        <div class="about-details">

        <div class="about-box">
            <span class="gradient-text">Hello,I'm Isha Savaliya</span><br>
                <p><span class="white-text">I am a dedicated engineering student with a deep interest in software development,
                    currently pursuing a Bachelor's degree in Information and Communication Technology at Marwadi University, Rajkot.
                    I believe in writing clean code, creating intuitive designs, and embracing continuous learning.
                    </span></p>
        </div>

        <div class="about-box">
            <p><b>Email:</b> ishasavaliya25@gmail.com</p>
        </div>

        <div class="social-buttons" style="margin-top: 10px; display: flex; gap: 10px;">
            <a href="https://github.com/IshaSavaliya25" target="_blank" class="btn btn-secondary">
                <i class="fab fa-github"></i> GitHub
            </a>
            <a href="https://linkedin.com/in/isha-savaliya-47a920286/" target="_blank" class="btn btn-secondary">
                <i class="fab fa-linkedin"></i> LinkedIn
            </a>
        </div>

        <div class="resume-button" style="margin-top: 8px;">
          <a href="{{ asset('files/Isha_Savaliya_Resume.pdf') }}" download class="btn btn-primary">
            Download Resume
          </a>
        </div><br>

        <div class="scroll-indicator">
            <div class="scroll-box">
            <div class="scroll-dot"></div>
            </div>
        </div>
    </h1>
  </div>
</section>

<!-- About Section -->
<section id="about" class="about">
  {{-- <section id="hero" class="hero">
    <div class="hero-background">
    <div class="stars"></div>
  </div> --}}
   <div class="container">


    <div class="tech-icons">
        <h3 class="tech-logo">Languages</h3><br>
    <div class="tech-grid">
    <div class="tech-item">
      <span class="tooltip-text">HTML</span>
      <img src="{{ asset('images/html-bw.png') }}" class="bw-img" data-color="{{ asset('images/html.png') }}" alt="HTML">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">CSS</span>
      <img src="{{ asset('images/css-bw.png') }}" class="bw-img" data-color="{{ asset('images/css.png') }}" alt="CSS">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">PHP</span>
      <img src="{{ asset('images/php-bw.png') }}" class="bw-img" data-color="{{ asset('images/php.png') }}" alt="PHP">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">Laravel</span>
      <img src="{{ asset('images/laravel-bw.png') }}" class="bw-img" data-color="{{ asset('images/laravel1.png') }}" alt="Laravel">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">JavaScript</span>
      <img src="{{ asset('images/js2 - Copy.png') }}" class="bw-img" data-color="{{ asset('images/js2.png') }}" alt="JS">
    </div>
  </div>
</div>

{{-- Tools --}}
<div class="tech-icons">
  <h3 class="tech-logo">Tools</h3><br>
  <div class="tech-grid">
    <div class="tech-item">
      <span class="tooltip-text">VS Code</span>
      <img src="{{ asset('images/vs-bw.png') }}" class="bw-img" data-color="{{ asset('images/vs.png') }}" alt="VS">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">Figma</span>
      <img src="{{ asset('images/figma-bw.png') }}" class="bw-img" data-color="{{ asset('images/figma.png') }}" alt="figma">
    </div>
    <div class="tech-item">
      <span class="tooltip-text">Android Studio</span>
      <img src="{{ asset('images/android-studio-bw.png') }}" class="bw-img" data-color="{{ asset('images/android-studio.png') }}" alt="android-studio">
    </div>
  </div>
</div>

  </div>
</section>

<!-- Projects Section -->
<section id="projects" class="projects">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title gradient-text">Featured Projects</h2>
      <p class="section-description">Some of my recent work</p>
    </div>

    <div class="projects-grid">
        <div id="videoModal" class="video-modal">
  <div class="video-modal-content">
    <span class="video-close" onclick="closeVideoModal()">&times;</span>
    <video id="demoVideo" controls autoplay muted>
      <source id="videoSource" src="" type="video/webm">
      Your browser does not support the video tag.
    </video>
  </div>
</div>

  @include('partials.project', [
    'image' => 'nail',
    'title' => '💅 NailPoint - Book Your Nails',
    'desc' => 'A web-based platform for booking nail appointments with professional nail artists and salons.
                NailPoint simplifies appointment scheduling, service selection, and salon management,
                offering a seamless experience for both clients and salon owners. ',
    'tech' => ['HTML', 'CSS', 'PHP'],
    'demo' => '#',
    'repo' => 'https://github.com/IshaSavaliya25/NailPoint-Book_Your_Nails'
  ])

  @include('partials.project', [
    'image' => 'ccp',
    'title' => '📱 Circuitology Club App',
    'desc' => 'A modern mobile application built with Jetpack Compose (Kotlin) that connects to a Laravel backend
                to manage technical events for the Circuitology Club. The app supports user and admin roles,
                dynamic event management, and real-time interaction through a seamless UI.',
    'tech' => ['Laravel', 'kotlin', 'Retrofit'],
    'demo' => 'videos/screen.webm',
    'demo2' => 'videos/Circuitology Web.mp4',
    'repo' => 'https://github.com/IshaSavaliya25/Circuitology-Club-App'
  ])

  @include('partials.project', [
    'image' => 'portfolio-site',
    'title' => '🖐️ Hand Gesture Mouse Controller',
    'desc' => 'A Python-based gesture recognition system that allows you to control your mouse using hand gestures via webcam.
                It uses MediaPipe for real-time hand tracking, and PyAutoGUI for mouse interaction, enabling actions such as mouse movement,
                left-click, right-click, double-click, screenshot, and volume control.',
    'tech' => ['HTML', 'CSS', 'Laravel'],
    'demo' => '#',
    'repo' => 'https://github.com/IshaSavaliya25/Virtual-Mouse'
  ])

</div>

  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title gradient-text">Let's Connect</h2>
      <p class="section-description">
        Ready to bring your ideas to life? Let's discuss your next project over coffee ☕
      </p>
    </div>
        {{-- <div class="terminal-title-wrap">
      <h3 class="terminal-title">
        <span id="terminal-text"></span>
      </h3>
    </div> --}}


    <div class="terminal-buttons">
      @php
        $contacts = [
          ['cmd' => 'git clone github.com/IshaSavaliya25', 'icon' => 'fab fa-github', 'label' => 'GitHub','url' => 'https://github.com/IshaSavaliya25'],
          ['cmd' => 'curl -X GET linkedin.com/in/isha-savaliya', 'icon' => 'fab fa-linkedin', 'label' => 'LinkedIn','url' => 'https://linkedin.com/in/isha-savaliya-47a920286/'],
          ['cmd' => 'mailto:ishasavaliya25@gmail.com', 'icon' => 'fas fa-envelope', 'label' => 'Email','url' => 'mailto:ishasavaliya25@gmail.com'],
        ];
      @endphp

      @foreach ($contacts as $contact)
        <a href="{{ $contact['url'] }}" class="terminal-button" target="_blank">
          <div class="terminal-window">
            <div class="terminal-header">
              <div class="terminal-controls">
                <div class="control red"></div>
                <div class="control yellow"></div>
                <div class="control green"></div>
              </div>
              <div class="terminal-title-bar">terminal</div>
            </div>
            <div class="terminal-content">
              <div class="terminal-line">
                <span class="prompt">$</span>
                <span class="command">{{ $contact['cmd'] }}</span>
              </div>
              <div class="terminal-output">
                <i class="{{ $contact['icon'] }}"></i>
                <span class="output-text">{{ $contact['label'] }}</span>
                <span class="terminal-cursor">_</span>
              </div>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

@endsection



