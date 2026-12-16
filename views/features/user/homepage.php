<?php
    use App\Repositories\UserRepository;
    use App\Repositories\ProjectRepository;
    use App\Repositories\EducationRepository;
    use App\Repositories\CertificateRepository;
    use App\Repositories\LinkRepository;
    use App\Services\UserService;

    $user = null;
    try {
        $userService = new UserService(new UserRepository());
        $user = $userService->get(1);
    } catch (\Throwable $e) {
        $user = null;
    }

    $projects     = [];
    $educations   = [];
    $certificates = [];
    $links        = [];

    try { $projects = (new ProjectRepository())->selected(); } catch (\Throwable $e) { $projects = []; }
    try { $educations = (new EducationRepository())->all(); } catch (\Throwable $e) { $educations = []; }
    try { $certificates = (new CertificateRepository())->all(); } catch (\Throwable $e) { $certificates = []; }
    try { $links = (new LinkRepository())->all(); } catch (\Throwable $e) { $links = []; }

    $fullName  = $user ? $user->fullName() : 'Your Name';
    $firstName = $user ? $user->firstName : 'Your';
    $lastName  = $user ? $user->lastName : 'Name';
    $email     = $user->email ?? '';
    $phone     = $user->phoneNo ?? '';
    $address   = $user->address ?? '';
    $initials  = '';
    if ($user) {
        $initials = strtoupper(substr($user->firstName, 0, 1) . substr($user->lastName, 0, 1));
    } else {
        $initials = 'YN';
    }

    $projectCount = count($projects);
    $certCount    = count($certificates);
?>
<head>
    <link rel="stylesheet" href="<?= css('user/homepage') ?>">
