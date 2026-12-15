<?php
namespace App\Http\Controllers;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PatientController extends Controller
{
    public function index(Request $r) {
        $q = $r->input('q', '');
        $patients = Patient::where('name','like','%'.$q.'%')
            ->orWhere('no_rm','like','%'.$q.'%')->get();
        return view('patients', compact('patients','q'));
    }
    public function store(Request $r) {
        Patient::create($this->data($r));
        return redirect('/patients');
    }
    public function edit(Patient $patient) {
        return view('patient-edit', compact('patient'));
    }
    public function update(Request $r, Patient $patient) {
        $patient->update($this->data($r,$patient));
        return redirect('/patients');
    }
    public function destroy(Patient $patient) {
        $patient->delete();
        return redirect('/patients');
    }
    private function data(Request $r, ?Patient $patient=null) {
        $unique = Rule::unique('patients','no_rm');
        if ($patient) $unique->ignore($patient->id);
        return $r->validate([
            'no_rm'=>['required','string','max:30',$unique],
            'name'=>'required|string|max:150',
            'birth_date'=>'required|date|before_or_equal:today',
            'sex'=>'required|in:L,P',
        ]);
    }
}
