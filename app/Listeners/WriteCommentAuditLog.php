<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Events\CommentCreateRejected;
use App\Events\CommentDeleted;
use App\Events\CommentVisibilityChanged;
use Illuminate\Support\Facades\Log;

class WriteCommentAuditLog {
    /**
     * Create the event listener.
     */
    public function __construct() {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void {
        $payload = match (true) {
            $event instanceof CommentCreated => [
                'event'         => 'comment_created',
                'comment_id'    => $event->comment->id,
                'post_id'       => $event->comment->post_id,
                ...$this->actorPayload($event, (int) $event->comment->user_id),
                'ip'            => $event->ip,
                'meta'          => [
                    'length'    => $event->length,
                ],
            ],
            
            $event instanceof CommentCreateRejected => [
                'event'         => 'comment_create_rejected',                
                'post_id'       => $event->post->id,
                ...$this->actorPayload($event),
                'ip'            => $event->ip,
                'meta'          => array_merge([
                    'reason'    => $event->reason,
                ], $event->meta),
            ],

            $event instanceof CommentVisibilityChanged => [
                'event'         => 'comment_visibility_changed',
                'comment_id'    => $event->comment->id,
                'post_id'       => $event->comment->post_id,
                ...$this->actorPayload($event, (int) $event->comment->user_id),
                'ip'            => $event->ip,
                'meta'          => [
                    'from'  => $event->from,
                    'to'    => $event->to,
                ],
            ],

            $event instanceof CommentDeleted => [
                'event'         => 'comment_deleted',
                'comment_id'    => $event->comment->id,
                'post_id'       => $event->comment->post_id,
                ...$this->actorPayload($event, (int) $event->comment->user_id),
                'ip'            => $event->ip,
                'meta'          => [
                    'length'    => $event->length,
                ],
            ],

            default => null,
        }; // Payload lõpp

        if($payload === null) {
            return;
        }

        Log::channel('comment_audit')->info('comment_audit', $payload);
    }

    private function actorPayload(object $event, ?int $commentUserId = null): array {
        $actor = $event->actor ?? null;
        $actorId = $actor?->id;

        $isAdmin = $actor
            && method_exists($actor, 'hasAccess')
            && $actor->hasAccess('platform.index');

        $actorAdminId = $isAdmin ? $actorId : null;
        $actorUserId = $isAdmin ? $commentUserId : $actorId;

        if($actorUserId === null) {
            $actorUserId = $commentUserId;
        }

        return [
            'actor_id' => $actorAdminId ?? $actorUserId,
            'actor_user_id' => $actorUserId,
            'actor_admin_id' => $actorAdminId,
        ];
    }
}
