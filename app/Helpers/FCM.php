<?php

use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

function fcmMessage(
    string $title,
    string $body,
    ?string $actionType = null,
    ?string $actionId = null,
    array $extraData = [],
    ?int $badge = 1,
    ?string $sound = 'default'
): FcmMessage {
    // Validate input parameters
    if (empty($title) || empty($body)) {
        throw new \InvalidArgumentException('Title and body cannot be empty');
    }

    // Prepare base notification data
    $baseNotificationData = [
//        'action' => [
//            'id' => $actionId ?? '',
//            'type' => $actionType ?? '',
//        ],
        'android' => [
            'notification' => [
                'sound' => $sound,
                'title' => $title,
                'body' => $body,
            ],
        ],
        'apns' => [
            'payload' => [
                'aps' => [
                    'sound' => $sound,
                    'badge' => $badge,
                    'alert' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                ],
            ],
        ],
    ];

    // Merge extra data, allowing override of default values
    $customData = array_replace_recursive($baseNotificationData, $extraData);

    // Create and return FCM message
    return (new FcmMessage(
        notification: new FcmNotification(
            title: $title,
            body: $body
        )
    ))->custom($customData);
}

