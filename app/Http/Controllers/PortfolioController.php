<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class PortfolioController extends Controller
{
    /**
     * Display Abegail Delicano's portfolio page.
     */
    public function index(): View
    {
        return view('portfolio', [
            'profile' => [
                'name' => 'Abegail Delicano',
                'role' => '4th Year BSIT Student',
                'tagline' => 'BSIT Senior • Foundational Web & Systems Development • Brand & Digital Sales Experience',
                'bio' => 'I am a 4th Year Bachelor of Science in Information Technology student with foundational knowledge in C#, PHP, MySQL, and CSS, along with hands-on experience using Make.com, Google Docs, and Gmail. Alongside my studies, I have worked as a Brand Manager and self-employed Premium Account Seller.',
                'location' => 'Philippines',
                'availability' => 'Open to Part-Time, Full-Time & Entry-Level Roles',
                'photo' => asset('images/abegail-delicano.jpg'),
                'email' => 'abegaildelicano75@gmail.com',
                'whatsapp' => '+639351055003',
                'whatsappUrl' => 'https://wa.me/639351055003',
                'github' => 'https://github.com',
                'linkedin' => 'https://www.linkedin.com/in/abegail-delicano-84a1662b5/',
            ],
            'stats' => [
                ['label' => 'Academic Standing', 'value' => '4th Year BSIT'],
                ['label' => 'Core Technologies', 'value' => 'C#, PHP, MySQL, CSS'],
                ['label' => 'Tools & Workflow', 'value' => 'Make.com, Docs, Gmail'],
                ['label' => 'Availability', 'value' => 'Part-Time / Full-Time / Entry-Level'],
            ],
            'skillGroups' => [
                [
                    'title' => 'Basic Programming & Web',
                    'description' => 'Foundational knowledge in building academic software, databases, and web layouts.',
                    'skills' => ['C#', 'PHP', 'MySQL', 'CSS'],
                ],
                [
                    'title' => 'Automation & Productivity',
                    'description' => 'Using no-code workflows and office suite tools for documentation and communication.',
                    'skills' => ['Make.com', 'Google Docs', 'Gmail', 'Google Calendar', 'Microsoft Word', 'Microsoft Excel'],
                ],
                [
                    'title' => 'Business & Operations',
                    'description' => 'Practical experience from brand management and self-employed digital sales.',
                    'skills' => ['Brand Management', 'Customer Support', 'Order Fulfillment', 'Client Communication'],
                ],
            ],
            'projects' => [
                [
                    'title' => 'eTAP: Electronic Timekeeping and Payroll Management System',
                    'category' => 'system',
                    'categoryLabel' => 'Management System',
                    'year' => '2026',
                    'image' => asset('images/projects/etap-system.jpg'),
                    'summary' => 'An integrated timekeeping and payroll management system featuring biometrics, DTR tracking, employee records, income & deduction computation, payslip generation, and analytics.',
                    'stack' => ['C#', 'MySQL', 'Biometrics & DTR', 'Payroll'],
                    'highlights' => [
                        'Modules for Attendance, Biometrics, DTR, Requests, and Payslips',
                        'Automated income, deduction, backup, and system settings management',
                    ],
                ],
                [
                    'title' => 'DSSC IARO Website (International Affairs & Relations Office)',
                    'category' => 'web',
                    'categoryLabel' => 'Web Application',
                    'year' => '2026',
                    'image' => asset('images/projects/iaro-website.jpg'),
                    'summary' => 'Official web portal for the DSSC International Affairs and Relations Office (IARO) designed to showcase global partnerships, announcements, events, partner institutions, and downloadable documents.',
                    'stack' => ['PHP', 'MySQL', 'CSS'],
                    'highlights' => [
                        'Dedicated sections for Announcements, Events, Partners, and Documents',
                        'Responsive landing page with Sign In / Sign Up portal access',
                    ],
                ],
            ],
            'experience' => [
                [
                    'period' => '2025 – Present',
                    'role' => 'Premium Account Seller',
                    'company' => 'Self-Employed',
                    'summary' => 'Managing end-to-end digital product sales, customer onboarding, and after-sales support for subscription-based premium accounts.',
                    'highlights' => [
                        'Handled client inquiries, order fulfillment, and renewal tracking',
                        'Built repeat customer trust through fast troubleshooting and clear communication',
                    ],
                ],
                [
                    'period' => '2023 – 2024',
                    'role' => 'Brand Manager',
                    'company' => 'Jewelry Brand',
                    'summary' => 'Directed brand identity, product presentation, and online customer engagement to grow visibility and drive sales.',
                    'highlights' => [
                        'Curated cohesive visual campaigns, product storytelling, and social media presence',
                        'Coordinated promotions, customer feedback, and brand consistency across channels',
                    ],
                ],
            ],
            'education' => [
                [
                    'period' => '2023 – Present (4th Year)',
                    'degree' => 'Bachelor of Science in Information Technology (BSIT)',
                    'details' => 'Senior-year standing with focus on Web Systems & Technologies, Software Engineering, Database Management Systems, Systems Integration & Architecture, and Information Assurance & Security.',
                ],
                [
                    'period' => '2025 – 2026',
                    'degree' => 'IT Capstone & Systems Development',
                    'details' => 'Led end-to-end requirements gathering, ERD modeling, UI prototyping, and full-stack Laravel implementation for campus-focused software.',
                ],
            ],
        ]);
    }

    /**
     * Display the tailored printable resume page.
     */
    public function resume(): View
    {
        return view('resume', [
            'profile' => [
                'name' => 'Abegail Delicano',
                'email' => 'abegaildelicano75@gmail.com',
                'phone' => '+639351055003',
                'location' => 'Digos City, Davao del Sur, Philippines',
                'linkedin' => 'https://www.linkedin.com/in/abegail-delicano-84a1662b5/',
                'website' => 'abgldlcn.com',
                'photo' => asset('images/abegail-delicano.jpg'),
            ],
            'summary' => 'Motivated and dependable 4th Year BS Information Technology student and Virtual Assistant with strong English communication skills, a friendly and confident phone personality, and hands-on experience in client outreach, lead follow-ups, appointment scheduling, and spreadsheet record management. Proficient in Google Workspace (Sheets, Docs, Calendar, Gmail), Microsoft Excel, and Make.com workflows, with a reliable internet connection and quiet home workspace ready for part-time real estate cold calling and lead generation.',
            'experience' => [
                [
                    'company' => 'Self Employed',
                    'role' => 'Premium Account Seller',
                    'period' => 'Jan 2025 – Present',
                    'bullets' => [
                        'Managed end-to-end outbound client outreach, inquiry handling, customer onboarding, and consistent follow-ups to convert prospects into repeat buyers.',
                        'Maintained accurate customer, order, and renewal records in spreadsheets while delivering friendly, responsive after-sales communication and troubleshooting.',
                    ],
                ],
                [
                    'company' => 'Jewelry Brand',
                    'role' => 'Brand Manager',
                    'period' => '2023 – 2024',
                    'bullets' => [
                        'Communicated directly with prospective customers online, answered product inquiries, qualified buyer interest, and guided clients through orders.',
                        'Coordinated promotions, tracked customer feedback, and maintained organized brand and sales documentation across digital channels.',
                    ],
                ],
            ],
            'education' => [
                'school' => 'Davao Del Sur State College',
                'degree' => 'BS Information Technology',
                'period' => '2023 – 2026',
            ],
            'skills' => [
                'Outbound Cold Calling',
                'Lead Generation & Qualification',
                'Appointment Scheduling',
                'Script Adherence',
                'CRM & Spreadsheet Tracking',
                'Client Communication',
                'Follow-Ups',
                'Data Entry',
                'Google Calendar',
                'Google Sheets',
                'Google Docs',
                'Google Drive',
                'Gmail',
                'Microsoft Excel',
                'Microsoft Word',
                'Make.com',
            ],
            'certifications' => [
                'MALALAG VIRTUAL ASSISTANT WORKSHOP — VA ROOKIES PH — 2025',
                'INTRODUCTION TO COMPUTER SYSTEMS SERVICING — TESDA ONLINE PROGRAM — 2026',
                'INSTALLING AND CONFIGURING COMPUTER SYSTEMS — TESDA ONLINE PROGRAM — 2026',
                'BUGSAI TBI PROVINCIAL ROADSHOW, DAVAO DEL SUR LEG — DOST-DNSC — 2025',
            ],
            'project' => [
                'title' => 'eTAP: Electronic Timekeeping and Payroll Management System',
                'period' => '2025–2026',
                'description' => 'Contributed to building an integrated record-keeping and scheduling system using C# and MySQL, featuring structured data entry, attendance tracking, request management, and automated reporting—strengthening attention to detail and accurate database/spreadsheet record management.',
            ],
        ]);
    }

    /**
     * Handle a portfolio contact form submission.
     */
    public function storeContact(StoreContactRequest $request): RedirectResponse
    {
        Log::info('Portfolio contact inquiry received', $request->validated());

        return redirect()
            ->to(route('portfolio').'#contact')
            ->with('contact_sent', 'Thank you for reaching out! Your message has been received.');
    }
}
