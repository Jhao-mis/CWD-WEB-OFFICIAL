<?php
// Tawagin ang database connection mula sa root folder gamit ang __DIR__
require_once __DIR__ . '/../db.php';

// 1. KUNIN ANG MGA DATOS PARA SA BOARD OF DIRECTORS
$stmtChair = $conn->prepare("SELECT * FROM people WHERE category = 'board' AND is_featured = 1 LIMIT 1");
$stmtChair->execute();
$chairperson = $stmtChair->fetch(PDO::FETCH_ASSOC);

$stmtBoard = $conn->prepare("SELECT * FROM people WHERE category = 'board' AND is_featured = 0 ORDER BY display_order ASC");
$stmtBoard->execute();
$otherBoardMembers = $stmtBoard->fetchAll(PDO::FETCH_ASSOC);

// 2. KUNIN ANG MGA DATOS PARA SA MANAGEMENT (OGM Head / General Manager)
$stmtGM = $conn->prepare("SELECT * FROM people WHERE category = 'management' AND department_group = 'OGM' AND is_featured = 1 LIMIT 1");
$stmtGM->execute();
$generalManager = $stmtGM->fetch(PDO::FETCH_ASSOC);

$stmtOGMStaff = $conn->prepare("SELECT * FROM people WHERE category = 'management' AND department_group = 'OGM' AND is_featured = 0 ORDER BY display_order ASC");
$stmtOGMStaff->execute();
$ogmStaffList = $stmtOGMStaff->fetchAll(PDO::FETCH_ASSOC);

// Listahan ng mga departamento para sa loop ng Key Personnel
$departments = ['Administrative', 'Finance', 'Commercial', 'Technical Services', 'Operations'];
?>

