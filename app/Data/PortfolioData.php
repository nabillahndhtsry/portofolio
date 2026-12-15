<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Centralized portfolio content repository for Nabillah Indah Tsuraya.
 * Update or append entries here to publish new Graphic Design or Data Science case studies.
 */
final class PortfolioData
{
    /**
     * Return global profile and contact metadata.
     *
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        return [
            'name' => 'Nabillah Indah Tsuraya',
            'brand_primary' => 'NABILLAH',
            'brand_secondary' => 'Indah Tsuraya',
            'status' => '2026',
            'role' => 'B.Sc. Information Technology Student · Data Science, Graphic Design & Photography',
            'location' => 'Bekasi, West Java, 17136',
            'phone' => '+62 896 5543 6290',
            'email' => 'nabillahtrsy412@gmail.com',
            'instagram_handle' => '@nabillahtsry',
            'instagram_url' => 'https://www.instagram.com/nabillahtsry/',
            'github_handle' => 'nabillahndhtsry',
            'github_url' => 'https://github.com/nabillahndhtsry',
            'linkedin_name' => 'Nabillah Indah Tsuraya',
            'canva_url' => 'https://canva.link/1qsx2l2mw75usoo',
            'canva_embed_url' => 'https://www.canva.com/design/DAG41NrFiPg/4M_fshoQTQ7kmekB0gYgcg/view?embed',
            'short_bio' => 'Information Technology undergraduate at Universitas Darma Persada specializing in Data Analysis, Python, and SQL, paired with editorial graphic design and documentary photography.',
            'long_bio' => 'Based in Bekasi, Indonesia. Combining CRISP-DM predictive modeling from the Dicoding Data Scientist Independent Study with visual storytelling cultivated at Unsada Photography Club and HIMIFDA KOMINFO.',
            'education' => [
                [
                    'title' => 'Universitas Darma Persada (2023 – Present)',
                    'detail' => 'B.Sc. in Information Technology — Focused on data analysis, relational database architecture (MySQL), predictive modeling, and web engineering.',
                ],
                [
                    'title' => 'Dicoding Independent Study – Coding Camp 2026 (Feb 2026 – Present)',
                    'detail' => 'Data Scientist Track. Completed 400+ certified learning hours across Python, SQL, Mathematics for Data Science, EDA, Data Visualization, and Machine Learning.',
                ],
            ],
            'experience' => [
                [
                    'title' => 'MindBalance Capstone Project · CC26-PRU471 (Apr – Jun 2026)',
                    'detail' => 'Analyzed 11,000 anonymized survey records and built a TensorFlow predictive model across 21 features, deployed as an interactive Streamlit wellbeing platform.',
                ],
                [
                    'title' => 'HIMIFDA — Head of KOMINFO Division (Jan 2024 – Present)',
                    'detail' => 'Directed communication strategy, campus IT event documentation, and visual publication design for the 2025/2026 term.',
                ],
                [
                    'title' => 'Unsada Photography Club (UPC) — Head of Public Relations (Sep 2024 – Present)',
                    'detail' => 'Managed external partnerships, event photography assignments, and member portfolio curation for the 2025/2026 term.',
                ],
                [
                    'title' => 'PERMIKOMNAS Region VI — R&D Staff (Feb 2026 – Present)',
                    'detail' => 'Research and Development staff member at the National Association of Informatics and Computer Students for 2025/2026.',
                ],
            ],
            'recognition' => [
                [
                    'title' => 'Dicoding — Data Science & Machine Learning (2026)',
                    'detail' => '8 verified competency certificates covering Mathematics for Data Science, Data Processing, Data Analysis, Machine Learning, Python, Data Visualization, and Git/GitHub.',
                ],
                [
                    'title' => 'Cisco Networking Academy',
                    'detail' => 'IT Essentials: PC Hardware and Software & Cybersecurity Essentials.',
                ],
                [
                    'title' => 'Technical & Creative Stack',
                    'detail' => 'Python (Pandas, NumPy, Matplotlib, Seaborn), MySQL, Streamlit, TensorFlow, Adobe Photoshop / Lightroom, Adobe Illustrator, and Canva.',
                ],
            ],
            'certificates' => [
                ['title' => 'Mathematics for Data Science', 'url' => 'https://www.dicoding.com/certificates/53XE1GRDKZRN', 'code' => '53XE1GRDKZRN'],
                ['title' => 'Fundamental Data Processing', 'url' => 'https://www.dicoding.com/certificates/MEPJOW8LLZ3V', 'code' => 'MEPJOW8LLZ3V'],
                ['title' => 'Fundamental Data Analysis', 'url' => 'https://www.dicoding.com/certificates/GRX5W34YYZ0M', 'code' => 'GRX5W34YYZ0M'],
                ['title' => 'Machine Learning for Beginners', 'url' => 'https://www.dicoding.com/certificates/2VX30R1WJXYQ', 'code' => '2VX30R1WJXYQ'],
                ['title' => 'Getting Started with Python', 'url' => 'https://www.dicoding.com/certificates/72ZDJY63VZYW', 'code' => '72ZDJY63VZYW'],
                ['title' => 'Data Visualization Foundations', 'url' => 'https://www.dicoding.com/certificates/N9ZON9JG6XG5', 'code' => 'N9ZON9JG6XG5'],
                ['title' => 'Data Science Foundations', 'url' => 'https://www.dicoding.com/certificates/98XW0EJ3LXM3', 'code' => '98XW0EJ3LXM3'],
                ['title' => 'Git & GitHub Essentials', 'url' => 'https://www.dicoding.com/certificates/ERZRLEJQ2ZYV', 'code' => 'ERZRLEJQ2ZYV'],
            ],
        ];
    }

    /**
     * Return staggered capability pillars for the Home page.
     *
     * @return array<int, array<string, string>>
     */
    public static function capabilities(): array
    {
        return [
            [
                'offset' => 'cap-offset-mid',
                'title' => 'Data Science & Analytics',
                'subtitle' => 'Python · SQL · Streamlit',
                'image' => 'images/projects/ecommerce-cover.svg',
                'alt' => 'E-Commerce Public Analysis Dashboard in Streamlit',
                'url' => '/works/ecommerce-performance-dashboard',
            ],
            [
                'offset' => 'cap-offset-low',
                'title' => 'AI & Predictive Modeling',
                'subtitle' => 'TensorFlow · CRISP-DM',
                'image' => 'images/projects/mindbalance-cover.svg',
                'alt' => 'MindBalance AI Wellbeing Intelligence Dashboard',
                'url' => '/works/mindbalance',
            ],
            [
                'offset' => 'cap-offset-high',
                'title' => 'Street & Documentary Photography',
                'subtitle' => 'Lightroom · Urban & Events',
                'image' => 'images/photography/street-buskers.jpg',
                'alt' => 'Street buskers and urban documentary photography',
                'url' => '/works/street-urban-transit',
            ],
            [
                'offset' => 'cap-offset-low',
                'title' => 'Graphic & Editorial Design',
                'subtitle' => 'Archive Coming Soon',
                'image' => 'images/projects/graphic-design-draft.svg',
                'alt' => 'Graphic Design Archive Placeholder Plate',
                'url' => '/works/graphic-design-archive',
            ],
        ];
    }

