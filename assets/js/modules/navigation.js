/**
 * Mobiles Menü.
 *
 * Das Desktop-Untermenü kommt weiterhin ohne JavaScript aus (:hover /
 * :focus-within in assets/css/navigation.css). Hier geht es ausschließlich um
 * den Burger unterhalb von 48rem – dort braucht es einen echten Zustand, weil
 * ein Klick das Panel offen halten muss.
 *
 * Das Panel selbst wird über `data-open` gesteuert und ist geschlossen
 * `display: none`. Damit sind seine Links per Tastatur nicht erreichbar,
 * solange das Menü zu ist.
 */
export function initNavigation() {
  const toggle = document.querySelector("[data-nav-toggle]");
  const panel = document.querySelector("[data-nav-panel]");

  if (!toggle || !panel) {
    return;
  }

  const isOpen = () => toggle.getAttribute("aria-expanded") === "true";

  /**
   * Untermenüs im Panel. Auf dem Desktop öffnen sie weiterhin per CSS – die
   * Buttons stehen dort auf `display: none` und sind damit auch nicht
   * fokussierbar, ihr Zustand ist also wirkungslos.
   */
  const submenus = Array.from(panel.querySelectorAll("[data-nav-expand]")).map(
    (button) => {
      const list = document.getElementById(button.getAttribute("aria-controls"));

      const setExpanded = (expanded) => {
        button.setAttribute("aria-expanded", String(expanded));
        list.dataset.open = String(expanded);
      };

      button.addEventListener("click", () => {
        setExpanded(button.getAttribute("aria-expanded") !== "true");
      });

      return setExpanded;
    },
  );

  const setOpen = (open) => {
    toggle.setAttribute("aria-expanded", String(open));
    panel.dataset.open = String(open);

    // Beim Schließen alle Untermenüs einklappen: Ein Panel, das später wieder
    // mit halb ausgeklappten Zweigen von vorher aufgeht, wirkt zufällig.
    if (open === false) {
      submenus.forEach((setExpanded) => setExpanded(false));
    }
  };

  toggle.addEventListener("click", () => setOpen(!isOpen()));

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && isOpen()) {
      setOpen(false);

      // Der Fokus steht sonst in einem ausgeblendeten Panel
      toggle.focus();
    }
  });

  // Sprungmarken laden die Seite nicht neu – ohne das hier bliebe das Panel
  // offen über dem Ziel stehen, zu dem gerade gescrollt wurde
  panel.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      setOpen(false);
    }
  });

  // Wird das Fenster auf Desktopbreite gezogen, verschwindet der Burger. Ein
  // stehengebliebenes data-open wäre dann beim nächsten Verkleinern wirksam.
  // Dieselbe Query wie im CSS, damit es keinen Bereich gibt, in dem beide
  // Zustände gelten.
  const mobile = window.matchMedia("(max-width: 48rem)");

  mobile.addEventListener("change", (event) => {
    if (event.matches === false) {
      setOpen(false);
    }
  });
}
