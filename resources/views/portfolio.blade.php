<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $profile['name'] }} — {{ $profile['role'] }} Portfolio</title>
        <meta name="description" content="Portfolio of {{ $profile['name'] }}, {{ $profile['role'] }} — {{ $profile['tagline'] }}">

        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#FAFAF8] text-slate-900 antialiased selection:bg-teal-200 selection:text-slate-900 dark:bg-slate-950 dark:text-slate-100 dark:selection:bg-teal-500/30 dark:selection:text-teal-200">
        {{-- Top Navigation --}}
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-[#FAFAF8]/85 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/85">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a href="#top" class="flex items-center gap-3 group">
                    <img
                        src="{{ $profile['photo'] }}"
                        alt="{{ $profile['name'] }}"
                        class="h-9 w-9 rounded-full object-cover object-top ring-2 ring-teal-500/40 transition group-hover:ring-teal-500"
                    >
                    <div>
                        <span class="block text-sm font-bold tracking-tight text-slate-900 dark:text-white">{{ $profile['name'] }}</span>
                        <span class="block font-mono text-[11px] text-slate-500 dark:text-slate-400">{{ $profile['role'] }}</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 dark:text-slate-300 md:flex">
                    <a href="#about" class="transition hover:text-teal-600 dark:hover:text-teal-400">About</a>
                    <a href="#skills" class="transition hover:text-teal-600 dark:hover:text-teal-400">Skills</a>
                    <a href="#projects" class="transition hover:text-teal-600 dark:hover:text-teal-400">Projects</a>
                    <a href="#experience" class="transition hover:text-teal-600 dark:hover:text-teal-400">Experience</a>
                    <a href="#education" class="transition hover:text-teal-600 dark:hover:text-teal-400">Education</a>
                    <a href="#contact" class="rounded-full bg-slate-900 px-4 py-2 text-white transition hover:bg-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">Contact Me</a>
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        id="theme-toggle"
                        type="button"
                        aria-label="Toggle dark mode"
                        aria-pressed="false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 transition hover:border-teal-500/50 hover:text-teal-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:text-teal-400"
                    >
                        <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                        </svg>
                        <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05L5.636 5.636m12.728 0l-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </button>

                    <button
                        id="mobile-menu-button"
                        type="button"
                        aria-label="Open navigation menu"
                        aria-expanded="false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 md:hidden dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="hidden border-t border-slate-200 bg-[#FAFAF8] px-4 py-4 md:hidden dark:border-slate-800 dark:bg-slate-950">
                <div class="flex flex-col gap-3 text-sm font-medium text-slate-700 dark:text-slate-300">
                    <a href="#about" class="py-1.5">About</a>
                    <a href="#skills" class="py-1.5">Skills</a>
                    <a href="#projects" class="py-1.5">Projects</a>
                    <a href="#experience" class="py-1.5">Experience</a>
                    <a href="#education" class="py-1.5">Education</a>
                    <a href="#contact" class="mt-1 inline-flex justify-center rounded-full bg-slate-900 px-4 py-2 text-white dark:bg-teal-500 dark:text-slate-950">Contact Me</a>
                </div>
            </div>
        </header>

        <main id="top">
            {{-- Hero Section --}}
            <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-slate-800/70">
                <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_right,rgba(20,184,166,0.12),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(15,23,42,0.06),transparent_45%)] dark:bg-[radial-gradient(circle_at_top_right,rgba(20,184,166,0.15),transparent_45%)]"></div>

                <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 md:py-24 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-7">
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-teal-600/20 bg-teal-50 px-3.5 py-1.5 text-xs font-semibold text-teal-800 dark:border-teal-400/25 dark:bg-teal-950/60 dark:text-teal-300">
                            <span class="h-2 w-2 rounded-full bg-teal-500 animate-pulse"></span>
                            {{ $profile['availability'] }}
                        </div>

                        <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                            Hi, I'm <span class="text-teal-600 dark:text-teal-400">{{ $profile['name'] }}</span>.
                        </h1>

                        <p class="mt-4 text-lg font-semibold text-slate-700 sm:text-xl dark:text-slate-200">
                            {{ $profile['role'] }} &middot; {{ $profile['tagline'] }}
                        </p>

                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 dark:text-slate-400">
                            {{ $profile['bio'] }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="#projects" class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-teal-600 dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                                View My Projects
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                            <a href="#contact" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-800 transition hover:border-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-teal-400">
                                Get in Touch
                            </a>
                        </div>

                        <dl class="mt-12 grid grid-cols-2 gap-4 border-t border-slate-200 pt-8 sm:grid-cols-4 dark:border-slate-800">
                            @foreach ($stats as $stat)
                                <div>
                                    <dt class="font-mono text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</dt>
                                    <dd class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $stat['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="lg:col-span-5 flex justify-center lg:justify-end">
                        <div class="relative w-full max-w-sm">
                            <div class="absolute -inset-3 -z-10 rounded-3xl bg-gradient-to-tr from-teal-500/20 via-sky-500/10 to-transparent blur-xl"></div>
                            <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-3 shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900">
                                <div class="overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800">
                                    <img
                                        src="{{ $profile['photo'] }}"
                                        alt="Portrait of {{ $profile['name'] }}"
                                        class="aspect-[4/4.3] w-full object-cover object-top"
                                    >
                                </div>
                                <div class="mt-3 flex items-center justify-between px-2 pb-1">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $profile['name'] }}</p>
                                        <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $profile['role'] }}</p>
                                    </div>
                                    <span class="rounded-full bg-teal-50 px-2.5 py-1 font-mono text-[11px] font-medium text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                        BSIT '27
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- About Section --}}
            <section id="about" class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                    <div class="lg:col-span-4">
                        <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">01 / About Me</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Building practical software with clean design.</h2>
                    </div>
                    <div class="lg:col-span-8 space-y-5 text-base leading-relaxed text-slate-600 dark:text-slate-300">
                        <p>
                            As a 4th Year BSIT student, I have built a solid foundation in C#, PHP, MySQL, and CSS through academic projects like the eTAP Timekeeping &amp; Payroll System and the DSSC IARO Website. I also use Make.com, Google Docs, and Gmail to organize workflows and documentation.
                        </p>
                        <p>
                            Beyond academics, my experience as a Brand Manager for a jewelry brand and as a self-employed Premium Account Seller has strengthened my communication, customer support, and digital operations skills—preparing me to learn quickly and contribute in a part-time, full-time, or entry-level role.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Skills Section --}}
            <section id="skills" class="border-y border-slate-200/70 bg-white/70 py-20 dark:border-slate-800/70 dark:bg-slate-900/40">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">02 / Technical Skills</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Tools &amp; technologies I work with</h2>
                    </div>

                    <div class="mt-10 grid gap-6 md:grid-cols-3">
                        @foreach ($skillGroups as $group)
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-teal-500/40 dark:border-slate-800 dark:bg-slate-900">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $group['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $group['description'] }}</p>
                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach ($group['skills'] as $skill)
                                        <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 font-mono text-xs font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Projects Section --}}
            <section id="projects" class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">03 / Featured Projects</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Academic &amp; personal builds</h2>
                    </div>

                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects by category">
                        <button type="button" data-project-filter="all" aria-pressed="true" class="rounded-full bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white transition dark:bg-teal-500 dark:text-slate-950">All</button>
                        <button type="button" data-project-filter="system" aria-pressed="false" class="rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-teal-500/40 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">Systems</button>
                        <button type="button" data-project-filter="web" aria-pressed="false" class="rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-teal-500/40 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">Web Apps</button>
                    </div>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    @foreach ($projects as $project)
                        <article
                            data-project-category="{{ $project['category'] }}"
                            class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-teal-500/50 dark:border-slate-800 dark:bg-slate-900"
                        >
                            <div>
                                @if (!empty($project['image']))
                                    <div class="mb-5 overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100 dark:border-slate-800 dark:bg-slate-800">
                                        <img
                                            src="{{ $project['image'] }}"
                                            alt="{{ $project['title'] }} preview"
                                            class="aspect-video w-full object-cover object-top transition duration-300 hover:scale-[1.02]"
                                        >
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-teal-50 px-3 py-1 font-mono text-[11px] font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                        {{ $project['categoryLabel'] }}
                                    </span>
                                    <span class="font-mono text-xs text-slate-400">{{ $project['year'] }}</span>
                                </div>
                                <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">{{ $project['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $project['summary'] }}</p>

                                <ul class="mt-4 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                                    @foreach ($project['highlights'] as $highlight)
                                        <li class="flex items-center gap-2">
                                            <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>
                                            {{ $highlight }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                                @foreach ($project['stack'] as $tech)
                                    <span class="rounded-md bg-slate-100 px-2.5 py-1 font-mono text-[11px] font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Work Experience Section --}}
            <section id="experience" class="border-y border-slate-200/70 bg-white/70 py-20 dark:border-slate-800/70 dark:bg-slate-900/40">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">04 / Work Experience</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Hands-on roles &amp; leadership</h2>

                    <div class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($experience as $job)
                            <article class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:border-teal-500/40 dark:border-slate-800 dark:bg-slate-900">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="rounded-full bg-teal-50 px-3 py-1 font-mono text-[11px] font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                            {{ $job['company'] }}
                                        </span>
                                        <span class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $job['period'] }}</span>
                                    </div>
                                    <h3 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">{{ $job['role'] }}</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $job['summary'] }}</p>
                                    <ul class="mt-4 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                                        @foreach ($job['highlights'] as $highlight)
                                            <li class="flex items-center gap-2">
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-teal-500"></span>
                                                {{ $highlight }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Education Section --}}
            <section id="education" class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">05 / Education</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Academic background</h2>

                    <div class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($education as $item)
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                                <span class="font-mono text-xs font-medium text-teal-600 dark:text-teal-400">{{ $item['period'] }}</span>
                                <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">{{ $item['degree'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $item['details'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Contact Section --}}
            <section id="contact" class="border-t border-slate-200/70 bg-white/70 py-20 dark:border-slate-800/70 dark:bg-slate-900/40">
                <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="font-mono text-xs font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400">06 / Contact</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Let's connect</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                            Looking for a motivated 4th Year BSIT student for a part-time, full-time, or entry-level role? Feel free to send a message using the form or reach out directly.
                        </p>

                        <div class="mt-8 space-y-4 text-sm">
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-950 dark:text-teal-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-mono text-[11px] uppercase text-slate-400">Email</p>
                                    <a href="mailto:{{ $profile['email'] }}" class="font-semibold text-slate-900 hover:text-teal-600 dark:text-white dark:hover:text-teal-400">{{ $profile['email'] }}</a>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-950 dark:text-teal-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-mono text-[11px] uppercase text-slate-400">WhatsApp</p>
                                    <a href="{{ $profile['whatsappUrl'] }}" target="_blank" rel="noopener" class="font-semibold text-slate-900 hover:text-teal-600 dark:text-white dark:hover:text-teal-400">{{ $profile['whatsapp'] }}</a>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-950 dark:text-teal-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z" />
                                        <circle cx="4" cy="4" r="2" stroke="none" fill="currentColor" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-mono text-[11px] uppercase text-slate-400">LinkedIn</p>
                                    <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener" class="font-semibold text-slate-900 hover:text-teal-600 dark:text-white dark:hover:text-teal-400">Abegail Delicano</a>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50 text-teal-600 dark:bg-teal-950 dark:text-teal-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-mono text-[11px] uppercase text-slate-400">Location</p>
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $profile['location'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                            @if (session('contact_sent'))
                                <div class="mb-6 rounded-xl border border-teal-500/30 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800 dark:bg-teal-950/60 dark:text-teal-300">
                                    {{ session('contact_sent') }}
                                </div>
                            @endif

                            <div id="static-contact-status" class="mb-6 hidden rounded-xl border border-teal-500/30 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800 dark:bg-teal-950/60 dark:text-teal-300"></div>

                            <form
                                id="portfolio-contact-form"
                                method="POST"
                                action="{{ !empty($isStatic) ? '#' : route('portfolio.contact') }}"
                                data-static-contact="{{ !empty($isStatic) ? 'true' : 'false' }}"
                                data-webhook-url="{{ $webhookUrl ?? '' }}"
                                data-contact-email="{{ $profile['email'] }}"
                                class="space-y-5"
                            >
                                @csrf
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Your Name</label>
                                        <input
                                            id="name"
                                            name="name"
                                            type="text"
                                            value="{{ old('name') }}"
                                            required
                                            class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:bg-slate-900"
                                            placeholder="Juan Dela Cruz"
                                        >
                                        @error('name')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Email Address</label>
                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email') }}"
                                            required
                                            class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:bg-slate-900"
                                            placeholder="you@example.com"
                                        >
                                        @error('email')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Subject</label>
                                    <input
                                        id="subject"
                                        name="subject"
                                        type="text"
                                        value="{{ old('subject') }}"
                                        required
                                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:bg-slate-900"
                                        placeholder="Part-Time / Full-Time / Entry-Level Opportunity"
                                    >
                                    @error('subject')
                                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">Message</label>
                                    <textarea
                                        id="message"
                                        name="message"
                                        rows="4"
                                        required
                                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:focus:bg-slate-900"
                                        placeholder="Write your message here..."
                                    >{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-teal-600 sm:w-auto dark:bg-teal-500 dark:text-slate-950 dark:hover:bg-teal-400">
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200/80 py-8 text-center text-xs text-slate-500 dark:border-slate-800/80 dark:text-slate-400">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} {{ $profile['name'] }}. 4th Year BSIT Student Portfolio.</p>
                <div class="flex items-center gap-5 font-medium">
                    <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener" class="hover:text-teal-600 dark:hover:text-teal-400">LinkedIn</a>
                    <a href="{{ $profile['whatsappUrl'] }}" target="_blank" rel="noopener" class="hover:text-teal-600 dark:hover:text-teal-400">WhatsApp</a>
                    <a href="mailto:{{ $profile['email'] }}" class="hover:text-teal-600 dark:hover:text-teal-400">Email</a>
                </div>
            </div>
        </footer>
    </body>
</html>
