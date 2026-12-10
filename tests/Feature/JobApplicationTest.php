<?php

use App\Models\JobApplication;
use App\Models\User;

/**
 * @return array<string, mixed>
 */
function validJobApplicationPayload(array $overrides = []): array
{
    return array_merge([
        'company' => 'Empresa Demo',
        'position' => 'Desarrollador Laravel',
        'status' => JobApplication::STATUS_APPLIED,
        'applied_at' => '2026-12-01',
        'deadline_at' => '2026-12-20',
        'interview_at' => '2026-12-12',
        'responded_at' => null,
        'notes' => 'Postulación con referencias del CV.',
    ], $overrides);
}

test('guests cannot manage job applications', function (string $method, string $uri): void {
    $this->{$method}($uri, validJobApplicationPayload())->assertUnauthorized();
})->with([
    'list' => ['getJson', '/api/job-applications'],
    'create' => ['postJson', '/api/job-applications'],
    'show' => ['getJson', '/api/job-applications/1'],
    'update' => ['patchJson', '/api/job-applications/1'],
    'delete' => ['deleteJson', '/api/job-applications/1'],
]);

test('users can create job applications', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/job-applications', validJobApplicationPayload());

    $response
        ->assertCreated()
        ->assertJsonPath('data.company', 'Empresa Demo')
        ->assertJsonPath('data.position', 'Desarrollador Laravel')
        ->assertJsonPath('data.status', JobApplication::STATUS_APPLIED)
        ->assertJsonPath('data.applied_at', '2026-12-01')
        ->assertJsonPath('data.deadline_at', '2026-12-20')
        ->assertJsonPath('data.interview_at', '2026-12-12')
        ->assertJsonPath('data.responded_at', null)
        ->assertJsonPath('data.notes', 'Postulación con referencias del CV.');

    $this->assertDatabaseHas('job_applications', [
        'user_id' => $user->id,
        'company' => 'Empresa Demo',
        'position' => 'Desarrollador Laravel',
        'status' => JobApplication::STATUS_APPLIED,
        'applied_at' => '2026-12-01 00:00:00',
    ]);
});

test('applications can omit optional fields', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/job-applications', [
            'company' => 'Empresa Demo',
            'position' => 'Desarrollador Laravel',
        ])
        ->assertCreated()
        ->assertJsonPath('data.status', JobApplication::STATUS_APPLIED)
        ->assertJsonPath('data.applied_at', null)
        ->assertJsonPath('data.deadline_at', null)
        ->assertJsonPath('data.interview_at', null)
        ->assertJsonPath('data.responded_at', null)
        ->assertJsonPath('data.notes', null);
});

test('users only see their own applications', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $user->jobApplications()->create(validJobApplicationPayload(['company' => 'Mi empresa']));
    $other->jobApplications()->create(validJobApplicationPayload(['company' => 'Empresa ajena']));
    $user->jobApplications()->create(validJobApplicationPayload(['company' => 'Mi otra empresa']));

    $response = $this->actingAs($user, 'sanctum')
        ->getJson('/api/job-applications');

    $response->assertOk()->assertJsonCount(2, 'data');
    expect(collect($response->json('data'))->pluck('company'))
        ->toContain('Mi empresa', 'Mi otra empresa')
        ->not->toContain('Empresa ajena');
});

