<?php

namespace App\Http\Controllers;


use App\Models\Patient;
use App\Models\Rdvs;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MedecinRdvsController extends Controller
{
    public function index(Request $request)
    {
        $mdId = $this->medecinId();

        $dateFilter = $request->input('date_filter');
        $statusFilter = $request->input('etat_de_rdv');

        $rdvs = Rdvs::where('medecin_id', $mdId)
                    ->with(['patient', 'schedule']);

        if ($dateFilter) {
            $rdvs->whereHas('schedule', function ($rd) use ($dateFilter) {
                $rd->whereDate('date', $dateFilter);
            });
        }

        if ($statusFilter) {
            $rdvs->where('etat_de_rdv', $statusFilter);
        }

        $rdvs = $rdvs->get();

        return view('medecin.rdvs.index', compact('rdvs'));
    }


    public function create()
    {
        $patients = $this->ownPatients()->get();
        $schedules = $this->availableSchedules();

        return view('medecin.rdvs.create', compact('patients', 'schedules'));
    }

    public function store(Request $request)
    {
        $medecinId = $this->medecinId();
        $validated = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')],
            'schedule_id' => ['required', Rule::exists('schedules', 'id')->where('medecin_id', $medecinId)],
        ]);
        $this->ensureOwnPatient($validated['patient_id']);

        $booked = DB::transaction(function () use ($validated, $medecinId) {
            $schedule = Schedule::whereKey($validated['schedule_id'])->lockForUpdate()->first();
            if ($schedule->status != 'available') {
                return false;
            }

            Rdvs::create([
                'patient_id' => $validated['patient_id'],
                'medecin_id' => $medecinId,
                'schedule_id' => $schedule->id,
                'etat_de_rdv' => 'encour',
            ]);
            $schedule->update(['status' => 'booked']);

            return true;
        });

        if (!$booked) {
            return redirect()->back()->with('error', 'The selected schedule slot is no longer available.');
        }

        return redirect()->route('medecin.rdvs.index')->with('success', 'Appointment booked successfully.');
    }

    public function show(Rdvs $rdv)
    {
        $this->ensureOwnRdv($rdv);

        return view('medecin.rdvs.show', compact('rdv'));
    }

    public function edit($id)
    {
        $rdv = $this->findOwnRdv($id);
        $patients = $this->ownPatients()->get();
        $schedules = $this->availableSchedules();

        return view('medecin.rdvs.edit', compact('rdv', 'patients', 'schedules'));
    }

    public function update(Request $request, $id)
    {
        $rdv = $this->findOwnRdv($id);
        $medecinId = $this->medecinId();
        $validated = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')],
            'schedule_id' => ['required', Rule::exists('schedules', 'id')->where('medecin_id', $medecinId)],
        ]);
        $this->ensureOwnPatient($validated['patient_id']);

        $updated = DB::transaction(function () use ($rdv, $validated) {
            $schedule = Schedule::whereKey($validated['schedule_id'])->lockForUpdate()->first();
            $sameSlot = $schedule->id == $rdv->schedule_id;

            // Check the new slot before releasing the old one, so a failed
            // update doesn't leave the current slot marked as free.
            if (!$sameSlot && $schedule->status != 'available') {
                return false;
            }

            if (!$sameSlot) {
                Schedule::whereKey($rdv->schedule_id)->update(['status' => 'available']);
                $schedule->update(['status' => 'booked']);
            }

            $rdv->update([
                'patient_id' => $validated['patient_id'],
                'schedule_id' => $schedule->id,
                'etat_de_rdv' => 'encour',
            ]);

            return true;
        });

        if (!$updated) {
            return redirect()->back()->with('error', 'The selected schedule slot is no longer available.');
        }

        return redirect()->route('medecin.rdvs.index')->with('success', 'Appointment booked successfully.');
    }

    public function destroy(Rdvs $rdv)
    {
        $this->ensureOwnRdv($rdv);

        DB::transaction(function () use ($rdv) {
            Schedule::whereKey($rdv->schedule_id)->update(['status' => 'available']);
            $rdv->delete();
        });

        return redirect()->route('medecin.rdvs.index');
    }

    public function updateEtat(Request $request, $id)
    {
        $rdv = $this->findOwnRdv($id);
        $validated = $request->validate([
            'etat_de_rdv' => ['required', Rule::in(Rdvs::ETATS)],
        ]);

        $rdv->update(['etat_de_rdv' => $validated['etat_de_rdv']]);

        return redirect()->route('medecin.rdvs.index')->with('success', 'Appointment status updated successfully.');
    }

    public function searchPatients(Request $request)
    {
        $searchTerm = (string) $request->input('search');
        $patients = $this->ownPatients()
            ->where(function ($q) use ($searchTerm) {
                $q->where('nom', 'like', "%{$searchTerm}%")
                  ->orWhere('prenom', 'like', "%{$searchTerm}%");
            })
            ->get(['id', 'nom', 'prenom']);

        return response()->json($patients);
    }

    public function downloadRdvPdf($id)
    {
        $rdv = $this->findOwnRdv($id);

        $logoPath = public_path('akira_logo.png');
        // $logoData = base64_encode(file_get_contents($logoPath));
        // $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
        // $logoBase64 = 'data:image/' . $logoType . ';base64,' . $logoData;

        $data = [
            'rdv' => $rdv,
            'clinic_name' => config('clinic.name'),
            'clinic_address' => config('clinic.address'),
            'clinic_logo' => $logoPath,
            'clinic_phone' => config('clinic.phone'),
            'clinic_email' => config('clinic.email'),
            'clinic_website' => config('clinic.website'),
        ];

        $pdf = Pdf::loadView('pdf.rdv', $data);
        return $pdf->download('rdv_'.$rdv->patient->nom.'-'.$rdv->patient->prenom.'.pdf');
    }

    private function medecinId(): int
    {
        $medecin = Auth::user()->medecin;
        abort_if($medecin === null, 403);

        return $medecin->id;
    }

    private function findOwnRdv($id): Rdvs
    {
        return Rdvs::where('medecin_id', $this->medecinId())->findOrFail($id);
    }

    private function ensureOwnRdv(Rdvs $rdv): void
    {
        abort_unless($rdv->medecin_id == $this->medecinId(), 404);
    }

    private function ownPatients()
    {
        $medecinId = $this->medecinId();

        return Patient::whereHas('rdvs', fn ($q) => $q->where('medecin_id', $medecinId));
    }

    private function ensureOwnPatient($patientId): void
    {
        if (!$this->ownPatients()->whereKey($patientId)->exists()) {
            throw ValidationException::withMessages([
                'patient_id' => 'This patient is not one of your patients.',
            ]);
        }
    }

    private function availableSchedules()
    {
        return Schedule::where('medecin_id', $this->medecinId())
            ->where('status', 'available')
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }
}
