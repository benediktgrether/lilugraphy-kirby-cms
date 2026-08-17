import "../css/app.css";

console.log("Kirby Agency Starter – Tailwind Edition");

import { initNavigation } from "./modules/navigation";
import { initRecruitingJobs } from "./modules/recruiting-jobs";
import { initSwipers } from "./modules/swipers";

document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initSwipers();
  initRecruitingJobs(window.jobs);
});
