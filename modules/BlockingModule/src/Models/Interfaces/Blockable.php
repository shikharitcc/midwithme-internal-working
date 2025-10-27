<?php

namespace Appetiser\Blocking\Models\Interfaces;

interface Blockable
{
    /**
     * Returns whether this model has two-way blocking. As for now only users have two-way blocking.
     * This means that if user A blocks user B, user B won't be able to see user A.
     */
    public function isTwoWayBlocking(): bool;

    /**
     * Returns the blockable relations that will cause this model to be blocked.
     * For example, if you apply the Blockable interface and CanBeBlocked trait to the Post model, you can
     * return the 'user' relation here. This means that if user A blocks user B, user A won't be able to
     * see user B's posts. Since the User model has two-way blocking, user B also won't be able to see user A's posts.
     */
    public function blockableThroughRelations(): array;
}
