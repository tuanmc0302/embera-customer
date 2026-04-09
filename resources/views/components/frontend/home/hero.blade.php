<div class="uk-position-relative home__banner">
    <div class="uk-position-relative uk-visible-toggle" tabindex="-1" uk-slideshow="ratio: 1920:1080;min-height: 600;">
        <div class="uk-slideshow-items">
            <div class="uk-background-norepeat uk-background-center-center uk-background-cover"
                 data-src="{{ asset('frontend/embera/assets/images/Banner-Web.png') }}"
                 uk-img="loading: lazy">
                <iframe title="TVC"
                        src="https://player.vimeo.com/video/1088951244?dnt=1&app_id=122963&background=1&muted=1&autoplay=1&loop=1&title=0&byline=0&portrait=0&showinfo=0&rel=0&controls=0&disablekb=1&playsinline=1&modestbranding=1&enablejsapi=1&iv_load_policy=3&cc_load_policy=0"
                        width="640"
                        height="360"
                        frameborder="0"
                        allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen
                        uk-cover
                        uk-video="autoplay: inview"></iframe>
            </div>
        </div>

        <div class="home__banner__overlay uk-position-cover"></div>
        <a class="uk-position-center-left uk-position-small uk-hidden-hover uk-position-z-index" href uk-slidenav-previous uk-slideshow-item="previous"></a>
        <a class="uk-position-center-right uk-position-small uk-hidden-hover uk-position-z-index" href uk-slidenav-next uk-slideshow-item="next"></a>
    </div>
</div>
