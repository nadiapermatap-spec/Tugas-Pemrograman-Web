<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RmeTest extends TestCase
{
    use RefreshDatabase;
    private function user(string $role): User {
        $u = User::factory()->create();
        $u->role=$role; $u->save(); return $u;
    }
    public function test_guest_cannot_access_patients(): void {
        $this->get('/patients')->assertRedirect('/login');
    }
    public function test_doctor_cannot_manage_patients(): void {
        $this->actingAs($this->user('doctor'))
            ->get('/patients')->assertForbidden();
    }
    public function test_doctor_cannot_create_patient(): void {
        $data=['no_rm'=>'RM003','name'=>'Dummy',
            'birth_date'=>'2000-01-01','sex'=>'L'];
        $this->actingAs($this->user('doctor'))
            ->post('/patients',$data)->assertForbidden();
        $this->assertDatabaseMissing('patients',['no_rm'=>'RM003']);
    }
    public function test_registration_cannot_access_doctor_soap_routes(): void {
        $doctor = $this->user('doctor');
        $registration = $this->user('registration');
        $patient = Patient::create(['no_rm'=>'RM004','name'=>'Dummy',
            'birth_date'=>'2000-01-01','sex'=>'P']);
        $visit = Visit::create(['patient_id'=>$patient->id,
            'doctor_id'=>$doctor->id,'visit_date'=>'2026-12-10']);
        $url = '/visits/'.$visit->id;

        $this->actingAs($registration)->get($url.'/edit')->assertForbidden();
        $this->put($url,['subjective'=>'Uji','objective'=>'Uji',
            'assessment'=>'Uji','plan'=>'Uji'])->assertForbidden();
        $this->assertNull($visit->fresh()->completed_at);
    }
    public function test_doctor_cannot_register_visit(): void {
        $doctor = $this->user('doctor');
        $patient = Patient::create(['no_rm'=>'RM005','name'=>'Dummy',
            'birth_date'=>'2000-01-01','sex'=>'L']);

        $this->actingAs($doctor)->post('/visits',[
            'patient_id'=>$patient->id,
            'doctor_id'=>$doctor->id,
            'visit_date'=>'2026-12-15',
        ])->assertForbidden();
        $this->assertDatabaseMissing('visits',[
            'patient_id'=>$patient->id,
            'doctor_id'=>$doctor->id,
        ]);
    }
    public function test_unknown_role_cannot_access_visits(): void {
        $this->actingAs($this->user('admin'))
            ->get('/visits')->assertForbidden();
    }
    public function test_patient_create_and_duplicate(): void {
        $this->actingAs($this->user('registration'));
        $data=['no_rm'=>'RM001','name'=>'Dummy',
            'birth_date'=>'2000-01-01','sex'=>'L'];
        $this->post('/patients',$data)->assertRedirect('/patients');
        $this->assertDatabaseHas('patients',['no_rm'=>'RM001']);
        $this->post('/patients',$data)->assertSessionHasErrors('no_rm');
        $this->assertDatabaseCount('patients',1);
    }
    public function test_required_fields(): void {
        $this->actingAs($this->user('registration'))
            ->post('/patients',[])->assertSessionHasErrors('name');
    }

    public function test_soap_access_and_completion(): void {
    \Illuminate\Support\Facades\Http::fake(fn () =>
        \Illuminate\Support\Facades\Http::response(["valid"=>true]));
    $doctor = $this->user('doctor');
    $other = $this->user('doctor');
    $p = Patient::create(['no_rm'=>'RM002','name'=>'Dummy',
        'birth_date'=>'2000-01-01','sex'=>'P']);
    $v = Visit::create(['patient_id'=>$p->id,
        'doctor_id'=>$doctor->id,'visit_date'=>'2026-12-10']);
    $url = '/visits/'.$v->id;
    $this->actingAs($other)->get($url.'/edit')->assertForbidden();
    $data = ['subjective'=>'Uji','objective'=>'Uji',
        'assessment'=>'Uji','plan'=>'Uji'];
    $this->actingAs($doctor)->put($url,$data)->assertRedirect('/visits');
    $this->assertNotNull($v->fresh()->completed_at);
    $this->put($url,$data)->assertStatus(409);
    }
}
