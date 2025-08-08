<div class="project-card {{ $highlight ?? false ? 'highlight' : '' }}">
  <img class="project-img" src="{{ asset('images/' . $image . '.png') }}" alt="{{ $title }}">

  <div class="project-info">
    <h3 class="project-title">{{ $title }}</h3>
    <p class="project-desc">{{ $desc }}</p>

    <div class="project-tech">
      @foreach ($tech as $item)
        <span class="tech-tag">{{ $item }}</span>
      @endforeach
    </div>

    <div class="project-buttons">
      @isset($demo)
        <button class="btn btn-demo" onclick="showVideoModal('{{ asset($demo) }}')">Demo</button>
      @endisset

        @isset($demo2)
    <button class="btn btn-demo" onclick="showVideoModal('{{ asset($demo2) }}')">Demo Web</button>
  @endisset

      @isset($repo)
        <a href="{{ $repo }}" target="_blank" class="btn btn-repo">Repository</a>
      @endisset
    </div>
  </div>
</div>
