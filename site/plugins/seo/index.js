/*
 * SEO-Vorschau (Ticket 006)
 *
 * Zeigt eine Suchergebnis- bzw. Social-Media-Vorschau im SEO-Tab einer Seite
 * und macht sichtbar, ob ein individueller oder ein globaler Wert greift.
 *
 * Die Fallbacks kommen serverseitig aus denselben Methoden, die auch das
 * Frontend nutzt (siehe index.php). Während des Tippens werden sie mit den
 * Werten der Nachbarfelder überlagert.
 */
panel.plugin("blackforestweb/seo", {
  fields: {
    seoPreview: {
      props: {
        variant: String,
        pageUrl: String,
        fallbacks: Object,
        label: String,
        help: String,
      },

      data() {
        return {
          // steigt bei jedem Formular-Input, erzwingt die Neuberechnung auch
          // dann, wenn die Formularwerte nicht reaktiv erreichbar sind
          tick: 0,
        };
      },

      computed: {
        /**
         * Die Werte des umgebenden Formulars.
         *
         * Kirby reicht sie nicht als offizielle API an einzelne Felder durch,
         * deshalb wird die Elternkette nach dem Wertobjekt abgesucht. Findet
         * sich keines, bleibt die Vorschau bei den Serverwerten – sie ist dann
         * nicht live, aber nie falsch.
         */
        formValues() {
          this.tick;

          let node = this.$parent;

          for (let depth = 0; node && depth < 10; depth++) {
            const value = node.value;

            if (
              value &&
              typeof value === "object" &&
              Array.isArray(value) === false &&
              ("seotitle" in value || "seodescription" in value)
            ) {
              return value;
            }

            node = node.$parent;
          }

          return null;
        },

        seoTitle() {
          return this.field("seotitle");
        },

        seoDescription() {
          return this.field("seodescription");
        },

        socialTitle() {
          return this.field("socialtitle");
        },

        socialDescription() {
          return this.field("socialdescription");
        },

        canonicalUrl() {
          return this.field("canonicalurl") || this.fallbacks.canonicalUrl;
        },

        /* wirksame Werte inklusive Fallback-Kette */

        title() {
          if (this.variant === "social") {
            return (
              this.socialTitle || this.seoTitle || this.fallbacks.socialTitle
            );
          }

          return this.seoTitle || this.fallbacks.title;
        },

        description() {
          if (this.variant === "social") {
            return (
              this.socialDescription ||
              this.seoDescription ||
              this.fallbacks.socialDescription
            );
          }

          return this.seoDescription || this.fallbacks.description;
        },

        /** Greift gerade ein globaler bzw. generierter Wert? */
        titleIsFallback() {
          return this.variant === "social"
            ? !this.socialTitle && !this.seoTitle
            : !this.seoTitle;
        },

        descriptionIsFallback() {
          return this.variant === "social"
            ? !this.socialDescription && !this.seoDescription
            : !this.seoDescription;
        },

        image() {
          return this.fallbacks.image;
        },

        domain() {
          try {
            return new URL(this.canonicalUrl).host;
          } catch (error) {
            return this.canonicalUrl;
          }
        },

        displayUrl() {
          try {
            const url = new URL(this.canonicalUrl);
            return url.host + url.pathname.replace(/\/$/, "");
          } catch (error) {
            return this.canonicalUrl;
          }
        },
      },

      methods: {
        field(name) {
          const values = this.formValues;
          const value = values ? values[name] : null;

          return typeof value === "string" ? value.trim() : "";
        },

        onInput() {
          this.tick++;
        },
      },

      mounted() {
        // Fallback-Trigger: greift auch dann, wenn formValues nicht reaktiv ist
        document.addEventListener("input", this.onInput, true);
      },

      destroyed() {
        document.removeEventListener("input", this.onInput, true);
      },

      template: `
        <k-field :label="label" :help="help" class="seo-preview-field">
          <div class="seo-preview" :data-variant="variant">

            <template v-if="variant === 'social'">
              <div class="seo-preview__image">
                <img v-if="image" :src="image" alt="">
                <span v-else>Kein Social Image hinterlegt</span>
              </div>
              <div class="seo-preview__card">
                <p class="seo-preview__domain">{{ domain }}</p>
                <p class="seo-preview__social-title">{{ title }}</p>
                <p class="seo-preview__social-description">{{ description }}</p>
              </div>
            </template>

            <template v-else>
              <p class="seo-preview__url">{{ displayUrl }}</p>
              <p class="seo-preview__title">{{ title }}</p>
              <p class="seo-preview__description">
                {{ description || 'Keine Meta Description hinterlegt.' }}
              </p>
            </template>

            <ul class="seo-preview__hints">
              <li>
                Titel:
                <b>{{ titleIsFallback ? 'Standardwert' : 'individuell' }}</b>
                <span v-if="title">· {{ title.length }} Zeichen</span>
              </li>
              <li>
                Beschreibung:
                <b>{{ descriptionIsFallback ? 'Standardwert' : 'individuell' }}</b>
                <span v-if="description">· {{ description.length }} Zeichen</span>
              </li>
            </ul>

          </div>
        </k-field>
      `,
    },
  },
});
