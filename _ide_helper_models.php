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


namespace App\Models\Admin{
/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $content
 * @property string $image
 * @property int|null $author_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereAuthorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Blog whereUpdatedAt($value)
 */
	class Blog extends \Eloquent {}
}

namespace App\Models\Admin{
/**
 * @property int $id
 * @property string $name
 * @property int $storage_gb
 * @property numeric $price
 * @property numeric $renewal_price
 * @property string $constant_package_name
 * @property bool $is_active
 * @property string $stripe_price
 * @property string $stripe_price_renewal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserHosting> $hostingAccounts
 * @property-read int|null $hosting_accounts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereConstantPackageName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereRenewalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereStorageGb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereStripePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereStripePriceRenewal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HostingPlan whereUpdatedAt($value)
 */
	class HostingPlan extends \Eloquent {}
}

namespace App\Models\Admin{
/**
 * @property int $id
 * @property string $host
 * @property int $port
 * @property string $username
 * @property string $password
 * @property int $capacity_gb
 * @property bool $is_vps_full
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserHosting> $hostingAccounts
 * @property-read int|null $hosting_accounts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereCapacityGb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereHost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereIsVpsFull($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS wherePort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VPS whereUsername($value)
 */
	class VPS extends \Eloquent {}
}

namespace App\Models\Dashboard{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDatabase whereUpdatedAt($value)
 */
	class UserDatabase extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $status
 * @property string $domain_name
 * @property numeric $price
 * @property int $period_in_years
 * @property int $is_domain_locked
 * @property \Illuminate\Support\Carbon|null $registered_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereDomainName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereIsDomainLocked($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain wherePeriodInYears($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereRegisteredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Domain whereUserId($value)
 */
	class Domain extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $domain_name
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereDomainName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DomainDnsServer whereUserId($value)
 */
	class DomainDnsServer extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $role_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $role_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RoleUser whereUserId($value)
 */
	class RoleUser extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $stripe_id
 * @property string|null $pm_type
 * @property string|null $pm_last_four
 * @property string|null $trial_ends_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Domain> $domains
 * @property-read int|null $domains_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Cashier\Subscription> $subscriptions
 * @property-read int|null $subscriptions_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User hasExpiredGenericTrial()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onGenericTrial()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePmLastFour($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePmType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStripeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTrialEndsAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserDetail query()
 */
	class UserDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $hosting_plan_id
 * @property int $vps_id
 * @property string|null $container_name
 * @property int $storage_gb
 * @property string|null $stripe_subscription_id
 * @property \Illuminate\Support\Carbon|null $starts_at
 * @property \Illuminate\Support\Carbon|null $last_paid_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $suspended_at
 * @property \Illuminate\Support\Carbon|null $deletion_due_at
 * @property \Illuminate\Support\Carbon|null $resources_deleted_at
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Admin\HostingPlan $hostingPlan
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Admin\VPS $vps
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereContainerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereDeletionDueAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereHostingPlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereLastPaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereResourcesDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereStartsAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereStorageGb($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereStripeSubscriptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereSuspendedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserHosting whereVpsId($value)
 */
	class UserHosting extends \Eloquent {}
}

