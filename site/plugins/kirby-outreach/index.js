panel.plugin('blackforestweb/outreach', {
  components: {
    'k-outreach-view': {
      props: {
        totalLeads:        Number,
        activeLeads:       Number,
        draftLeads:        Number,
        unsubscribedLeads: Number,
        totalCampaigns:    Number,
      },
      computed: {
        leadsReports() {
          return [
            { label: 'Gesamt',     value: this.totalLeads },
            { label: 'Aktiv',      value: this.activeLeads },
            { label: 'Entwürfe',   value: this.draftLeads },
            { label: 'Abgemeldet', value: this.unsubscribedLeads },
          ];
        },
        campaignReports() {
          return [
            { label: 'Kampagnen', value: this.totalCampaigns },
          ];
        },
      },
      template: `
        <k-panel-inside>
          <k-header>Outreach</k-header>

          <k-tabs
            tab="overview"
            :tabs="[
              { name: 'overview',  label: 'Übersicht', link: 'outreach' },
              { name: 'leads',     label: 'Leads',     link: 'outreach/leads' },
              { name: 'campaigns', label: 'Kampagnen', link: 'outreach/campaigns' },
            ]"
          />

          <k-grid style="gap: var(--spacing-6);">
            <k-column width="1/2">
              <k-section headline="Leads">
                <k-stats :reports="leadsReports" size="medium" />
                <k-button
                  icon="users"
                  variant="filled"
                  theme="positive"
                  link="outreach/leads"
                  style="margin-top: var(--spacing-4);"
                >
                  Leads verwalten
                </k-button>
              </k-section>
            </k-column>

            <k-column width="1/2">
              <k-section headline="Kampagnen">
                <k-stats :reports="campaignReports" size="medium" />
                <k-button
                  icon="email"
                  variant="filled"
                  link="outreach/campaigns"
                  style="margin-top: var(--spacing-4);"
                >
                  Kampagnen verwalten
                </k-button>
              </k-section>
            </k-column>
          </k-grid>
        </k-panel-inside>
      `,
    },
  },

  sections: {
    'send-campaign': {
      props: {
        slug: String,
        scheduledAt: String,
        sentCount: Number,
      },
      data() {
        return {
          loading: false,
          message: null,
          success: false,
        };
      },
      template: `
        <div style="padding: var(--spacing-3) 0;">
          <k-grid>
            <k-column width="1/1">
              <k-button
                icon="email"
                variant="filled"
                theme="positive"
                size="lg"
                :disabled="loading"
                @click="sendCampaign"
                style="width: 100%;"
              >
                {{ loading ? 'Wird gesendet …' : 'Kampagne jetzt senden' }}
              </k-button>
            </k-column>
            <k-column v-if="message" width="1/1">
              <k-box :theme="success ? 'positive' : 'negative'" style="margin-top: var(--spacing-2);">
                {{ message }}
              </k-box>
            </k-column>
          </k-grid>
        </div>
      `,
      methods: {
        async sendCampaign() {
          const confirmed = window.confirm(
            'Kampagne an alle aktiven, nicht abgemeldeten Leads senden?\n\nDieser Vorgang kann nicht rückgängig gemacht werden.'
          );
          if (!confirmed) return;

          this.loading = true;
          this.message = null;

          // this.slug comes from the section's toArray; fall back to extracting
          // from the panel URL when Kirby's section loader doesn't pass it as a prop
          // (e.g. /panel/pages/campaigns+my-campaign or /panel/outreach/campaigns/my-campaign)
          const slug = this.slug || window.location.pathname.split('/').pop().split('+').pop();

          try {
            const response = await fetch('/outreach/campaigns/send/' + slug, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-CSRF': panel.csrf,
              },
            });

            const data = await response.json();
            this.message = data.message;
            this.success = data.success === true;

            if (data.success) {
              // Reload panel to show updated sentCount / lastSentAt
              window.setTimeout(() => panel.reload(), 1500);
            }
          } catch (e) {
            this.message = 'Verbindungsfehler beim Versand.';
            this.success = false;
          } finally {
            this.loading = false;
          }
        },
      },
    },
  },
});
