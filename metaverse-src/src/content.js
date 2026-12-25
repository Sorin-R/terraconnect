// Content for the 3D world. Text comes from src/generated/content.json, which
// scripts/extract-content.mjs builds from the PHP pages before every build.
// This file only adds what 3D needs on top: short labels and icons.
import data from './generated/content.json';

export const PAGES = data.pages;
export const FORMS = data.extras.forms;
export const TEAM = data.extras.team;
export const VALUES = data.extras.values.slice(0, 6); // the "Our Values" grid on /about-us/

const page = (path) => PAGES[path] ?? { path, title: path, description: '', sections: [] };

export const SERVICES = [
  // Last column: which icon (serviceIcons.js) shows the field
  ['/services/ai-consulting-strategy/', 'AI Consulting', 'aiConsulting'],
  ['/services/ai-workflow-automation/', 'AI Automation', 'aiAutomation'],
  ['/services/marketing-automation-services/', 'Marketing Automation', 'marketingAutomation'],
  ['/services/web-app-development/', 'Web Apps', 'webApps'],
  ['/services/ecommerce-development/', 'E-commerce', 'ecommerce'],
  ['/services/custom-software-development/', 'Custom Software', 'customSoftware'],
  ['/services/ios-app-development/', 'iOS Apps', 'iosApps'],
  ['/services/android-app-development/', 'Android Apps', 'androidApps'],
  ['/services/react-native-app-development/', 'React Native', 'reactNative'],
  ['/services/cross-platform-app-development/', 'Cross-Platform', 'crossPlatform'],
].map(([path, label, icon]) => ({ ...page(path), label, icon }));

export const SOLUTIONS = [
  // Last column: which icon (solutionIcons.js) shows the field
  ['/frontend-development/', 'Front-End', 'frontEnd'],
  ['/backend-development/', 'Back-End', 'backEnd'],
  ['/mobile-applications/', 'Mobile Apps', 'mobileApps'],
  ['/ai-automation-agency/', 'AI Agency', 'aiAgency'],
  ['/ai-workflow-automation/', 'Workflow Automation', 'workflow'],
  ['/marketing-automation-services/', 'Marketing', 'marketing'],
].map(([path, label, icon]) => ({ ...page(path), label, icon }));

export const PROCESS = [
  ['/process/initial-consultation/', 'Consultation'],
  ['/process/optimal-solutions/', 'Solutions'],
  ['/process/design-user-interface/', 'UI Design'],
  ['/process/working-prototype/', 'Prototype'],
  ['/process/agile-development/', 'Agile Build'],
  ['/process/quality-assurance/', 'QA Testing'],
  ['/process/launch-product/', 'Launch'],
  ['/process/support-updates/', 'Support'],
].map(([path, label], i) => ({ ...page(path), label, step: i + 1 }));

export const LEGAL = [
  ['/privacy-policy/', 'Privacy'],
  ['/cookie-policy/', 'Cookies'],
  ['/terms-of-service/', 'Terms'],
  ['/accessibility-statement/', 'Accessibility'],
  ['/security-policy/', 'Security'],
  ['/data-processing-agreement/', 'Data Processing'],
  ['/subprocessor-list/', 'Sub-processors'],
  ['/service-level-agreement/', 'SLA'],
  ['/cancellation-policy/', 'Cancellation'],
  ['/complaints-policy/', 'Complaints'],
  ['/anti-spam-policy/', 'Anti-Spam'],
  ['/intellectual-property-policy/', 'IP Policy'],
].map(([path, label]) => ({ ...page(path), label }));

export const PROJECTS = data.extras.projects;

export const CONTACT = {
  email: 'info@terraconnect.co.uk',
  phone: '+44 7537 988738',
  phoneHref: 'tel:+447537988738',
};

/** Rooms in walking order around the hub. `angle` is degrees clockwise from straight ahead. */
export const AREAS = {
  hub: { label: 'Terra Connect', page: '/' },
  portfolio: { label: 'Portfolio', page: '/portfolio/', angle: 0, r: 14 },
  contact: { label: 'Contact', page: '/contacts/', angle: 52, r: 11 },
  process: { label: 'Our Process', page: '/process/initial-consultation/', angle: 104, r: 14 },
  legal: { label: 'Legal', page: '/privacy-policy/', angle: 156, r: 13 },
  about: { label: 'About Us', page: '/about-us/', angle: -156, r: 13 },
  solutions: { label: 'Solutions', page: '/our-services/', angle: -104, r: 13 },
  services: { label: 'Services', page: '/our-services/', angle: -52, r: 16 },
};

export const HOME = page('/');
export const ABOUT = page('/about-us/');
export const SERVICES_HUB = page('/our-services/');
export const CONTACT_PAGE = page('/contacts/');
export const QUOTE_PAGE = page('/get-a-quote/');

// Room links (#portfolio) and 2D page links (#/services/ios-app-development/).
export function resolveHash(hash, locate) {
  let target;
  try { target = decodeURIComponent(hash.replace(/^#/, '')); }
  catch { return { area: 'hub' }; }
  if (Object.hasOwn(AREAS, target)) return { area: target };
  if (target.startsWith('/')) return locate(target) ?? { area: 'hub' };
  return { area: 'hub' };
}
