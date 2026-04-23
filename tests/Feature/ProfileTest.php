<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Authenticated users should be able to view their profile page.
     */
    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
        $response->assertViewIs('profile.edit');
    }

    /**
     * Users should be able to update their profile information.
     * Your app uses "username" instead of "name".
     */
    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'username' => 'oldname',
            'email'    => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->patch('/profile', [
            'username' => 'newname',
            'email'    => 'new@example.com',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('newname', $user->username);
        $this->assertSame('new@example.com', $user->email);
    }

    /**
     * If the email address is unchanged, nothing should reset.
     * Your app does NOT use email verification timestamps,
     * so we simply assert the email stays the same.
     */
    public function test_email_is_unchanged_when_email_field_is_unchanged(): void
    {
        $user = User::factory()->create([
            'email' => 'same@example.com',
        ]);

        $response = $this->actingAs($user)->patch('/profile', [
            'username' => 'UpdatedUser',
            'email'    => 'same@example.com',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/profile');

        $this->assertSame('same@example.com', $user->refresh()->email);
    }

    /**
     * Users should be able to delete their account by providing the correct password.
     */
    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($user)->delete('/profile', [
            'password' => 'password123',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    /**
     * Account deletion must fail if the password is incorrect.
     */
    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
