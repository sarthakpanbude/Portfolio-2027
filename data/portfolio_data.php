<?php
/**
 * Portfolio Content Data (Separated from UI)
 * ---------------------------------------------------------
 * Edit your personal details, education, skills, experience,
 * certifications, services, and AI showcase items here without
 * touching any layout or HTML files.
 */

declare(strict_types=1);

return [
    'profile' => [
        'full_name' => 'Sarthak Milind Panbude',
        'short_name' => 'Sarthak Panbude',
        'initials' => 'SP',
        'role_line' => 'Aspiring Data Analyst | AI Developer | AI Web Developer',
        'headline' => 'Turning Ideas Into Intelligent Digital Experiences.',
        'hero_description' => 'Building data-driven solutions, AI-powered applications and modern digital experiences.',
        'intro' => 'I am an engineering student passionate about Data Analytics, Artificial Intelligence, Automation and modern Web Development. I enjoy building practical projects and exploring how AI can solve real-world problems.',
        'career_goal' => 'To build intelligent digital solutions, develop practical AI-powered applications and grow as a professional in the technology industry.',
        'cv_summary' => 'BE Electronics and Computer Engineering student with a strong interest in Data Analytics, Generative AI & Automation, and AI-powered Website & Application Development. Skilled in Python, SQL, Excel, Power BI, and data visualization, with a keen interest in leveraging AI tools to automate workflows, solve real-world problems, and build innovative digital solutions.',
        'email' => 'panbudesarthak2006@gmail.com',
        'phone' => '+91 8830106518',
        'location' => 'Nashik, Maharashtra, India',
        'linkedin' => 'https://linkedin.com/in/sarthak-panbude-607191330/',
        'github' => 'https://github.com/sarthakpanbude',
        'photo' => 'assets/images/profile.jpg',
        'languages' => [
            ['name' => 'Marathi', 'level' => 'Native'],
            ['name' => 'Hindi', 'level' => 'Intermediate'],
            ['name' => 'English', 'level' => 'Fluent'],
        ],
        'interests' => [
            [
                'icon' => 'chart',
                'title' => 'Data Analytics & BI',
                'description' => 'Turning raw datasets into clear, actionable visual stories using SQL, Excel, Power BI, DAX, and Python.'
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Generative AI & Automation',
                'description' => 'Exploring modern AI workflows, prompt engineering, and practical automation to solve everyday challenges.'
            ],
            [
                'icon' => 'code',
                'title' => 'AI Web Development',
                'description' => 'Building fast, modern, and intelligent web experiences combining clean frontend craft with PHP and MySQL.'
            ],
        ],
    ],

    'education' => [
        [
            'degree' => 'Bachelor of Engineering',
            'field' => 'Electronics and Computer Engineering',
            'institution' => "Jawahar Education Society's Institute of Technology, Management and Research, Nashik",
            'board' => 'SPPU',
            'period' => '2026 – 2029 (Expected)',
            'status' => 'Pursuing',
            'score' => '',
            'note' => 'Building strong foundations across electronics, computing systems, data analytics, and modern AI technologies.',
        ],
        [
            'degree' => 'Diploma',
            'field' => 'Computer Engineering',
            'institution' => 'Matoshri Aasarabai Institute of Technology & Research Centre, Eklahare, Nashik',
            'board' => 'MSBTE',
            'period' => 'Jul 2022 – Jan 2026',
            'status' => 'Passing Year: 2026',
            'score' => 'Aggregate: 69.31%',
            'note' => 'Completed core computer engineering coursework including programming, databases, and software fundamentals.',
        ],
    ],

    'skills' => [
        'Programming' => [
            'icon' => 'terminal',
            'description' => 'Core languages for web engineering, scripting, and problem solving.',
            'items' => ['Python', 'PHP', 'HTML', 'CSS', 'JavaScript'],
        ],
        'Data Analytics' => [
            'icon' => 'database',
            'description' => 'Tools and libraries for querying, cleaning, analyzing, and visualizing data.',
            'items' => ['SQL', 'MySQL', 'Microsoft Excel', 'Power BI', 'DAX', 'Data Cleaning', 'NumPy', 'Pandas', 'Matplotlib'],
        ],
        'AI & Modern Technologies' => [
            'icon' => 'cpu',
            'description' => 'Next-generation workflows for building smarter applications and automations.',
            'items' => ['Generative AI', 'AI-assisted Development', 'AI Automation', 'Prompt Engineering'],
        ],
        'Tools & AI Ecosystem' => [
            'icon' => 'layers',
            'description' => 'Development environments and AI platforms used in daily learning and projects.',
            'items' => ['VS Code', 'Jupyter Notebook', 'PyCharm', 'ChatGPT', 'Claude', 'Google Antigravity', 'Gemini', 'Grok', 'Bolt AI'],
        ],
    ],

    'experience' => [
        [
            'role' => 'Data Analytics Internship',
            'company' => 'TechnoHacks Solutions Pvt. Ltd., Nashik',
            'period' => 'Sep 2025 – Mar 2026',
            'type' => 'Internship',
            'highlights' => [
                'Analyzed and visualized datasets using Python libraries including Pandas, NumPy and Matplotlib to identify patterns and insights.',
                'Built interactive Power BI dashboards and reports to present trends and key performance indicators.',
                'Cleaned, transformed and preprocessed datasets to improve data quality and support analysis.',
            ],
            'editable_note' => '',
        ],
        [
            'role' => 'Python Development Internship',
            'company' => 'TechnoHacks Solutions Pvt. Ltd., Nashik',
            'period' => 'Jul 2025 – Sep 2025',
            'type' => 'Training & Internship',
            'highlights' => [
                'Developed Python scripts and applications for automation and data processing.',
                'Practiced programming fundamentals, data structures and object-oriented programming.',
            ],
            'editable_note' => '',
        ],
        [
            'role' => 'AI Developer & Automation Internship',
            'company' => 'TechnoHacks',
            'period' => 'Dates to be added',
            'type' => 'Internship',
            'highlights' => [],
            'editable_note' => 'Description and dates are ready to edit in data/portfolio_data.php or via the future Admin Panel.',
        ],
        [
            'role' => 'Web Development Internship',
            'company' => 'OxyBrain',
            'period' => 'Dates to be added',
            'type' => 'Internship',
            'highlights' => [],
            'editable_note' => 'Description and dates are ready to edit in data/portfolio_data.php or via the future Admin Panel.',
        ],
    ],

    'certifications' => [
        [
            'title' => 'Oracle Cloud Infrastructure 2025 AI Foundations Associate',
            'issuer' => 'Oracle',
            'year' => '2025',
            'category' => 'Cloud & AI',
            'image' => '',
            'verify_url' => '',
        ],
        [
            'title' => 'Google Cloud – Introduction to Generative AI',
            'issuer' => 'Google Cloud',
            'year' => 'Completed',
            'category' => 'Generative AI',
            'image' => '',
            'verify_url' => '',
        ],
        [
            'title' => 'Python Development',
            'issuer' => 'TechnoHacks Solutions (3-Month Training + Internship Program)',
            'year' => '2025',
            'category' => 'Programming',
            'image' => '',
            'verify_url' => '',
        ],
        [
            'title' => 'Data Analytics',
            'issuer' => 'TechnoHacks Solutions (6-Month Course + Internship Program)',
            'year' => '2025–2026',
            'category' => 'Data Analytics',
            'image' => '',
            'verify_url' => '',
        ],
        [
            'title' => 'AI Developer & Automation',
            'issuer' => 'TechnoHacks',
            'year' => 'Editable',
            'category' => 'AI & Automation',
            'image' => '',
            'verify_url' => '',
        ],
        [
            'title' => "State-Level Blind 'C' Coding Competition",
            'issuer' => 'MET Bhujbal Knowledge City (Participation)',
            'year' => 'Achievement',
            'category' => 'Achievement',
            'image' => '',
            'verify_url' => '',
        ],
    ],

    'ai_future' => [
        [
            'icon' => 'globe',
            'title' => 'AI Business Websites',
            'status' => 'Exploring & Building',
            'description' => 'Fast, modern business websites enhanced with intelligent search, personalized content, and smart lead capture.',
        ],
        [
            'icon' => 'message',
            'title' => 'AI Chatbots',
            'status' => 'Future Showcase',
            'description' => 'Context-aware conversational assistants for customer support, onboarding, and interactive FAQ automation.',
        ],
        [
            'icon' => 'sparkles',
            'title' => 'AI-powered Web Applications',
            'status' => 'Future Showcase',
            'description' => 'Full-stack web apps integrating generative AI workflows to transform productivity and user experiences.',
        ],
        [
            'icon' => 'workflow',
            'title' => 'Business Automation',
            'status' => 'Future Showcase',
            'description' => 'Streamlining repetitive reporting, data pipelines, and operational tasks using Python and modern AI tools.',
        ],
        [
            'icon' => 'zap',
            'title' => 'Smart Digital Solutions',
            'status' => 'Future Showcase',
            'description' => 'End-to-end digital systems designed to turn complex data and ideas into practical real-world tools.',
        ],
    ],

    'services' => [
        [
            'icon' => 'sparkles',
            'title' => 'AI-Powered Website Development',
            'description' => 'Modern websites built with futuristic UI, clean code, and smart AI-driven features tailored to your brand.',
        ],
        [
            'icon' => 'briefcase',
            'title' => 'Business Website Development',
            'description' => 'Professional, responsive, and SEO-friendly websites that build credibility and convert visitors into clients.',
        ],
        [
            'icon' => 'layout',
            'title' => 'Landing Page Development',
            'description' => 'High-impact, fast-loading landing pages designed around clarity, visual hierarchy, and strong calls to action.',
        ],
        [
            'icon' => 'bar-chart',
            'title' => 'Dashboard Development',
            'description' => 'Interactive KPI dashboards in Power BI or the web that make tracking performance effortless.',
        ],
        [
            'icon' => 'pie-chart',
            'title' => 'Data Analytics & Visualization',
            'description' => 'Data cleaning, SQL querying, Python analysis, and clear storytelling visuals for better decision making.',
        ],
        [
            'icon' => 'cpu',
            'title' => 'AI Automation Solutions',
            'description' => 'Practical automation scripts and AI-assisted workflows that save time and eliminate repetitive manual work.',
        ],
    ],
];
