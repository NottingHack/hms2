<?php

namespace HMS\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Passport\HasApiTokens as PassportHasApiTokens;

/**
 * Passport's own trait expects to be used on an Eloquent model.
 * Our User is a Doctrine entity, so this supplies the few model methods it relies on.
 */
trait HasApiTokens
{
    use PassportHasApiTokens;

    /**
     * Get the user provider name.
     * Overridden as Passport only looks for providers using the eloquent driver.
     */
    public function getProviderName(): string
    {
        return config('auth.guards.api.provider');
    }

    /**
     * Define a one-to-many relationship to one of Passport's models.
     */
    protected function hasMany(string $related, string $foreignKey, string $localKey = 'id'): HasMany
    {
        return $this->passportOwner()->hasMany($related, $foreignKey, $localKey);
    }

    /**
     * Define a polymorphic one-to-many relationship to one of Passport's models.
     */
    protected function morphMany(string $related, string $name): MorphMany
    {
        return $this->passportOwner()->morphMany($related, $name);
    }

    /**
     * Get an unsaved Eloquent model that stands in for this user as the parent of a Passport relationship.
     */
    private function passportOwner(): Model
    {
        $owner = new class extends Model
        {
            /**
             * Get the class name stored in Passport's owner_type column.
             *
             * @return string
             */
            public function getMorphClass()
            {
                return config('auth.providers.' . config('auth.guards.api.provider') . '.model');
            }
        };

        return $owner->forceFill(['id' => $this->getAuthIdentifier()]);
    }
}
