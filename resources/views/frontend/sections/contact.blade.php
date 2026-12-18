@php
  $contactEmail = $settings['contact_email'] ?? 'hello@khayrul.dev';
  $contactPhone = $settings['contact_phone'] ?? '01835-061968';
  $whatsappDigits = preg_replace('/\D+/', '', (string) ($settings['whatsapp_number'] ?? '8801835061968'));
  $location = $settings['location'] ?? 'Araihazar, Dhaka, Bangladesh';
@endphp
    <!-- =====================================================
         09 CONTACT
    ====================================================== -->
    <section id="contact">
      <div class="container">
        <div class="card-c contact-box reveal">
          <div class="row g-5">
            <div class="col-lg-5">
              <div class="sec-label">09 &mdash; Contact</div>
              <h2 class="sec-title">{{ $page?->content_json['contact_heading'] ?? "Let's build something great together." }}</h2>
              <p class="text-muted-c mt-3 mb-4">{{ $page?->content_json['contact_sub'] ?? 'Have a project in mind or need a Laravel expert for your team? Send a message — I usually reply within 24 hours.' }}</p>

              <a href="mailto:{{ $contactEmail }}" class="contact-item"><i class="fa-solid fa-envelope"></i><div><small>Email</small><span>{{ $contactEmail }}</span></div></a>
              <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener" class="contact-item"><i class="fa-brands fa-whatsapp"></i><div><small>WhatsApp / Phone</small><span>{{ $contactPhone }}</span></div></a>
              <div class="contact-item"><i class="fa-solid fa-location-dot"></i><div><small>Location</small><span>{{ $location }} &middot; Remote worldwide</span></div></div>
            </div>

            <div class="col-lg-7">
              <form id="contactForm" data-action="{{ route('api.v1.contact.store') }}" novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="cName">Your name *</label>
                    <input type="text" class="form-control" id="cName" name="name" placeholder="John Doe" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="cEmail">Email address *</label>
                    <input type="email" class="form-control" id="cEmail" name="email" placeholder="john@company.com" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="cPhone">Phone / WhatsApp</label>
                    <input type="tel" class="form-control" id="cPhone" name="phone" placeholder="+880 …">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="cService">Service needed</label>
                    <select class="form-select" id="cService" name="service">
                      @forelse ($services as $service)
                        <option value="{{ $service->title }}">{{ $service->title }}</option>
                      @empty
                        <option>Web Designing</option>
                        <option>Web Development</option>
                        <option>Custom Application</option>
                        <option>E-Commerce</option>
                        <option>Server &amp; Deployment</option>
                      @endforelse
                      <option value="Other">Other</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label d-block">Estimated budget</label>
                    <div class="budget-pills">
                      <input type="radio" name="budget" id="b1" value="< $500" checked><label for="b1">&lt; $500</label>
                      <input type="radio" name="budget" id="b2" value="$500 – $2k"><label for="b2">$500 &ndash; $2k</label>
                      <input type="radio" name="budget" id="b3" value="$2k – $5k"><label for="b3">$2k &ndash; $5k</label>
                      <input type="radio" name="budget" id="b4" value="$5k+"><label for="b4">$5k+</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="cMsg">Project details *</label>
                    <textarea class="form-control" id="cMsg" name="message" rows="5" placeholder="Tell me about your project, goals and timeline…" required></textarea>
                  </div>
                  <!-- Honeypot (spam protection) -->
                  <div class="hp-field" aria-hidden="true">
                    <label for="hp_website_contact">Leave this field blank</label>
                    <input type="text" id="hp_website_contact" name="website" tabindex="-1" autocomplete="off">
                  </div>
                  <div class="col-12 d-flex flex-wrap align-items-center gap-3">
                    <button type="submit" class="btn btn-accent" id="sendBtn"><i class="fa-regular fa-paper-plane me-2"></i>Send Message</button>
                    <small class="text-muted-c mono">reply &lt; 24h</small>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- CTA band -->
        <div class="cta-band mt-5 reveal">
          <div class="row align-items-center g-4 position-relative" style="z-index:1">
            <div class="col-lg-8">
              <h2 class="mb-2">{{ $page?->content_json['cta_heading'] ?? 'Need a Laravel team lead for your next product?' }}</h2>
              <p class="mb-0">{{ $page?->content_json['cta_sub'] ?? "Freelance, contract or long-term collaboration — let's talk." }}</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="{{ Route::has('hire') ? route('hire') : 'mailto:'.$contactEmail }}" class="btn btn-dark"><i class="fa-solid fa-calendar-check me-2"></i>Book a Call</a>
            </div>
          </div>
        </div>
      </div>
    </section>
