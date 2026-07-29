<?php
declare(strict_types=1);

/**
 * Renders consistent frontend notices.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Rendering;

defined('ABSPATH') || exit;

final class NoticeRenderer
{
    public function info(string $title, string $message): string
    {
        return $this->render('info', $title, $message);
    }

    public function success(string $title, string $message): string
    {
        return $this->render('success', $title, $message);
    }

    public function warning(string $title, string $message): string
    {
        return $this->render('warning', $title, $message);
    }

    public function error(string $title, string $message): string
    {
        return $this->render('error', $title, $message);
    }

    private function render(string $type, string $title, string $message): string
    {
        $title   = esc_html($title);
        $message = nl2br(esc_html($message));

        return sprintf(
            '<div class="nvcmp-notice nvcmp-notice--%1$s">' .
                '<div class="nvcmp-notice__icon">%2$s</div>' .
                '<div class="nvcmp-notice__content">' .
                    '<div class="nvcmp-notice__title">%3$s</div>' .
                    '<div class="nvcmp-notice__text">%4$s</div>' .
                '</div>' .
            '</div>',
            esc_attr($type),
            $this->icon($type),
            $title,
            $message
        );
    }

    private function icon(string $type): string
    {
        return match ($type) {
            'success' => '✅',
            'warning' => '⚠️',
            'error'   => '❌',
            default   => '🏐',
        };
    }
}