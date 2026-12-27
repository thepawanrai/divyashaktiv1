import React, { useEffect, useRef, useState } from 'react';
import {
  BookOpen,
  Calendar,
  Check,
  ChevronDown,
  Compass,
  Eye,
  Feather,
  Heart,
  Layers,
  Users,
} from 'lucide-react';
import { BrandMark } from './components/BrandMark';
import { EnrollmentModal } from './components/EnrollmentModal';
import { ExitIntentModal } from './components/ExitIntentModal';
import { LegalModal, LegalTab } from './components/LegalModal';
import { MentorPortrait } from './components/MentorPortrait';
import { formatINR, getWhatsAppEnquiryUrl, PROGRAM_CONFIG } from './config/programConfig';
import {
  ARCHANGEL_STUDY_SLOTS,
  AUDIENCE_CARDS,
  BenefitCardItem,
  CURRICULUM_MODULES,
  FAQ_ITEMS,
  HERO_HIGHLIGHTS,
  INCLUDED_CHECKLIST,
  MENTOR_HIGHLIGHTS,
  MICHAEL_BONUS_HIGHLIGHTS,
  SOCIAL_PROOF_ITEMS,
  WHY_LEARN_CARDS,
} from './data/programContent';
import { captureAttribution } from './utils/tracking';

const LEARNING_TIMELINE = [
  {
    step: '01',
    title: 'Phase 1: Angel Reiki Foundations & Principles',
    desc: 'Understanding Angel Reiki, its origins, principles, angelic healing traditions, and core practices.',
  },
  {
    step: '02',
    title: 'Phase 2: Prayers, Invocations & Sacred Symbols',
    desc: 'Learning traditional angelic prayers, invocations, meditation routines, and sacred Angel Reiki symbols.',
  },
  {
    step: '03',
    title: 'Phase 3: Healing Process & Guided Attunement',
    desc: 'Step-by-step self-healing, distance healing, fundamentals of in-person healing, and mentor-led attunement.',
  },
  {
    step: '04',
    title: 'Phase 4: 15 Archangels & Guardian Angels',
    desc: 'Dedicated guided study of 15 Archangels, their roles, associations, elements, colours, crystals, and Guardian Angels.',
  },
  {
    step: '05',
    title: 'Phase 5: Angel Numbers, Switchwords & Mantras',
    desc: 'Exploring repeating Angel Numbers (111, 222, 333, 444, 555), Angel Switchwords, and sacred Angel Mantras.',
  },
];

function renderBenefitIcon(icon: BenefitCardItem['icon']) {
  const props = { size: 20, strokeWidth: 2, 'aria-hidden': true as const };
  switch (icon) {
    case 'feather':
      return <Feather {...props} />;
    case 'heart':
      return <Heart {...props} />;
    case 'compass':
      return <Compass {...props} />;
    case 'book':
      return <BookOpen {...props} />;
    case 'eye':
      return <Eye {...props} />;
    case 'layers':
      return <Layers {...props} />;
  }
}