    /**
     * Return horizontal overflow contact-sheet frames for Home "The Approach".
     *
     * @return array<int, array<string, string>>
     */
    public static function approachStrip(): array
    {
        return [
            [
                'image' => 'images/photography/street-escalator.jpg',
                'alt' => 'Transit station escalator architectural study',
                'width_class' => 'strip-w-narrow',
                'url' => '/works/street-urban-transit',
                'caption' => 'Street · Escalator Geometry',
            ],
            [
                'image' => 'images/projects/ecommerce-revenue-hd.svg',
                'alt' => 'Top product categories by revenue chart',
                'width_class' => 'strip-w-wide',
                'url' => '/works/ecommerce-performance-dashboard',
                'caption' => 'Data · Revenue Analytics',
            ],
            [
                'image' => 'images/photography/street-buskers.jpg',
                'alt' => 'Urban street performance scene',
                'width_class' => 'strip-w-medium',
                'url' => '/works/street-urban-transit',
                'caption' => 'Street · Commuter Motion',
            ],
            [
                'image' => 'images/projects/mindbalance-radar.svg',
                'alt' => 'MindBalance physiological radar balance chart',
                'width_class' => 'strip-w-wide',
                'url' => '/works/mindbalance',
                'caption' => 'Capstone · Radar Assessment',
            ],
            [
                'image' => 'images/photography/street-night.jpg',
                'alt' => 'Nocturnal urban traffic light trails',
                'width_class' => 'strip-w-narrow',
                'url' => '/works/street-urban-transit',
                'caption' => 'Street · Nocturnal Bokeh',
            ],
            [
                'image' => 'images/photography/street-clocks.jpg',
                'alt' => 'Curated vintage analog clocks still life',
                'width_class' => 'strip-w-medium',
                'url' => '/works/street-urban-transit',
                'caption' => 'Street · Analog Still Life',
            ],
            [
                'image' => 'images/projects/graphic-design-draft.svg',
                'alt' => 'Graphic design editorial blueprint grid',
                'width_class' => 'strip-w-medium',
                'url' => '/works/graphic-design-archive',
                'caption' => 'Design · Forthcoming Archive',
            ],
        ];
    }

