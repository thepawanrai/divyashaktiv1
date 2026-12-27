export interface BenefitCardItem {
  num: string;
  title: string;
  description: string;
  icon: 'feather' | 'heart' | 'compass' | 'book' | 'eye' | 'layers';
}

export interface CurriculumModule {
  id: string;
  number: string;
  title: string;
  summary: string;
  points: string[];
  isArchangelModule?: boolean;
}

export interface AudienceCardItem {
  num: string;
  title: string;
  description: string;
}

export interface IncludedItem {
  text: string;
  isConditionalBonus?: boolean;
  note?: string;
}

export interface FaqItem {
  question: string;
  answer: string;
}

export interface SocialProofItem {
  name: string;
  city: string;
  photo: string;
  action: string;
  time: string;
}

/**
 * Editable sample preview items for the restored bottom-left toast.
 * Replace with live verified DivyaShakti Angel Reiki enrollments before
 * running paid advertising campaigns.
 */
export const SOCIAL_PROOF_ITEMS: SocialProofItem[] = [
  {
    name: 'Kavita Nair',
    city: 'Kochi',
    photo: '/src/assets/images/social_proof_kavita_1795337287757.jpg',
    action: 'Enrolled in Angel Reiki Healing Program',
    time: 'Early Enrollment Offer',
  },
  {
    name: 'Vikram Joshi',
    city: 'Bengaluru',
    photo: '/src/assets/images/social_proof_vikram_1795337289776.jpg',
    action: 'Joined 3-Day Live Group Program',
    time: 'Recently enrolled',
  },
  {
    name: 'Neha Kulkarni',
    city: 'Nagpur',
    photo: '/src/assets/images/social_proof_neha_1795337289019.jpg',
    action: 'Enrolled in Angel Reiki Healing Program',
    time: 'Early Enrollment Offer',
  },
  {
    name: 'Deepak Verma',
    city: 'Chandigarh',
    photo: '/src/assets/images/social_proof_deepak_1795337289014.jpg',
    action: 'Joined 3-Day Live Group Program',
    time: 'Recently enrolled',
  },
  {
    name: 'Priya Deshmukh',
    city: 'Surat',
    photo: '/src/assets/images/social_proof_priya_1795337289751.jpg',
    action: 'Enrolled in Angel Reiki Healing Program',
    time: 'Early Enrollment Offer',
  },
];

export const HERO_HIGHLIGHTS: string[] = [
  'Learn Angel Reiki Healing',
  'Explore 15 Archangels',
  'Understand Angelic Prayers & Invocations',
  'Learn Self & Distance Healing Practices',
  'Experience Angel Reiki Attunement',
];

export const WHY_LEARN_CARDS: BenefitCardItem[] = [
  {
    num: '01',
    title: 'Angelic Connection',
    description:
      'Explore traditional spiritual practices for connecting with Angels through prayers, invocations and meditation.',
    icon: 'feather',
  },
  {
    num: '02',
    title: 'Self-Healing Practices',
    description:
      'Learn guided Angel Reiki practices for personal spiritual wellbeing.',
    icon: 'heart',
  },
  {
    num: '03',
    title: 'Distance Healing',
    description:
      'Understand the traditional methods of practising distance Angel Reiki healing.',
    icon: 'compass',
  },
  {
    num: '04',
    title: 'Archangel Knowledge',
    description:
      'Discover the roles, symbolism and spiritual associations of 15 Archangels.',
    icon: 'book',
  },
  {
    num: '05',
    title: 'Intuition & Spiritual Awareness',
    description:
      'Explore meditation, inner reflection and spiritual awareness practices.',
    icon: 'eye',
  },
  {
    num: '06',
    title: 'Learning a New Modality',
    description:
      'Understand how Angel Reiki can become part of your broader spiritual learning journey.',
    icon: 'layers',
  },
];

