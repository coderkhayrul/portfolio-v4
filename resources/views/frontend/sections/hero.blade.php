@php
  $heroRoles = $page?->content_json['hero_roles'] ?? ['Team Lead', 'Laravel Engineer', 'Software Architect', 'E-Commerce Expert', 'Full-Stack Developer'];
  $showAvailability = ($settings['show_availability'] ?? '1') !== '0';
  $availability = $settings['availability_text'] ?? 'Available for projects · Remote · Dhaka, GMT+6';
  $yearsExp = $settings['years_experience'] ?? '5+';
  $ownerName = $settings['owner_name'] ?? 'Khayrul Islam Shanto';
  $profileImg = !empty($settings['profile_photo']) ? $settings['profile_photo'] : 'assets/frontend/img/profile.svg';
  $githubUrl = $settings['github_url'] ?? 'https://github.com/coderkhayrul';
  $linkedinUrl = $settings['linkedin_url'] ?? 'https://linkedin.com/in/coderkhayrul';
  $facebookUrl = $settings['facebook_url'] ?? 'https://facebook.com/coderkhayrul';
  $contactEmail = $settings['contact_email'] ?? 'hello@khayrul.dev';
  $marqueeSkills = $skills->take(11);
@endphp
    <!-- =====================================================
         HERO
    ====================================================== -->
    <section class="hero" id="home">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-7">
            @if ($showAvailability)
              <div class="reveal">
                <span class="status-pill"><span class="pulse"></span> {{ $availability }}</span>
              </div>
            @endif
            <h1 class="hero-name reveal d1">Khayrul<br>Islam <span class="outline">Shanto</span><span class="dot">.</span></h1>
            <div class="hero-role reveal d2"><span class="text-accent">&rsaquo;</span> <span id="typed" data-roles='@json($heroRoles)'></span><span class="caret"></span></div>
            <p class="hero-text reveal d2">
              {{ $page?->content_json['hero_summary'] ?? ($settings['bio_short'] ?? "I design and build fast, secure and scalable web applications with Laravel — from custom business software to high-converting e-commerce platforms. {$yearsExp} years of turning complex ideas into clean, production-ready products.") }}
            </p>
            <div class="d-flex flex-wrap gap-3 reveal d3">
              <a href="#projects" class="btn btn-accent"><i class="fa-solid fa-folder-open me-2"></i>View Projects</a>
              <a href="{{ Route::has('contact') ? route('contact') : '#contact' }}" class="btn btn-ghost"><i class="fa-regular fa-paper-plane me-2"></i>Get In Touch</a>
            </div>
            <div class="d-flex align-items-center gap-4 mt-5 reveal d3">
              <div class="social">
                @if ($githubUrl)<a href="{{ $githubUrl }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>@endif
                @if ($linkedinUrl)<a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>@endif
                @if ($facebookUrl)<a href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
                <a href="mailto:{{ $contactEmail }}" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
              </div>
              <a href="#about" class="scroll-cue d-none d-md-inline-flex"><span class="mouse"></span> scroll</a>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="profile-wrap reveal d2">
              <div class="profile-card">
                <div class="avatar-frame">
                  <img src="{{ asset($profileImg) }}" alt="{{ $ownerName }}" width="400" height="440" fetchpriority="high" decoding="async">
                </div>
                <div class="profile-meta">
                  <div>
                    <p class="h6 mb-0">{{ $ownerName }}</p>
                    <small class="text-muted-c mono">{{ $settings['role_title'] ?? 'Team Lead · Web Engineer' }}</small>
                  </div>
                  <a href="#contact" class="icon-btn" aria-label="Contact"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                </div>
              </div>
              <div class="float-badge fb-1">
                <i class="fa-solid fa-award"></i>
                <div><b>{{ $yearsExp }} Years</b><small>Experience</small></div>
              </div>
              <div class="float-badge fb-2">
                <i class="fa-brands fa-laravel"></i>
                <div><b>Laravel</b><small>Expert</small></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Tech marquee (dynamic from Skills) -->
    @if ($marqueeSkills->isNotEmpty())
      <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
          @for ($pass = 0; $pass < 2; $pass++)
            @foreach ($marqueeSkills as $mSkill)
              <span class="marquee-item">
                <i class="{{ $mSkill->icon_class ?: 'fa-solid fa-code' }}" style="color:{{ $mSkill->icon_color ?: 'var(--accent-ink)' }}"></i> {{ $mSkill->name }}
              </span>
            @endforeach
          @endfor
        </div>
      </div>
    @endif
