@extends('front.layouts.app')
@section('content')

	@php
		$isAboutPage = strtolower(trim((string) @$page->slug)) === 'about-us';
		$activeSlug = request()->segment(2);
	@endphp

	@if($isAboutPage)
		<!-- About Us Hero Banner -->
		<section class="about-hero-banner"
			style="background-image: url('{{ asset('assets/front/8thniqjewells/assets/img/slider/slide-1.jpg') }}');">
			<div class="container">
				<div class="about-hero-inner">
					<nav class="about-breadcrumb" aria-label="breadcrumb">
						<a href="{{ url('/') }}">Home</a>
						<span>/</span>
						<span>{{ $page->title }}</span>
					</nav>
					<span class="about-kicker">OUR HERITAGE &amp; CRAFTSMANSHIP</span>
					<h1 class="about-hero-title">Crafting Timeless Jadau Silver Heirlooms</h1>
					<p class="about-hero-subtitle">Rooted in royal Indian karigari, every 8thniq creation unites handcrafted 925
						silver Jadau artistry and vibrant glass Meenakari for modern celebrations.</p>
				</div>
			</div>
		</section>

		<!-- Brand Story & Sidebar Navigation -->
		<section class="about-story-section">
			<div class="container">
				<div class="about-story-grid">
					<aside class="about-nav-card">
						<span class="about-nav-label">Explore 8thniq</span>
						<ul class="about-nav-list">
							@foreach ($relatedSubcategories as $relatedSubcategorie)
								<li class="{{ $activeSlug === ($relatedSubcategorie->slug ?? '') ? 'is-active' : '' }}">
									<a href="{{ route('page.details', $relatedSubcategorie->slug ?? '#') }}">
										<span>{{ $relatedSubcategorie->title }}</span>
									</a>
								</li>
							@endforeach
						</ul>
						<div class="about-nav-note">
							<strong>Jaipur Atelier</strong>
							<p>Hand-crafted bespoke Jadau silver &amp; Meenakari fine jewellery.</p>
						</div>
					</aside>

					<div class="about-story-card">
						<span class="about-section-eyebrow">The House of 8thniq</span>
						<h2 class="heading-title text-black">{{ $page->title }}</h2>
						<div class="about-story-copy">
							{!! $page->description !!}

						</div>

						<div class="about-story-highlights">
							<div class="about-highlight-pill">
								<i class="fa-regular fa-gem"></i>
								<div>
									<strong>Hand-Set Jadau</strong>
									<span>Traditional Rajasthani setting in pure silver</span>
								</div>
							</div>
							<div class="about-highlight-pill">
								<i class="fa-solid fa-palette"></i>
								<div>
									<strong>Glass Meenakari</strong>
									<span>Kiln-fired royal enamel detailing</span>
								</div>
							</div>
						</div>

						<div class="about-story-media">
							<div class="about-media-primary">
								<img src="{{ asset('assets/front/8thniqjewells/assets/img/book-apointment.jpg') }}"
									alt="8thniq Jewells Consultation">
							</div>
							<div class="about-media-secondary">
								<img src="{{ asset('assets/front/8thniqjewells/assets/img/bestseller/bangles-2.jpg') }}"
									alt="Handcrafted Jadau Bangles">
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Heritage Numbers Band -->
		<section class="about-stats-band">
			<div class="container">
				<div class="about-stats-grid">
					<div class="about-stat-item">
						<h3 class="about-counter" data-target="14000" data-suffix="+">14,000+</h3>
						<p>Handcrafted Designs</p>
					</div>
					<div class="about-stat-item">
						<h3 class="about-counter" data-target="100" data-suffix="%">100%</h3>
						<p>Pure Silver Jadau Craft</p>
					</div>
					<div class="about-stat-item">
						<h3 class="about-counter" data-target="50" data-suffix="%">50%</h3>
						<p>Lifetime Buyback Promise</p>
					</div>
					<div class="about-stat-item">
						<h3 class="about-counter" data-target="100" data-suffix="%">100%</h3>
						<p>Bespoke Bridal &amp; Custom Styling</p>
					</div>
				</div>
			</div>
		</section>

		<!-- Our Journey Section -->
		<section class="about-journey-section">
			<div class="container">
				<div class="heading text-center about-craft-heading">
					<span class="about-section-eyebrow">Our Evolution</span>
					<h2 class="heading-title">Our Journey</h2>
					<p class="about-craft-lead">From sketching traditional royal motifs to crafting versatile Jadau silver
						heirlooms worn across milestones and celebrations.</p>
				</div>

				<div class="about-journey-grid">
					<div class="about-journey-step">
						<div class="about-journey-node">
							<i class="fa-solid fa-crown"></i>
						</div>
						<div class="about-journey-pill">01 · Heritage Roots</div>
						<div class="about-journey-box">
							<p>Born from deep reverence for Rajasthani Jadau and royal Mughal ornament silhouettes meant to
								outlive passing trends.</p>
						</div>
					</div>
					<div class="about-journey-step">
						<div class="about-journey-node">
							<i class="fa-regular fa-gem"></i>
						</div>
						<div class="about-journey-pill">02 · Jaipur Atelier</div>
						<div class="about-journey-box">
							<p>Partnering with generational karigars skilled in hand-carved 925 silver frameworks and kiln-fired
								glass Meenakari.</p>
						</div>
					</div>
					<div class="about-journey-step">
						<div class="about-journey-node">
							<i class="fa-solid fa-wand-magic-sparkles"></i>
						</div>
						<div class="about-journey-pill">03 · Wearable Silver</div>
						<div class="about-journey-box">
							<p>Reimagining grand bridal statements into balanced, comfortable jewellery crafted for modern
								brides and celebrations.</p>
						</div>
					</div>
					<div class="about-journey-step">
						<div class="about-journey-node">
							<i class="fa-solid fa-award"></i>
						</div>
						<div class="about-journey-pill">04 · Lifelong Bond</div>
						<div class="about-journey-box">
							<p>Backed by bespoke customisation, lifetime repolishing, and our signature 50% buyback promise for
								enduring trust.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Art of Craftsmanship Pillars -->
		<section class="about-craft-section">
			<div class="container">
				<div class="heading text-center about-craft-heading">
					<span class="about-section-eyebrow">What Defines Us</span>
					<h2 class="heading-title">Four Pillars of Craftsmanship</h2>
					<p class="about-craft-lead">Every ornament undergoes meticulous sketching, silver forging, stone setting,
						and hand-enameling before reaching your jewel box.</p>
				</div>

				<div class="about-craft-grid">
					<article class="about-craft-card">
						<div class="about-craft-thumb">
							<img src="{{ asset('assets/front/8thniqjewells/assets/img/follow/1.png') }}"
								alt="Master Jadau Precision">
						</div>
						<div class="about-craft-body">
							<h3>Master Jadau Precision</h3>
							<p>Hand-set polki and kundan motifs anchored smoothly into artisan-crafted silver frames with
								heirloom-grade durability.</p>
						</div>
					</article>

					<article class="about-craft-card">
						<div class="about-craft-thumb">
							<img src="{{ asset('assets/front/8thniqjewells/assets/img/follow/6.png') }}"
								alt="Authentic Glass Meenakari">
						</div>
						<div class="about-craft-body">
							<h3>Authentic Glass Meenakari</h3>
							<p>Vibrant emerald, ruby, and royal blue glass enameling hand-painted and fired to add luminous
								depth on both front and reverse.</p>
						</div>
					</article>

					<article class="about-craft-card">
						<div class="about-craft-thumb">
							<img src="{{ asset('assets/front/8thniqjewells/assets/img/bestseller/earings-3.jpg') }}"
								alt="Wearable Modern Elegance">
						</div>
						<div class="about-craft-body">
							<h3>Wearable Modern Elegance</h3>
							<p>Engineered for comfort and versatility so wedding and festive statement pieces are worn often
								rather than locked away.</p>
						</div>
					</article>

					<article class="about-craft-card">
						<div class="about-craft-thumb">
							<img src="{{ asset('assets/front/8thniqjewells/assets/img/bestseller/bangles-2.jpg') }}"
								alt="Bespoke Bridal Customisation">
						</div>
						<div class="about-craft-body">
							<h3>Bespoke Customisation</h3>
							<p>Personalised hues, custom motifs, and lifetime repolishing tailored effortlessly to match every
								bridal and festive look.</p>
						</div>
					</article>
				</div>
			</div>
		</section>

		<!-- Bespoke Consultation CTA -->
		<section class="about-cta-section">
			<div class="container">
				<div class="about-cta-box">
					<div class="about-cta-content">
						<span class="about-section-eyebrow">Private Bridal &amp; Custom Experience</span>
						<h2>Experience 8thniq in Person or Virtually</h2>
						<p>Whether you are curating your bridal trousseau or commissioning a bespoke custom heirloom, our
							jewellery specialists guide you through every stone, colour, and finish.</p>
						<div class="about-cta-actions">
							<a class="about-btn-primary" href="https://wa.me/919929095686" target="_blank" rel="noopener">Book
								Private Consultation <i class="fa-solid fa-arrow-right"></i></a>
							<a class="about-btn-secondary" href="{{ url('/') }}">Explore Collections <i
									class="fa-solid fa-arrow-right"></i></a>
						</div>
					</div>
					<div class="about-cta-media">
						<img src="{{ asset('assets/front/8thniqjewells/assets/img/follow/5.png') }}"
							alt="8thniq Bespoke Bangles">
					</div>
				</div>
			</div>
		</section>

		<!-- Testimonials Section -->
		@if(!empty($testimonials) && $testimonials->count() > 0)
			<div class="testimonial-area about-clean-testimonials padding_tb">
				<div class="container">
					<div class="heading text-center">
						<h2 class="heading-title">Testimonials</h2>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="testimonial-carousel-active slick-dot-style">
								@foreach($testimonials as $testimonial)
											<?php $testimonial_image_url = asset('uploads/testimonials/' . $testimonial->image); ?>
											<div class="testimonial-item text-center">
												<div class="testimonial-border">
													<div class="testimonial-content">
														<p>
															<?php
									$string = substr($testimonial->description, 0, 300);
									$spacePos = strrpos($string, " ");
									echo trim($spacePos !== false ? substr($string, 0, $spacePos) : $string);
															?>
														</p>
													</div>
													<div class="testimonial-thumb">
														<img src="{{ $testimonial_image_url }}" alt="{{ $testimonial->name }}" />
														<div class="user-details">
															<h3><a href="javascript:void(0);">{{ $testimonial->name }}</a></h3>
															<i class="fa fa-star fill"></i>
															<i class="fa fa-star fill"></i>
															<i class="fa fa-star fill"></i>
															<i class="fa fa-star fill"></i>
															<i class="fa fa-star"></i>
														</div>
													</div>
												</div>
											</div>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		@endif
	@else
		<!-- Standard Dynamic CMS Page -->
		<section class="about-hero-banner about-hero-compact">
			<div class="container">
				<div class="about-hero-inner">
					<nav class="about-breadcrumb" aria-label="breadcrumb">
						<a href="{{ url('/') }}">Home</a>
						<span>/</span>
						<span>{{ $page->title }}</span>
					</nav>
					<h1 class="about-hero-title">{{ $page->title }}</h1>
				</div>
			</div>
		</section>

		<section class="about-story-section">
			<div class="container">
				<div class="about-story-grid">
					<aside class="about-nav-card">
						<span class="about-nav-label">Quick Links</span>
						<ul class="about-nav-list">
							@foreach ($relatedSubcategories as $relatedSubcategorie)
								<li class="{{ $activeSlug === ($relatedSubcategorie->slug ?? '') ? 'is-active' : '' }}">
									<a href="{{ route('page.details', $relatedSubcategorie->slug ?? '#') }}">
										<span>{{ $relatedSubcategorie->title }}</span>
									</a>
								</li>
							@endforeach
						</ul>
					</aside>

					<div class="about-story-card">
						<h2 class="heading-title text-black">{{ $page->title }}</h2>
						<div class="about-story-copy policy-page-copy">
							{!! $page->description !!}
						</div>
					</div>
				</div>
			</div>
		</section>
	@endif

@endsection