export const CURRICULUM_MODULES: CurriculumModule[] = [
  {
    id: 'module-1',
    number: 'Module 01',
    title: 'Introduction to Angel Reiki',
    summary: 'Foundational concepts, heritage, and core principles of angelic healing traditions.',
    points: [
      'Understanding Angel Reiki.',
      'Origin and principles of Angelic Reiki.',
      'Understanding angelic healing traditions.',
      'Introduction to Angel Reiki practices.',
    ],
  },
  {
    id: 'module-2',
    number: 'Module 02',
    title: 'Angel Prayers & Invocations',
    summary: 'Structured prayers, invocation etiquette, and daily contemplative practice.',
    points: [
      'How to call upon Angels through traditional prayers.',
      'Understanding Angelic Invocations.',
      'Daily spiritual practices.',
      'Connecting through meditation and intention.',
    ],
  },
  {
    id: 'module-3',
    number: 'Module 03',
    title: 'Sacred Angel Reiki Symbols',
    summary: 'Symbolic literacy and thoughtful integration within guided Reiki sessions.',
    points: [
      'Introduction to Angel Reiki symbols.',
      'Understanding their spiritual significance.',
      'Learning how to incorporate them into practices.',
    ],
  },
  {
    id: 'module-4',
    number: 'Module 04',
    title: 'Complete Angel Reiki Healing Process',
    summary: 'Step-by-step frameworks for personal self-healing, distance work, and foundational sessions.',
    points: [
      'Step-by-step self-healing process.',
      'Understanding distance healing.',
      'Guided healing practices for others.',
      'Learning the fundamentals of in-person healing.',
    ],
  },
  {
    id: 'module-5',
    number: 'Module 05',
    title: 'Angel Reiki Attunement',
    summary: 'Preparation, understanding, and guided live attunement with Kkomal Gupta.',
    points: [
      'Introduction to Angel Reiki attunement.',
      'Understanding the attunement process.',
      'Guided attunement session by the mentor.',
    ],
  },
  {
    id: 'module-6',
    number: 'Module 06',
    title: 'The 15 Archangels',
    summary: 'Dedicated guided study covering roles, specializations, symbolism, and traditional associations.',
    points: [
      'Individual Archangel introductions.',
      'Their traditional roles and specializations.',
      'Their spiritual associations.',
      'Related elements, colours and crystals.',
      'Ways to explore their significance through spiritual practices.',
    ],
    isArchangelModule: true,
  },
  {
    id: 'module-7',
    number: 'Module 07',
    title: 'Guardian Angels',
    summary: 'Traditional perspectives and reflective practices for personal Guardian Angel connection.',
    points: [
      'Understanding Guardian Angels.',
      'Exploring traditional beliefs about Guardian Angels.',
      "Learning practices for connecting with one's Guardian Angel.",
    ],
  },
  {
    id: 'module-8',
    number: 'Module 08',
    title: 'Angel Numbers, Switchwords & Mantras',
    summary: 'Introduction to repeating numerical patterns, switchwords, and sacred angelic mantras.',
    points: [
      'Introduction to repeating Angel Numbers.',
      'Understanding 111, 222, 333, 444 and 555.',
      'Introduction to Angel Switchwords.',
      'Exploring sacred Angel Mantras.',
    ],
  },
];

