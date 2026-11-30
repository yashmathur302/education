import { initAccordions } from './modules/accordion';
import { initAjaxForms } from './modules/ajax-form';
import { initAutoDismiss } from './modules/auto-dismiss';
import { initBackToTop } from './modules/back-to-top';
import { initCardTilt } from './modules/card-tilt';
import { initCounters } from './modules/counter';
import { initMobileMenu } from './modules/mobile-menu';
import { initParallax } from './modules/parallax';
import { initReadingProgress } from './modules/reading-progress';
import { initReveal } from './modules/reveal';
import { initShareLinks } from './modules/share-links';
import { initTestimonialSliders } from './modules/testimonial-slider';

initReveal();
initMobileMenu();
initBackToTop();
initAutoDismiss();
initAjaxForms();
initAccordions();
initTestimonialSliders();
initCounters();
initShareLinks();

// Extra effects: each can be removed by deleting its line here and its module.
initParallax();
initCardTilt();
initReadingProgress();
