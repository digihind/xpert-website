<?php

namespace App\Support;

/**
 * Xpert Logistics public site content — original copy for the Jamshedpur multimodal network.
 */
class SiteContent
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function services(): array
    {
        return [
            'air-freight' => [
                'title' => 'Air Freight',
                'excerpt' => 'Time-critical air cargo from Jamshedpur and metro gateways — plant spares, samples and high-value freight with clear TAT.',
                'subtitle' => 'Domestic & gateway air cargo with lane discipline',
                'icon' => 'fa-plane',
                'image' => 'service-air.png',
                'lead' => 'When a line stops for a part, hours matter more than kilometres. Xpert Logistics air freight is built for automotive and industrial shippers who need predictable uplift from East India and major metros — with booked space, careful handling and status you can share with the plant.',
                'body' => [
                    'We plan uplift against your production window, not a generic overnight promise. Confirmed airline space and clear handover rules keep costly, light and perishable consignments moving without surprise holds.',
                    'Our air desk works regular lanes with leading Indian carriers and partners so door–airport–door moves stay coordinated with your surface first and last mile.',
                    'Every AWB is visible on Track & Trace so purchasing, stores and quality teams see the same milestone trail from booking to POD.',
                ],
                'features' => [
                    'Booked space planning for critical plant windows',
                    'Door–airport–door orchestration with surface partners',
                    'Suitable for high-value, light and time-sensitive cargo',
                    'Live AWB milestones on the Xpert portal',
                ],
                'offerings' => [
                    'Cargo charter for outsize or urgent uplift',
                    'Flyer — check-in baggage dispatch for ultra-short lead times',
                    'QSS handoff for same-day metro urgency (T&C)',
                    'Express air cargo with agreed lead time',
                    'Standard air — door to door, door to airport, airport to door, airport to airport',
                ],
                'highlights' => [
                    'Flyer is used when standard airline cargo lead time cannot protect your slot — we book as check-in baggage and push onward dispatch immediately.',
                    'Charter options cover heavy or awkward pieces that need the right aircraft and ground handling, not a squeezed belly space.',
                ],
            ],
            'rail-freight' => [
                'title' => 'Rail Freight',
                'excerpt' => 'Cost-smart rail movement on trunk and secondary routes — VP, SLR and station–door combinations for steady B2B volume.',
                'subtitle' => 'Rail lanes that balance speed, cost and damage control',
                'icon' => 'fa-train',
                'image' => 'service-rail.png',
                'lead' => 'Rail is often the quiet backbone of long-haul B2B freight in India. Xpert Logistics secures space in VPs and SLRs on major and secondary routes so your cargo rides with schedule discipline — without the volatility of open-market road rates alone.',
                'body' => [
                    'We match consignment profile to the right rail product: demand VP, VPU, SLR or NGT — then close the gap with station–door surface links where plants do not sit on the railhead.',
                    'Handling SOPs focus on no unnecessary offloading and careful stacking so automotive components and industrial goods arrive ready for line use.',
                    'East–west and north–south corridors remain a strength for shippers anchored in Jamshedpur, Pantnagar, Pithampur and the southern auto belt.',
                ],
                'features' => [
                    'Trunk and non-trunk route coverage',
                    'Schedule-led planning with space confirmation',
                    'Reduced handling hops where lanes allow',
                    'Station–door combinations for plant delivery',
                ],
                'offerings' => [
                    'Demand VP / on-request VP',
                    'VPU',
                    'SLR',
                    'NGT',
                    'Door to door',
                    'Station to station',
                    'Station to door',
                    'Door to station',
                ],
                'highlights' => [
                    'Ask the rail desk for corridor-wise TAT before you fix a vendor window — we quote the combination that actually runs, not a brochure average.',
                ],
            ],
            'surface-freight' => [
                'title' => 'Surface Freight',
                'excerpt' => 'FTL and PTL road freight across India — GPS visibility, e-lock options and vehicles matched to cube and payload.',
                'subtitle' => 'Road network built for plant docks and vendor milk runs',
                'icon' => 'fa-truck',
                'image' => 'service-surface.png',
                'lead' => 'Surface is where most of our OEM and tier-1 volume lives. Xpert Logistics runs express and regular FTL/PTL with vehicles chosen for payload and cube — so you are not paying for empty air or risking overload on dense metal parts.',
                'body' => [
                    'First mile from vendor clusters and last mile into OEM docks are planned together. Milk-run patterns, reverse logistics and multimodal handoffs are normal language for our ops desks.',
                    'GPS tracking and optional e-locks give security and ETA clarity for high-value auto components. Weather-sealed and containerised options protect finishes and electronics.',
                    'Drivers follow defined duty cycles with rest breaks — because fatigue is a quality risk, not only a compliance checkbox.',
                ],
                'features' => [
                    'GPS live tracking on active fleets',
                    'E-lock capable vehicles for sensitive lanes',
                    'Weather-protected and containerised options',
                    'Hydraulic axle support for heavy / ODC moves',
                    'Forward and reverse logistics',
                    'FTL / PTL express and regular products',
                    'Dock-friendly scheduling for plant windows',
                ],
                'offerings' => [
                    'Express FTL',
                    'Express PTL',
                    'Regular FTL',
                    'Regular PTL',
                    'Over dimensional cargo by road',
                ],
                'highlights' => [
                    'Tell us part family, packing type and dock constraints — we place the vehicle that fits the cubic and the plant gate, not a one-size truck.',
                ],
            ],
            'warehousing' => [
                'title' => 'Warehousing',
                'excerpt' => 'FG, spare parts, in-plant and VMI warehousing with inventory discipline tied to your shipping calendar.',
                'subtitle' => 'Storage and fulfilment that sales and plants can trust',
                'icon' => 'fa-warehouse',
                'image' => 'service-warehouse.png',
                'lead' => 'A warehouse only earns its keep when pick accuracy and despatch TAT stay honest. Xpert Logistics runs FG, parts and in-plant operations with WMS habits aimed at inventory accuracy, clean bins and vehicle turnaround that does not leave docks idle.',
                'body' => [
                    'Combining storage with our surface and multimodal network shortens the distance between “available in system” and “on the truck”.',
                    'Teams are used to large footprints and line-feeding rhythms — labelling, barcoding and material handling equipment are part of the daily SOP, not add-ons.',
                    'Security, CCTV, pest control and value-added packing sit beside inventory KPIs so audit and plant visits stay uneventful.',
                ],
                'features' => [
                    'Inventory accuracy as a primary KPI',
                    'Damage-aware and error-aware floor discipline',
                    'Faster binning and picking cycles',
                    'Vehicle TAT watched at the dock',
                    '24×7 CCTV and site safety routines',
                    'Value-added packing and kitting support',
                ],
                'offerings' => [
                    'Raw material warehousing',
                    'Finished goods warehousing',
                    'Spare parts warehousing',
                    'In-plant logistics',
                    'Vendor managed inventory (VMI)',
                    'Inbound-to-manufacturing logistics',
                    'Stockyard operations',
                    'Dark store style fulfilment',
                    'Line feeding activities',
                ],
                'highlights' => [
                    'We size processes to your SKU velocity — slow movers and fast line parts should not share the same chaos.',
                ],
            ],
            'innovative-packaging' => [
                'title' => 'Innovative Packaging Solutions Hub',
                'excerpt' => 'Reusable and purpose-built packaging — rent, customise or collapse — to cut damage and packaging CapEx.',
                'subtitle' => 'Packaging that protects parts and logistics margins',
                'icon' => 'fa-box-open',
                'image' => 'service-warehouse-odc.png',
                'lead' => 'Damaged packaging is damaged trust at the customer dock. Xpert Logistics packaging programmes focus on fit-for-part protection, reusable systems and reverse loops so automotive and industrial shippers spend less on one-way waste and more on intact arrivals.',
                'body' => [
                    'Rent programmes give access to robust units without locking capital — with reverse logistics so empties return into the cycle.',
                    'Tailor-made designs follow your part geometry and handling path, not a catalogue guess.',
                    'Collapsible and foldable options (crates, bins, wireframes, corrugated systems) shrink empty return cube on the way back.',
                    'Import-oriented secure packs balance compliance, climate exposure and cost for inbound lanes.',
                ],
                'features' => [
                    'Lower CapEx through rental models',
                    'Reusable systems that cut packaging waste',
                    'Part-specific protection designs',
                    'Reverse logistics for empties',
                ],
                'offerings' => [
                    'Packaging on rent',
                    'Tailor-made packaging',
                    'Collapsible packaging portfolio',
                    'Secure import packaging',
                ],
                'highlights' => [
                    'Strong fit for automotive, battery & inverter, healthcare adjuncts, FMCG and heavy equipment shippers who repeat the same part families week after week.',
                ],
            ],
            'odc-cargo' => [
                'title' => 'Over Dimensional Cargo',
                'excerpt' => 'Project and ODC road moves — route survey, permits, specialised trailers and controlled handling.',
                'subtitle' => 'When the load will not fit a standard deck',
                'icon' => 'fa-truck-ramp-box',
                'image' => 'service-odc.png',
                'lead' => 'ODC is planning first, wheels second. Xpert Logistics project desks survey routes, arrange escorts and permits, and match hydraulic axle or open equipment to the load — so outsize plant machinery and project cargo reach site without improvisation on the highway.',
                'body' => [
                    'We have moved complex dimensions for construction, energy and industrial customers using specialised lifting support and certified rigging partners where required.',
                    'Pre- and post-move storage or lay-down can be arranged so site readiness and truck arrival do not collide.',
                    'Web tracking keeps project managers informed across the move window.',
                ],
                'features' => [
                    'Route survey and permit coordination',
                    'Specialised trailers and lifting partners',
                    'Suitable for construction, power and industrial projects',
                    'Lay-down and controlled storage options',
                    'Tracking through the project window',
                ],
                'offerings' => [
                    'ODC road / project moves',
                    'Specialised lifting & certified riggers',
                    'Chartering support where needed',
                    'Warehousing & fulfilment for project cargo',
                ],
                'highlights' => [
                    'Share drawings, weight and site access photos early — the survey saves more time than any last-mile sprint.',
                ],
            ],
            'international' => [
                'title' => 'International (Air & Ocean)',
                'excerpt' => 'FCL/LCL ocean and international air forwarding with clearance support at major Indian gateways.',
                'subtitle' => 'Cross-border freight with a single Xpert owner',
                'icon' => 'fa-globe',
                'image' => 'service-international.png',
                'lead' => 'Import and export lanes need more than a booking confirmation. Xpert Logistics international desk coordinates air and ocean moves, clearance touchpoints and inland haulage so your shipment has one accountable owner from origin to the Indian plant or overseas consignee.',
                'body' => [
                    'Ocean FCL and LCL options sit beside international air when the clock and cube demand different trade-offs.',
                    'Gateway consolidations and value-added services keep paperwork and physical flow aligned.',
                    'Domestic Track & Trace remains available for the inland leg after clearance.',
                ],
                'features' => [
                    'Air and ocean options under one desk',
                    'FCL and LCL ocean products',
                    'Customs coordination at major gateways',
                    'Inland haulage linked to domestic network',
                ],
                'offerings' => [
                    'International air freight',
                    'Ocean freight — FCL',
                    'Ocean freight — LCL',
                    'Multi-mode international moves',
                    'Customs clearance support',
                ],
                'highlights' => [
                    'We start with Incoterms, commodity and preferred gateway — then build the lane, not the other way around.',
                ],
            ],
            'express-cargo-qss' => [
                'title' => 'QSS — 6 Hrs Service (T&C)',
                'excerpt' => 'Quicker Smart Service — urgent B2B same-day moves within six hours, with dedicated monitoring.',
                'subtitle' => 'Same-day urgency for plant and vendor emergencies',
                'icon' => 'fa-bolt',
                'image' => 'service-qss.png',
                'lead' => 'QSS exists for the hour when a stock-out will stop a line. Xpert Logistics Quicker Smart Service targets door-to-door delivery within six hours of booking (terms apply), with GPS vehicles, escort backup where needed and a specialist desk that stays on the AWB until POD.',
                'body' => [
                    'The product sits outside congested routine networks so urgent packets are not buried under regular PTL volume.',
                    'Live updates run from pickup to delivery. Packaging standards for QSS reduce in-transit handling risk on short, fast lanes.',
                    'No-entry capable planning and backup escorts are used where city restrictions would otherwise kill the clock.',
                    'On-time commitment is backed by a cash-back promise under published terms — because urgency without accountability is just expensive speed.',
                ],
                'features' => [
                    'Designed for urgent B2B plant needs',
                    'Specialist QSS monitoring until delivery',
                    'GPS vehicles with escort backup options',
                    'Short booking lead time',
                    'Live milestone updates',
                    'On-time guarantee with cash-back under T&C',
                ],
                'offerings' => [
                    'Delivery window within 6 hours (T&C)',
                    'Door-to-door urgent metro and corridor lanes',
                    'No-entry capable vehicle planning',
                    'Dedicated QSS desk',
                ],
                'highlights' => [
                    'Confirm serviceability and city windows with the QSS desk before you promise a plant manager a clock time.',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function aboutSections(): array
    {
        return [
            'technology' => [
                'title' => 'Technology',
                'eyebrow' => 'Digital logistics',
                'lead' => 'Track & Trace, client portal and ops tools built around how Xpert desks actually move freight — from Jamshedpur control to regional hubs.',
                'image' => 'hero-logistics-iso.png',
                'platforms' => [
                    ['label' => 'Track & Trace', 'icon' => 'fa-magnifying-glass-location', 'hint' => 'AWB live status'],
                    ['label' => 'Client Portal', 'icon' => 'fa-right-to-bracket', 'hint' => 'Secure login'],
                    ['label' => 'Ops ERP', 'icon' => 'fa-gauge-high', 'hint' => 'Pickup to invoice'],
                    ['label' => 'Mobile Alerts', 'icon' => 'fa-mobile-screen', 'hint' => 'SMS · email · POD'],
                ],
                'products' => [
                    [
                        'eyebrow' => 'Customer portal',
                        'heading' => 'Secure login. Instant visibility.',
                        'body' => 'Clients sign in to Xpert Logistics with a clean, branded portal — User ID, password and forgot-password recovery. From there, bookings and shipment views stay one click away.',
                        'points' => [
                            'Dedicated client & franchise logins',
                            'Role-based access for shippers and partners',
                            'Built for everyday booking and status checks',
                        ],
                        'image' => 'tech/portal-login.png',
                        'image_alt' => 'Xpert Logistics portal login with technology illustration',
                        'frame' => 'split',
                    ],
                    [
                        'eyebrow' => 'Track & Trace',
                        'heading' => 'AWB tracking the way ops actually work.',
                        'body' => 'Enter AWB or invoice number and see packet status, origin–destination, consignor/consignee and a full tracking history — the same desk view your plants rely on.',
                        'points' => [
                            'AWB / invoice search',
                            'Live status bar (Booked → Delivered)',
                            'Station-wise tracking history',
                        ],
                        'image' => 'tech/track-trace.png',
                        'image_alt' => 'Xpert Track & Trace shipment status screen',
                        'frame' => 'browser',
                    ],
                    [
                        'eyebrow' => 'Operations stack',
                        'heading' => 'One ERP for pickup, ops and MIS.',
                        'body' => 'Branch teams run Dashboard, Pickup, Operation, Vendor, Client, Invoice and Reports from a single control surface — with AWB search and branch context always at hand.',
                        'points' => [
                            'Branch-aware workflows',
                            'AWB search in the header',
                            'MIS & admin reporting',
                        ],
                        'image' => 'tech/ops-dashboard.png',
                        'image_alt' => 'Xpert Logistics operations dashboard',
                        'frame' => 'browser',
                    ],
                ],
                'mobile' => [
                    'heading' => 'Mobile-ready milestones',
                    'body' => 'Field and plant teams get the updates that matter — without waiting for a desk call.',
                    'items' => [
                        ['icon' => 'fa-comment-sms', 'title' => 'SMS milestones', 'text' => 'Pickup, transit and delivery alerts on the phone.'],
                        ['icon' => 'fa-envelope-open-text', 'title' => 'Email digests', 'text' => 'Lane updates for shippers and consignees.'],
                        ['icon' => 'fa-camera', 'title' => 'Digital POD', 'text' => 'Instant proof of delivery via handheld capture.'],
                        ['icon' => 'fa-bell', 'title' => 'Exception alerts', 'text' => 'Hold, delay and reattempt flags pushed early.'],
                    ],
                ],
                'capabilities' => [
                    ['icon' => 'fa-satellite-dish', 'title' => 'GPRS & Bluetooth fleet', 'text' => 'Vehicles instrumented for capacity and location visibility.'],
                    ['icon' => 'fa-tower-cell', 'title' => 'Control Tower 24×7', 'text' => 'Specialists monitor lanes every day of the year.'],
                    ['icon' => 'fa-warehouse', 'title' => 'Warehouse systems', 'text' => 'Inventory accuracy and shipping-critical details in sync.'],
                    ['icon' => 'fa-diagram-project', 'title' => 'TMS integrations', 'text' => 'Connect e-commerce and accounting platforms cleanly.'],
                    ['icon' => 'fa-building', 'title' => 'IT-ready offices', 'text' => 'Pan-India desks on shared tools and SOPs.'],
                    ['icon' => 'fa-shield-halved', 'title' => 'Audit-friendly POD', 'text' => 'Close claims faster with digital delivery proof.'],
                ],
            ],
            'management' => [
                'title' => 'Our Management',
                'eyebrow' => 'Leadership',
                'lead' => 'The directory guiding Xpert Logistics — founded from an entrepreneurial start in 2015, now a multimodal logistics partner from Jamshedpur across India.',
                'image' => 'about-operations.png',
                'founded' => '2015',
                'story' => 'Xpert’s entrepreneurial roots go back to 2015, when Mr. Jay Prakash Bhanu began Gadget Box Retail Pvt Ltd. The business later entered transport under the Xpert Logistics banner — growing into an integrated supply-chain partner with surface, rail and air solutions.',
                'people' => [
                    [
                        'name' => 'Sunny Kumar',
                        'role' => 'Chief Executive Officer',
                        'location' => 'Jamshedpur, Jharkhand',
                        'since' => 'Leading Xpert Logistics as CEO',
                        'linkedin' => 'https://www.linkedin.com/in/kumar-sunny-26192b104/',
                        'initials' => 'SK',
                        'photo' => null,
                        'body' => 'Sunny Kumar is the Chief Executive Officer of Xpert Logistics. A strategic business leader in the logistics industry, he drives company direction, growth and day-to-day excellence — spanning multimodal operations, customer commitments and the quality culture behind “We Run With Quality.”',
                        'highlights' => [
                            'CEO — Xpert Logistics (Jamshedpur)',
                            'Strategic planning & logistics leadership',
                            'Focus on network reliability and customer outcomes',
                        ],
                    ],
                    [
                        'name' => 'Jay Prakash Bhanu',
                        'role' => 'Director',
                        'location' => 'Jamshedpur, Jharkhand',
                        'since' => 'Entrepreneurial foundation since 2015',
                        'linkedin' => null,
                        'initials' => 'JB',
                        'photo' => null,
                        'body' => 'Jay Prakash Bhanu is Director at Xpert Logistics. In 2015 he established Gadget Box Retail Pvt Ltd — the entrepreneurial seed that later entered the transport business as Xpert Logistics. He continues to guide governance and the long-term vision of the company from Jamshedpur.',
                        'highlights' => [
                            'Director — Xpert Logistics',
                            'Founded Gadget Box Retail Pvt Ltd (2015)',
                            'Steward of the company’s growth into logistics',
                        ],
                    ],
                ],
                'team' => [],
            ],
            'clientele' => [
                'title' => 'Clientele',
                'eyebrow' => 'About Us',
                'lead' => 'Xpert Logistics works with OEMs, tier-1s and industrial shippers who expect dock discipline — not marketing slogans. Our clientele page reflects partners who trust us with production-critical lanes across India.',
                'image' => 'service-multimodal.png',
                'clients' => self::clienteleClients(),
                'sectors' => self::clienteleSectors(),
                'featured' => self::featuredClientele(),
            ],
        ];
    }

    /**
     * Full deduplicated client roster (logo + name) used on the Clientele page.
     *
     * @return list<array{name: string, logo: string, sector: string}>
     */
    public static function clienteleClients(): array
    {
        static $clients = null;

        if ($clients !== null) {
            return $clients;
        }

        $fromDb = \App\Models\ClientLogo::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($fromDb->isNotEmpty()) {
            return $clients = $fromDb->map(fn ($row) => [
                'name' => (string) $row->name,
                'logo' => (string) $row->logo_path,
                'sector' => (string) ($row->sector ?: 'Auto components & engineering'),
            ])->all();
        }

        $path = resource_path('data/clientele.json');
        if (! is_file($path)) {
            return $clients = [];
        }

        /** @var list<array{name?: string, logo?: string, sector?: string}> $decoded */
        $decoded = json_decode((string) file_get_contents($path), true) ?: [];

        $clients = [];
        foreach ($decoded as $row) {
            if (empty($row['name']) || empty($row['logo'])) {
                continue;
            }
            $clients[] = [
                'name' => (string) $row['name'],
                'logo' => (string) $row['logo'],
                'sector' => (string) ($row['sector'] ?? 'Auto components & engineering'),
            ];
        }

        return $clients;
    }

    /**
     * @return list<string>
     */
    public static function clienteleSectors(): array
    {
        return collect(self::clienteleClients())
            ->pluck('sector')
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * Marquee / highlight brands for home & clientele hero strip.
     *
     * @return list<array{name: string, logo: string, sector: string}>
     */
    public static function featuredClientele(): array
    {
        $fromDb = \App\Models\ClientLogo::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($fromDb->isNotEmpty()) {
            return $fromDb->map(fn ($row) => [
                'name' => (string) $row->name,
                'logo' => (string) $row->logo_path,
                'sector' => (string) ($row->sector ?: 'Auto components & engineering'),
            ])->all();
        }

        $preferred = [
            'Tata Motors',
            'Bajaj Auto',
            'Tata Hitachi Construction Machinery',
            'Tata Toyo Radiator',
            'Lucas TVS',
            'Euler Motors',
            'Knorr-Bremse',
            'JMT Auto',
            'Bosch',
            'TAFE',
            'Motherson Sumi Wiring',
            'Endurance Technologies',
            'Sundram Fasteners',
            'Lear Automotive India',
            'ZF India',
            'Varroc Engineering',
            'Sansera Engineering',
            'RSB Transmissions',
            'Automotive Axles',
            'CJ DARCL Logistics',
        ];

        $byName = collect(self::clienteleClients())->keyBy('name');

        $featured = [];
        foreach ($preferred as $name) {
            if ($byName->has($name)) {
                $featured[] = $byName->get($name);
            }
        }

        return $featured;
    }

    /**
     * Live network offices (Our Locations / coverage page).
     *
     * @return list<array{city: string, role: string, address?: string, phone?: string|null, email?: string|null, state?: string, pincode?: string, code?: string}>
     */
    public static function networkOffices(): array
    {
        $phone = '6572277008';

        return [
            [
                'code' => 'JSR-HQ',
                'city' => 'Jamshedpur',
                'role' => 'Head Office',
                'state' => 'Jharkhand',
                'pincode' => '831016',
                'address' => 'Road No-04, House No-02, Parwati Nagar, Jojobera, (Tata Motors South Gate), JH',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'AMD-RG',
                'city' => 'Ahmadabad',
                'role' => 'Regional Office',
                'state' => 'Gujarat',
                'pincode' => '380002',
                'address' => 'J-48, SRI GHANTAKARAN, MAHAVIR COMERICAL MARKET, NEAR NEW CLOTH MARKET SARANGPUR, GJ',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'BLR-RG',
                'city' => 'Bangalore',
                'role' => 'Regional Office',
                'state' => 'Karnataka',
                'pincode' => '560022',
                'address' => 'No.140/70 3rd Main Road, Devraj Urs Truck Terminal industrial, Near Kanteerva Studio Main Road, Yeswanthpur, KA',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'MAA-RG',
                'city' => 'Chennai',
                'role' => 'Regional Office',
                'state' => 'Tamil Nadu',
                'pincode' => '600110',
                'address' => 'Warehouse No.74, First floor Adinath Nagar, Nearby Olive tree global school, Manjambakkam Opp. Philips Godown, Madhavaram, TN',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'DEL-RG',
                'city' => 'Delhi',
                'role' => 'Regional Office',
                'state' => 'Delhi',
                'pincode' => '110059',
                'address' => 'House no-292 Om Vihar Phase 1A Nawada Uttam Nagar, DL',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'PNT-RG',
                'city' => 'Pantnagar',
                'role' => 'Regional Office',
                'state' => 'Uttarakhand',
                'pincode' => '263153',
                'address' => 'Plot No- 5b-7, 5b-8, Khasera No 425, Sec-9, Sidcul, IIE Pantnagar, Udham Singh Nagar, UK',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'PIT-RG',
                'city' => 'Pithampur',
                'role' => 'Regional Office',
                'state' => 'Madhya Pradesh',
                'pincode' => '454775',
                'address' => 'Near Hotel Manal, Village- Sunrise, Town Banjari Pithampur, MP',
                'phone' => $phone,
                'email' => null,
            ],
            [
                'code' => 'PNQ-RG',
                'city' => 'Pune',
                'role' => 'Regional Office',
                'state' => 'Maharashtra',
                'pincode' => '410501',
                'address' => 'Gate no-207, Post-Kuruli Ganesh Nager, Near Ganesh Temple, Taluka Khade Dongre Vasti, MH',
                'phone' => $phone,
                'email' => null,
            ],
        ];
    }

    /**
     * @return list<array{title: string, excerpt: string, tag: string, slug: string, icon: string}>
     */
    public static function blogPosts(): array
    {
        return [
            [
                'title' => 'Protecting plant windows with multimodal lanes',
                'excerpt' => 'How Xpert mixes air, rail and road from East India so OEM docks see fewer missed slots and fewer panic QSS calls.',
                'tag' => 'Operations',
                'slug' => 'protecting-plant-windows-with-multimodal-lanes',
                'icon' => 'fa-diagram-project',
            ],
            [
                'title' => 'Service failure per million as a desk habit',
                'excerpt' => 'Why our teams treat SFPM as a daily review topic — not a poster on the wall — when automotive parts are on the truck.',
                'tag' => 'Quality',
                'slug' => 'service-failure-per-million-as-a-desk-habit',
                'icon' => 'fa-shield-halved',
            ],
            [
                'title' => 'Digital POD that finance and quality both accept',
                'excerpt' => 'Closing claims faster when handheld proof, AWB history and plant GRN stories finally match.',
                'tag' => 'Technology',
                'slug' => 'digital-pod-that-finance-and-quality-both-accept',
                'icon' => 'fa-microchip',
            ],
            [
                'title' => 'ODC moves start with the survey, not the trailer',
                'excerpt' => 'A practical Xpert checklist for route, permits and site access before outsize machinery leaves the yard.',
                'tag' => 'Project Cargo',
                'slug' => 'odc-moves-start-with-the-survey-not-the-trailer',
                'icon' => 'fa-truck-ramp-box',
            ],
            [
                'title' => 'Warehouse KPIs sales teams can defend',
                'excerpt' => 'Inventory accuracy, pick quality and dock TAT — the three numbers that keep customer promises honest.',
                'tag' => 'Warehousing',
                'slug' => 'warehouse-kpis-sales-teams-can-defend',
                'icon' => 'fa-warehouse',
            ],
            [
                'title' => 'Why Jamshedpur is a logistics advantage',
                'excerpt' => 'East India corridors, auto supplier density and a control tower that still answers the phone after shift change.',
                'tag' => 'Network',
                'slug' => 'why-jamshedpur-is-a-logistics-advantage',
                'icon' => 'fa-map-location-dot',
            ],
        ];
    }

    /**
     * @return array{title: string, excerpt: string, tag: string, slug: string, icon: string}|null
     */
    public static function blogPostMeta(string $titleOrSlug): ?array
    {
        foreach (self::blogPosts() as $post) {
            if ($post['slug'] === $titleOrSlug || $post['title'] === $titleOrSlug) {
                return $post;
            }
        }

        return null;
    }

    /**
     * @return list<array{title: string, location: string, dept: string}>
     */
    public static function careers(): array
    {
        return [
            ['title' => 'Hub Operations Executive', 'location' => 'Jamshedpur / Regional Hubs', 'dept' => 'Operations'],
            ['title' => 'Sales Manager — Enterprise', 'location' => 'East / North / Pan-India', 'dept' => 'Sales'],
            ['title' => 'Customer Service Executive', 'location' => 'Control Tower — Jamshedpur', 'dept' => 'Customer Service'],
            ['title' => 'Warehouse Supervisor', 'location' => 'Warehouse locations', 'dept' => 'Warehousing'],
            ['title' => 'QSS Desk Executive', 'location' => 'Metro corridors', 'dept' => 'QSS'],
        ];
    }

    /**
     * @return list<string>
     */
    public static function bannedItems(): array
    {
        return [
            'Explosives, ammunition and fireworks',
            'Flammable liquids, gases and solids (unless authorized DG handling)',
            'Toxic, infectious or radioactive materials',
            'Illegal narcotics and controlled substances',
            'Currency, bullion and high-value negotiable instruments (without prior approval)',
            'Live animals (unless specialized service agreed)',
            'Human remains and perishable biohazards',
            'Counterfeit or prohibited goods under Indian law',
            'Lithium batteries outside declared packing rules',
            'Any item restricted by airline, rail or highway authorities',
            'Hazardous chemicals restricted under ADR / IATA without clearance',
        ];
    }

    /**
     * Journey / key-facts year chips for the About page.
     *
     * @return list<array{year: int, items: list<string>}>
     */
    public static function keyFacts(): array
    {
        return [
            ['year' => 2024, 'items' => [
                'OEM & tier-1 lanes deepened across East and West India',
                'Clientele roster expanded with automotive supplier clusters',
                'QSS desk strengthened for plant-critical same-day moves',
                'Track & Trace and digital POD usage widened across hubs',
                'Reusable packaging loops rolled out for selected auto accounts',
            ]],
            ['year' => 2023, 'items' => [
                'Regional desks active in Pune, Ahmedabad, Bangalore, Chennai, Delhi/NCR',
                'Rail + surface hybrid lanes tuned for cost-sensitive long haul',
                'Warehouse and cross-dock support expanded for FG and parts',
                'Enterprise sales focus on dock TAT and SFPM reviews',
            ]],
            ['year' => 2022, 'items' => [
                'International air & ocean coordination desk matured',
                'ODC / project cargo surveys standardised before axle booking',
                'Pantnagar and Pithampur corridors treated as priority auto belts',
                'Control-tower exception handling made a daily ops ritual',
            ]],
            ['year' => 2021, 'items' => [
                'Multimodal planning desk formalised (air / rail / road)',
                'GPS and e-lock options offered on high-value surface lanes',
                'Packaging programmes aligned to automotive part protection',
                'Jamshedpur HQ remained the primary customer care anchor',
            ]],
            ['year' => 2020, 'items' => [
                'Operations adapted for essential industrial freight continuity',
                'Digital AWB status shared more widely with plant teams',
                'QSS positioned for stock-out and line-stop emergencies',
                'Network partners aligned on shared SOP language',
            ]],
            ['year' => 2019, 'items' => [
                'Project cargo & ODC capability introduced',
                'Warehousing offered as an extension of surface lanes',
                'Franchise and associate partner conversations started',
                'Focus on East India first-mile into national trunks',
            ]],
            ['year' => 2018, 'items' => [
                'Quality culture framed around We Run With Quality',
                'Surface FTL / PTL products clarified for enterprise shippers',
                'Regional office footprint began beyond Jamshedpur',
                'Customer portal and ops ERP adoption increased',
            ]],
            ['year' => 2017, 'items' => [
                'QSS — Quicker Smart Service — launched for urgent metro moves',
                'Rail freight combinations offered with station–door links',
                'Air freight desk used for critical spares and samples',
                'Automotive milk-run patterns entered regular planning',
            ]],
            ['year' => 2016, 'items' => [
                'Transport operations scaled under the Xpert Logistics banner',
                'Surface network built around plant docks and vendor clusters',
                'Track & Trace made a standard customer promise',
                'Team grew around Jamshedpur control and field desks',
            ]],
            ['year' => 2015, 'items' => [
                'Entrepreneurial foundation: Gadget Box Retail Pvt Ltd (Mr. Jay Prakash Bhanu)',
                'Entry into transport laid the ground for Xpert Logistics',
                'Jamshedpur chosen as the lasting home base',
                'Early lanes focused on reliability over brochure coverage maps',
            ]],
        ];
    }
}