export default function App() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [openModules, setOpenModules] = useState<string[]>(['module-1', 'module-6']);
  const [openFaqIndex, setOpenFaqIndex] = useState<number | null>(0);
  const [enrolModalOpen, setEnrolModalOpen] = useState(false);
  const [modalSource, setModalSource] = useState('hero_cta');
  const [activeLegalModal, setActiveLegalModal] = useState<LegalTab | null>(null);
  const [exitModalOpen, setExitModalOpen] = useState(false);
  const [socialProofIndex, setSocialProofIndex] = useState(0);
  const [socialProofVisible, setSocialProofVisible] = useState(false);
  const [socialProofDismissed, setSocialProofDismissed] = useState(false);

  const exitShownRef = useRef(false);
  const modalActiveRef = useRef(false);

  const earlyPrice = formatINR(PROGRAM_CONFIG.pricing.earlyEnrollment);
  const regularPrice = formatINR(PROGRAM_CONFIG.pricing.regularEnrollment);
  const marketPrice = formatINR(PROGRAM_CONFIG.pricing.marketReference);
  const bonusValue = formatINR(PROGRAM_CONFIG.earlyEnrollmentBonus.standaloneValue);
  const whatsappUrl = getWhatsAppEnquiryUrl();
  const currentProof = SOCIAL_PROOF_ITEMS[socialProofIndex];

  useEffect(() => {
    modalActiveRef.current = enrolModalOpen || activeLegalModal !== null;
  }, [enrolModalOpen, activeLegalModal]);

  useEffect(() => {
    captureAttribution();
  }, []);

  useEffect(() => {
    let armed = false;
    let maxScrollRatio = 0;
    let lastScrollY = window.scrollY;

    const armTimer = window.setTimeout(() => {
      armed = true;
    }, 3000);

    const triggerExitModal = () => {
      if (!armed || exitShownRef.current || modalActiveRef.current) return;
      exitShownRef.current = true;
      setMobileMenuOpen(false);
      setExitModalOpen(true);
    };

    const handleMouseOut = (event: MouseEvent) => {
      if (!event.relatedTarget && event.clientY <= 12) {
        triggerExitModal();
      }
    };

    const handleScroll = () => {
      const currentY = window.scrollY;
      const docHeight = Math.max(
        document.documentElement.scrollHeight - window.innerHeight,
        1,
      );
      const ratio = currentY / docHeight;
      if (ratio > maxScrollRatio) {
        maxScrollRatio = ratio;
      }
      if (
        armed &&
        maxScrollRatio > 0.35 &&
        lastScrollY - currentY > 120 &&
        currentY < 320
      ) {
        triggerExitModal();
      }
      lastScrollY = currentY;
    };

    document.addEventListener('mouseout', handleMouseOut);
    window.addEventListener('scroll', handleScroll, { passive: true });

    return () => {
      window.clearTimeout(armTimer);
      document.removeEventListener('mouseout', handleMouseOut);
      window.removeEventListener('scroll', handleScroll);
    };
  }, []);

  useEffect(() => {
    if (socialProofDismissed || SOCIAL_PROOF_ITEMS.length === 0) return;

    let hideTimer: number | undefined;
    let nextTimer: number | undefined;
    let cancelled = false;

    const scheduleShow = (delay: number) => {
      nextTimer = window.setTimeout(() => {
        if (cancelled) return;
        setSocialProofVisible(true);
        hideTimer = window.setTimeout(() => {
          if (cancelled) return;
          setSocialProofVisible(false);
          nextTimer = window.setTimeout(() => {
            if (cancelled) return;
            setSocialProofIndex((prev) => (prev + 1) % SOCIAL_PROOF_ITEMS.length);
            scheduleShow(0);
          }, 3000);
        }, 4500);
      }, delay);
    };

    scheduleShow(3000);

    const stopTimer = window.setTimeout(() => {
      cancelled = true;
      if (hideTimer !== undefined) window.clearTimeout(hideTimer);
      if (nextTimer !== undefined) window.clearTimeout(nextTimer);
      setSocialProofVisible(false);
      setSocialProofDismissed(true);
    }, 60000);

    return () => {
      cancelled = true;
      window.clearTimeout(stopTimer);
      if (hideTimer !== undefined) window.clearTimeout(hideTimer);
      if (nextTimer !== undefined) window.clearTimeout(nextTimer);
    };
  }, [socialProofDismissed]);

  useEffect(() => {
    const prefersReduced =
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || typeof IntersectionObserver === 'undefined') return;

    const targets = document.querySelectorAll<HTMLElement>(
      '.section-header, .pain-card, .intro-card, .bonus-split-card, .offer-dark-card, .mentor-featured-card, .platform-card, .booster-card, .enrol-summary-banner',
    );
    if (targets.length === 0) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -24px 0px' },
    );

    const vh = window.innerHeight || 800;
    targets.forEach((el) => {
      const rect = el.getBoundingClientRect();
      el.classList.add('ds-reveal');
      if (rect.top < vh * 0.95) {
        el.classList.add('is-revealed');
      } else {
        observer.observe(el);
      }
    });

    return () => observer.disconnect();
  }, []);

  const openModal = (source: string) => {
    setModalSource(source);
    setEnrolModalOpen(true);
    setMobileMenuOpen(false);
  };

  const scrollToEnrollment = () => {
    setMobileMenuOpen(false);
    const el = document.getElementById('enrollment');
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
      openModal('header_cta');
    }
  };

  const toggleModule = (id: string) => {
    setOpenModules((prev) =>
      prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id],
    );
  };

  const allModulesOpen = openModules.length === CURRICULUM_MODULES.length;
  const toggleAllModules = () => {
    setOpenModules(allModulesOpen ? [] : CURRICULUM_MODULES.map((m) => m.id));
  };

  return (
    <>
      <a className="skip-link" href="#main-content">
        Skip to main content
      </a>

      {/* CONTINUOUS MOVING ANNOUNCEMENT TICKER (ORIGINAL MARQUEE ANIMATION) */}
      <div className="date-strip" role="region" aria-label="Program Highlights">
        <div className="date-marquee-track tabular-nums">
          <div className="date-marquee-group">
            <span className="date-marquee-item">
              DivyaShakti Occult Sciences Presents: Angel Reiki Healing Program
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              3-Day Live Online Group Learning Program
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              Mentored by Kkomal Gupta · Special Early Enrollment: {earlyPrice}
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              Includes Archangel Michael Cord-Cutting Meditation Bonus
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
          </div>
          <div className="date-marquee-group" aria-hidden="true">
            <span className="date-marquee-item">
              DivyaShakti Occult Sciences Presents: Angel Reiki Healing Program
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              3-Day Live Online Group Learning Program
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              Mentored by Kkomal Gupta · Special Early Enrollment: {earlyPrice}
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
            <span className="date-marquee-item">
              Includes Archangel Michael Cord-Cutting Meditation Bonus
            </span>
            <span className="date-strip-sep" aria-hidden="true">·</span>
          </div>
        </div>
      </div>

      {/* SECTION 1: STICKY 3-ZONE HEADER & NAVIGATION */}
      <header className="site-header" id="site-header">
        <div className="container header-inner">
          <a href="#home" aria-label={`${PROGRAM_CONFIG.brandName} Home`}>
            <BrandMark variant="header" />
          </a>

          <nav className="main-nav" aria-label="Primary Navigation">
            <a href="#home" className="nav-link">
              Home
            </a>
            <a href="#about-program" className="nav-link">
              About
            </a>
            <a href="#curriculum" className="nav-link">
              What You Learn
            </a>
            <a href="#mentor" className="nav-link">
              Your Mentor
            </a>
            <a href="#program-benefits" className="nav-link">
              Benefits
            </a>
            <a href="#faqs" className="nav-link">
              FAQs
            </a>
          </nav>

          <div className="header-actions">
            <button
              type="button"
              className="btn btn-primary btn-sm header-cta tabular-nums"
              onClick={scrollToEnrollment}
            >
              ENROLL NOW – {earlyPrice}
            </button>
            <button
              type="button"
              className="mobile-menu-btn"
              aria-expanded={mobileMenuOpen}
              aria-controls="mobile-nav-drawer"
              aria-label="Toggle menu"
              onClick={() => setMobileMenuOpen((v) => !v)}
            >
              <span className="menu-line" />
              <span className="menu-line" />
              <span className="menu-line" />
            </button>
          </div>
        </div>

        <div className="mobile-nav-drawer" id="mobile-nav-drawer" hidden={!mobileMenuOpen}>
          <nav className="container mobile-nav-links" aria-label="Mobile Navigation">
            <a href="#home" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              Home
            </a>
            <a href="#about-program" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              About the Program
            </a>
            <a href="#curriculum" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              What You Will Learn
            </a>
            <a href="#mentor" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              Your Mentor
            </a>
            <a href="#program-benefits" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              Program Benefits
            </a>
            <a href="#faqs" className="mobile-nav-link" onClick={() => setMobileMenuOpen(false)}>
              FAQs
            </a>
            <button
              type="button"
              className="btn btn-primary btn-block tabular-nums"
              onClick={scrollToEnrollment}
            >
              ENROLL NOW – {earlyPrice}
            </button>
          </nav>
        </div>
      </header>

      <main id="main-content">
        {/* SECTION 2: HERO SECTION (ORIGINAL 7FR / 5FR LIGHT SPLIT + ARTWORK CARD) */}
        <section className="hero-section" id="home">
          <img
            src={PROGRAM_CONFIG.assets.faviconUrl}
            alt=""
            aria-hidden="true"
            className="ds-emblem-crest hero-emblem-watermark"
            referrerPolicy="no-referrer"
          />
          <div className="container">
            <div className="hero-split-grid">
              <div className="hero-head-block">
                <h1 className="hero-headline">
                  Discover the World of Angels Through
                  <span className="hero-headline-accent">Angel Reiki Healing</span>
                </h1>
                <p className="hero-subheadline">
                  A 3-Day Live Learning Experience to Explore Angel Reiki, Discover 15 Archangels and Learn Spiritual Healing Practices.
                </p>
              </div>

              <div className="hero-details-block">
                <ul className="hero-checklist">
                  {HERO_HIGHLIGHTS.map((item) => (
                    <li key={item}>
                      <Check size={16} strokeWidth={2.4} aria-hidden="true" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>

                <div className="hero-highlight-box tabular-nums">
                  <div className="hero-highlight-copy">
                    <p className="hero-highlight-title">
                      Special Early Enrollment Offer: {earlyPrice}{' '}
                      <span className="strike-price" style={{ fontWeight: 500, fontSize: '0.88em' }}>
                        Regular {regularPrice}
                      </span>
                    </p>
                    <p className="hero-highlight-sub">
                      Mentored by <strong>Kkomal Gupta</strong> · {PROGRAM_CONFIG.tagline}
                    </p>
                  </div>
                </div>

                <div className="hero-meta-inline tabular-nums">
                  <span className="hero-meta-item">
                    <Calendar size={16} aria-hidden="true" />
                    3-Day Group Program
                  </span>
                  <span className="hero-meta-item">
                    <Users size={16} aria-hidden="true" />
                    Live Online
                  </span>
                  <span className="hero-meta-item">
                    <Feather size={16} aria-hidden="true" />
                    Guided by Kkomal Gupta
                  </span>
                </div>

                <div className="hero-cta-row">
                  <button
                    type="button"
                    className="btn btn-primary btn-lg"
                    onClick={() => openModal('hero_cta')}
                  >
                    SECURE YOUR ENROLLMENT NOW
                  </button>
                </div>
                <p className="hero-cta-note">
                  Join the DivyaShakti Angel Reiki Learning Experience.
                </p>
              </div>

              <div className="hero-vsl-card">
                <div className="hero-art-frame">
                  <img
                    src={PROGRAM_CONFIG.assets.heroAngelArt}
                    alt="Classical fine-art painting of three serene luminous angels with golden wings in white robes"
                    className="hero-art-img"
                    referrerPolicy="no-referrer"
                    width={1080}
                    height={1080}
                  />
                </div>
                <div className="hero-vsl-caption">
                  <span>Angel Reiki Healing Program</span>
                  <span style={{ color: 'var(--accent-orange)' }}>3-Day Live</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* SECTION 3: INTRODUCTION – WHAT IS ANGEL REIKI? (ORIGINAL INTRO CARD) */}
        <section className="section" id="about-program">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Program Introduction</span>
              <h2 className="section-title">What Is Angel Reiki?</h2>
              <p className="section-lead">
                Explore the Connection Between Angels, Spiritual Energy and Healing Practices.
              </p>
            </div>

            <div className="intro-card">
              <div className="intro-prose">
                <p>
                  Within spiritual healing traditions, Angel Reiki is presented as a contemplative practice involving Reiki principles and a mindful connection with angelic energies. It is taught strictly as a spiritual learning and personal practice modality without scientific or medical claims.
                </p>
                <p>
                  Across three structured live days with DivyaShakti Occult Sciences, learners explore the traditional foundations of angelic prayer, invocations, Reiki energy intentions, quiet meditation, and structured frameworks for self-healing and distance healing.
                </p>
                <div className="intro-pillars" style={{ marginTop: 22 }}>
                  {[
                    { num: '01', text: 'Angels & their spiritual significance' },
                    { num: '02', text: 'Angelic prayers & invocations' },
                    { num: '03', text: 'Reiki energy & healing intentions' },
                    { num: '04', text: 'Spiritual awareness & meditation' },
                    { num: '05', text: 'Self-healing & distance-healing practices' },
                  ].map((pillar) => (
                    <div key={pillar.num} className="intro-pillar-item">
                      <span className="intro-pillar-num tabular-nums">{pillar.num}</span>
                      <span>{pillar.text}</span>
                    </div>
                  ))}
                </div>
              </div>

              <div>
                <div className="intro-art-wrap">
                  <img
                    src={PROGRAM_CONFIG.assets.introAngelicArt}
                    alt="Classical fine-art oil painting of serene hands held gently open beneath warm natural golden light"
                    className="intro-art-img"
                    referrerPolicy="no-referrer"
                    width={640}
                    height={480}
                  />
                </div>
                <p
                  style={{
                    margin: 0,
                    fontSize: 13.5,
                    color: 'var(--ink-muted)',
                    textAlign: 'center',
                  }}
                >
                  A calm, structured spiritual education approach focused on understanding, prayer, meditation, and disciplined practice.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* SECTION 4: WHY LEARN ANGEL REIKI? (ORIGINAL DARK MAROON CONTRAST BAND) */}
        <section className="section section-dark" id="program-benefits">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Why Learn Angel Reiki</span>
              <h2 className="section-title">Discover a New Dimension of Spiritual Learning</h2>
              <p className="section-lead">
                Six foundational pillars explored throughout the 3-day live online program.
              </p>
            </div>

            <div className="why-grid-6">
              {WHY_LEARN_CARDS.map((card) => (
                <article key={card.num} className="pain-card">
                  <span className="pain-icon-box" aria-hidden="true">
                    {renderBenefitIcon(card.icon)}
                  </span>
                  <div>
                    <h3 className="pain-title">{card.title}</h3>
                    <p className="pain-desc">{card.description}</p>
                  </div>
                </article>
              ))}
            </div>

            <p className="pain-transition">
              Explore structured Angel Reiki learning guided live by Kkomal Gupta.
            </p>

            <div className="section-cta-wrap" style={{ marginTop: 20 }}>
              <button
                type="button"
                className="btn btn-primary btn-lg tabular-nums"
                onClick={() => openModal('benefits_cta')}
              >
                SECURE YOUR ENROLLMENT – {earlyPrice}
              </button>
            </div>
          </div>
        </section>

        {/* SECTION 5: COMPLETE 8-MODULE CURRICULUM (ORIGINAL TIMELINE + CURRICULUM CARDS) */}
        <section className="section section-alt" id="curriculum">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Complete 8-Module Syllabus</span>
              <h2 className="section-title">What Will You Learn in the 3-Day Angel Reiki Program?</h2>
              <p className="section-lead">
                A Structured Learning Experience with Kkomal Gupta.
              </p>
            </div>

            <div className="timeline-list">
              {LEARNING_TIMELINE.map((phase) => (
                <div key={phase.step} className="timeline-step">
                  <span className="timeline-node tabular-nums">{phase.step}</span>
                  <div className="timeline-body">
                    <h3 className="timeline-title">{phase.title}</h3>
                    <p className="timeline-desc">{phase.desc}</p>
                  </div>
                </div>
              ))}
            </div>

            <div className="curriculum-toggle-row">
              <button
                type="button"
                className="btn btn-outline-dark btn-sm"
                onClick={toggleAllModules}
              >
                {allModulesOpen ? 'Collapse All Modules' : 'Expand All Modules'}
              </button>
            </div>

            <div className="curriculum-grid">
              {CURRICULUM_MODULES.map((mod, mIdx) => {
                const isOpen = openModules.includes(mod.id);
                return (
                  <article key={mod.id} className="curriculum-card">
                    <header
                      className={`curriculum-card-head ${
                        isOpen ? 'curriculum-card-head-open' : 'curriculum-card-head-collapsible'
                      }`}
                    >
                      <button
                        type="button"
                        className="curriculum-card-btn"
                        aria-expanded={isOpen}
                        aria-controls={`curriculum-panel-${mod.id}`}
                        onClick={() => toggleModule(mod.id)}
                      >
                        <span style={{ display: 'flex', alignItems: 'center', gap: 12 }}>
                          <span className="curriculum-badge tabular-nums">{mIdx + 1}</span>
                          <span>
                            <span
                              style={{
                                display: 'block',
                                fontSize: 11,
                                fontWeight: 700,
                                letterSpacing: '0.08em',
                                textTransform: 'uppercase',
                                color: 'var(--accent-orange)',
                              }}
                            >
                              {mod.number}
                            </span>
                            <h3 className="curriculum-card-title">{mod.title}</h3>
                          </span>
                        </span>
                        <span
                          className={`curriculum-card-chevron${isOpen ? ' is-open' : ''}`}
                          aria-hidden="true"
                        >
                          <ChevronDown size={16} strokeWidth={2.2} />
                        </span>
                      </button>
                    </header>

                    <div id={`curriculum-panel-${mod.id}`} hidden={!isOpen}>
                      <ol className="curriculum-list">
                        {mod.points.map((point, pIdx) => (
                          <li key={point} className="curriculum-item">
                            <span className="curriculum-num tabular-nums">
                              {String(pIdx + 1).padStart(2, '0')}.
                            </span>
                            <span className="curriculum-name">{point}</span>
                          </li>
                        ))}
                      </ol>

                      {mod.isArchangelModule && (
                        <div className="archangel-showcase">
                          <div className="archangel-showcase-head">
                            <h4 className="archangel-showcase-title">
                              15 Archangels – Complete Guided Introduction
                            </h4>
                            <p className="archangel-showcase-note">
                              Traditional roles &amp; associations explored in depth during live class
                            </p>
                          </div>
                          <div className="archangel-grid">
                            {ARCHANGEL_STUDY_SLOTS.map((slot) => (
                              <div key={slot.index} className="archangel-card">
                                <div className="archangel-thumb-wrap">
                                  <img
                                    src={slot.image}
                                    alt={`${slot.label} classical portrait`}
                                    className="archangel-thumb"
                                    loading="lazy"
                                    referrerPolicy="no-referrer"
                                    width={480}
                                    height={480}
                                  />
                                </div>
                                <span className="archangel-num tabular-nums">{slot.index}</span>
                                <p className="archangel-label">{slot.label}</p>
                                <p className="archangel-meta">{slot.topics}</p>
                              </div>
                            ))}
                          </div>
                        </div>
                      )}
                    </div>
                  </article>
                );
              })}
            </div>

            <div className="section-cta-wrap">
              <button
                type="button"
                className="btn btn-primary btn-lg tabular-nums"
                onClick={() => openModal('curriculum_cta')}
              >
                ENROLL NOW – {earlyPrice}
              </button>
            </div>
          </div>
        </section>

        {/* SECTION 6: SPECIAL EXCLUSIVE BONUS (ORIGINAL WARM AMBER BOOSTER BAND) */}
        <section className="section section-booster" id="exclusive-bonus">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Exclusive Program Bonus</span>
              <h2 className="section-title">Your Enrollment Comes With an Exclusive Bonus</h2>
              <p className="section-lead">
                Included with your Angel Reiki Healing Program enrollment.
              </p>
            </div>

            <div className="bonus-split-card">
              <div className="bonus-art-wrap">
                <img
                  src={PROGRAM_CONFIG.assets.archangelMichaelArt}
                  alt="Classical fine-art painting of a dignified protective archangel with sweeping feathered wings holding a ceremonial sword in calm stillness"
                  className="bonus-art-img"
                  referrerPolicy="no-referrer"
                  width={520}
                  height={420}
                />
              </div>

              <div className="bonus-content">
                <span className="bonus-label">EXCLUSIVE PROGRAM BONUS</span>
                <h3 className="bonus-title">Archangel Michael Cord-Cutting Meditation</h3>
                <p className="bonus-desc">
                  A guided meditation designed around the traditional spiritual practice of releasing perceived negative energetic attachments and cultivating emotional clarity.
                </p>
                <ul className="bonus-highlights">
                  {MICHAEL_BONUS_HIGHLIGHTS.map((item) => (
                    <li key={item}>
                      <Check size={16} strokeWidth={2.4} aria-hidden="true" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>
            </div>
          </div>
        </section>

        {/* SECTION 7: EXCLUSIVE EARLY ENROLLMENT OFFER (ONLY PLACE ANGEL NITIKA BONUS IS FEATURED) */}
        <section className="section section-dark offer-bg-section" id="early-offer">
          <img
            src={PROGRAM_CONFIG.assets.offerWingsArt}
            alt="Classical fine-art angel wing feathers on dark background"
            className="offer-bg-art"
            referrerPolicy="no-referrer"
            aria-hidden="true"
          />
          <div className="container offer-bg-content">
            <div className="section-header">
              <span className="section-kicker">Exclusive Early Enrollment Offer</span>
              <h2 className="section-title">
                Join Angel Reiki and Receive an Exclusive Masterclass as a Gift!
              </h2>
              <p className="section-lead">
                Take action on your Angel Reiki learning journey before {PROGRAM_CONFIG.earlyEnrollmentBonus.deadlineLabel} to receive complimentary access to the bonus Masterclass.
              </p>
            </div>

            <div className="offer-grid-2">
              <article className="offer-dark-card">
                <span className="section-kicker" style={{ marginBottom: 4 }}>
                  Main Program
                </span>
                <h3 className="pain-title" style={{ fontSize: 22, marginBottom: 6 }}>
                  {PROGRAM_CONFIG.programTitle}
                </h3>
                <p className="pain-desc">
                  {PROGRAM_CONFIG.duration} Live Group Learning Program · Mentored by {PROGRAM_CONFIG.mentorName}
                </p>

                <div className="offer-price-rows tabular-nums">
                  <div className="offer-price-row">
                    <span>Market Price / Reference Value</span>
                    <span className="strike-price">{marketPrice}</span>
                  </div>
                  <div className="offer-price-row">
                    <span>Regular Enrollment Price</span>
                    <span className="strike-price">{regularPrice}</span>
                  </div>
                  <div className="offer-price-row offer-price-row-main">
                    <span>Early Enrollment Price</span>
                    <span className="offer-price-big">{earlyPrice}</span>
                  </div>
                </div>
              </article>

              <article className="offer-dark-card offer-dark-card-gift">
                <span className="section-kicker" style={{ marginBottom: 4 }}>
                  Complimentary With Qualifying Early Enrollment
                </span>
                <h3 className="pain-title" style={{ fontSize: 22, color: 'var(--accent-amber)', marginBottom: 6 }}>
                  {PROGRAM_CONFIG.earlyEnrollmentBonus.title}
                </h3>
                <p className="pain-desc tabular-nums" style={{ color: '#FFFFFF', marginBottom: 12 }}>
                  Standalone value: <strong>{bonusValue}</strong>
                </p>
                <p className="pain-desc" style={{ marginBottom: 14 }}>
                  Available strictly for qualifying enrollments completed before{' '}
                  <strong style={{ color: 'var(--accent-amber)' }}>
                    {PROGRAM_CONFIG.earlyEnrollmentBonus.deadlineLabel}
                  </strong>
                  . Enrollments completed after this date do not automatically include this bonus.
                </p>
              </article>
            </div>

            <div className="section-cta-wrap">
              <button
                type="button"
                className="btn btn-primary btn-lg"
                onClick={() => openModal('early_offer_cta')}
              >
                CLAIM YOUR EARLY ENROLLMENT BENEFITS
              </button>
            </div>
          </div>
        </section>

        {/* SECTION 8: MEET YOUR MENTOR & PLATFORM (ORIGINAL TRAINER & PLATFORM CARDS) */}
        <section className="section section-alt" id="mentor">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Meet Your Mentor</span>
              <h2 className="section-title">Learn Under the Guidance of Kkomal Gupta</h2>
            </div>

            <article className="trainer-card mentor-featured-card">
              <MentorPortrait />
              <div>
                <h3 className="trainer-name" style={{ fontSize: 24 }}>
                  {PROGRAM_CONFIG.mentorName}
                </h3>
                <p className="trainer-designation">{PROGRAM_CONFIG.mentorRoles}</p>
                <p className="trainer-bio" style={{ marginBottom: 10 }}>
                  Kkomal Gupta has been teaching Occult Sciences since 2026 and has helped thousands of people explore and learn through different spiritual and Occult Science modalities over the years.
                </p>
                <p className="trainer-bio">
                  She brings her experience in Astrology, Numerology, Tarot Reading, Healing and Occult Sciences to the DivyaShakti learning platform.
                </p>
                <ul className="mentor-highlights-list">
                  {MENTOR_HIGHLIGHTS.map((item) => (
                    <li key={item}>
                      <Check size={15} strokeWidth={2.4} aria-hidden="true" />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>
            </article>

            <div className="platform-card" id="about-platform" style={{ maxWidth: 920, margin: '0 auto' }}>
              <div>
                <BrandMark variant="platform" />
              </div>
              <div>
                <span className="section-kicker">About The Platform</span>
                <h2 className="section-title" style={{ textAlign: 'left', fontSize: 24, marginBottom: 8 }}>
                  {PROGRAM_CONFIG.brandName}
                </h2>
                <p className="section-lead" style={{ margin: 0, fontSize: 15 }}>
                  <strong>{PROGRAM_CONFIG.tagline}</strong> DivyaShakti Occult Sciences brings together structured live education across Astrology, Numerology, Tarot Reading, Healing, and traditional Occult Science practices.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* SECTION 9: WHO SHOULD JOIN? (ORIGINAL BOOSTER CARD FAMILY) */}
        <section className="section" id="who-should-join">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Who Should Join</span>
              <h2 className="section-title">Is This Program Right for You?</h2>
            </div>

            <div className="booster-grid">
              {AUDIENCE_CARDS.map((card) => (
                <article key={card.num} className="booster-card">
                  <div className="booster-head">
                    <span className="booster-num tabular-nums">{card.num}</span>
                    <h3 className="booster-title">{card.title}</h3>
                  </div>
                  <p className="booster-desc">{card.description}</p>
                </article>
              ))}
            </div>
          </div>
        </section>

        {/* SECTION 10: WHAT YOU RECEIVE */}
        <section className="section section-alt" id="what-you-receive">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Included With Enrollment</span>
              <h2 className="section-title">What You Receive</h2>
            </div>

            <div className="checklist-box">
              <ul className="checklist-items">
                {INCLUDED_CHECKLIST.map((item) => (
                  <li
                    key={item.text}
                    className={`checklist-item${item.isConditionalBonus ? ' checklist-item-bonus' : ''}`}
                  >
                    <Check size={18} strokeWidth={2.4} aria-hidden="true" />
                    <div>
                      <span>{item.text}</span>
                      {item.note && <p className="checklist-item-note tabular-nums">{item.note}</p>}
                    </div>
                  </li>
                ))}
              </ul>
            </div>
          </div>
        </section>

        {/* SECTION 11: PROGRAM INVESTMENT & ENROLLMENT (ORIGINAL SCHEDULE + SUMMARY BANNER) */}
        <section className="section" id="enrollment">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Program Investment &amp; Enrollment</span>
              <h2 className="section-title">Begin Your Angel Reiki Learning Journey</h2>
            </div>

            <div className="schedule-grid">
              <div className="schedule-box">
                <span className="schedule-label">Duration</span>
                <strong className="schedule-value">{PROGRAM_CONFIG.duration}</strong>
              </div>
              <div className="schedule-box">
                <span className="schedule-label">Format</span>
                <strong className="schedule-value">Live Online Group</strong>
              </div>
              <div className="schedule-box">
                <span className="schedule-label">Market Reference</span>
                <strong className="schedule-value strike-price tabular-nums">{marketPrice}</strong>
              </div>
              <div className="schedule-box">
                <span className="schedule-label">Regular / Early Offer</span>
                <strong className="schedule-value schedule-value-highlight tabular-nums">
                  <span className="strike-price" style={{ fontSize: 13, color: 'var(--ink-muted)', marginRight: 6 }}>
                    {regularPrice}
                  </span>
                  {earlyPrice}
                </strong>
              </div>
            </div>

            <div className="value-compare-card tabular-nums" aria-label="Program Value Comparison">
              <div className="value-compare-head">
                <span className="section-kicker" style={{ marginBottom: 4 }}>
                  Complete Value Comparison
                </span>
                <h3 className="value-compare-title">Everything Included With Your Enrollment</h3>
              </div>

              <div className="value-compare-list">
                <div className="value-compare-row">
                  <div className="value-compare-item">
                    <span className="value-compare-num">01</span>
                    <div>
                      <p className="value-compare-name">Angel Reiki Healing Program (3 Days Live)</p>
                      <p className="value-compare-sub">Complete live online guided training &amp; attunement</p>
                    </div>
                  </div>
                  <div className="value-compare-price-col">
                    <span className="value-compare-amount strike-price">{formatINR(3555)}</span>
                    <span className="value-compare-tag">Included</span>
                  </div>
                </div>

                <div className="value-compare-row">
                  <div className="value-compare-item">
                    <span className="value-compare-num">02</span>
                    <div>
                      <p className="value-compare-name">Archangels Healing (15 Archangels)</p>
                      <p className="value-compare-sub">Guided study of all 15 Archangels &amp; healing associations</p>
                    </div>
                  </div>
                  <div className="value-compare-price-col">
                    <span className="value-compare-amount strike-price">{formatINR(2555)}</span>
                    <span className="value-compare-tag">Included</span>
                  </div>
                </div>

                <div className="value-compare-row">
                  <div className="value-compare-item">
                    <span className="value-compare-num">03</span>
                    <div>
                      <p className="value-compare-name">Archangel Michael Cord-Cutting Meditation</p>
                      <p className="value-compare-sub">Guided meditation for releasing energetic attachments</p>
                    </div>
                  </div>
                  <div className="value-compare-price-col">
                    <span className="value-compare-amount strike-price">{formatINR(1555)}</span>
                    <span className="value-compare-tag">Included</span>
                  </div>
                </div>

                <div className="value-compare-row value-compare-row-bonus">
                  <div className="value-compare-item">
                    <span className="value-compare-num">+</span>
                    <div>
                      <p className="value-compare-name">
                        {PROGRAM_CONFIG.earlyEnrollmentBonus.title}
                      </p>
                      <p className="value-compare-sub">
                        Complimentary bonus for enrollments before {PROGRAM_CONFIG.earlyEnrollmentBonus.deadlineLabel}
                      </p>
                    </div>
                  </div>
                  <div className="value-compare-price-col">
                    <span className="value-compare-amount strike-price">{bonusValue}</span>
                    <span className="value-compare-tag value-compare-tag-free">FREE</span>
                  </div>
                </div>
              </div>

              <div className="value-compare-summary">
                <div className="value-compare-total-row">
                  <span>Core Program &amp; Healing Value (Items 01–03)</span>
                  <span className="strike-price">{formatINR(3555 + 2555 + 1555)}</span>
                </div>
                <div className="value-compare-total-row">
                  <span>Total Combined Real Value (Including {PROGRAM_CONFIG.earlyEnrollmentBonus.title})</span>
                  <span className="strike-price value-compare-grand">{formatINR(3555 + 2555 + 1555 + PROGRAM_CONFIG.earlyEnrollmentBonus.standaloneValue)}</span>
                </div>
                <div className="value-compare-final-row">
                  <span>Today&apos;s Early Enrollment Price</span>
                  <strong>{earlyPrice} Only</strong>
                </div>
              </div>
            </div>

            <div className="enrol-summary-banner">
              <div style={{ maxWidth: 620 }}>
                <span className="section-kicker" style={{ marginBottom: 4 }}>
                  Special Early Enrollment
                </span>
                <div className="enrol-summary-price tabular-nums">{earlyPrice} Only</div>
                <p className="enrol-summary-note">
                  Includes the 3-Day Live Group Learning Program mentored by Kkomal Gupta, Archangel Michael Cord-Cutting Meditation, and the complimentary {PROGRAM_CONFIG.earlyEnrollmentBonus.title} for qualifying early enrollments completed before {PROGRAM_CONFIG.earlyEnrollmentBonus.deadlineLabel}.
                </p>
                <p className="enrol-summary-note" style={{ marginTop: 6, fontSize: 12.5 }}>
                  Secure your enrollment and receive the official program instructions from {PROGRAM_CONFIG.brandName}.
                </p>
              </div>

              <button
                type="button"
                className="btn btn-primary btn-lg tabular-nums"
                onClick={() => openModal('pricing_cta')}
              >
                ENROLL NOW – {earlyPrice}
              </button>
            </div>
          </div>
        </section>

        {/* SECTION 12: FREQUENTLY ASKED QUESTIONS (ORIGINAL ACCORDION LIST) */}
        <section className="section section-alt" id="faqs">
          <div className="container">
            <div className="section-header">
              <span className="section-kicker">Program Questions</span>
              <h2 className="section-title">Frequently Asked Questions</h2>
            </div>

            <div className="faq-list">
              {FAQ_ITEMS.map((faq, idx) => {
                const isOpen = openFaqIndex === idx;
                return (
                  <div key={faq.question} className="faq-item">
                    <button
                      type="button"
                      className="faq-question"
                      aria-expanded={isOpen}
                      aria-controls={`faq-panel-${idx}`}
                      onClick={() => setOpenFaqIndex(isOpen ? null : idx)}
                    >
                      <span>
                        {idx + 1}. {faq.question}
                      </span>
                      <span className="faq-icon" aria-hidden="true">
                        <ChevronDown size={16} strokeWidth={2.2} />
                      </span>
                    </button>
                    <div className="faq-answer" id={`faq-panel-${idx}`} hidden={!isOpen}>
                      <p>{faq.answer}</p>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </section>

        {/* SECTION 13: FINAL CALL TO ACTION (ORIGINAL DARK GRADIENT BANNER) */}
        <section className="final-cta-section final-cta-bg-wrap" id="final-cta">
          <img
            src={PROGRAM_CONFIG.assets.finalCtaSanctuaryArt}
            alt="Classical sanctuary illuminated by golden light"
            className="final-cta-bg-img"
            referrerPolicy="no-referrer"
            aria-hidden="true"
          />
          <div className="container">
            <div className="final-cta-inner">
              <img
                src={PROGRAM_CONFIG.assets.faviconUrl}
                alt=""
                aria-hidden="true"
                className="ds-emblem-crest final-cta-emblem"
                referrerPolicy="no-referrer"
              />
              <span className="section-kicker" style={{ color: 'var(--accent-amber)' }}>
                {PROGRAM_CONFIG.brandName}
              </span>
              <h2 className="section-title">
                Your Journey Into the World of Angels Begins Here.
              </h2>
              <p className="section-lead">
                Explore Angel Reiki, discover the 15 Archangels and learn spiritual practices under the guidance of Kkomal Gupta.
              </p>

              <div className="final-cta-meta tabular-nums">
                <span>SPECIAL ENROLLMENT {earlyPrice}</span>
                <span aria-hidden="true">·</span>
                <span>3-Day Live Online</span>
                <span aria-hidden="true">·</span>
                <span>Mentored by Kkomal Gupta</span>
              </div>

              <button
                type="button"
                className="btn btn-primary btn-lg"
                onClick={() => openModal('final_cta')}
              >
                SECURE YOUR SEAT NOW
              </button>
            </div>
          </div>
        </section>
      </main>

      {/* ORIGINAL LIGHT FOOTER WITH DISCLAIMER & LEGAL LINKS */}
      <footer className="site-footer" id="site-footer">
        <div className="container">
          <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', marginBottom: 20 }}>
            <BrandMark variant="footer" />
          </div>

          <div className="footer-disclaimer-band">
            <p>
              Angel Reiki is offered by {PROGRAM_CONFIG.brandName} as a spiritual learning and personal practice modality. Content is educational in nature and does not constitute medical, psychological, or legal advice, nor does it guarantee specific external or healing outcomes. This site is not part of and/or endorsed by Meta&trade; or Facebook&trade;.
            </p>
          </div>

          <div className="footer-bottom">
            <nav className="footer-links-row" aria-label="Legal Pages">
              <button
                type="button"
                className="footer-link"
                onClick={() => setActiveLegalModal('privacy')}
              >
                Privacy Policy
              </button>
              <span className="footer-link-sep" aria-hidden="true">&middot;</span>
              <button
                type="button"
                className="footer-link"
                onClick={() => setActiveLegalModal('terms')}
              >
                Terms and Conditions
              </button>
              <span className="footer-link-sep" aria-hidden="true">&middot;</span>
              <button
                type="button"
                className="footer-link"
                onClick={() => setActiveLegalModal('refund')}
              >
                Refund Policy
              </button>
            </nav>
            <p className="footer-copyright">
              &copy; {new Date().getFullYear()} {PROGRAM_CONFIG.brandName}. All Rights Reserved. Developed by{' '}
              <a
                href="https://www.astroexperts.online"
                target="_blank"
                rel="noopener noreferrer"
                style={{ color: 'var(--ds-gold-champagne)', textDecoration: 'none', fontWeight: 500 }}
              >
                Astro Experts
              </a>
              .
            </p>
          </div>
        </div>
      </footer>

      {/* BOTTOM-RIGHT CIRCULAR WHATSAPP QUERY CTA (ORIGINAL GREEN FLOAT BUTTON) */}
      {whatsappUrl ? (
        <a
          href={whatsappUrl}
          target="_blank"
          rel="noopener noreferrer"
          className="whatsapp-float-btn"
          aria-label="WhatsApp Enquiry"
          title="WhatsApp Enquiry"
        >
          <svg width="28" height="28" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
            <path d="M16.004 2.667C8.64 2.667 2.671 8.636 2.671 16c0 2.347.614 4.642 1.779 6.662L2.667 29.333l6.835-1.751A13.27 13.27 0 0 0 16.004 29.333c7.363 0 13.33-5.969 13.33-13.333 0-7.364-5.967-13.333-13.33-13.333zm7.768 18.884c-.328.922-1.912 1.766-2.643 1.874-.675.1-1.529.142-2.469-.156-.569-.181-1.3-.423-2.238-.828-3.936-1.7-6.506-5.656-6.703-5.918-.196-.262-1.6-2.129-1.6-4.06 0-1.93 1.012-2.878 1.371-3.27.36-.393.784-.491 1.046-.491.262 0 .523.003.752.014.241.012.565-.092.884.674.328.786 1.113 2.716 1.211 2.912.098.196.163.425.033.687-.131.262-.196.425-.393.654-.196.229-.413.512-.589.687-.196.196-.4.409-.172.801.229.393 1.018 1.678 2.186 2.72 1.502 1.339 2.768 1.754 3.16 1.95.393.196.622.164.851-.098.229-.262.982-1.146 1.244-1.539.262-.393.523-.327.883-.196.36.131 2.29 1.08 2.683 1.276.393.196.654.294.752.458.098.164.098.949-.23 1.871z" />
          </svg>
        </a>
      ) : (
        <button
          type="button"
          className="whatsapp-float-btn"
          aria-label="Program Enquiry"
          title="Program Enquiry"
          onClick={() => openModal('enquiry_float')}
        >
          <svg width="28" height="28" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
            <path d="M16.004 2.667C8.64 2.667 2.671 8.636 2.671 16c0 2.347.614 4.642 1.779 6.662L2.667 29.333l6.835-1.751A13.27 13.27 0 0 0 16.004 29.333c7.363 0 13.33-5.969 13.33-13.333 0-7.364-5.967-13.333-13.33-13.333zm7.768 18.884c-.328.922-1.912 1.766-2.643 1.874-.675.1-1.529.142-2.469-.156-.569-.181-1.3-.423-2.238-.828-3.936-1.7-6.506-5.656-6.703-5.918-.196-.262-1.6-2.129-1.6-4.06 0-1.93 1.012-2.878 1.371-3.27.36-.393.784-.491 1.046-.491.262 0 .523.003.752.014.241.012.565-.092.884.674.328.786 1.113 2.716 1.211 2.912.098.196.163.425.033.687-.131.262-.196.425-.393.654-.196.229-.413.512-.589.687-.196.196-.4.409-.172.801.229.393 1.018 1.678 2.186 2.72 1.502 1.339 2.768 1.754 3.16 1.95.393.196.622.164.851-.098.229-.262.982-1.146 1.244-1.539.262-.393.523-.327.883-.196.36.131 2.29 1.08 2.683 1.276.393.196.654.294.752.458.098.164.098.949-.23 1.871z" />
          </svg>
        </button>
      )}

      {/* ORIGINAL STICKY MOBILE CONVERSION BAR */}
      <div className="mobile-sticky-cta" id="mobile-sticky-cta">
        <div className="mobile-sticky-inner">
          <div className="mobile-sticky-price">
            <span className="mobile-sticky-label">3-Day Live · Early Offer</span>
            <strong className="mobile-sticky-amount tabular-nums">{earlyPrice} Only</strong>
          </div>
          <button
            type="button"
            className="btn btn-primary mobile-sticky-btn"
            onClick={() => openModal('mobile_sticky')}
          >
            ENROLL NOW
          </button>
        </div>
      </div>

      {/* RESTORED BOTTOM-LEFT SOCIAL PROOF TOAST */}
      {!socialProofDismissed && currentProof && (
        <aside
          className={`social-proof-toast${socialProofVisible ? ' is-visible' : ''}`}
          aria-live="polite"
          aria-label="Recent Program Enrollment"
        >
          <div className="social-proof-avatar-wrap">
            <img
              src={currentProof.photo}
              alt={`${currentProof.name} from ${currentProof.city}`}
              className="social-proof-avatar"
              width={46}
              height={46}
              loading="lazy"
              referrerPolicy="no-referrer"
            />
            <span className="social-proof-dot" aria-hidden="true" />
          </div>
          <div className="social-proof-body">
            <p className="social-proof-name">
              {currentProof.name} ({currentProof.city})
            </p>
            <p className="social-proof-action">{currentProof.action}</p>
            <p className="social-proof-time">{currentProof.time}</p>
          </div>
          <button
            type="button"
            className="social-proof-close"
            aria-label="Dismiss enrollment notification"
            onClick={() => {
              setSocialProofVisible(false);
              setSocialProofDismissed(true);
            }}
          >
            &times;
          </button>
        </aside>
      )}

      {/* ORIGINAL REGISTRATION, EXIT-INTENT & LEGAL MODALS */}
      <EnrollmentModal
        open={enrolModalOpen}
        source={modalSource}
        onClose={() => setEnrolModalOpen(false)}
      />
      <ExitIntentModal
        open={exitModalOpen}
        onClose={() => setExitModalOpen(false)}
        onProceedToEnroll={scrollToEnrollment}
      />
      <LegalModal active={activeLegalModal} onClose={() => setActiveLegalModal(null)} />
    </>
  );
}
