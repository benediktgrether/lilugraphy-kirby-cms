<?php

use Kirby\Cms\App as Kirby;
use Kirby\Cms\Page;
use Kirby\Exception\Exception;
use Kirby\Http\Remote;
use Kirby\Http\Response;

Kirby::plugin('blackforestweb/outreach', [
    'areas' => [
        'outreach' => function () {
            return [
                'label' => 'Outreach',
                'icon'  => 'email',
                'link'  => 'outreach',
                'menu'  => true,
                'views' => [
                    [
                        'pattern' => 'outreach',
                        'action'  => function () {
                            $leadsPage     = kirby()->site()->find('leads');
                            $campaignsPage = kirby()->site()->find('campaigns');

                            $totalLeads        = $leadsPage?->children()->count() ?? 0;
                            $activeLeads       = $leadsPage?->children()->listed()->count() ?? 0;
                            $draftLeads        = $leadsPage?->children()->drafts()->count() ?? 0;
                            $unsubscribedLeads = $leadsPage
                                ? $leadsPage->children()->filter(fn ($p) => $p->unsubscribed()->toBool())->count()
                                : 0;
                            $totalCampaigns    = $campaignsPage?->children()->count() ?? 0;

                            return [
                                'component' => 'k-outreach-view',
                                'title'     => 'Outreach',
                                'props'     => [
                                    'totalLeads'        => $totalLeads,
                                    'activeLeads'       => $activeLeads,
                                    'draftLeads'        => $draftLeads,
                                    'unsubscribedLeads' => $unsubscribedLeads,
                                    'totalCampaigns'    => $totalCampaigns,
                                ],
                            ];
                        },
                    ],
                    [
                        'pattern' => 'outreach/leads',
                        'action'  => function () {
                            $page = kirby()->site()->find('leads');
                            if (!$page) {
                                throw new \Kirby\Exception\NotFoundException('Leads-Seite nicht gefunden.');
                            }
                            return $page->panel()->view();
                        },
                    ],
                    [
                        'pattern' => 'outreach/leads/(:any)',
                        'action'  => function (string $id) {
                            $parent = kirby()->site()->find('leads');
                            $page   = $parent?->childrenAndDrafts()->find($id);
                            if (!$page) {
                                throw new \Kirby\Exception\NotFoundException('Lead nicht gefunden.');
                            }
                            return $page->panel()->view();
                        },
                    ],
                    [
                        'pattern' => 'outreach/campaigns',
                        'action'  => function () {
                            $page = kirby()->site()->find('campaigns');
                            if (!$page) {
                                throw new \Kirby\Exception\NotFoundException('Kampagnen-Seite nicht gefunden.');
                            }
                            return $page->panel()->view();
                        },
                    ],
                    [
                        'pattern' => 'outreach/campaigns/(:any)',
                        'action'  => function (string $id) {
                            $parent = kirby()->site()->find('campaigns');
                            $page   = $parent?->childrenAndDrafts()->find($id);
                            if (!$page) {
                                throw new \Kirby\Exception\NotFoundException('Kampagne nicht gefunden.');
                            }
                            return $page->panel()->view();
                        },
                    ],
                ],
            ];
        },
    ],


    'blueprints' => [
        'pages/leads'     => __DIR__ . '/blueprints/pages/leads.yml',
        'pages/lead'      => __DIR__ . '/blueprints/pages/lead.yml',
        'pages/campaigns' => __DIR__ . '/blueprints/pages/campaigns.yml',
        'pages/campaign'  => __DIR__ . '/blueprints/pages/campaign.yml',
    ],

    'snippets' => [
        'outreach/email-footer' => __DIR__ . '/snippets/email-footer.php',
    ],

    'templates' => [
        'emails/outreach.html' => __DIR__ . '/templates/emails/outreach.php',
        'emails/campaign.html' => __DIR__ . '/templates/emails/campaign.php',
    ],

    'sections' => [
        'send-campaign' => [
            'toArray' => function () {
                return [
                    'slug'        => $this->model()->slug(),
                    'scheduledAt' => $this->model()->scheduledAt()->value(),
                    'sentCount'   => $this->model()->sentCount()->toInt(),
                ];
            },
        ],
    ],

    'routes' => [
        [
            'pattern' => 'unsubscribe/(:any)',
            'method' => 'GET',
            'action' => function (string $token) {
                $leadsPage = page('leads');

                if (!$leadsPage) {
                    return new Response('Leads-Seite nicht gefunden.', 'text/plain', 404);
                }

                $lead = $leadsPage->childrenAndDrafts()->findBy('unsubscribeToken', $token);

                if (!$lead) {
                    return new Response('Der Abmeldelink ist ungültig oder abgelaufen.', 'text/plain', 404);
                }

                try {
                    kirby()->impersonate('kirby');
                    $lead = $lead->update([
                        'unsubscribed' => true,
                        'unsubscribedAt' => date('Y-m-d H:i:s'),
                    ]);
                    $lead->changeStatus('unlisted');

                    blackforestweb_outreach_send_webhook('optout', $lead, [
                        'token' => $token,
                        'ip' => kirby()->visitor()->ip(),
                        'userAgent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                    ]);
                } catch (Throwable) {
                    return new Response('Die Abmeldung konnte nicht gespeichert werden.', 'text/plain', 500);
                }

                $successPage = page('unsubscribe-success');

                if ($successPage) {
                    return $successPage;
                }

                return '<!doctype html><html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Abgemeldet</title></head><body><main style="font-family:system-ui,sans-serif;max-width:720px;margin:80px auto;padding:24px"><h1>Erfolgreich abgemeldet</h1><p>Sie wurden aus unserem Verteiler entfernt und erhalten keine weiteren Nachrichten von uns.</p></main></body></html>';
            }
        ],
        [
            'pattern' => 'outreach/send/(:any)',
            'method' => 'POST',
            'action' => function (string $leadId) {
                if (!kirby()->user()) {
                    return Response::json(['success' => false, 'message' => 'Nicht eingeloggt.'], 403);
                }

                $lead = page('leads')?->childrenAndDrafts()->find($leadId);

                if (!$lead) {
                    return Response::json(['success' => false, 'message' => 'Lead nicht gefunden.'], 404);
                }

                try {
                    blackforestweb_outreach_send_mail($lead);
                    return Response::json(['success' => true, 'message' => 'E-Mail wurde versendet.']);
                } catch (Throwable $e) {
                    return Response::json(['success' => false, 'message' => $e->getMessage()], 500);
                }
            }
        ],
        [
            'pattern' => 'outreach/campaigns/send/(:any)',
            'method'  => 'POST',
            'action'  => function (string $campaignSlug) {
                if (!kirby()->user()) {
                    return Response::json(['success' => false, 'message' => 'Nicht eingeloggt.'], 403);
                }

                $campaign = page('campaigns')?->childrenAndDrafts()->find($campaignSlug);

                if (!$campaign) {
                    return Response::json(['success' => false, 'message' => 'Kampagne nicht gefunden.'], 404);
                }

                if ($campaign->subject()->isEmpty()) {
                    return Response::json(['success' => false, 'message' => 'Kampagne hat keinen Betreff.'], 422);
                }

                $scheduledAt = $campaign->scheduledAt()->value();
                if ($scheduledAt && strtotime($scheduledAt) > time()) {
                    $formatted = date('d.m.Y H:i', strtotime($scheduledAt));
                    return Response::json([
                        'success' => false,
                        'message' => "Kampagne ist für {$formatted} Uhr geplant. Bitte dann erneut senden.",
                    ], 422);
                }

                $recipientMode = $campaign->recipientMode()->value() ?: 'all';

                if ($recipientMode === 'manual') {
                    $leads = $campaign->recipients()->toPages();
                } elseif ($recipientMode === 'by_tag') {
                    $campaignTags = $campaign->recipientTags()->split(',');
                    if (empty($campaignTags)) {
                        return Response::json(['success' => false, 'message' => 'Keine Tags ausgewählt.'], 422);
                    }
                    $leads = page('leads')?->children()->listed()->filter(function (Page $lead) use ($campaignTags) {
                        return !empty(array_intersect($campaignTags, $lead->tags()->split(',')));
                    });
                } else {
                    $leads = page('leads')?->children()->listed();
                }

                if (!$leads || $leads->count() === 0) {
                    return Response::json(['success' => false, 'message' => 'Keine passenden Leads gefunden.'], 404);
                }

                $delay      = max(0, (int) $campaign->sendDelay()->value());
                $sent       = 0;
                $skipped    = 0;
                $errors     = [];
                $includeOptOut = $campaign->includeOptOut()->toBool();

                foreach ($leads as $lead) {
                    if ($lead->unsubscribed()->toBool() === true) {
                        $skipped++;
                        continue;
                    }

                    if ($lead->email()->isEmpty()) {
                        $skipped++;
                        continue;
                    }

                    if ($sent > 0 && $delay > 0) {
                        sleep($delay);
                    }

                    try {
                        blackforestweb_outreach_send_campaign_mail($lead, $campaign, $includeOptOut);
                        $sent++;
                    } catch (Throwable $e) {
                        $errors[] = $lead->email()->value() . ': ' . $e->getMessage();
                    }
                }

                $campaign->update([
                    'sentCount'  => $campaign->sentCount()->toInt() + $sent,
                    'lastSentAt' => date('Y-m-d H:i:s'),
                ]);

                $message = "Kampagne gesendet: {$sent} E-Mails versandt, {$skipped} übersprungen.";

                if (!empty($errors)) {
                    $message .= ' Fehler: ' . implode('; ', $errors);
                }

                return Response::json(['success' => true, 'message' => $message]);
            }
        ],
    ],

    'pageMethods' => [
        'outreachOptoutLink' => function (): string {
            if ($this->unsubscribeToken()->isEmpty()) {
                return '';
            }

            return url('unsubscribe/' . $this->unsubscribeToken()->value());
        },
    ],

    'hooks' => [
        'page.create:after' => function (Page $page) {
            if ($page->intendedTemplate()->name() !== 'lead') {
                return;
            }

            if ($page->unsubscribeToken()->isNotEmpty()) {
                return;
            }

            $page->update([
                'unsubscribeToken' => bin2hex(random_bytes(32)),
            ]);
        },
    ],
]);

function blackforestweb_outreach_send_mail(Page $lead, array $overrides = []): void
{
    if ($lead->unsubscribed()->toBool() === true) {
        throw new Exception('Lead ist abgemeldet. Versand wurde blockiert.');
    }

    if ($lead->email()->isEmpty()) {
        throw new Exception('Lead hat keine E-Mail-Adresse.');
    }

    if ($lead->unsubscribeToken()->isEmpty()) {
        $lead->update([
            'unsubscribeToken' => bin2hex(random_bytes(32)),
        ]);
    }

    $subject = $overrides['subject'] ?? option('blackforestweb.outreach.defaultSubject');

    kirby()->email(array_filter([
        'from'      => option('blackforestweb.outreach.from'),
        'fromName'  => option('blackforestweb.outreach.fromName'),
        'replyTo'   => option('blackforestweb.outreach.replyTo'),
        'to'        => $lead->email()->value(),
        'subject'   => $subject,
        'template'  => 'outreach',
        'transport' => blackforestweb_outreach_smtp_transport() ?: null,
        'data'      => [
            'lead'      => $lead,
            'firstname' => $lead->firstname()->value(),
            'lastname'  => $lead->lastname()->value(),
            'company'   => $lead->company()->value(),
            'optoutLink' => $lead->outreachOptoutLink(),
            'message'   => $overrides['message'] ?? $lead->mailText()->kt()->value(),
        ],
    ]));

    $lead->update([
        'lastContactedAt' => date('Y-m-d H:i:s'),
        'mailCount' => $lead->mailCount()->toInt() + 1,
    ]);

    blackforestweb_outreach_send_webhook('sent', $lead, [
        'subject' => $subject,
    ]);
}

function blackforestweb_outreach_send_webhook(string $event, Page $lead, array $payload = []): void
{
    $url = option('blackforestweb.outreach.webhookUrl');

    if (!$url) {
        return;
    }

    $data = array_merge([
        'event' => $event,
        'email' => $lead->email()->value(),
        'firstname' => $lead->firstname()->value(),
        'lastname' => $lead->lastname()->value(),
        'company' => $lead->company()->value(),
        'timestamp' => date('c'),
    ], $payload);

    $headers = [
        'Content-Type: application/json',
    ];

    $secret = option('blackforestweb.outreach.webhookSecret');

    if ($secret) {
        $headers[] = 'X-Outreach-Signature: ' . hash_hmac('sha256', json_encode($data), $secret);
    }

    try {
        Remote::request($url, [
            'method' => 'POST',
            'headers' => $headers,
            'data' => json_encode($data),
        ]);
    } catch (Throwable) {
        // Webhook darf den Opt-out oder Versand nicht blockieren.
    }
}

function blackforestweb_outreach_smtp_transport(): array
{
    $host = option('blackforestweb.outreach.smtp.host');

    if (!$host) {
        return [];
    }

    return [
        'type'     => 'smtp',
        'host'     => $host,
        'port'     => (int) option('blackforestweb.outreach.smtp.port'),
        'security' => option('blackforestweb.outreach.smtp.security'),
        'auth'     => true,
        'username' => option('blackforestweb.outreach.smtp.username'),
        'password' => option('blackforestweb.outreach.smtp.password'),
    ];
}

function blackforestweb_outreach_send_campaign_mail(Page $lead, Page $campaign, bool $includeOptOut = true): void
{
    if ($lead->unsubscribeToken()->isEmpty()) {
        $lead->update([
            'unsubscribeToken' => bin2hex(random_bytes(32)),
        ]);
    }

    $subject = $campaign->subject()->value();

    kirby()->email(array_filter([
        'from'      => option('blackforestweb.outreach.from'),
        'fromName'  => option('blackforestweb.outreach.fromName'),
        'replyTo'   => option('blackforestweb.outreach.replyTo'),
        'to'        => $lead->email()->value(),
        'subject'   => $subject,
        'template'  => 'campaign',
        'transport' => blackforestweb_outreach_smtp_transport() ?: null,
        'data'      => [
            'lead'          => $lead,
            'campaign'      => $campaign,
            'optoutLink'    => $lead->outreachOptoutLink(),
            'includeOptOut' => $includeOptOut,
        ],
    ]));

    $lead->update([
        'lastContactedAt' => date('Y-m-d H:i:s'),
        'mailCount'       => $lead->mailCount()->toInt() + 1,
    ]);

    blackforestweb_outreach_send_webhook('sent', $lead, [
        'subject'  => $subject,
        'campaign' => $campaign->slug(),
    ]);
}
