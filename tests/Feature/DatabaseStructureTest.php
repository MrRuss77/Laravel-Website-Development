<?php

namespace Tests\Feature;

use App\Enums\BloodGroup;
use App\Enums\RequestStatus;
use App\Enums\Urgency;
use App\Enums\UserRole;
use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseStructureTest extends TestCase
{
    use RefreshDatabase;

    private array $profile = ['blood_group' => 'O+', 'phone' => '9800000000', 'city' => 'Kathmandu'];

    private array $request = ['blood_group' => 'AB-', 'city' => 'Pokhara', 'hospital_name' => 'City Hospital'];

    public function test_tables_have_the_required_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['id', 'name', 'email', 'password', 'role']));
        $this->assertTrue(Schema::hasColumns('donor_profiles', ['id', 'user_id', 'blood_group', 'phone', 'city', 'availability']));
        $this->assertTrue(Schema::hasColumns('blood_requests', ['id', 'user_id', 'blood_group', 'units_required', 'city', 'hospital_name', 'urgency', 'status']));
    }

    public function test_default_values_are_applied(): void
    {
        $user = User::factory()->create()->fresh();
        $profile = $user->donorProfile()->create($this->profile)->fresh();
        $request = $user->bloodRequests()->create($this->request)->fresh();

        $this->assertSame(UserRole::Requester, $user->role);
        $this->assertTrue($profile->availability);
        $this->assertSame(1, $request->units_required);
        $this->assertSame(Urgency::Normal, $request->urgency);
        $this->assertSame(RequestStatus::Pending, $request->status);
    }

    public function test_relationships_work_in_both_directions(): void
    {
        $user = User::factory()->create();
        $profile = $user->donorProfile()->create($this->profile);
        $request = $user->bloodRequests()->create($this->request);

        $this->assertSame(BloodGroup::OPositive, $user->donorProfile->blood_group);
        $this->assertCount(1, $user->bloodRequests);
        $this->assertTrue($profile->user->is($user));
        $this->assertTrue($request->user->is($user));
    }

    public function test_a_user_can_have_only_one_donor_profile(): void
    {
        $user = User::factory()->create();
        $user->donorProfile()->create($this->profile);

        $this->expectException(QueryException::class);
        $user->donorProfile()->create($this->profile);
    }

    public function test_deleting_a_user_deletes_their_profile_and_requests(): void
    {
        $user = User::factory()->create();
        $user->donorProfile()->create($this->profile);
        $user->bloodRequests()->create($this->request);

        $user->delete();

        $this->assertDatabaseCount('donor_profiles', 0);
        $this->assertDatabaseCount('blood_requests', 0);
    }

    public function test_role_and_status_cannot_be_mass_assigned(): void
    {
        $this->assertFalse((new User)->isFillable('role'));
        $this->assertFalse((new BloodRequest)->isFillable('status'));
    }
}
