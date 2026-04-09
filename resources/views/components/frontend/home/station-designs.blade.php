@props(['stations'])

<div class="uk-section bg-lg-E9E22E-FCC14C uk-light">
    <div class="uk-container">
        <h2 class="uk-text-center fz-64 text-000 uk-margin-remove lh-117">Thiết kế trạm sạc đa dạng</h2>
        <div class="uk-child-width-1-3@m uk-grid-30 uk-grid item-72-r" uk-grid>
            @foreach ($stations as $index => $station)
                <div>
                    <div class="uk-card uk-card-default rounded-20 uk-overflow-hidden uk-position-relative">
                        <div class="uk-padding-small">
                            <img src="{{ asset('frontend/embera/assets/images/Isolation_Mode.png') }}" alt="Product Icon">
                        </div>
                        <div class="uk-cover-container">
                            <img src="{{ $station['image'] }}" alt="{{ $station['title'] }} ({{ $station['subtitle'] }})" uk-cover>
                            <canvas width="500" height="500"></canvas>
                        </div>
                        <div class="uk-padding-small">
                            <div class="uk-flex-middle" uk-grid>
                                <div class="uk-width-expand">
                                    <div class="uk-grid-9 uk-grid" uk-grid>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                                <path d="M16.9001 8.29999C16.9001 12.87 13.1901 16.58 8.62009 16.58C4.05009 16.58 0.340088 12.87 0.340088 8.29999C0.340088 3.72999 4.05009 0.0200195 8.62009 0.0200195C13.1901 0.0200195 16.9001 3.72999 16.9001 8.29999Z" fill="#172C55"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                                <path d="M16.9001 8.29999C16.9001 12.87 13.1901 16.58 8.62009 16.58C4.05009 16.58 0.340088 12.87 0.340088 8.29999C0.340088 3.72999 4.05009 0.0200195 8.62009 0.0200195C13.1901 0.0200195 16.9001 3.72999 16.9001 8.29999Z" fill="#172C55"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                                                <path d="M16.9001 8.29999C16.9001 12.87 13.1901 16.58 8.62009 16.58C4.05009 16.58 0.340088 12.87 0.340088 8.29999C0.340088 3.72999 4.05009 0.0200195 8.62009 0.0200195C13.1901 0.0200195 16.9001 3.72999 16.9001 8.29999Z" fill="#172C55"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="uk-width-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
                                        <path d="M0.910065 18.75V0.130005H18.9801V18.75L9.95007 12.11L0.910065 18.75Z" fill="#172C55"/>
                                    </svg>
                                </div>
                            </div>
                            <button class="uk-button uk-button-primary uk-width-1-1 details-btn uk-margin-small-top" uk-toggle="target: #specs-{{ $index }}-mobile">Chi tiết</button>
                            <div class="uk-overlay uk-overlay-default uk-position-cover uk-hidden-touch specs-overlay" style="display: none;">
                                <div class="uk-position-center uk-padding">
                                    <h4 class="uk-margin-small">Thông số kỹ thuật</h4>
                                    <ul class="uk-list uk-list-divider">
                                        @foreach ($station['specs'] as $label => $value)
                                            <li><strong>{{ $label }} :</strong> {{ $value }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div id="specs-{{ $index }}-mobile" class="uk-modal-container" uk-modal>
                            <div class="modal uk-card uk-card-default uk-card-body uk-width-large uk-margin-auto-vertical">
                                <button class="uk-close uk-close-large" type="button" uk-close></button>
                                <h4 class="uk-margin-small">Thông số kỹ thuật</h4>
                                <ul class="uk-list uk-list-divider">
                                    @foreach ($station['specs'] as $label => $value)
                                        <li><strong>{{ $label }} :</strong> {{ $value }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="item-34-r raleway-700 fz-32 text-0E2756 uk-text-center">
                        {{ $station['title'] }}
                        <div class="fz-26" style="font-weight: normal; line-height: 1.4;">
                            ({{ $station['subtitle'] }})
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
    .uk-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .uk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .details-btn {
        background-color: #1976d2 !important;
        color: white !important;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        border: none;
    }

    .details-btn:hover {
        background-color: #1565c0 !important;
    }

    .specs-overlay {
        background: rgba(255, 255, 255, 0.95);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .uk-card:hover .specs-overlay {
        opacity: 1;
        display: block;
    }

    .modal {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .uk-close {
        position: absolute;
        top: 10px;
        right: 10px;
        color: #333;
    }

    @media (max-width: 640px) {
        .fz-64 {
            font-size: 2.5rem;
        }

        .fz-32 {
            font-size: 1.5rem;
        }

        .uk-grid-30 > * {
            padding-left: 15px;
        }

        .uk-grid-30 {
            margin-left: -15px;
        }

        .details-btn {
            background-color: #1976d2 !important;
            color: white !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof UIkit !== 'undefined') {
            UIkit.util.on('.uk-card', 'mouseenter', function (e) {
                var overlay = e.target.querySelector('.specs-overlay');
                if (overlay) {
                    overlay.style.display = 'block';
                }
            });
            UIkit.util.on('.uk-card', 'mouseleave', function (e) {
                var overlay = e.target.querySelector('.specs-overlay');
                if (overlay) {
                    overlay.style.display = 'none';
                }
            });
            UIkit.util.on('.uk-close', 'click', function (e) {
                var modalId = e.target.closest('.uk-modal-container').id;
                UIkit.modal('#' + modalId).hide();
            });
        }
    });
</script>
