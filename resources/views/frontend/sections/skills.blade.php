@php
  $groupedSkills = $skills->groupBy('group');
  $topMeters = $skills
    ->sortByDesc(fn ($s) => ($s->is_primary ? 1000 : 0) + (int) $s->proficiency)
    ->take(5)
    ->values();
@endphp
    <!-- =====================================================
         03 TOOLKIT / SKILLS
    ====================================================== -->
    <section id="skills">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-5">
            <div class="sec-label reveal">03 &mdash; Toolkit</div>
            <h2 class="sec-title reveal d1">{{ $page?->content_json['skills_heading'] ?? 'Skills & technologies' }}</h2>
            <p class="sec-sub mt-3 mb-5 reveal d2">The stack I use every day to design, build and ship. <span class="text-accent">&#9733;</span> marks my primary stack.</p>

            <div class="reveal d2">
              @foreach ($topMeters as $meterSkill)
                <div class="meter">
                  <div class="meter-head">
                    <span>{{ $meterSkill->name }}</span>
                    <span>{{ $meterSkill->proficiency }}%</span>
                  </div>
                  <div class="meter-bar"><div data-width="{{ $meterSkill->proficiency }}"></div></div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="col-lg-7 reveal d1">
            <div class="terminal">
              <div class="terminal-bar"><span class="r"></span><span class="y"></span><span class="g"></span><small>~/khayrul &mdash; zsh</small></div>
              <div class="terminal-body">
                <div class="prompt"><b>khayrul@dev</b>:~$ whoami --skills</div>

                @foreach (['frontend', 'backend', 'server'] as $group)
                  @if ($groupedSkills->has($group))
                    <div class="skill-group">
                      <h3 class="h6">{{ $group }}</h3>
                      @foreach ($groupedSkills->get($group) as $skill)
                        <span class="skill-tag {{ $skill->is_primary ? 'primary' : '' }}">
                          <i class="{{ $skill->icon_class ?: 'fa-solid fa-code' }}" style="color:{{ $skill->icon_color ?: 'var(--accent-ink)' }}"></i>{{ $skill->name }}
                        </span>
                      @endforeach
                    </div>
                  @endif
                @endforeach

                <div class="prompt mt-3"><b>khayrul@dev</b>:~$ <span class="caret" style="display:inline-block;width:8px;height:1em;background:var(--accent);vertical-align:-2px;animation:blink 1s steps(1) infinite"></span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