<!-- Guiding Principles & The Organization -->
<section class="container mx-auto px-4 lg:px-8 mb-4">

    <div class="mb-10">
        <h3 class="text-4xl font-black text-[#1a589e] uppercase tracking-wide text-center mt-8" id="History">Who We Are
        </h3><br>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 lg:gap-16">

        <!-- SIDEBAR NAVIGATION -->
        <aside class="w-full lg:w-80 sidebar-nav space-y-6">

            <!-- Section: Guiding Principles -->
            <div class="space-y-1.5">
                <span class="block px-3 text-xs font-bold uppercase tracking-wider text-slate-400 italic">
                    Guiding Principles
                </span>

                <button onclick="switchTab(event, 'mission')"
                    class="tab-card active w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-bullseye mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Mission</span>
                </button>

                <button onclick="switchTab(event, 'vision')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-eye mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Vision</span>
                </button>

                <button onclick="switchTab(event, 'values')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-heart mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Core Values</span>
                </button>

                <button onclick="switchTab(event, 'policy')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-medal mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Quality Policy</span>
                </button>

                <button onclick="switchTab(event, 'gadgoals')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-venus-mars mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>GAD Goals</span>
                </button>
            </div>

            <!-- Section: The Organization -->
            <div class="space-y-1.5">
                <span class="block px-3 text-xs font-bold uppercase tracking-wider text-slate-400 italic">
                    The Organization
                </span>

                <button onclick="switchTab(event, 'board')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-users-rectangle mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Board of Directors</span>
                </button>

                <button onclick="switchTab(event, 'management')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-user-tie mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Key Personnel</span>
                </button>

                <button onclick="switchTab(event, 'tree')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm">
                    <i class="fa-solid fa-sitemap mr-3 text-base shrink-0 w-5 text-center"></i>
                    <span>Organizational Chart</span>
                </button>

            </div>

            <!-- Section: Others -->
            <div class="space-y-1.5">
                <span class="block px-3 text-xs font-bold uppercase tracking-wider text-slate-400 italic">
                    Others
                </span>

                <button onclick="switchTab(event, 'pts')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm gap-3">
                    <!-- Image Container matching icon dimensions -->
                    <div class="shrink-0 w-5 h-5 flex items-center justify-center">
                        <img src="img/icons/PTS.png" alt="Transparency Seal"
                            class="max-w-full max-h-full object-contain"
                            onerror="this.src='https://placehold.co/24x24?text=TS'">
                    </div>
                    <span class="leading-tight">Philippine Transparency Seal</span>
                </button>

                <button onclick="switchTab(event, 'old')"
                    class="tab-card w-full flex items-center px-4 py-3 text-left rounded-xl transition-all duration-200 font-bold text-sm gap-3">
                    <!-- Image Container matching icon dimensions -->
                    <div class="shrink-0 w-5 h-5 flex items-center justify-center">
                        <img src="img/cwd2471.png" alt="CWD Archive Website"
                            class="max-w-full max-h-full object-contain"
                            onerror="this.src='https://placehold.co/24x24?text=TS'">
                    </div>
                    <span class="leading-tight">CWD Archive Website</span>
                </button>

                


            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <article class="flex-1">
            <div
                class="bg-white rounded-[2rem] p-8 lg:p-14 shadow-2xl shadow-slate-200/60 border border-slate-100 min-h-[500px]">

                <!-- Mission -->
                <div id="mission" class="tab-content active">

                    <!-- Section Title -->
                    <h2 class="text-2xl font-black mb-6 text-[#1a589e] flex items-center gap-2">
                        <i class="fa-solid fa-bullseye"></i>
                        <span>Our Mission</span>
                    </h2>

                    <!-- Introduction Text -->
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        The Calamba Water District, hereinafter referred to as "District," upholds the following
                        principles embodied in its vision, mission and core values.
                    </p>

                    <!-- Mission Highlight Box -->
                    <div class="p-6 bg-blue-50/60 rounded-xl border-l-4 border-[#1a589e]">
                        <p class="font-semibold text-sm md:text-base text-blue-950 leading-relaxed text-justify mb-0">
                            The District will ensure the women and men in Calamba City to equitably access potable water
                            24/7 and will promote participative discussion and feedback to enhancing services.
                        </p>
                    </div>

                </div>

                <!-- Vision -->
                <div id="vision" class="tab-content">

                    <!-- Section Title -->
                    <h2 class="text-2xl font-black mb-6 text-[#1a589e] flex items-center gap-2">
                        <i class="fa-solid fa-eye"></i>
                        <span>Our Vision</span>
                    </h2>

                    <!-- Introduction Text -->
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        The Calamba Water District, hereinafter referred to as "District," upholds the following
                        principles embodied in its vision, mission and core values.
                    </p>

                    <!-- Vision Highlight Box -->
                    <div class="p-6 bg-blue-50/60 rounded-xl border-l-4 border-[#1a589e]">
                        <p class="font-semibold text-sm md:text-base text-blue-950 leading-relaxed text-justify mb-0">
                            A gender responsive water district providing the highest quality of service to ensure
                            continuous supply of potable water at an affordable cost to women and men in Calamba City,
                            and committed to an environmental preservation and protection.
                        </p>
                    </div>

                </div>

                <!-- Core Values -->
                <div id="values" class="tab-content">

                    <h2 class="text-2xl font-black mb-6 text-[#1a589e] flex items-center gap-2">
                        <i class="fa-solid fa-heart"></i>
                        <span>Core Values</span>
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        The Calamba Water District upholds the following principles embodied in its vision, mission and
                        core values.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Knowledgeability
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    Wisdom as evidenced by possession of knowledge.
                                </p>
                            </div>
                        </div>

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Dedication
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    Wholehearted devotion to one's work.
                                </p>
                            </div>
                        </div>

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Commitment
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    Pledging one's self to a purposeful endeavor, while practicing righteous beliefs and
                                    faithfully adhering to those beliefs; It is also referred to as “Persistence with
                                    Purpose."
                                </p>
                            </div>
                        </div>

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Loyalty
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    Means being absolutely true at all times in any circumstances.
                                </p>
                            </div>
                        </div>

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Integrity
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    Possession of strong moral character.
                                </p>
                            </div>
                        </div>

                        <div
                            class="p-5 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <h4 class="font-extrabold text-lg text-[#1a589e] tracking-wide mb-2 uppercase">
                                    Simple Living
                                </h4>
                                <p class="text-xs md:text-sm text-slate-600 leading-relaxed text-justify">
                                    The act of moving from a lifestyle of greater consumption towards a lifestyle based
                                    on voluntary simplicity.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Quality Policy -->
                <div id="policy" class="tab-content">

                    <!-- Section Title -->
                    <h2 class="text-2xl font-black mb-6 text-[#1a589e] flex items-center gap-2">
                        <i class="fa-solid fa-medal"></i>
                        <span>Quality Policy</span>
                    </h2>

                    <!-- Introduction Paragraphs -->
                    <div class="text-sm text-slate-600 leading-relaxed space-y-4 mb-6 text-justify">
                        <p>
                            The Calamba Water District is dedicated to effectively provide our water management services
                            that meet or exceed our customers' requirements, expectations and conformance to all quality
                            parameters required by the international and statutory standards.
                        </p>
                        <p>
                            In order to achieve this goal, we think and act as a team to give our customers the best
                            service that we can give. Towards this end, we commit:
                        </p>
                    </div>

                    <!-- Commitments Highlight Box -->
                    <div class="p-6 bg-blue-50/60 rounded-xl border-l-4 border-[#1a589e]">
                        <ul class="space-y-4 font-semibold text-xs md:text-sm text-blue-950 text-justify list-none">

                            <li class="flex items-start gap-3">
                                <i class="fa fa-check-circle text-[#1a589e] text-base shrink-0 mt-0.5"
                                    aria-hidden="true"></i>
                                <span>To meet, if not exceed, the standards set by the Philippine National Standard for
                                    Drinking Water (PNSDW).</span>
                            </li>

                            <li class="flex items-start gap-3">
                                <i class="fa fa-check-circle text-[#1a589e] text-base shrink-0 mt-0.5"
                                    aria-hidden="true"></i>
                                <span>To communicate our quality policy with our customers, and all other interested
                                    parties and encourage our employees to embrace quality as their personal commitment
                                    to the water district.</span>
                            </li>

                            <li class="flex items-start gap-3">
                                <i class="fa fa-check-circle text-[#1a589e] text-base shrink-0 mt-0.5"
                                    aria-hidden="true"></i>
                                <span>To identify areas for continual improvement by conducting regular review of the
                                    Quality Management System and subjecting the performance of Calamba Water District
                                    to regular internal audit.</span>
                            </li>

                        </ul>
                    </div>

                </div>

                <!-- GAD Goals -->
                <div id="gadgoals" class="tab-content">

                    <!-- Main Section Title -->
                    <h2 class="text-2xl font-black mb-6 text-[#1a589e] flex items-center gap-2">
                        <i class="fa-solid fa-venus-mars"></i>
                        <span>GAD Goals</span>
                    </h2>

                    <!-- Mission Section -->
                    <div class="mb-6">
                        <span
                            class="block text-sm font-bold uppercase tracking-wider text-[#1a589e] mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-bullseye text-xs"></i> Mission
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed text-justify">
                            The District will ensure the women and men in Calamba City to equitably access potable water
                            24/7 and will promote participative discussion and feedback to enhancing services.
                        </p>
                    </div>

                    <!-- Vision Section -->
                    <div class="mb-8">
                        <span
                            class="block text-sm font-bold uppercase tracking-wider text-[#1a589e] mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-eye text-xs"></i> Vision
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed text-justify">
                            A gender responsive water district providing the highest quality of service to ensure
                            continuous supply of potable water at an affordable cost to women and men in Calamba City,
                            and committed to an environmental preservation and protection.
                        </p>
                    </div>

                    <!-- Core Values Section -->
                    <div class="mb-8">
                        <span
                            class="block text-sm font-bold uppercase tracking-wider text-[#1a589e] mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-heart text-xs"></i> Core Values
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Knowledgeability</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Dedication</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Commitment</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Loyalty</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Integrity</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Simple Living</h4>
                            </div>
                            <div
                                class="p-4 rounded-xl bg-blue-50/60 border-l-4 border-[#1a589e] hover:bg-blue-50 hover:border-blue-500 transition-all duration-200">
                                <h4 class="font-bold text-sm text-[#1a589e]">Gender Responsive</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Goals Section -->
                    <div class="mb-8">
                        <span
                            class="block text-sm font-bold uppercase tracking-wider text-[#1a589e] mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-anchor text-xs"></i> Goals
                        </span>
                        <div class="p-5 bg-blue-50/60 rounded-xl border-l-4 border-[#1a589e]">
                            <ol class="space-y-3 font-semibold text-xs md:text-sm text-blue-950 text-justify list-none">
                                <li class="flex items-start gap-2">
                                    <span class="shrink-0 text-[#1a589e]">1.</span>
                                    <span>To mainstream gender in policies, people, programs and services, and enabling
                                        mechanisms for a gender responsive Calamba Water District.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="shrink-0 text-[#1a589e]">2.</span>
                                    <span>To strengthen the participation of external clients in stakeholder's
                                        discussions as partners to equally contribute and benefit in identifying and
                                        addressing needs and concerns.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="shrink-0 text-[#1a589e]">3.</span>
                                    <span>Enhance the capacity of internal clients to develop gender lens and address
                                        gender concerns in the performance of its mandate and programs.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="shrink-0 text-[#1a589e]">4.</span>
                                    <span>To serve as a model to institutionalize GAD across all water districts.</span>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- Quality Policy Section -->
                    <div class="mb-6">
                        <span
                            class="block text-sm font-bold uppercase tracking-wider text-[#1a589e] mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-medal text-xs"></i> Quality Policy
                        </span>
                        <p class="text-sm text-slate-600 leading-relaxed text-justify mb-4">
                            At Calamba Water District (CWD), we are committed to providing safe, reliable, and
                            sustainable water services by embracing our core principles. Our commitment as a
                            gender-responsive water district includes actively promoting gender equality and inclusion
                            in all aspects of our operations and service delivery, recognizing that water access, use,
                            and management impact all genders differently.
                        </p>

                        <!-- CWD Acronym Breakdown Box -->
                        <div class="p-6 bg-blue-50/60 rounded-xl border-l-4 border-[#1a589e]">
                            <ol class="list-none space-y-6 text-justify">

                                <!-- C - Commitment -->
                                <li>
                                    <div class="flex items-start gap-4 mb-2">
                                        <span class="font-black text-4xl leading-none text-[#1a589e]">C</span>
                                        <span class="text-base font-bold text-blue-950 pt-1">Commitment to Compliance to
                                            Quality Standards, Customer Satisfaction, and Community Inclusion</span>
                                    </div>
                                    <ul
                                        class="list-disc pl-5 ml-9 space-y-1.5 text-xs md:text-sm font-normal text-blue-900/90">
                                        <li>Comply with the Philippine National Standards for Drinking Water (PNSDW),
                                            statutory, regulatory, and international requirements, including those
                                            promoting gender equality and non-discrimination.</li>
                                        <li>Consistently meet or exceed customer requirements and expectations by
                                            understanding and addressing the diverse water needs of all community
                                            members, particularly women and marginalized groups who often bear the
                                            primary responsibility for water collection and household water management.
                                        </li>
                                    </ul>
                                </li>

                                <!-- W - Workforce -->
                                <li>
                                    <div class="flex items-start gap-4 mb-2">
                                        <span class="font-black text-4xl leading-none text-[#1a589e]">W</span>
                                        <span class="text-base font-bold text-blue-950 pt-1">Workforce Engagement,
                                            Continuous Improvement, and Welcoming Environment</span>
                                    </div>
                                    <ul
                                        class="list-disc pl-5 ml-9 space-y-1.5 text-xs md:text-sm font-normal text-blue-900/90">
                                        <li>Work as a team and empower all employees, regardless of gender, to take
                                            ownership of quality as a personal responsibility. This includes promoting
                                            equal opportunities for training, career advancement, and leadership roles
                                            for all genders.</li>
                                        <li>Enhance our Quality Management System (QMS) through regular reviews, audits,
                                            and continual improvement initiatives, with a specific focus on identifying
                                            and addressing potential gender-based disparities in the workplace and
                                            in-service delivery.</li>
                                        <li>Foster a respectful, inclusive, and safe working environment free from
                                            harassment and discrimination for all genders in our workforce.</li>
                                    </ul>
                                </li>

                                <!-- D - Dedication -->
                                <li>
                                    <div class="flex items-start gap-4 mb-2">
                                        <span class="font-black text-4xl leading-none text-[#1a589e]">D</span>
                                        <span class="text-base font-bold text-blue-950 pt-1">Dedication to
                                            Sustainability, Service Excellence, and Diversity</span>
                                    </div>
                                    <ul
                                        class="list-disc pl-5 ml-9 space-y-1.5 text-xs md:text-sm font-normal text-blue-900/90">
                                        <li>Deliver services that ensure long-term water security, resource efficiency,
                                            and environmental stewardship by integrating gender perspectives into
                                            planning and decision-making and implementation processes, recognizing
                                            women's critical roles in water conservation and resource management.</li>
                                        <li>Demonstrate excellence in public service through accountability,
                                            transparency, and innovation, ensuring that feedback mechanisms and
                                            grievance procedures are accessible and responsive to the needs of all
                                            community members, including those who are often underrepresented.</li>
                                    </ul>
                                </li>

                            </ol>
                        </div>
                    </div>

                </div>


                <!-- Board -->
                <div id="board" class="tab-content py-8">
                    <!-- Main Title -->
                    <div class="text-center mb-16">
                        <h2 class="text-3xl text-center font-black mb-8 text-[#1a589e] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-users-rectangle"></i> Board of Directors
                        </h2>
                        
                    </div>

                    <!-- MAIN CONTAINER PARA SA LAHAT NG BOD -->
                    <div class="max-w-5xl mx-auto px-4">

                        <!-- LEVEL 1: Chairperson (Featured - Slightly Bigger) -->
                        <?php if ($chairperson): ?>
                            <div class="flex justify-center mb-12">
                                <div class="relative group max-w-[420px] w-full">
                                    <div
                                        class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-[2rem] blur opacity-10 group-hover:opacity-30 transition duration-1000">
                                    </div>
                                    <div
                                        class="relative bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100">
                                        <div class="aspect-[4/5] overflow-hidden bg-slate-100">
                                            <img src="<?php echo htmlspecialchars($chairperson['image_path']); ?>"
                                                alt="<?php echo htmlspecialchars($chairperson['full_name']); ?>"
                                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                        </div>
                                        <div class="p-6 text-center bg-white border-t border-slate-50">
                                            <p class="text-xl font-black text-slate-900 tracking-tight mb-1">
                                                <?php echo htmlspecialchars($chairperson['full_name']); ?>
                                            </p>
                                            <p class="text-[#1a589e] font-bold text-xs uppercase tracking-[0.2em]">
                                                <?php echo htmlspecialchars($chairperson['position']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- LEVEL 2: Other Board Members Grid (Malaki na rin, naka-2 columns) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <?php foreach ($otherBoardMembers as $member): ?>
                                <div
                                    class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 group transition-all hover:shadow-2xl">
                                    <div class="aspect-[4/5] overflow-hidden bg-slate-50">
                                        <img src="<?php echo htmlspecialchars($member['image_path']); ?>"
                                            alt="<?php echo htmlspecialchars($member['full_name']); ?>"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                    <div class="p-6 text-center">
                                        <h4 class="text-lg font-extrabold text-slate-800 leading-tight">
                                            <?php echo htmlspecialchars($member['full_name']); ?>
                                        </h4>
                                        <p class="text-blue-600 text-[10px] font-bold uppercase mt-2 tracking-wider">
                                            <?php echo htmlspecialchars($member['position']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>


                </div>

                <!-- Management -->
                <div id="management" class="tab-content">

                    <div class="text-center mb-16">
                        <h2 class="text-3xl text-center font-black mb-8 text-[#1a589e] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-tie"></i> Key Personnel
                        </h2>
                        
                    </div>

                    <div class="max-w-5xl mx-auto px-4">

                        <!-- LEVEL 1: General Manager (Featured - Slightly Bigger) -->
                        <?php if ($generalManager): ?>
                            <div class="mb-16">
                                <h3 class="text-xl font-bold text-slate-400 uppercase tracking-[0.2em] text-center mb-10">
                                    Office of the General Manager
                                </h3>
                                <div class="flex justify-center">
                                    <div class="relative group max-w-[420px] w-full">
                                        <div
                                            class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-[2.5rem] blur opacity-25 group-hover:opacity-50 transition duration-1000">
                                        </div>
                                        <div
                                            class="relative bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">
                                            <div class="aspect-[4/5] overflow-hidden bg-slate-100">
                                                <img src="<?php echo htmlspecialchars($generalManager['image_path']); ?>"
                                                    alt="<?php echo htmlspecialchars($generalManager['full_name']); ?>"
                                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                            </div>
                                            <div class="p-8 text-center bg-white">
                                                <p class="text-2xl font-black text-slate-900 tracking-tight mb-1">
                                                    <?php echo htmlspecialchars($generalManager['full_name']); ?>
                                                </p>
                                                <p class="text-[#1a589e] font-bold text-sm uppercase tracking-widest">
                                                    <?php echo htmlspecialchars($generalManager['position']); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- OGM Staff Grid (Internal Control & MIS) - Naka-center at kasing-laki na ng Division Managers -->
                        <?php if (!empty($ogmStaffList)): ?>
                            <div class="flex flex-wrap justify-center gap-8 mb-16">
                                <?php foreach ($ogmStaffList as $staff): ?>
                                    <div
                                        class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 group transition-all hover:shadow-2xl w-full max-w-[280px]">
                                        <div class="aspect-[4/5] overflow-hidden bg-slate-50">
                                            <img src="<?php echo htmlspecialchars($staff['image_path']); ?>"
                                                alt="<?php echo htmlspecialchars($staff['full_name']); ?>"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        </div>
                                        <div class="p-6 text-center">
                                            <h4 class="text-lg font-extrabold text-slate-800 leading-tight">
                                                <?php echo htmlspecialchars($staff['full_name']); ?>
                                            </h4>
                                            <p class="text-blue-600 text-[10px] font-bold uppercase mt-2 tracking-wider">
                                                <?php echo htmlspecialchars($staff['position']); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- LOOP PARA SA IBA PANG MGA DEPARTAMENTO -->
                        <?php foreach ($departments as $deptName):
                            $stmtDeptHead = $conn->prepare("SELECT * FROM people WHERE category = 'management' AND department_group = ? AND is_featured = 1 LIMIT 1");
                            $stmtDeptHead->execute([$deptName]);
                            $deptHead = $stmtDeptHead->fetch(PDO::FETCH_ASSOC);

                            $stmtDivs = $conn->prepare("SELECT * FROM people WHERE category = 'management' AND department_group = ? AND is_featured = 0 ORDER BY display_order ASC");
                            $stmtDivs->execute([$deptName]);
                            $divisions = $stmtDivs->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <div class="mb-16">
                                <h3 class="text-xl font-bold text-slate-400 uppercase tracking-[0.2em] text-center mb-10">
                                    <?php echo $deptName; ?> Department
                                </h3>

                                <!-- Department Manager (Featured sa taas ng departamento) -->
                                <?php if ($deptHead): ?>
                                    <div class="flex justify-center mb-8">
                                        <div class="relative group max-w-[420px] w-full">
                                            <div
                                                class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 group transition-all hover:shadow-2xl">
                                                <div class="aspect-[4/5] overflow-hidden bg-slate-50">
                                                    <img src="<?php echo htmlspecialchars($deptHead['image_path']); ?>"
                                                        alt="<?php echo htmlspecialchars($deptHead['full_name']); ?>"
                                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                                </div>
                                                <div class="p-6 text-center">
                                                    <h4 class="text-xl font-black text-slate-900 tracking-tight mb-1">
                                                        <?php echo htmlspecialchars($deptHead['full_name']); ?>
                                                    </h4>
                                                    <p class="text-[#1a589e] font-bold text-xs uppercase tracking-[0.2em]">
                                                        <?php echo htmlspecialchars($deptHead['position']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Division Managers Grid sa ilalim ng Departamento - Naka-center flexbox para kahit konti lang, naka-gitna pa rin -->
                                <?php if (!empty($divisions)): ?>
                                    <div class="flex flex-wrap justify-center gap-8">
                                        <?php foreach ($divisions as $div): ?>
                                            <div
                                                class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100 group transition-all hover:shadow-2xl w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.4rem)] max-w-[350px]">
                                                <div class="aspect-[4/5] overflow-hidden bg-slate-50">
                                                    <img src="<?php echo htmlspecialchars($div['image_path']); ?>"
                                                        alt="<?php echo htmlspecialchars($div['full_name']); ?>"
                                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                                </div>
                                                <div class="p-6 text-center">
                                                    <h4 class="text-lg font-extrabold text-slate-800 leading-tight">
                                                        <?php echo htmlspecialchars($div['full_name']); ?>
                                                    </h4>
                                                    <p class="text-blue-600 text-[10px] font-bold uppercase mt-2 tracking-wider">
                                                        <?php echo htmlspecialchars($div['position']); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                    </div>


                </div>

                <!-- Org Chart Tab Content -->
                <div id="tree" class="tab-content hidden">
                    <h2
                        class="text-3xl text-center font-black mb-8 text-[#1a589e] flex items-center justify-center gap-2">
                        <i class="fa-solid fa-sitemap"></i>
                        <span>Organizational Chart</span>
                    </h2>
                    <div id="balkan-tree-container"
                        style="width: 100%; height: 600px; background-color: #ffffff; border-radius: 1rem; overflow: hidden;">
                        <p class="text-xs text-slate-500 font-medium">

                        </p>
                    </div>

                </div>

                <!-- INTERACTIVE POP-UP MODAL CONTAINER -->
                <div id="orgChartModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle"
                    class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 overflow-hidden">

                    <div
                        class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-5xl max-h-full flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">

                        <!-- Modal Header -->
                        <div
                            class="px-5 py-4 sm:px-7 sm:py-5 bg-gradient-to-r from-[#1a589e] to-[#15467e] text-white flex items-center gap-4 shrink-0">
                            <div class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-sitemap text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <span id="modalCategory"
                                    class="block text-[11px] uppercase tracking-widest text-blue-200 font-bold">
                                    Department View
                                </span>
                                <h3 id="modalTitle" class="text-xl sm:text-2xl font-black leading-tight">Department Name
                                </h3>
                            </div>
                        </div>

                        <!-- Modal Dynamic Scrollable Body -->
                        <div id="modalBody" class="p-4 sm:p-6 overflow-y-auto flex-1 bg-slate-50/50">
                            <!-- Dynamic Hierarchy Content inserted via JavaScript -->
                        </div>

                        <!-- Modal Footer -->
                        <div
                            class="px-5 py-3 sm:px-7 bg-white border-t border-slate-100 flex items-center justify-between gap-4 shrink-0">
                            <p class="hidden sm:block text-xs text-slate-500">
                                Scroll to zoom &middot; Drag to pan &middot; Esc to close
                            </p>
                            <button onclick="closeOrgModal()"
                                class="ml-auto px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm rounded-xl transition-colors">
                                Close View
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Philippine Transparency Seal -->
                <div id="pts" class="tab-content">

                    <div class="prose prose-slate max-w-none text-slate-600 text-lg leading-relaxed">
                        <div
                            class="max-w-md mx-auto my-8 overflow-hidden bg-white rounded-3xl  transition-shadow duration-300">
                            <div class="p-8 flex flex-col items-center text-center">

                                <!-- Image Container -->
                                <div class="w-40 h-40 mb-6 p-4 flex items-center justify-center">
                                    <img src="img/icons/PTS.png" alt="Philippine Transparency Seal"
                                        class="max-w-full max-h-full object-contain"
                                        onerror="this.src='https://placehold.co/80x80?text=PTS'">
                                </div>

                                <!-- Content -->
                                <h3 class="text-2xl text-center font-black mb-6 text-[#1a589e]">
                                    Philippine Transparency Seal
                                </h3>
                                <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                                    We are committed to openness! Easily access
                                    public documents, financial reports, and compliance data as mandated by
                                    government
                                    standards.
                                </p>

                                <!-- Redirect Button -->
                                <a href="transpc"
                                    class="inline-flex items-center justify-center px-8 py-3 bg-[#1a589e] text-white font-semibold rounded-full hover:bg-[#15467e] transition-colors duration-200 group">
                                    See Page
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Old Website -->
                <div id="old" class="tab-content">

                    <div class="prose prose-slate max-w-none text-slate-600 text-lg leading-relaxed">
                        <div
                            class="max-w-md mx-auto my-8 overflow-hidden bg-white rounded-3xl  transition-shadow duration-300">
                            <div class="p-8 flex flex-col items-center text-center">

                                <!-- Image Container -->
                                <div class="w-40 h-40 mb-6 p-4 flex items-center justify-center">
                                    <img src="img/cwd2471.png" alt="Calamba Water District"
                                        class="max-w-full max-h-full object-contain"
                                        onerror="this.src='https://placehold.co/80x80?text=PTS'">
                                </div>

                                <!-- Content -->
                                <h3 class="text-2xl text-center font-black mb-6 text-[#1a589e]">
                                    Calamba Water District Archive Website
                                </h3>
                                <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                                    Need to access archived documents? Access CWD's old website and get archived files.
                                </p>

                                <!-- Redirect Button -->
                                <a href="https://cwd.com.ph/index.html" target="_blank"
                                    class="inline-flex items-center justify-center px-8 py-3 bg-[#1a589e] text-white font-semibold rounded-full hover:bg-[#15467e] transition-colors duration-200 group">
                                    See Page
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                

            </div>

    </div>
    </article>
    </div>

</section>