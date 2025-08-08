<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'My Portfolio')</title>


  {{-- CSS --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

  {{-- Page Content --}}
  @yield('content')

  {{-- JS --}}
  <script src="{{ asset('js/script.js') }}"></script>

<script>
  function showVideoModal(videoPath) {
    const modal = document.getElementById("videoModal");
    const video = document.getElementById("demoVideo");
    const source = document.getElementById("videoSource");

    source.src = videoPath;
    video.load();
    modal.style.display = "flex"; // show modal
    video.play(); // autoplay on open
  }

  function closeVideoModal() {
    const modal = document.getElementById("videoModal");
    const video = document.getElementById("demoVideo");

    video.pause();
    video.currentTime = 0;
    modal.style.display = "none"; // hide modal
  }

  // Optional: Close when clicking outside the modal content
  window.onclick = function (event) {
    const modal = document.getElementById("videoModal");
    if (event.target === modal) {
      closeVideoModal();
    }
  };
</script>

</body>
</html>
