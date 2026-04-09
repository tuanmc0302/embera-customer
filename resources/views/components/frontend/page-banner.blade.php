@props([
    'title',
    'image',
    'excerpt' => null,
])

<section style="position: relative; min-height: 420px; display: flex; align-items: flex-end; background: linear-gradient(180deg, rgba(12, 26, 58, 0.2), rgba(12, 26, 58, 0.72)), url('{{ $image }}') center/cover no-repeat;">
    <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(12, 26, 58, 0.12), rgba(12, 26, 58, 0.74));"></div>
    <div class="uk-container" style="position: relative; z-index: 1; padding: 120px 0 58px;">
        <h1 style="margin: 0; font-size: clamp(2.4rem, 5vw, 4.8rem); line-height: 1.05; font-weight: 800; color: #fff;">{{ $title }}</h1>
        @if ($excerpt)
            <p style="max-width: 720px; margin: 18px 0 0; color: rgba(255,255,255,0.88); font-size: 1.05rem; line-height: 1.9;">{{ $excerpt }}</p>
        @endif
    </div>
</section>