test('users can view update and delete their own applications', function (): void {
    $user = User::factory()->create();
    $application = $user->jobApplications()->create(validJobApplicationPayload());

    $this->actingAs($user, 'sanctum');

    $this->getJson("/api/job-applications/{$application->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $application->id)
        ->assertJsonPath('data.company', 'Empresa Demo');

    $this->patchJson("/api/job-applications/{$application->id}", [
        'company' => 'Empresa actualizada',
        'position' => 'Desarrollador Backend',
        'status' => JobApplication::STATUS_INTERVIEW,
        'applied_at' => '2026-12-02',
        'deadline_at' => null,
        'interview_at' => '2026-12-14',
        'responded_at' => '2026-12-08',
        'notes' => 'Actualizar preparación.',
    ])
        ->assertOk()
        ->assertJsonPath('data.company', 'Empresa actualizada')
        ->assertJsonPath('data.position', 'Desarrollador Backend')
        ->assertJsonPath('data.status', JobApplication::STATUS_INTERVIEW)
        ->assertJsonPath('data.applied_at', '2026-12-02')
        ->assertJsonPath('data.deadline_at', null)
        ->assertJsonPath('data.interview_at', '2026-12-14')
        ->assertJsonPath('data.responded_at', '2026-12-08')
        ->assertJsonPath('data.notes', 'Actualizar preparación.');

    $this->assertDatabaseHas('job_applications', [
        'id' => $application->id,
        'company' => 'Empresa actualizada',
        'status' => JobApplication::STATUS_INTERVIEW,
    ]);

    $this->deleteJson("/api/job-applications/{$application->id}")->assertNoContent();
    $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
});

test('partial updates leave other fields unchanged', function (): void {
    $user = User::factory()->create();
    $application = $user->jobApplications()->create(validJobApplicationPayload());

    $this->actingAs($user, 'sanctum')
        ->patchJson("/api/job-applications/{$application->id}", ['status' => JobApplication::STATUS_OFFER])
        ->assertOk()
        ->assertJsonPath('data.company', 'Empresa Demo')
        ->assertJsonPath('data.position', 'Desarrollador Laravel')
        ->assertJsonPath('data.status', JobApplication::STATUS_OFFER)
        ->assertJsonPath('data.applied_at', '2026-12-01')
        ->assertJsonPath('data.notes', 'Postulación con referencias del CV.');
});

test('optional fields can be cleared', function (): void {
    $user = User::factory()->create();
    $application = $user->jobApplications()->create(validJobApplicationPayload());

    $this->actingAs($user, 'sanctum')
        ->patchJson("/api/job-applications/{$application->id}", [
            'applied_at' => null,
            'deadline_at' => null,
            'interview_at' => null,
            'responded_at' => null,
            'notes' => null,
        ])
        ->assertOk()
        ->assertJsonPath('data.applied_at', null)
        ->assertJsonPath('data.deadline_at', null)
        ->assertJsonPath('data.interview_at', null)
        ->assertJsonPath('data.responded_at', null)
        ->assertJsonPath('data.notes', null);
});

test('application creation validates required fields and formats', function (array $payload, array $errors): void {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/job-applications', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors($errors);
})->with([
    'empty payload' => [[], ['company', 'position']],
    'empty company and position' => [['company' => '', 'position' => ''], ['company', 'position']],
    'invalid status' => [validJobApplicationPayload(['status' => 'unknown']), ['status']],
    'invalid applied_at' => [validJobApplicationPayload(['applied_at' => 'tomorrow-ish']), ['applied_at']],
    'invalid deadline_at' => [validJobApplicationPayload(['deadline_at' => 'not-a-date']), ['deadline_at']],
    'invalid interview_at' => [validJobApplicationPayload(['interview_at' => 'not-a-date']), ['interview_at']],
    'invalid responded_at' => [validJobApplicationPayload(['responded_at' => 'not-a-date']), ['responded_at']],
]);

test('application updates validate invalid values', function (): void {
    $user = User::factory()->create();
    $application = $user->jobApplications()->create(validJobApplicationPayload());

    $this->actingAs($user, 'sanctum')
        ->patchJson("/api/job-applications/{$application->id}", [
            'company' => '',
            'position' => '',
            'status' => 'invalid',
            'applied_at' => 'invalid',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['company', 'position', 'status', 'applied_at']);
});

test('users cannot view update or delete applications owned by others', function (string $method, array $payload = []): void {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $application = $other->jobApplications()->create(validJobApplicationPayload());

    $this->actingAs($user, 'sanctum');

    if ($method === 'getJson') {
        $this->getJson("/api/job-applications/{$application->id}")->assertForbidden();
    } elseif ($method === 'patchJson') {
        $this->patchJson("/api/job-applications/{$application->id}", $payload)->assertForbidden();
    } elseif ($method === 'deleteJson') {
        $this->deleteJson("/api/job-applications/{$application->id}")->assertForbidden();
    }

    $this->assertDatabaseHas('job_applications', [
        'id' => $application->id,
        'company' => 'Empresa Demo',
    ]);
})->with([
    'view' => ['getJson'],
    'update' => ['patchJson', ['company' => 'Intento ajeno']],
    'delete' => ['deleteJson'],
]);

test('deleting a user deletes their applications', function (): void {
    $user = User::factory()->create();
    $application = $user->jobApplications()->create(validJobApplicationPayload());
    $applicationId = $application->id;

    $user->delete();

    $this->assertDatabaseMissing('job_applications', ['id' => $applicationId]);
});
