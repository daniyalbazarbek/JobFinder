<?php

return [
    'title' => 'Notifications — JobFinder',
    'nav' => 'Notifications',
    'heading' => 'Notification center',
    'intro' => 'Messages about your application statuses are collected here.',
    'empty' => 'No notifications yet',
    'empty_hint' => 'Messages about your application statuses will appear here.',
    'unread' => 'Unread',
    'read' => 'Read',
    'mark_read' => 'Mark as read',
    'mark_all_read' => 'Mark all as read',
    'marked_read' => 'Notification marked as read.',
    'marked_all_read' => 'All notifications marked as read.',
    'unread_count' => ':count new',
    'application_status' => [
        'unknown_vacancy' => 'a vacancy',
        'database_message' => 'Your application status for ":vacancy" changed to: :status.',
        'mail_subject' => 'Application status changed — :vacancy',
        'mail_greeting' => 'Hello, :name!',
        'mail_line' => 'Your application status for ":vacancy" at :company changed to ":status".',
        'mail_action' => 'Open my applications',
        'mail_footer' => 'You can disable email notifications in your profile settings.',
    ],
    'new_message' => [
        'database_message' => 'New message from :name about ":vacancy".',
        'mail_subject' => 'New message from :name — :vacancy',
        'mail_greeting' => 'Hello, :name!',
        'mail_line' => ':name sent you a message about ":vacancy":',
        'mail_action' => 'Open chat',
        'mail_footer' => 'You can disable email notifications in your profile settings.',
    ],
];
