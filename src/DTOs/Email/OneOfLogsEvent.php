<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Email;

final class OneOfLogsEvent extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\SendGridSDK\DTOs\Bounce\Event::class, \SendGridSDK\DTOs\ClickEvent::class, \SendGridSDK\DTOs\DeferredEvent::class, \SendGridSDK\DTOs\DeliveredEvent::class, \SendGridSDK\DTOs\DroppedEvent::class, \SendGridSDK\DTOs\OpenEvent::class, \SendGridSDK\DTOs\ProcessedEvent::class, \SendGridSDK\DTOs\ReceivedEvent::class, \SendGridSDK\DTOs\SpamReportEvent::class, \SendGridSDK\DTOs\GroupUnsubscribeEvent::class, \SendGridSDK\DTOs\GroupResubscribeEvent::class, \SendGridSDK\DTOs\UnsubscribeEvent::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
                'type',
            ],
            'enum' => [
                'bounce_classification' => [
                    'Content',
                    'Frequency or Volume Too High',
                    'Invalid Address',
                    'Mailbox Unavailable',
                    'Reputation',
                    'Technical',
                    'Unclassified',
                ],
                'cert_err' => [
                    '1',
                ],
                'event' => [
                    'bounce',
                ],
                'tls' => [
                    1,
                ],
                'type' => [
                    'blocked',
                    'bounce',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'click',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'attempt',
                'email',
                'event',
                'response',
                'sg_event_id',
                'sg_message_id',
                'smtp-id',
                'timestamp',
            ],
            'enum' => [
                'cert_err' => [
                    '1',
                ],
                'event' => [
                    'deferred',
                ],
                'tls' => [
                    1,
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'ip',
                'response',
                'sg_event_id',
                'sg_message_id',
                'smtp-id',
                'timestamp',
            ],
            'enum' => [
                'cert_err' => [
                    '1',
                ],
                'event' => [
                    'delivered',
                ],
                'tls' => [
                    1,
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'reason',
                'sg_event_id',
                'sg_message_id',
                'smtp-id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'cancel_drop',
                    'dropped',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'open',
                ],
                'sg_content_type' => [
                    'amp',
                    'header',
                    'html',
                    'text',
                ],
                'sg_machine_open' => [
                    true,
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'smtp-id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'processed',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'client_ip',
                'event',
                'protocol',
                'recipient_count',
                'recv_msgid',
                'sg_event_id',
                'size',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'received',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'spamreport',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'group_unsubscribe',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'group_resubscribe',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'date',
                'email',
                'event',
                'sg_event_id',
                'sg_message_id',
                'timestamp',
            ],
            'enum' => [
                'event' => [
                    'unsubscribe',
                ],
            ],
        ],
    ];
    protected const string DISCRIMINATOR_PROPERTY = 'event';
    protected const array DISCRIMINATOR_MAPPING = [
        'BounceEvent' => 'SendGridSDK\\DTOs\\Bounce\\Event',
        'ClickEvent' => 'SendGridSDK\\DTOs\\ClickEvent',
        'DeferredEvent' => 'SendGridSDK\\DTOs\\DeferredEvent',
        'DeliveredEvent' => 'SendGridSDK\\DTOs\\DeliveredEvent',
        'DroppedEvent' => 'SendGridSDK\\DTOs\\DroppedEvent',
        'GroupResubscribeEvent' => 'SendGridSDK\\DTOs\\GroupResubscribeEvent',
        'GroupUnsubscribeEvent' => 'SendGridSDK\\DTOs\\GroupUnsubscribeEvent',
        'OpenEvent' => 'SendGridSDK\\DTOs\\OpenEvent',
        'ProcessedEvent' => 'SendGridSDK\\DTOs\\ProcessedEvent',
        'ReceivedEvent' => 'SendGridSDK\\DTOs\\ReceivedEvent',
        'SpamReportEvent' => 'SendGridSDK\\DTOs\\SpamReportEvent',
        'UnsubscribeEvent' => 'SendGridSDK\\DTOs\\UnsubscribeEvent',
        'bounce' => 'SendGridSDK\\DTOs\\Bounce\\Event',
        'cancel_drop' => 'SendGridSDK\\DTOs\\DroppedEvent',
        'click' => 'SendGridSDK\\DTOs\\ClickEvent',
        'deferred' => 'SendGridSDK\\DTOs\\DeferredEvent',
        'delivered' => 'SendGridSDK\\DTOs\\DeliveredEvent',
        'dropped' => 'SendGridSDK\\DTOs\\DroppedEvent',
        'group_resubscribe' => 'SendGridSDK\\DTOs\\GroupResubscribeEvent',
        'group_unsubscribe' => 'SendGridSDK\\DTOs\\GroupUnsubscribeEvent',
        'open' => 'SendGridSDK\\DTOs\\OpenEvent',
        'processed' => 'SendGridSDK\\DTOs\\ProcessedEvent',
        'received' => 'SendGridSDK\\DTOs\\ReceivedEvent',
        'spamreport' => 'SendGridSDK\\DTOs\\SpamReportEvent',
        'unsubscribe' => 'SendGridSDK\\DTOs\\UnsubscribeEvent',
    ];
}
