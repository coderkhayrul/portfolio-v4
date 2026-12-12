    <!-- =====================================================
         05 PROJECTS
    ====================================================== -->
    <section id="projects">
      <div class="container">
        <div class="row align-items-end mb-4 g-3">
          <div class="col-lg-6">
            <div class="sec-label reveal">05 &mdash; Projects</div>
            <h2 class="sec-title reveal d1">Selected work</h2>
            <p class="sec-sub mt-3 reveal d2">A few things I've designed, built and shipped.</p>
          </div>
          <div class="col-lg-6 reveal d2">
            <div class="filter-bar justify-content-lg-end">
              <button class="filter-btn active" type="button" data-filter="all">All</button>
              <button class="filter-btn" type="button" data-filter="ecommerce">E-Commerce</button>
              <button class="filter-btn" type="button" data-filter="app">Custom App</button>
              <button class="filter-btn" type="button" data-filter="web">Website</button>
            </div>
          </div>
        </div>

        <!-- Flagship -->
        <div class="card-c flagship mb-4 reveal">
          <div class="row g-0">
            <div class="col-lg-6">
              <div class="flagship-body">
                <span class="chip star mb-3"><i class="fa-solid fa-star"></i> Flagship Project</span>
                <h3 class="fw-bold mb-2" style="letter-spacing:-.02em">Multi-Vendor E-Commerce Platform</h3>
                <p class="text-muted-c">A complete marketplace where multiple sellers manage their own stores, products and orders from a single platform.</p>
                <ul class="my-4">
                  <li><i class="fa-solid fa-check"></i>Vendor dashboard with commission &amp; payout system</li>
                  <li><i class="fa-solid fa-check"></i>Payment gateway &amp; courier API integration</li>
                  <li><i class="fa-solid fa-check"></i>Inventory, coupons, reports &amp; role permissions</li>
                </ul>
                <div class="d-flex flex-wrap gap-2 mb-4"><span class="chip">Laravel</span><span class="chip">MySQL</span><span class="chip">Vue.js</span><span class="chip">Bootstrap</span><span class="chip">Redis</span></div>
                <div class="d-flex flex-wrap gap-3">
                  <a href="{{ route('projects.show', 'multi-vendor-marketplace') }}" class="btn btn-accent">Case Study <i class="fa-solid fa-arrow-right ms-1"></i></a>
                  <a href="{{ route('projects.show', 'multi-vendor-marketplace') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Live Demo</a>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="thumb lg t-lime">
                <img src="{{ asset('assets/frontend/img/projects/multi-vendor-marketplace.svg') }}" alt="Multi-Vendor" loading="lazy">
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4" id="projectGrid">
          <div class="col-md-6 col-lg-4 project-item reveal" data-cat="app">
            <div class="card-c card-lift project-card">
              <div class="thumb t-sky">
                <img src="{{ asset('assets/frontend/img/projects/inventory-pos.svg') }}" alt="Inventory &amp; POS System" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// custom app</span>
                <h5>Inventory &amp; POS System</h5>
                <p>Point-of-sale with stock control, purchase, sales, customer ledger and detailed reporting.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">jQuery</span><span class="chip">Ajax</span></div>
                <a href="{{ route('projects.show', 'inventory-pos-system') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 project-item reveal d1" data-cat="ecommerce">
            <div class="card-c card-lift project-card">
              <div class="thumb t-rose">
                <img src="{{ asset('assets/frontend/img/projects/fashion-store.svg') }}" alt="Fashion Online Store" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// e-commerce</span>
                <h5>Fashion Online Store</h5>
                <p>Mobile-first shop with product variants, cart, checkout, payment gateway and order tracking.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">Tailwind</span><span class="chip">MySQL</span></div>
                <a href="{{ route('projects.show', 'fashion-online-store') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 project-item reveal d2" data-cat="app">
            <div class="card-c card-lift project-card">
              <div class="thumb t-violet">
                <img src="{{ asset('assets/frontend/img/projects/erp-dashboard.svg') }}" alt="Business ERP Dashboard" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// custom app</span>
                <h5>Business ERP Dashboard</h5>
                <p>HR, accounts, payroll and CRM modules in one dashboard with role-based access control.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">Vue.js</span><span class="chip">API</span></div>
                <a href="{{ route('projects.show', 'business-erp-dashboard') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 project-item reveal" data-cat="web">
            <div class="card-c card-lift project-card">
              <div class="thumb t-amber">
                <img src="{{ asset('assets/frontend/img/projects/corporate-website.svg') }}" alt="Corporate Company Website" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// website</span>
                <h5>Corporate Company Website</h5>
                <p>SEO-friendly corporate site with CMS, blog, career module and multi-language support.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">Bootstrap</span></div>
                <a href="{{ route('projects.show', 'corporate-company-website') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 project-item reveal d1" data-cat="ecommerce">
            <div class="card-c card-lift project-card">
              <div class="thumb t-lime">
                <img src="{{ asset('assets/frontend/img/projects/grocery-delivery.svg') }}" alt="Grocery Delivery App" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// e-commerce</span>
                <h5>Grocery Delivery App</h5>
                <p>Online grocery with delivery zones, time slots, wallet and courier tracking integration.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">REST API</span></div>
                <a href="{{ route('projects.show', 'grocery-delivery-platform') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 project-item reveal d2" data-cat="web">
            <div class="card-c card-lift project-card">
              <div class="thumb t-sky">
                <img src="{{ asset('assets/frontend/img/projects/lms-portal.svg') }}" alt="Education &amp; LMS Portal" loading="lazy">
              </div>
              <div class="project-body">
                <span class="project-cat">// website</span>
                <h5>Education &amp; LMS Portal</h5>
                <p>Course management, student enrolment, online exams and certificate generation.</p>
                <div class="d-flex flex-wrap gap-2 mb-3"><span class="chip">Laravel</span><span class="chip">jQuery</span></div>
                <a href="{{ route('projects.show', 'education-lms-portal') }}" class="link-arrow">View details <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-5 reveal">
          <a href="{{ route('projects.index') }}" class="btn btn-ghost">View all projects <i class="fa-solid fa-arrow-right ms-2"></i></a>
        </div>
      </div>
    </section>
