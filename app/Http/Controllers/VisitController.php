<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller {
    public function index(Request $r) {
        $visits = Visit::with('patient','doctor');
        if ($r->user()->role === 'doctor') {
            $visits->where('doctor_id',$r->user()->id);
        } else { abort_unless($r->user()->role==='registration',403); }
        $patients = $r->user()->role==='registration' ? Patient::all() : [];
        $doctors = User::where('role','doctor')->get();
        return view('visits',['visits'=>$visits->latest()->get(),
            'patients'=>$patients,'doctors'=>$doctors]);
    }
    public function store(Request $r) {
        Visit::create($r->validate([
            'patient_id'=>'required|exists:patients,id',
            'doctor_id'=>['required',Rule::exists('users','id')
                ->where('role','doctor')],
            'visit_date'=>'required|date',
        ]));
        return redirect('/visits');
    }
    public function edit(Request $r, Visit $visit) {
        abort_unless($visit->doctor_id == $r->user()->id,403);
        return view('soap',compact('visit'));
    }
    public function update(Request $r, Visit $visit) {
        abort_unless($visit->doctor_id == $r->user()->id,403);
        $data = $r->validate([
            'subjective'=>'required|string|max:5000',
            'objective'=>'required|string|max:5000',
            'assessment'=>'required|string|max:5000',
            'plan'=>'required|string|max:5000']);

        abort_if($visit->completed_at,409,'Catatan sudah selesai');
        try {
            $response = \Illuminate\Support\Facades\Http::
                connectTimeout(2)->timeout(5)->post(
                    config('services.rust.url').'/api/soap/validate',
                    $data);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            abort(503,'Layanan validasi tidak tersedia');
        }
        abort_unless($response->successful(),503,
            'Layanan validasi gagal');
        if ($response->json('valid') !== true) {
            throw \Illuminate\Validation\ValidationException::
                withMessages(['plan'=>'SOAP tidak lengkap']);
        }

        $changed = Visit::whereKey($visit->id)->whereNull('completed_at')
            ->update($data + ['completed_at'=>now()]);
        abort_unless($changed,409,'Catatan sudah selesai');
        return redirect('/visits');
    }
}