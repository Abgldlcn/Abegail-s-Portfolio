<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $profile['name'] }} — Resume</title>
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        <style>
            @page {
                size: letter;
                margin: 0.45in 0.55in;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 0;
                background: #f1f5f9;
                color: #111827;
                font-family: Arial, Helvetica, sans-serif;
                font-size: 10.5pt;
                line-height: 1.4;
            }

            .toolbar {
                max-width: 8.5in;
                margin: 16px auto 0;
                padding: 0 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .toolbar a,
            .toolbar button {
                font-family: inherit;
                font-size: 13px;
                font-weight: 600;
                padding: 8px 16px;
                border-radius: 9999px;
                cursor: pointer;
                text-decoration: none;
            }

            .btn-back {
                background: #ffffff;
                color: #0f172a;
                border: 1px solid #cbd5e1;
            }

            .btn-print {
                background: #0f172a;
                color: #ffffff;
                border: 1px solid #0f172a;
            }

            .page {
                width: 8.5in;
                min-height: 11in;
                margin: 14px auto 32px;
                padding: 0.5in 0.6in;
                background: #ffffff;
                box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            }

            .header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 20px;
                margin-bottom: 14px;
            }

            .header-info {
                flex: 1;
            }

            .header h1 {
                margin: 0 0 8px;
                font-size: 24pt;
                font-weight: 700;
                letter-spacing: -0.02em;
                color: #000000;
            }

            .contact-line {
                margin: 0;
                font-size: 9pt;
                color: #1f2937;
                line-height: 1.45;
            }

            .contact-line a {
                color: #1f2937;
                text-decoration: none;
            }

            .photo {
                width: 78px;
                height: 78px;
                object-fit: cover;
                object-position: top;
                border: 1px solid #d1d5db;
                flex-shrink: 0;
            }

            section {
                margin-bottom: 13px;
            }

            .section-title {
                margin: 0 0 6px;
                padding-bottom: 3px;
                border-bottom: 1.25px solid #111827;
                font-size: 9pt;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #000000;
            }

            .summary-text {
                margin: 0;
                font-size: 9.8pt;
                color: #111827;
            }

            .entry {
                margin-bottom: 9px;
            }

            .entry:last-child {
                margin-bottom: 0;
            }

            .entry-row {
                display: flex;
                justify-content: space-between;
                align-items: baseline;
                gap: 12px;
            }

            .entry-org {
                font-weight: 700;
                font-size: 10pt;
                color: #000000;
            }

            .entry-date {
                font-size: 9.5pt;
                color: #1f2937;
                white-space: nowrap;
            }

            .entry-role {
                font-style: italic;
                font-size: 9.8pt;
                color: #111827;
                margin-bottom: 3px;
            }

            .bullets {
                margin: 2px 0 0 16px;
                padding: 0;
            }

            .bullets li {
                margin-bottom: 2px;
                font-size: 9.7pt;
            }

            .skills-text {
                margin: 0;
                font-size: 9.7pt;
                line-height: 1.45;
            }

            .cert-list {
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .cert-list li {
                font-size: 9.4pt;
                margin-bottom: 2.5px;
            }

            @media print {
                body {
                    background: #ffffff;
                }

                .toolbar {
                    display: none;
                }

                .page {
                    width: 100%;
                    min-height: auto;
                    margin: 0;
                    padding: 0;
                    box-shadow: none;
                }
            }
        </style>
    </head>
    <body>
        <div class="toolbar">
            <a href="{{ !empty($isStatic) ? './index.html' : route('portfolio') }}" class="btn-back">&larr; Back to Portfolio</a>
            <button type="button" onclick="window.print()" class="btn-print">Download / Print PDF</button>
        </div>

        <main class="page">
            <header class="header">
                <div class="header-info">
                    <h1>{{ $profile['name'] }}</h1>
                    <p class="contact-line">
                        {{ $profile['email'] }} &middot; {{ $profile['phone'] }} &middot; {{ $profile['location'] }}<br>
                        <a href="{{ $profile['linkedin'] }}">{{ $profile['linkedin'] }}</a> &middot; <a href="https://{{ $profile['website'] }}">{{ $profile['website'] }}</a>
                    </p>
                </div>
                <img src="{{ $profile['photo'] }}" alt="{{ $profile['name'] }}" class="photo">
            </header>

            <section>
                <h2 class="section-title">Summary</h2>
                <p class="summary-text">{{ $summary }}</p>
            </section>

            <section>
                <h2 class="section-title">Work Experience</h2>
                @foreach ($experience as $job)
                    <div class="entry">
                        <div class="entry-row">
                            <span class="entry-org">{{ $job['company'] }}</span>
                            <span class="entry-date">{{ $job['period'] }}</span>
                        </div>
                        <div class="entry-role">{{ $job['role'] }}</div>
                        <ul class="bullets">
                            @foreach ($job['bullets'] as $bullet)
                                <li>{{ $bullet }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </section>

            <section>
                <h2 class="section-title">Education</h2>
                <div class="entry">
                    <div class="entry-row">
                        <span class="entry-org">{{ $education['school'] }}</span>
                        <span class="entry-date">{{ $education['period'] }}</span>
                    </div>
                    <div class="entry-role">{{ $education['degree'] }}</div>
                </div>
            </section>

            <section>
                <h2 class="section-title">Skills</h2>
                <p class="skills-text">{{ implode(', ', $skills) }}</p>
            </section>

            <section>
                <h2 class="section-title">Certifications</h2>
                <ul class="cert-list">
                    @foreach ($certifications as $cert)
                        <li>{{ $cert }}</li>
                    @endforeach
                </ul>
            </section>

            <section>
                <h2 class="section-title">Projects</h2>
                <div class="entry">
                    <div class="entry-row">
                        <span class="entry-role" style="margin-bottom: 2px;">{{ $project['title'] }}</span>
                        <span class="entry-date">{{ $project['period'] }}</span>
                    </div>
                    <p class="summary-text">{{ $project['description'] }}</p>
                </div>
            </section>
        </main>
    </body>
</html>