export const ARCHANGEL_STUDY_SLOTS: {
  index: string;
  label: string;
  topics: string;
  image: string;
}[] = [
  {
    index: '01',
    label: 'Archangel Michael',
    topics: 'Protection, courage, truth, and energetic cord-cutting.',
    image: '/src/assets/images/archangels/01-michael.jpg',
  },
  {
    index: '02',
    label: 'Archangel Raphael',
    topics: 'Spiritual healing traditions, inner balance, and guidance for healers.',
    image: '/src/assets/images/archangels/02-raphael.jpg',
  },
  {
    index: '03',
    label: 'Archangel Gabriel',
    topics: 'Clear communication, creative expression, and new beginnings.',
    image: '/src/assets/images/archangels/03-gabriel.jpg',
  },
  {
    index: '04',
    label: 'Archangel Uriel',
    topics: 'Wisdom, mental clarity, illumination, and calm insight.',
    image: '/src/assets/images/archangels/04-uriel.jpg',
  },
  {
    index: '05',
    label: 'Archangel Chamuel',
    topics: 'Inner peace, compassion, and harmonious relationships.',
    image: '/src/assets/images/archangels/05-chamuel.jpg',
  },
  {
    index: '06',
    label: 'Archangel Jophiel',
    topics: 'Beauty, uplifted thinking, positivity, and creative clarity.',
    image: '/src/assets/images/archangels/06-jophiel.jpg',
  },
  {
    index: '07',
    label: 'Archangel Zadkiel',
    topics: 'Forgiveness, mercy, reflection, and releasing heavy emotions.',
    image: '/src/assets/images/archangels/07-zadkiel.jpg',
  },
  {
    index: '08',
    label: 'Archangel Ariel',
    topics: 'Connection with nature, grounding, and mindful stewardship.',
    image: '/src/assets/images/archangels/08-ariel.jpg',
  },
  {
    index: '09',
    label: 'Archangel Azrael',
    topics: 'Comfort, gentle transition, solace, and quiet closure.',
    image: '/src/assets/images/archangels/09-azrael.jpg',
  },
  {
    index: '10',
    label: 'Archangel Haniel',
    topics: 'Intuition, lunar symbolism, grace, and inner poise.',
    image: '/src/assets/images/archangels/10-haniel.jpg',
  },
  {
    index: '11',
    label: 'Archangel Jeremiel',
    topics: 'Life review, gratitude, and clarity on the path ahead.',
    image: '/src/assets/images/archangels/11-jeremiel.jpg',
  },
  {
    index: '12',
    label: 'Archangel Metatron',
    topics: 'Sacred geometry, focus, discipline, and spiritual alignment.',
    image: '/src/assets/images/archangels/12-metatron.jpg',
  },
  {
    index: '13',
    label: 'Archangel Raguel',
    topics: 'Fairness, harmony, understanding, and reconciliation.',
    image: '/src/assets/images/archangels/13-raguel.jpg',
  },
  {
    index: '14',
    label: 'Archangel Raziel',
    topics: 'Mystical wisdom, intuition, and deeper spiritual study.',
    image: '/src/assets/images/archangels/14-raziel.jpg',
  },
  {
    index: '15',
    label: 'Archangel Sandalphon',
    topics: 'Prayers, sound vibration, grounding, and gentle devotion.',
    image: '/src/assets/images/archangels/15-sandalphon.jpg',
  },
];

export const MICHAEL_BONUS_HIGHLIGHTS: string[] = [
  'Introduction to energetic cord-cutting concepts.',
  'Guided Archangel Michael meditation.',
  'Spiritual reflection and intention-setting.',
  'A guided practice for personal use.',
];

export const MENTOR_HIGHLIGHTS: string[] = [
  'Teaching experience since 2026.',
  'Experience across 100+ Occult Modalities.',
  'Practical and guided learning approach.',
  'Experience in spiritual and healing education.',
];

export const AUDIENCE_CARDS: AudienceCardItem[] = [
  {
    num: '01',
    title: 'Complete Beginners',
    description:
      'Individuals interested in Angels, spiritual learning and exploring Angel Reiki for the first time.',
  },
  {
    num: '02',
    title: 'Existing Healers & Practitioners',
    description:
      'Reiki practitioners, Tarot readers, Astrologers and spiritual practitioners looking to explore an additional modality.',
  },
  {
    num: '03',
    title: 'Spiritual Seekers',
    description:
      'People interested in meditation, angelic traditions, spiritual awareness and personal learning.',
  },
  {
    num: '04',
    title: 'Aspiring Healers',
    description:
      'Individuals interested in learning structured Angel Reiki practices and exploring how to incorporate them into their spiritual practice.',
  },
];

export const INCLUDED_CHECKLIST: IncludedItem[] = [
  { text: '3-Day Angel Reiki Live Group Learning Program.' },
  { text: 'Complete Angel Reiki Learning Modules.' },
  { text: 'Introduction to 15 Archangels.' },
  { text: 'Angel Reiki Healing Practices.' },
  { text: 'Angel Reiki Attunement.' },
  { text: 'Archangel Michael Cord-Cutting Meditation Bonus.' },
  { text: 'Angel Reiki Learning Guidance from Kkomal Gupta.' },
  {
    text: 'Complimentary Angel Nitika Masterclass for qualifying early enrollments.',
    isConditionalBonus: true,
    note: 'Standalone value ₹888 · Available strictly for qualifying enrollments completed before 29 December 2026.',
  },
];