    /**
     * Return all curated portfolio works ordered by editorial index.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function works(): array
    {
        return [
            [
                'index' => '01',
                'slug' => 'ecommerce-performance-dashboard',
                'title' => 'E-Commerce Performance Dashboard',
                'category' => 'data-science',
                'category_label' => 'Data Science',
                'project_type' => 'Data Analytics & Interactive BI Dashboard',
                'deliverables' => "Exploratory Data Analysis (EDA)\nRevenue Category Ranking\nReview Score Distribution\nRFM Customer Segmentation\nStreamlit Deployment",
                'date' => '2026',
                'tools' => 'Python, Pandas, Matplotlib, Seaborn, Streamlit',
                'summary' => 'An interactive Streamlit analytics dashboard examining the Olist E-Commerce public dataset across September 2016 – October 2018. Highlights top-grossing categories (health_beauty ~1.26M, watches_gifts ~1.21M, bed_bath_table ~1.05M), customer review ratings (~63,500 five-star orders), and high-value customer RFM segmentation peaking at 13,440 monetary spend.',
                'external_url' => 'https://cdcc488d6x2661.streamlit.app/',
                'external_label' => 'Open Streamlit Dashboard',
                'embed_url' => null,
                'coming_soon' => false,
                'cover' => 'images/projects/ecommerce-cover.svg',
                'cover_alt' => 'E-Commerce Public Analysis Dashboard overview',
                'gallery' => [
                    [
                        'src' => 'images/projects/ecommerce-revenue-hd.svg',
                        'alt' => 'E-Commerce Public Analysis Dashboard and Top Product Categories by Revenue',
                        'caption' => '01.1 — Live Dashboard Metrics & Top 10 Product Categories by Revenue (2016/09/04 – 2018/10/17)',
                    ],
                    [
                        'src' => 'images/projects/ecommerce-reviews-rfm.svg',
                        'alt' => 'Review Score Distribution and Top-10 RFM Parameters visualization',
                        'caption' => '01.2 — Review Score Distribution (~63.5K Five-Star Orders) & Top-10 Customer RFM Breakdown',
                    ],
                ],
            ],
            [
                'index' => '02',
                'slug' => 'mindbalance',
                'title' => 'MindBalance',
                'category' => 'data-science',
                'category_label' => 'Data Science',
                'project_type' => 'Capstone Project (CC26-PRU471) · AI Wellbeing Intelligence',
                'deliverables' => "Correlation & Holistic Feature Analysis\nTensorFlow Predictive Model (21 Features)\nWeightedCombinedLoss Optimization\nGuided Assessment & Confidence Radar\nWellness Toolkit (4-7-8 Breathing & Pulse)",
                'date' => 'April – June 2026',
                'tools' => 'Python, TensorFlow, TensorBoard, Streamlit, CRISP-DM',
                'summary' => 'Built alongside Vincentius Tanujaya and Caroline Cristine Sirait for the Dicoding Capstone (CC26-PRU471). MindBalance transforms passive daily wellness signals into explainable AI guidance trained on 11,000 anonymized survey records and 21 features (18 original + 3 engineered), achieving 75.7% test accuracy alongside physiological radar indexes, risk confidence profiles, and an interactive Wellness Toolkit.',
                'external_url' => 'https://mindbalance-capstone-cc26pru471.streamlit.app/',
                'external_label' => 'Open MindBalance App',
                'secondary_url' => 'https://mindbalance-capstone-project.streamlit.app/',
                'secondary_label' => 'Mirror Streamlit App',
                'embed_url' => null,
                'coming_soon' => false,
                'cover' => 'images/projects/mindbalance-cover.svg',
                'cover_alt' => 'MindBalance AI Wellbeing Intelligence interface plate',
                'gallery' => [
                    [
                        'src' => 'images/projects/mindbalance-hero-ui.svg',
                        'alt' => 'MindBalance main architecture: 11,000 Survey Records, 21 Features, 75.7% Test Accuracy',
                        'caption' => '02.1 — Core System Architecture: 11,000 Records, 21 Features & TensorFlow Model (75.7% Test Accuracy)',
                    ],
                    [
                        'src' => 'images/projects/mindbalance-correlation.svg',
                        'alt' => 'Correlation analysis of Stress Level vs Anxiety Level (1–10)',
                        'caption' => '02.2 — Exploratory Background: Positive Stress-to-Anxiety Correlation Across Lifestyle Signals',
                    ],
                    [
                        'src' => 'images/projects/mindbalance-radar.svg',
                        'alt' => 'Wellness Factor Balance radar chart and Key Physiological Indexes',
                        'caption' => '02.3 — Guided Wellbeing Assessment: Six-Axis Balance Radar & Physiological Indexes (61% / 20% / 23%)',
                    ],
                    [
                        'src' => 'images/projects/mindbalance-confidence.svg',
                        'alt' => 'Probability Profile donut chart and Guided 4-7-8 Breathing Wellness Toolkit',
                        'caption' => '02.4 — Explainable Confidence Profile (66% Top Probability) & Interactive 4-7-8 Breathing Toolkit',
                    ],
                ],
            ],
            [
                'index' => '03',
                'slug' => 'street-urban-transit',
                'title' => 'Street & Urban Transit',
                'category' => 'photography',
                'category_label' => 'Photography',
                'project_type' => 'Street Photography Series',
                'deliverables' => "Urban Commuter & Transit Studies\nArchitectural Leading Lines\nMarket Still Life & Nocturnal Light\nLightroom Color Grading",
                'date' => '2024 – 2026',
                'tools' => 'Photoshop / Lightroom, Canva Editorial Deck',
                'summary' => 'Amidst crowded urban thoroughfares, quiet moments reveal simple beauty in everyday life. Curated from Nabillah\'s 2026 photography portfolio, this street series documents commuter rail movement, architectural station escalators, vintage timepiece stalls, and nocturnal light trails.',
                'external_url' => 'https://canva.link/1qsx2l2mw75usoo',
                'external_label' => 'View Full Portfolio on Canva',
                'embed_url' => 'https://www.canva.com/design/DAG41NrFiPg/4M_fshoQTQ7kmekB0gYgcg/view?embed',
                'coming_soon' => false,
                'cover' => 'images/photography/street-buskers.jpg',
                'cover_alt' => 'Urban street performance and documentary photography',
                'gallery' => [
                    [
                        'src' => 'images/photography/street-buskers.jpg',
                        'alt' => 'Street buskers performing in an urban setting',
                        'caption' => '03.1 — Street Performance: Candid documentary framing of urban buskers',
                    ],
                    [
                        'src' => 'images/photography/street-escalator.jpg',
                        'alt' => 'Minimalist architectural perspective of metallic station escalators',
                        'caption' => '03.2 — Station Geometry: Diagonal steel lines and diffused transit daylight',
                    ],
                    [
                        'src' => 'images/photography/street-clocks.jpg',
                        'alt' => 'Overhead still life of vintage analog alarm clocks and brass watches',
                        'caption' => '03.3 — Analog Market Still Life: Curated mechanical timepieces in soft daylight',
                    ],
                    [
                        'src' => 'images/photography/street-night.jpg',
                        'alt' => 'Nocturnal city street traffic light trails against dark skyline',
                        'caption' => '03.4 — Nocturnal Rhythm: Warm crimson and amber bokeh trails after dusk',
                    ],
                ],
            ],
            [
                'index' => '04',
                'slug' => 'documentary-graduation-wedding',
                'title' => 'Documentary, Graduation & Wedding',
                'category' => 'photography',
                'category_label' => 'Photography',
                'project_type' => 'Documentary, Graduation & Wedding Photography',
                'deliverables' => "Campus & Event Coverage (2024–2025)\nGolden-Hour Graduation Series (2025)\nWedding Ceremony & Reception Coverage (2026)",
                'date' => '2024 – 2026',
                'tools' => 'Photoshop / Lightroom, Canva Presentation',
                'summary' => 'Visual storytelling across campus events (HIMIFDA, Unsada Photography Club, seminars, and martial arts tournaments), golden-hour graduation portrait sessions, and intimate wedding ceremonies from Akad Nikah to reception. Browse all 12 original slides interactively below.',
                'external_url' => 'https://canva.link/1qsx2l2mw75usoo',
                'external_label' => 'Open Photography Deck on Canva',
                'embed_url' => 'https://www.canva.com/design/DAG41NrFiPg/4M_fshoQTQ7kmekB0gYgcg/view?embed',
                'coming_soon' => false,
                'cover' => 'images/photography/canva-contact-sheet.svg',
                'cover_alt' => 'Photography collection contact sheet index',
                'gallery' => [
                    [
                        'src' => 'images/photography/canva-contact-sheet.svg',
                        'alt' => 'Archival index sheet for Documentary, Graduation, and Wedding series',
                        'caption' => '04.1 — Archival Index Sheet: Documentary (2024–2025), Graduation (2025), and Wedding (2026)',
                    ],
                ],
            ],
            [
                'index' => '05',
                'slug' => 'graphic-design-archive',
                'title' => 'Visual Identity & Editorial Graphics',
                'category' => 'graphic-design',
                'category_label' => 'Graphic Design',
                'project_type' => 'Graphic Design · Archive Coming Soon',
                'deliverables' => "Poster & Campaign Systems\nEditorial Layout & Typography\nSocial Media Visual Direction (HIMIFDA KOMINFO)",
                'date' => 'Forthcoming · 2026',
                'tools' => 'Adobe Photoshop, Adobe Illustrator, Canva',
                'summary' => 'A dedicated archival slot for upcoming graphic design, editorial layout, and visual identity works currently in curation. Built upon typography systems, grid exploration, and visual media direction led as Head of KOMINFO at HIMIFDA.',
                'external_url' => null,
                'external_label' => null,
                'embed_url' => null,
                'coming_soon' => true,
                'cover' => 'images/projects/graphic-design-draft.svg',
                'cover_alt' => 'Editorial drafting sheet placeholder for Graphic Design works',
                'gallery' => [
                    [
                        'src' => 'images/projects/graphic-design-draft.svg',
                        'alt' => 'Reserved Swiss grid specimen plate for upcoming graphic design pieces',
                        'caption' => '05.1 — Reserved Folio Slot: Ready for forthcoming poster systems, branding, and editorial layouts',
                    ],
                ],
            ],
        ];
    }

    /**
     * Find a work item by slug along with previous and next cyclic neighbors.
     *
     * @return array{work: array<string, mixed>, prev: array<string, mixed>, next: array<string, mixed>}|null
     */
    public static function findWorkWithNeighbors(string $slug): ?array
    {
        $works = self::works();
        $total = count($works);

        foreach ($works as $idx => $work) {
            if ($work['slug'] === $slug) {
                return [
                    'work' => $work,
                    'prev' => $works[($idx - 1 + $total) % $total],
                    'next' => $works[($idx + 1) % $total],
                ];
            }
        }

        return null;
    }
}
