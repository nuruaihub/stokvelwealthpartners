<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\StokvelsMember;

class NotificationService
{
    /**
     * Notify all members of a Stokvel
     */
    public static function notifyStokvelMembers(
        int $stokvelId,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): void {
        $members = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('is_active', true)
            ->get();

        foreach ($members as $member) {
            self::notifyUser(
                $member->user_id,
                $stokvelId,
                $type,
                $title,
                $message,
                $actionUrl,
                $relatedId,
                $relatedType
            );
        }
    }

    /**
     * Notify a specific user
     */
    public static function notifyUser(
        int $userId,
        ?int $stokvelId,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'stokvel_id' => $stokvelId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'related_id' => $relatedId,
            'related_type' => $relatedType,
        ]);
    }

    /**
     * Notify all leaders of a Stokvel
     */
    public static function notifyLeaders(
        int $stokvelId,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): void {
        $leaders = StokvelsMember::where('stokvel_id', $stokvelId)
            ->where('role', 'leader')
            ->where('is_active', true)
            ->get();

        foreach ($leaders as $leader) {
            self::notifyUser(
                $leader->user_id,
                $stokvelId,
                $type,
                $title,
                $message,
                $actionUrl,
                $relatedId,
                $relatedType
            );
        }
    }

    /**
     * Notify specific users (by user IDs)
     */
    public static function notifyUsers(
        array $userIds,
        ?int $stokvelId,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): void {
        foreach ($userIds as $userId) {
            self::notifyUser(
                $userId,
                $stokvelId,
                $type,
                $title,
                $message,
                $actionUrl,
                $relatedId,
                $relatedType
            );
        }
    }
}
