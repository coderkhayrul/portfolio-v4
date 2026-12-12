@php
  $heroRoles = $page?->content_json['hero_roles'] ?? ['Team Lead', 'Laravel Engineer', 'Software Architect', 'E-Commerce Expert', 'Full-Stack Developer'];
  $availability = $settings['availability_text'] ?? 'Available for projects · Remote · Dhaka, GMT+6';
  $yearsExp = $settings['years_experience'] ?? '5+';
  $githubUrl = $settings['github_url'] ?? 'https://github.com/coderkhayrul';
  $linkedinUrl = $settings['linkedin_url'] ?? 'https://linkedin.com/in/coderkhayrul';
  $facebookUrl = $settings['facebook_url'] ?? 'https://facebook.com/coderkhayrul';
  $contactEmail = $settings['contact_email'] ?? 'hello@khayrul.dev';
@endphp
    <!-- =====================================================
         HERO
    ====================================================== -->
    <section class="hero" id="home">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-7">
            <div class="reveal">
              <span class="status-pill"><span class="pulse"></span> {{ $availability }}</span>
            </div>
            <h1 class="hero-name reveal d1">Khayrul<br>Islam <span class="outline">Shanto</span><span class="dot">.</span></h1>
            <div class="hero-role reveal d2"><span class="text-accent">&rsaquo;</span> <span id="typed" data-roles='@json($heroRoles)'></span><span class="caret"></span></div>
            <p class="hero-text reveal d2">
              I design and build fast, secure and scalable web applications with <strong style="color:var(--text)">Laravel</strong> &mdash; from custom business software to high-converting e-commerce platforms. {{ $yearsExp }} years of turning complex ideas into clean, production-ready products.
            </p>
            <div class="d-flex flex-wrap gap-3 reveal d3">
              <a href="#projects" class="btn btn-accent"><i class="fa-solid fa-folder-open me-2"></i>View Projects</a>
              <a href="#contact" class="btn btn-ghost"><i class="fa-regular fa-paper-plane me-2"></i>Get In Touch</a>
            </div>
            <div class="d-flex align-items-center gap-4 mt-5 reveal d3">
              <div class="social">
                <a href="{{ $githubUrl }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="{{ $facebookUrl }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="mailto:{{ $contactEmail }}" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
              </div>
              <a href="#about" class="scroll-cue d-none d-md-inline-flex"><span class="mouse"></span> scroll</a>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="profile-wrap reveal d2">
              <div class="profile-card">
                <div class="avatar-frame">
                  <img src="{{ asset('assets/frontend/img/profile.svg') }}" alt="{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}">
                </div>
                <div class="profile-meta">
                  <div>
                    <h6>{{ $settings['owner_name'] ?? 'Khayrul Islam Shanto' }}</h6>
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

    <!-- Tech marquee -->
    <div class="marquee" aria-hidden="true">
      <div class="marquee-track">
        <span class="marquee-item"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i> Laravel</span>
        <span class="marquee-item"><i class="fa-brands fa-php" style="color:#777bb4"></i> PHP</span>
        <span class="marquee-item"><i class="fa-solid fa-database" style="color:#4479a1"></i> MySQL</span>
        <span class="marquee-item"><i class="fa-brands fa-vuejs" style="color:#42b883"></i> Vue.js</span>
        <span class="marquee-item"><i class="fa-brands fa-bootstrap" style="color:#7952b3"></i> Bootstrap</span>
        <span class="marquee-item"><i class="fa-solid fa-wind" style="color:#38bdf8"></i> Tailwind CSS</span>
        <span class="marquee-item"><i class="fa-brands fa-js" style="color:#f7df1e"></i> JavaScript</span>
        <span class="marquee-item"><i class="fa-brands fa-ubuntu" style="color:#e95420"></i> Ubuntu</span>
        <span class="marquee-item"><i class="fa-brands fa-cloudflare" style="color:#f38020"></i> Cloudflare</span>
        <span class="marquee-item"><i class="fa-brands fa-digital-ocean" style="color:#0080ff"></i> DigitalOcean</span>
        <span class="marquee-item"><i class="fa-brands fa-aws" style="color:#ff9900"></i> AWS</span>
        <span class="marquee-item"><i class="fa-brands fa-laravel" style="color:#ff2d20"></i> Laravel</span>
        <span class="marquee-item"><i class="fa-brands fa-php" style="color:#777bb4"></i> PHP</span>
        <span class="marquee-item"><i class="fa-solid fa-database" style="color:#4479a1"></i> MySQL</span>
        <span class="marquee-item"><i class="fa-brands fa-vuejs" style="color:#42b883"></i> Vue.js</span>
        <span class="marquee-item"><i class="fa-brands fa-bootstrap" style="color:#7952b3"></i> Bootstrap</span>
        <span class="marquee-item"><i class="fa-solid fa-wind" style="color:#38bdf8"></i> Tailwind CSS</span>
        <span class="marquee-item"><i class="fa-brands fa-js" style="color:#f7df1e"></i> JavaScript</span>
        <span class="marquee-item"><i class="fa-brands fa-ubuntu" style="color:#e95420"></i> Ubuntu</span>
        <span class="marquee-item"><i class="fa-brands fa-cloudflare" style="color:#f38020"></i> Cloudflare</span>
        <span class="marquee-item"><i class="fa-brands fa-digital-ocean" style="color:#0080ff"></i> DigitalOcean</span>
        <span class="marquee-item"><i class="fa-brands fa-aws" style="color:#ff9900"></i> AWS</span>
      </div>
    </div>
