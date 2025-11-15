<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property \App\Enums\AdminRequestType $type
 * @property \App\Enums\RequestStatus $status
 * @property array<array-key, mixed>|null $payload
 * @property int|null $decided_by
 * @property \Illuminate\Support\Carbon|null $decided_at
 * @property \Illuminate\Support\Carbon|null $canceled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $decider
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereCanceledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereDecidedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereDecidedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest wherePayload($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AdminRequest whereUserId($value)
 */
	class AdminRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $actor_user_id
 * @property string $action
 * @property string|null $target_type
 * @property int|null $target_id
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $actor
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereActorUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereTargetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereTargetType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUpdatedAt($value)
 */
	class AuditLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $device_hash
 * @property string|null $platform
 * @property string|null $os_version
 * @property string|null $machine_name
 * @property \Illuminate\Support\Carbon|null $first_seen_at
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Slot> $slots
 * @property-read int|null $slots_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereDeviceHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereFirstSeenAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereLastSeenAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereMachineName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereOsVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device wherePlatform($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Device whereUpdatedAt($value)
 */
	class Device extends \Eloquent {}
}

namespace App\Models{
/**
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property string $license_no
 * @property \App\Enums\LicenseStatus $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read bool $is_expiring_soon
 * @property-read \App\Models\Product $product
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Slot> $slots
 * @property-read int|null $slots_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License expired()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereLicenseNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|License whereUserId($value)
 */
	class License extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $product_id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pack> $packs
 * @property-read int|null $packs_count
 * @property-read \App\Models\Product $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Module whereUpdatedAt($value)
 */
	class Module extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $product_id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Module> $modules
 * @property-read int|null $modules_count
 * @property-read \App\Models\Product $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pack whereUpdatedAt($value)
 */
	class Pack extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Module> $modules
 * @property-read int|null $modules_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pack> $packs
 * @property-read int|null $packs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Product whereUpdatedAt($value)
 */
	class Product extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $owner_user_id
 * @property int $product_id
 * @property int $pack_id
 * @property string $token_hash
 * @property \Illuminate\Support\Carbon|null $revoked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $owner
 * @property-read \App\Models\Pack $pack
 * @property-read \App\Models\Product $product
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ShareRequest> $shareRequests
 * @property-read int|null $share_requests_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereOwnerUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey wherePackId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereRevokedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereTokenHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareKey whereUpdatedAt($value)
 */
	class ShareKey extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $requester_user_id
 * @property int $share_key_id
 * @property \App\Enums\RequestStatus $status
 * @property \Illuminate\Support\Carbon|null $decided_at
 * @property int|null $decided_by_owner
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $owner
 * @property-read \App\Models\User $requester
 * @property-read \App\Models\ShareKey $shareKey
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereDecidedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereDecidedByOwner($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereRequesterUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereShareKeyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShareRequest whereUpdatedAt($value)
 */
	class ShareRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $license_id
 * @property int $pack_id
 * @property int $owner_user_id
 * @property int|null $assignee_user_id
 * @property int|null $device_id
 * @property \App\Enums\SlotStatus $status
 * @property \Illuminate\Support\Carbon|null $activated_at
 * @property \Illuminate\Support\Carbon|null $blocked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $assignee
 * @property-read \App\Models\Device|null $device
 * @property-read \App\Models\License $license
 * @property-read \App\Models\User $owner
 * @property-read \App\Models\Pack $pack
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereActivatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereAssigneeUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereBlockedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereDeviceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereLicenseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereOwnerUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot wherePackId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Slot whereUpdatedAt($value)
 */
	class Slot extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string|null $phone
 * @property string $role
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AdminRequest> $adminRequests
 * @property-read int|null $admin_requests_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\License> $licenses
 * @property-read int|null $licenses_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ShareKey> $shareKeys
 * @property-read int|null $share_keys_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ShareRequest> $shareRequestsMade
 * @property-read int|null $share_requests_made_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Slot> $slotsAssigned
 * @property-read int|null $slots_assigned_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Slot> $slotsOwned
 * @property-read int|null $slots_owned_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

