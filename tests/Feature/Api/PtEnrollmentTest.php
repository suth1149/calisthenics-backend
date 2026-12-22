<?php

namespace Tests\Feature\Api;

use App\Models\ApiToken;
use App\Models\PtApplication;
use App\Models\PtEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PtEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): array
    {
        $plainToken = Str::random(64);
        ApiToken::query()->create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
        ]);

        return ['Authorization' => 'Bearer '.$plainToken];
    }

    public function test_can_list_pts_and_get_empty_current_pt(): void
    {
        $student = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $pt = User::factory()->create(['role' => 'pt', 'name' => 'Coach One', 'is_active' => true]);

        PtApplication::query()->create([
            'user_id' => $pt->id,
            'experience' => '3 years',
            'goal' => 'Teach calisthenics',
            'status' => 'approved',
            'reviewed_at' => now(),
        ]);

        $headers = $this->tokenFor($student);

        $this->withHeaders($headers)
            ->getJson('/api/pts')
            ->assertOk()
            ->assertJsonPath('pts.0.name', 'Coach One')
            ->assertJsonPath('pts.0.experience', '3 years')
            ->assertJsonPath('pts.0.active_students_count', 0);

        $this->withHeaders($headers)
            ->getJson('/api/pts/my')
            ->assertOk()
            ->assertJsonPath('pt', null);
    }

    public function test_student_can_enroll_switch_and_cancel_pt(): void
    {
        $student = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $ptOne = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $ptTwo = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $headers = $this->tokenFor($student);

        $this->withHeaders($headers)
            ->postJson('/api/pts/'.$ptOne->id.'/enroll', ['note' => 'Improve pull-ups'])
            ->assertCreated();

        $this->withHeaders($headers)
            ->postJson('/api/pts/'.$ptTwo->id.'/enroll', ['note' => 'Build strength'])
            ->assertCreated();

        $oldEnrollment = PtEnrollment::query()
            ->where('student_id', $student->id)
            ->where('pt_id', $ptOne->id)
            ->firstOrFail();

        $this->assertSame('cancelled', $oldEnrollment->status);
        $this->assertNotNull($oldEnrollment->ended_at);

        $this->withHeaders($headers)
            ->getJson('/api/pts/my')
            ->assertOk()
            ->assertJsonPath('pt.id', $ptTwo->id)
            ->assertJsonPath('pt.enrollment_note', 'Build strength');

        $this->withHeaders($headers)
            ->deleteJson('/api/pts/my')
            ->assertOk();

        $this->assertDatabaseHas('pt_enrollments', [
            'student_id' => $student->id,
            'pt_id' => $ptTwo->id,
            'status' => 'cancelled',
        ]);
    }
}
