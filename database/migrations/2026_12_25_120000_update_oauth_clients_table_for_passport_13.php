<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Each client gets only the grant type it uses. Passport's own conversion would also give client_credentials to
     * the personal access and login clients, and Passport then refuses a user whose ID matches one of those clients.
     */
    public function up(): void
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->nullableMorphs('owner', after: 'user_id');
            $table->text('redirect_uris')->nullable()->after('provider');
            $table->text('grant_types')->nullable()->after('redirect_uris');
        });

        foreach (DB::table('oauth_clients')->get() as $client) {
            $redirectUris = array_values(array_filter(explode(',', $client->redirect)));

            $grantTypes = match (true) {
                (bool) $client->personal_access_client => ['personal_access'],
                (bool) $client->password_client => ['password', 'refresh_token'],
                $redirectUris !== [] => ['authorization_code', 'refresh_token'],
                default => ['client_credentials'],
            };

            DB::table('oauth_clients')->where('id', $client->id)->update([
                'owner_id' => $client->user_id,
                'owner_type' => $client->user_id ? config('auth.providers.users.model') : null,
                'redirect_uris' => json_encode($redirectUris, JSON_UNESCAPED_SLASHES),
                'grant_types' => json_encode($grantTypes, JSON_UNESCAPED_SLASHES),
                // The password grant is switched off, so its client is no longer any use.
                'revoked' => $client->revoked || $client->password_client,
            ]);
        }

        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'redirect', 'personal_access_client', 'password_client']);

            $table->text('redirect_uris')->nullable(false)->change();
            $table->text('grant_types')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Password grant clients stay revoked.
     */
    public function down(): void
    {
        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->index()->after('id');
            $table->text('redirect')->nullable()->after('provider');
            $table->boolean('personal_access_client')->default(false)->after('redirect');
            $table->boolean('password_client')->default(false)->after('personal_access_client');
        });

        foreach (DB::table('oauth_clients')->get() as $client) {
            $grantTypes = json_decode($client->grant_types, true);

            DB::table('oauth_clients')->where('id', $client->id)->update([
                'user_id' => $client->owner_id,
                'redirect' => implode(',', json_decode($client->redirect_uris, true)),
                'personal_access_client' => in_array('personal_access', $grantTypes),
                'password_client' => in_array('password', $grantTypes),
            ]);
        }

        Schema::table('oauth_clients', function (Blueprint $table) {
            $table->dropMorphs('owner');
            $table->dropColumn(['redirect_uris', 'grant_types']);

            $table->text('redirect')->nullable(false)->change();
            $table->boolean('personal_access_client')->default(null)->change();
            $table->boolean('password_client')->default(null)->change();
        });
    }
};
