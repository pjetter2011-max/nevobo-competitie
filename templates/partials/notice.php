<?php
declare(strict_types=1);

/**
 * Reusable notice partial.
 *
 * Expected variables:
 * - string $type
 * - string $title
 * - string $message
 *
 * @package NevoboCompetitie
 */

defined('ABSPATH') || exit;

$type = isset($type) ? (string) $type : 'info';

$allowed = ['info', 'success', 'warning', 'error'];

if (!in_array($type, $allowed, true)) {
    $type = 'info';
}

$title = isset($title) ? (string) $title : '';
$message = isset($message) ? (string) $message : '';

$icons = [
    'info'    => '🏐',
    'success' => '✅',
    'warning' => '⚠️',
    'error'   => '❌',
];

?>
<div class="nvcmp-notice nvcmp-notice--<?php echo esc_attr($type); ?>">
    <div class="nvcmp-notice__icon">
        <?php echo esc_html($icons[$type]); ?>
    </div>

    <div class="nvcmp-notice__content">
        <?php if ($title !== '') : ?>
            <div class="nvcmp-notice__title">
                <?php echo esc_html($title); ?>
            </div>
        <?php endif; ?>

        <?php if ($message !== '') : ?>
            <div class="nvcmp-notice__text">
                <?php echo wp_kses_post(nl2br(esc_html($message))); ?>
            </div>
        <?php endif; ?>
    </div>
</div>