export const FAQ_ITEMS: FaqItem[] = [
  {
    question: 'What is Angel Reiki?',
    answer:
      'Within spiritual healing traditions, Angel Reiki is presented as a contemplative learning modality that brings together Reiki principles, angelic prayers, invocations, meditation, and healing intentions. It is taught strictly as a spiritual education and personal practice modality.',
  },
  {
    question: 'What will I learn during the three-day program?',
    answer:
      'Across 3 live online days, the curriculum covers eight structured modules: Introduction to Angel Reiki, Angel Prayers & Invocations, Sacred Angel Reiki Symbols, the Complete Angel Reiki Healing Process (self, distance, and in-person fundamentals), Angel Reiki Attunement, a guided introduction to 15 Archangels, Guardian Angels, and Angel Numbers (111–555), Switchwords & Mantras.',
  },
  {
    question: 'Do I need previous Reiki experience?',
    answer:
      'No prior Reiki experience is required. The program begins with the foundational concepts and principles of Angel Reiki before progressing to prayers, symbols, healing processes, and guided attunement.',
  },
  {
    question: 'Can complete beginners join?',
    answer:
      'Yes. The Angel Reiki Healing Program is structured for complete beginners as well as existing Reiki practitioners, Tarot readers, Astrologers, and spiritual seekers exploring an additional modality.',
  },
  {
    question: 'Will I learn about all 15 Archangels?',
    answer:
      'Yes. Module 6 is dedicated to a complete guided introduction to 15 Archangels, covering individual introductions, traditional roles and specializations, spiritual associations, related elements, colours, crystals, and ways to explore their significance through spiritual practices.',
  },
  {
    question: 'Will I receive Angel Reiki attunement?',
    answer:
      'Yes. Module 5 includes an introduction to Angel Reiki attunement, an explanation of the attunement process, and a guided attunement session led by Kkomal Gupta during the live program.',
  },
  {
    question: 'Can I learn self-healing and distance-healing practices?',
    answer:
      'Yes. Module 4 teaches the step-by-step self-healing process, traditional methods for distance Angel Reiki healing, guided healing practices for others, and the fundamentals of in-person healing.',
  },
  {
    question: 'Who will conduct the program?',
    answer:
      'The program is mentored and conducted by Kkomal Gupta - Astrologer, Numerologist, Tarot Reader, Healer, and 100+ Occult Modalities Coach - who has been teaching Occult Sciences since 2026 through DivyaShakti Occult Sciences.',
  },
  {
    question: 'How will the live online sessions be conducted?',
    answer:
      'The program is delivered as a 3-Day Live Online Group Learning Program. Official session dates, daily timings, joining platform details, language of instruction, and recording access policies will be shared in your official DivyaShakti enrollment instructions upon confirmation.',
  },
  {
    question: 'What is included in the Archangel Michael Cord-Cutting Meditation bonus?',
    answer:
      'All enrolled learners receive the exclusive Archangel Michael Cord-Cutting Meditation bonus, which includes an introduction to energetic cord-cutting concepts, a guided Archangel Michael meditation, spiritual reflection and intention-setting, and a guided practice for personal use.',
  },
  {
    question: 'What is the early enrollment offer?',
    answer:
      'The special early enrollment fee is ₹1,555 for a combined value of ₹8,553 (Angel Reiki Healing Program ₹3,555 + Archangels Healing ₹2,555 + Archangel Michael Cord-Cutting Meditation ₹1,555 + complimentary Angel Nitika Masterclass ₹888). Qualifying early enrollments completed before 29 December 2026 receive the complimentary bonus Masterclass described below.',
  },
  {
    question: 'How will I receive the Angel Nitika Masterclass bonus?',
    answer:
      'Qualifying early enrollments completed before 29 December 2026 include complimentary access to the Angel Nitika Masterclass (standalone value ₹888). Official access instructions for this bonus will be shared by DivyaShakti Occult Sciences after enrollment confirmation. Enrollments completed after this deadline do not automatically include this bonus.',
  },
  {
    question: 'How do I complete my enrollment?',
    answer:
      'Click any "Enroll Now – ₹1,555" or "Secure Your Enrollment Now" button on this page to submit your learner details and proceed to the approved DivyaShakti payment gateway link once connected. After verified payment, you will receive official program instructions from DivyaShakti Occult Sciences.',
  },
];