</head>
<div class="portfolio">

    <!-- HERO -->
    <section id="home" class="hero">
        <div class="hero__bg-grid" aria-hidden="true"></div>
        <div class="hero__glow" aria-hidden="true"></div>
        <div class="hero__inner">
            <div class="hero__eyebrow">
                <span class="hero__eyebrow-line"></span>
                <span class="hero__eyebrow-text">Portfolio / <?= date('Y') ?></span>
            </div>

            <p class="hero__greeting">Hello, I'm</p>
            <h1 class="hero__name">
                <span class="hero__name-first"><?= htmlspecialchars($firstName) ?></span>
                <span class="hero__name-last"><?= htmlspecialchars($lastName) ?></span>
            </h1>
            <p class="hero__role">Web Developer <span class="hero__role-accent">&amp;</span> Designer</p>
            <p class="hero__tagline">
                I build clean, responsive, and reliable web experiences — from concept to deployment.
            </p>

            <div class="hero__actions">
                <a href="#projects" class="btn-primary">View My Work</a>
                <a href="#contact" class="btn-outline">Get In Touch</a>
            </div>

            <div class="hero__stats">
                <div class="hero__stat">
                    <span class="hero__stat-number"><?= $projectCount ?></span>
                    <span class="hero__stat-label">Projects</span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-number"><?= $certCount ?></span>
                    <span class="hero__stat-label">Certificates</span>
                </div>
                <div class="hero__stat">
                    <span class="hero__stat-number"><?= count($educations) ?></span>
                    <span class="hero__stat-label">Education</span>
                </div>
            </div>
        </div>

        <div class="hero__scroll" aria-hidden="true">
            <span class="hero__scroll-line"></span>
            <span class="hero__scroll-text">Scroll</span>
        </div>

        <div class="hero__badge" aria-hidden="true">
            <span class="hero__badge-inner"><?= htmlspecialchars($initials) ?></span>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="section section--about">
        <div class="section__inner">
            <div class="section__header">
                <span class="section__index">01 / About</span>
                <h2 class="section__title">A bit about <span class="text-acid">me</span></h2>
            </div>
            <div class="about__grid">
                <div class="about__bio">
                    <p class="about__lead">
                        I'm <?= htmlspecialchars($fullName) ?> — a web developer and designer focused on building
                        clean, responsive, and reliable web applications.
                    </p>
                    <p class="about__text">
                        I enjoy turning ideas into polished digital products, combining thoughtful design with
                        solid engineering. From front-end interfaces to back-end logic, I care about the details
                        that make a product feel fast, intuitive, and trustworthy.
                    </p>
                    <div class="about__signature">
                        <span class="about__signature-line"></span>
                        <span class="about__signature-name"><?= htmlspecialchars($fullName) ?></span>
                    </div>
                </div>
                <div class="about__details">
                    <div class="about__detail">
                        <span class="about__detail-label">Name</span>
                        <span class="about__detail-value"><?= htmlspecialchars($fullName) ?></span>
                    </div>
                    <?php if ($address): ?>
                    <div class="about__detail">
                        <span class="about__detail-label">Location</span>
                        <span class="about__detail-value"><?= htmlspecialchars($address) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($email): ?>
                    <div class="about__detail">
                        <span class="about__detail-label">Email</span>
                        <a class="about__detail-value about__detail-link" href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a>
                    </div>
                    <?php endif; ?>
                    <?php if ($phone): ?>
                    <div class="about__detail">
                        <span class="about__detail-label">Phone</span>
                        <span class="about__detail-value"><?= htmlspecialchars($phone) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="about__detail">
                        <span class="about__detail-label">Focus</span>
                        <span class="about__detail-value">Web Development &amp; Design</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="section section--services">
        <div class="section__inner">
            <div class="section__header section__header--row">
                <div>
                    <span class="section__index">02 / Services</span>
                    <h2 class="section__title">What I <span class="text-acid">do</span></h2>
                </div>
                <p class="section__lead">Practical solutions built with care, from interface to infrastructure.</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-card__top">
                        <span class="service-card__number">01</span>
                        <span class="service-card__icon">&#9670;</span>
                    </div>
                    <h3 class="service-card__title">Frontend Development</h3>
                    <p class="service-card__desc">Responsive, accessible interfaces built with clean HTML, CSS, and JavaScript that feel great on every device.</p>
                </div>
                <div class="service-card">
                    <div class="service-card__top">
                        <span class="service-card__number">02</span>
                        <span class="service-card__icon">&#9671;</span>
                    </div>
                    <h3 class="service-card__title">Backend Development</h3>
                    <p class="service-card__desc">Secure server-side logic, data modeling, and reliable APIs powered by PHP and MySQL.</p>
                </div>
                <div class="service-card">
                    <div class="service-card__top">
                        <span class="service-card__number">03</span>
                        <span class="service-card__icon">&#9672;</span>
                    </div>
                    <h3 class="service-card__title">Full-Stack Builds</h3>
                    <p class="service-card__desc">End-to-end web applications that connect polished frontends to solid, scalable backends.</p>
                </div>
                <div class="service-card">
                    <div class="service-card__top">
                        <span class="service-card__number">04</span>
                        <span class="service-card__icon">&#9673;</span>
                    </div>
                    <h3 class="service-card__title">UI / Visual Design</h3>
                    <p class="service-card__desc">Thoughtful layouts, visual identity, and design systems that make products clear and memorable.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECTS -->
    <section id="projects" class="section section--projects">
        <div class="section__inner">
            <div class="section__header section__header--row">
                <div>
                    <span class="section__index">03 / Projects</span>
                    <h2 class="section__title">Selected <span class="text-acid">work</span></h2>
                </div>
                <p class="section__lead">A few things I've built, designed, and shipped.</p>
            </div>

            <?php if (empty($projects)): ?>
                <div class="empty-portfolio">
                    <p class="empty-portfolio__title">No selected projects yet</p>
                    <p class="empty-portfolio__text">Star a project from the dashboard to feature it here.</p>
                </div>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach ($projects as $i => $proj): ?>
                        <?php
                            $imgSrc = '';
                            if (!empty($proj->photoPath)) {
                                $imgSrc = filter_var($proj->photoPath, FILTER_VALIDATE_URL)
                                    ? $proj->photoPath
                                    : url($proj->photoPath);
                            }
                            $num = str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
                        ?>
                        <article class="project-card<?= $imgSrc ? ' project-card--clickable' : '' ?>"<?php if ($imgSrc): ?> data-project-image="<?= htmlspecialchars($imgSrc) ?>" data-project-title="<?= htmlspecialchars($proj->title) ?>" tabindex="0" role="button" aria-label="View <?= htmlspecialchars($proj->title) ?> image"<?php endif; ?>>
                            <div class="project-card__media <?= $imgSrc ? '' : 'project-card__media--empty' ?>">
                                <?php if ($imgSrc): ?>
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($proj->photoName ?? $proj->title) ?>" class="project-card__img" loading="lazy">
                                <?php else: ?>
                                    <div class="project-card__placeholder">
                                        <span class="project-card__placeholder-icon">&#9634;</span>
                                    </div>
                                <?php endif; ?>
                                <div class="project-card__media-overlay">
                                    <span class="project-card__index"><?= $num ?></span>
                                </div>
                            </div>
                            <div class="project-card__body">
                                <div class="project-card__meta">
                                    <span class="project-card__date">
                                        <?= htmlspecialchars($proj->startedDate ?? '') ?>
                                        <?php if (!empty($proj->startedDate)): ?>&mdash;<?php endif; ?>
                                        <?= !empty($proj->endDate) ? htmlspecialchars($proj->endDate) : 'Present' ?>
                                    </span>
                                </div>
                                <h3 class="project-card__title"><?= htmlspecialchars($proj->title) ?></h3>
                                <?php if (!empty($proj->description)): ?>
                                    <p class="project-card__desc"><?= htmlspecialchars($proj->description) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($proj->linkUrl)): ?>
                                    <a href="<?= htmlspecialchars($proj->linkUrl) ?>" target="_blank" rel="noopener noreferrer" class="project-card__link">
                                        <span><?= htmlspecialchars(!empty($proj->linkName) ? $proj->linkName : 'View Project') ?></span>
                                        <span class="project-card__link-arrow">&rarr;</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- EDUCATION -->
    <section id="education" class="section section--education">
        <div class="section__inner">
            <div class="section__header">
                <span class="section__index">04 / Education</span>
                <h2 class="section__title">Where I <span class="text-acid">studied</span></h2>
            </div>

            <?php if (empty($educations)): ?>
                <div class="empty-portfolio">
                    <p class="empty-portfolio__title">No education records yet</p>
                    <p class="empty-portfolio__text">Education added from the dashboard will appear here.</p>
                </div>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($educations as $edu): ?>
                        <article class="timeline__item">
                            <div class="timeline__marker">
                                <span class="timeline__dot"></span>
                                <span class="timeline__line"></span>
                            </div>
                            <div class="timeline__content">
                                <div class="timeline__top">
                                    <span class="timeline__date">
                                        <?= htmlspecialchars($edu->startedDate ?? '') ?>
                                        &mdash;
                                        <?= !empty($edu->endDate) ? htmlspecialchars($edu->endDate) : 'Present' ?>
                                    </span>
                                    <?php if ($edu->grades !== null && $edu->grades !== ''): ?>
                                        <span class="timeline__badge">GPA <?= htmlspecialchars($edu->grades) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="timeline__title"><?= htmlspecialchars($edu->schoolName) ?></h3>
                                <?php if (!empty($edu->address)): ?>
                                    <p class="timeline__meta"><?= htmlspecialchars($edu->address) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CERTIFICATES -->
    <section id="certificates" class="section section--certificates">
        <div class="section__inner">
            <div class="section__header section__header--row">
                <div>
                    <span class="section__index">05 / Certificates</span>
                    <h2 class="section__title">Credentials &amp; <span class="text-acid">awards</span></h2>
                </div>
                <p class="section__lead">Certifications and recognitions I've earned along the way.</p>
            </div>

            <?php if (empty($certificates)): ?>
                <div class="empty-portfolio">
                    <p class="empty-portfolio__title">No certificates yet</p>
                    <p class="empty-portfolio__text">Certificates added from the dashboard will appear here.</p>
                </div>
            <?php else: ?>
                <div class="certs-grid">
                    <?php foreach ($certificates as $cert): ?>
                        <article class="cert-card-item">
                            <div class="cert-card-item__top">
                                <span class="cert-card-item__icon">&#10003;</span>
                                <span class="cert-card-item__date"><?= htmlspecialchars($cert->receivedDate ?? '') ?></span>
                            </div>
                            <h3 class="cert-card-item__title"><?= htmlspecialchars($cert->title) ?></h3>
                            <?php if (!empty($cert->company)): ?>
                                <p class="cert-card-item__issuer"><?= htmlspecialchars($cert->company) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($cert->description)): ?>
                                <p class="cert-card-item__desc"><?= htmlspecialchars($cert->description) ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CONTACT / LINKS -->
    <section id="contact" class="section section--contact">
        <div class="section__inner">
            <div class="section__header">
                <span class="section__index">06 / Contact</span>
                <h2 class="section__title">Let's <span class="text-acid">connect</span></h2>
            </div>

            <div class="contact__grid">
                <div class="contact__intro">
                    <p class="contact__headline">Got a project in mind, or just want to say hi?</p>
                    <p class="contact__text">
                        I'm always open to discussing new opportunities, collaborations, or interesting ideas.
                        Feel free to reach out through any of the channels below.
                    </p>

                    <div class="contact__channels">
                        <?php if ($email): ?>
                            <a class="contact__channel" href="mailto:<?= htmlspecialchars($email) ?>">
                                <span class="contact__channel-label">Email</span>
                                <span class="contact__channel-value"><?= htmlspecialchars($email) ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ($phone): ?>
                            <div class="contact__channel">
                                <span class="contact__channel-label">Phone</span>
                                <span class="contact__channel-value"><?= htmlspecialchars($phone) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($address): ?>
                            <div class="contact__channel">
                                <span class="contact__channel-label">Location</span>
                                <span class="contact__channel-value"><?= htmlspecialchars($address) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (!$email && !$phone && !$address): ?>
                            <p class="contact__text" style="margin-top:0;">Contact details will appear here once added to your profile.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact__links">
                    <p class="contact__links-label">Find me online</p>
                    <?php if (empty($links)): ?>
                        <p class="contact__empty-links">Links added from the dashboard will appear here.</p>
                    <?php else: ?>
                        <div class="contact__links-list">
                            <?php foreach ($links as $link): ?>
                                <a href="<?= htmlspecialchars($link->link) ?>" target="_blank" rel="noopener noreferrer" class="contact__link-pill">
                                    <span class="contact__link-name"><?= htmlspecialchars($link->name) ?></span>
                                    <span class="contact__link-arrow">&nearr;</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="site-footer__inner">
            <div class="site-footer__brand">
                <span class="site-footer__logo"><?= htmlspecialchars($fullName) ?></span>
                <p class="site-footer__tag">Built with care &amp; a bit of caffeine.</p>
            </div>
            <div class="site-footer__right">
                <div class="site-footer__nav">
                    <a href="#home" class="site-footer__link">Home</a>
                    <a href="#about" class="site-footer__link">About</a>
                    <a href="#projects" class="site-footer__link">Projects</a>
                    <a href="#contact" class="site-footer__link">Contact</a>
                </div>
                <p class="site-footer__copy">&copy; <?= date('Y') ?> <?= htmlspecialchars($fullName) ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

</div>

<script src="<?= js('components/Lightbox') ?>" defer></script>
