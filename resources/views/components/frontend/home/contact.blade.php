@props(['title' => null])

<div class="bg-lg-E9E22E-FCC14C uk-position-relative">
    <div class="home__lienhe__bg uk-position-cover uk-background-image@m"
         style="--bg1:url({{ asset('frontend/embera/assets/images/PINFINAL21.png') }});--bg2:url({{ asset('frontend/embera/assets/images/Clippathgroup.png') }})"></div>
    <div class="home__lienhe__bg2 uk-position-cover uk-background-image@m uk-background-contain"
         data-src="{{ asset('frontend/embera/assets/images/Pin3DFinal.png') }}" uk-img></div>
    <div class="uk-section-large uk-position-relative" style="padding-top: 100px;">
        <div class="uk-container">
            <div class="text-FFF">
                <a href="{{ asset('documents/cooperation/de-xuat-hop-tac.pdf') }}" target="_blank" rel="noopener" class="wpform__contact__btn uk-button fz-16 text-FFF raleway-600 rounded-10 bg-1D335F lh-60-button-r uk-link-toggle" style="display:inline-flex; align-items:center; gap:10px;">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M6 2.5H10.8L15 6.7V16a1.5 1.5 0 0 1-1.5 1.5h-7A1.5 1.5 0 0 1 5 16V4a1.5 1.5 0 0 1 1-1.414Z" fill="#fff" fill-opacity=".18" stroke="#fff" stroke-width="1.4"/>
                        <path d="M10.5 2.5V6.5H14.5" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7.5 10H12.5M7.5 12.75H12.5" stroke="#F0D53A" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    <span>{{ __('frontend.home.contact.proposal') }}</span>
                </a>
            </div>
            <div class="uk-margin">
                <div class="text-1C3564 raleway-700" style="font-size: clamp(36px, 5vw, 64px); line-height: 1.15;">
                    {{ $title ?: __('frontend.home.contact.title') }}
                </div>
            </div>
            <div class="width-519 item-35-r" style="font-family: 'Inter', sans-serif;">
                <form class="uk-grid-12 uk-child-width" uk-grid>
                    <div>
                        <input class="uk-input rounded-10 fz-16 text-414141" type="text" placeholder="{{ __('frontend.home.contact.name') }}" aria-label="{{ __('frontend.home.contact.name') }}" style="height: 58px; border: 1px solid #dbe1ea; background: rgba(255,255,255,0.96); box-shadow: 0 14px 30px rgba(29, 51, 95, 0.08); padding-inline: 18px;">
                    </div>
                    <div>
                        <input class="uk-input rounded-10 fz-16 text-414141" type="tel" placeholder="{{ __('frontend.home.contact.phone') }}" aria-label="{{ __('frontend.home.contact.phone') }}" style="height: 58px; border: 1px solid #dbe1ea; background: rgba(255,255,255,0.96); box-shadow: 0 14px 30px rgba(29, 51, 95, 0.08); padding-inline: 18px;">
                    </div>
                    <div>
                        <input class="uk-input rounded-10 fz-16 text-414141" type="email" placeholder="{{ __('frontend.home.contact.email') }}" aria-label="{{ __('frontend.home.contact.email') }}" style="height: 58px; border: 1px solid #dbe1ea; background: rgba(255,255,255,0.96); box-shadow: 0 14px 30px rgba(29, 51, 95, 0.08); padding-inline: 18px;">
                    </div>
                    <div>
                        <textarea class="uk-textarea rounded-10 fz-16 text-414141" placeholder="{{ __('frontend.home.contact.need') }}" aria-label="{{ __('frontend.home.contact.need') }}" rows="4" style="border: 1px solid #dbe1ea; background: rgba(255,255,255,0.96); box-shadow: 0 14px 30px rgba(29, 51, 95, 0.08); padding: 16px 18px;"></textarea>
                    </div>
                    <div style="margin-top: 12px;">
                        <button class="uk-button uk-width fz-16 text-FFF raleway-700 rounded-10 bg-1D335F" style="height: 58px; box-shadow: 0 18px 30px rgba(29, 51, 95, 0.22); letter-spacing: 0.01em;">
                            {{ __('frontend.home.contact.submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
