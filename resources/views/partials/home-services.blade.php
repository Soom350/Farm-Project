        <!-- Services -->
        <section class="services services--hidden" id="services" aria-labelledby="services-title">
            <div class="services__container">
                <header class="services__header" data-reveal style="--reveal-delay: 0ms;">
                    <p class="services__eyebrow">{{ __('site.home.services_eyebrow') }}</p>
                    <h2 class="services__title" id="services-title">{{ __('site.home.services_title') }}</h2>
                    <p class="services__lead">
                        {{ __('site.home.services_lead') }}
                    </p>
                    <div class="services__actions">
                        <a class="services__cta btn" href="#contact-us">{{ __('site.home.talk_team') }}</a>
                    </div>
                </header>

                <div class="services__grid" aria-label="{{ __('site.home.services_eyebrow') }}">
                    <article class="service-card" data-reveal style="--reveal-delay: 60ms;">
                        <div class="service-card__media" aria-hidden="true">
                            <svg class="service-card__icon" viewBox="0 0 24 24" fill="none">
                                <path d="M12 3l7 4v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V7l7-4z" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M8.2 12.2l2.2 2.2 5.4-5.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="service-card__body">
                            <h3 class="service-card__title">{{ __('site.home.svc_quality_title') }}</h3>
                            <p class="service-card__subtitle">{{ __('site.home.svc_quality_sub') }}</p>
                            <p class="service-card__text" data-clamp>
                                {{ __('site.home.svc_quality_text') }}
                            </p>

                            <div class="service-card__details" id="svc-details-quality" data-collapsible>
                                <ul class="service-card__bullets" aria-label="{{ __('site.home.svc_quality_title') }}">
                                    <li class="service-pill">
                                        <span class="service-pill__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none"><path d="M7 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M12 7v10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        </span>
                                        <span class="service-pill__label">{{ __('site.home.pill_consistency') }}</span>
                                    </li>
                                    <li class="service-pill">
                                        <span class="service-pill__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 14c2.5-5.5 6.5-8.5 16-9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M5 19c3.5-1 6.5-3.5 8-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        </span>
                                        <span class="service-pill__label">{{ __('site.home.pill_performance') }}</span>
                                    </li>
                                    <li class="service-pill">
                                        <span class="service-pill__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 2l7 4v6c0 5-3 9-7 10-4-1-7-5-7-10V6l7-4z" stroke="currentColor" stroke-width="1.6"/><path d="M12 9v5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M12 16.5h.01" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                                        </span>
                                        <span class="service-pill__label">{{ __('site.home.pill_safety') }}</span>
                                    </li>
                                    <li class="service-pill">
                                        <span class="service-pill__icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none"><path d="M7 4h10v4H7V4z" stroke="currentColor" stroke-width="1.6"/><path d="M6 8h12v12H6V8z" stroke="currentColor" stroke-width="1.6"/><path d="M9 12h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M9 15.5h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                        </span>
                                        <span class="service-pill__label">{{ __('site.home.pill_standards') }}</span>
                                    </li>
                                </ul>
                            </div>

                            <button class="service-card__toggle" type="button" aria-expanded="false" aria-controls="svc-details-quality">
                                {{ __('site.home.see_details') }}
                            </button>
                        </div>
                    </article>

                    <article class="service-card" data-reveal style="--reveal-delay: 120ms;">
                        <div class="service-card__media" aria-hidden="true">
                            <svg class="service-card__icon" viewBox="0 0 24 24" fill="none">
                                <path d="M6 4h12v16H6V4z" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M8.5 8h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M8.5 12h7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M8.5 16h4.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="service-card__body">
                            <h3 class="service-card__title">{{ __('site.home.svc_qa_title') }}</h3>
                            <p class="service-card__subtitle">{{ __('site.home.svc_qa_sub') }}</p>
                            <p class="service-card__text" data-clamp>
                                {{ __('site.home.svc_qa_text') }}
                            </p>

                            <div class="service-card__details" id="svc-details-qa" data-collapsible>
                                <ol class="qa-steps" aria-label="{{ __('site.home.svc_qa_title') }}">
                                    <li class="qa-step">
                                        <span class="qa-step__badge">1</span>
                                        <div class="qa-step__content">
                                            <strong class="qa-step__title">{{ __('site.home.qa1_title') }}</strong>
                                            <span class="qa-step__text">{{ __('site.home.qa1_text') }}</span>
                                        </div>
                                    </li>
                                    <li class="qa-step">
                                        <span class="qa-step__badge">2</span>
                                        <div class="qa-step__content">
                                            <strong class="qa-step__title">{{ __('site.home.qa2_title') }}</strong>
                                            <span class="qa-step__text">{{ __('site.home.qa2_text') }}</span>
                                        </div>
                                    </li>
                                    <li class="qa-step">
                                        <span class="qa-step__badge">3</span>
                                        <div class="qa-step__content">
                                            <strong class="qa-step__title">{{ __('site.home.qa3_title') }}</strong>
                                            <span class="qa-step__text">{{ __('site.home.qa3_text') }}</span>
                                        </div>
                                    </li>
                                </ol>
                            </div>

                            <button class="service-card__toggle" type="button" aria-expanded="false" aria-controls="svc-details-qa">
                                {{ __('site.home.see_details') }}
                            </button>
                        </div>
                    </article>

                    <article class="service-card" data-reveal style="--reveal-delay: 180ms;">
                        <div class="service-card__media" aria-hidden="true">
                            <svg class="service-card__icon" viewBox="0 0 24 24" fill="none">
                                <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M3.5 12h17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M12 3c2.5 2.6 4 5.8 4 9s-1.5 6.4-4 9c-2.5-2.6-4-5.8-4-9s1.5-6.4 4-9z" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                        </div>
                        <div class="service-card__body">
                            <h3 class="service-card__title">{{ __('site.home.svc_delivery_title') }}</h3>
                            <p class="service-card__subtitle">{{ __('site.home.svc_delivery_sub') }}</p>
                            <p class="service-card__text" data-clamp>
                                {{ __('site.home.svc_delivery_text') }}
                            </p>
                            <div class="service-card__details" id="svc-details-delivery" data-collapsible>
                                <ul class="service-card__checklist" aria-label="{{ __('site.home.svc_delivery_title') }}">
                                    <li>{{ __('site.home.del1') }}</li>
                                    <li>{{ __('site.home.del2') }}</li>
                                    <li>{{ __('site.home.del3') }}</li>
                                    <li class="muted">{{ __('site.home.del4') }}</li>
                                </ul>
                            </div>

                            <button class="service-card__toggle" type="button" aria-expanded="false" aria-controls="svc-details-delivery">
                                {{ __('site.home.see_details') }}
                            </button>
                        </div>
                    </article>

                    <article class="service-card" data-reveal style="--reveal-delay: 240ms;">
                        <div class="service-card__media" aria-hidden="true">
                            <svg class="service-card__icon" viewBox="0 0 24 24" fill="none">
                                <path d="M6.5 18.5h-.5a3 3 0 01-3-3v-2a8 8 0 0116 0v2a3 3 0 01-3 3h-.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M9 20h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M7 14v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="M17 14v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="service-card__body">
                            <h3 class="service-card__title">{{ __('site.home.svc_support_title') }}</h3>
                            <p class="service-card__subtitle">{{ __('site.home.svc_support_sub') }}</p>
                            <p class="service-card__text" data-clamp>
                                {{ __('site.home.svc_support_text') }}
                            </p>
                            <div class="service-card__details" id="svc-details-support" data-collapsible>
                                <div class="service-card__footer">
                                    <a class="service-card__link" href="#contact-us">{{ __('site.home.contact_support') }} <span aria-hidden="true">→</span></a>
                                </div>
                            </div>

                            <button class="service-card__toggle" type="button" aria-expanded="false" aria-controls="svc-details-support">
                                {{ __('site.home.see_details') }}
                            </button>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <!-- /Services -->
